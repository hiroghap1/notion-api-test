<?php
/**
 * Notion API データ取得エンドポイント
 * 
 * このファイルはNotionデータベースからデータを取得し、JSON形式で返します。
 */

// エラー表示を抑制（JSONのみを出力）
error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', '0');

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

// 環境変数の読み込み
function loadEnv($path = '.env') {
    if (!file_exists($path) || !is_readable($path)) {
        return false;
    }
    
    $content = @file_get_contents($path);
    if ($content === false) {
        return false;
    }
    
    $lines = explode("\n", $content);
    foreach ($lines as $line) {
        $line = trim($line);
        
        // 空行またはコメント行をスキップ
        if (empty($line) || strpos($line, '#') === 0) {
            continue;
        }
        
        // KEY=VALUE の形式をパース
        if (strpos($line, '=') === false) {
            continue;
        }
        
        list($key, $value) = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        
        // 既に環境変数が設定されていなければ設定
        if (!empty($key) && !array_key_exists($key, $_ENV)) {
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }
    return true;
}

// .envファイルを読み込み
$envPath = __DIR__ . '/.env';
loadEnv($envPath);

// Notion APIの設定
$notionToken = getenv('NOTION_API_TOKEN') ?: $_ENV['NOTION_API_TOKEN'] ?? '';
$databaseId = getenv('NOTION_DATABASE_ID') ?: $_ENV['NOTION_DATABASE_ID'] ?? '';

// 必須パラメータのチェック
if (empty($notionToken) || empty($databaseId)) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => '環境変数が設定されていません。.envファイルを確認してください。',
        'help' => [
            '1. .envファイルが存在するか確認してください',
            '2. NOTION_API_TOKENとNOTION_DATABASE_IDが設定されているか確認してください',
            '3. .envファイルの拡張属性を削除してください: xattr -c .env'
        ]
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Notion APIにリクエストを送信
 */
function callNotionAPI($token, $endpoint, $method = 'GET', $data = null) {
    $url = "https://api.notion.com/v1{$endpoint}";
    
    $headers = [
        "Authorization: Bearer {$token}",
        "Content-Type: application/json",
        "Notion-Version: 2022-06-28"
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
    }
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    
    if ($curlError) {
        return [
            'success' => false,
            'error' => 'cURLエラー: ' . $curlError
        ];
    }
    
    $result = json_decode($response, true);
    
    if ($httpCode !== 200) {
        return [
            'success' => false,
            'error' => 'Notion APIエラー',
            'http_code' => $httpCode,
            'details' => $result
        ];
    }
    
    return [
        'success' => true,
        'data' => $result
    ];
}

/**
 * データベースのプロパティを整形
 */
function formatProperties($properties) {
    $formatted = [];
    
    foreach ($properties as $key => $prop) {
        $type = $prop['type'];
        
        switch ($type) {
            case 'title':
                $formatted[$key] = !empty($prop['title']) ? $prop['title'][0]['plain_text'] ?? '' : '';
                break;
            
            case 'rich_text':
                $formatted[$key] = !empty($prop['rich_text']) ? $prop['rich_text'][0]['plain_text'] ?? '' : '';
                break;
            
            case 'number':
                $formatted[$key] = $prop['number'];
                break;
            
            case 'select':
                $formatted[$key] = $prop['select']['name'] ?? null;
                break;
            
            case 'multi_select':
                $formatted[$key] = array_map(function($item) {
                    return $item['name'];
                }, $prop['multi_select'] ?? []);
                break;
            
            case 'date':
                $formatted[$key] = $prop['date']['start'] ?? null;
                break;
            
            case 'checkbox':
                $formatted[$key] = $prop['checkbox'];
                break;
            
            case 'url':
                $formatted[$key] = $prop['url'];
                break;
            
            case 'email':
                $formatted[$key] = $prop['email'];
                break;
            
            case 'phone_number':
                $formatted[$key] = $prop['phone_number'];
                break;
            
            case 'status':
                $formatted[$key] = $prop['status']['name'] ?? null;
                break;
            
            case 'files':
                $formatted[$key] = array_map(function($file) {
                    return [
                        'name' => $file['name'] ?? '',
                        'url' => $file['file']['url'] ?? $file['external']['url'] ?? '',
                        'type' => $file['type'] ?? 'file'
                    ];
                }, $prop['files'] ?? []);
                break;
            
            case 'people':
                $formatted[$key] = array_map(function($person) {
                    return [
                        'id' => $person['id'] ?? '',
                        'name' => $person['name'] ?? '',
                        'avatar_url' => $person['avatar_url'] ?? ''
                    ];
                }, $prop['people'] ?? []);
                break;
            
            case 'relation':
                $formatted[$key] = array_map(function($rel) {
                    return $rel['id'] ?? '';
                }, $prop['relation'] ?? []);
                break;
            
            case 'formula':
                $formulaType = $prop['formula']['type'] ?? '';
                $formatted[$key] = $prop['formula'][$formulaType] ?? null;
                break;
            
            case 'rollup':
                $rollupType = $prop['rollup']['type'] ?? '';
                $formatted[$key] = $prop['rollup'][$rollupType] ?? null;
                break;
            
            default:
                $formatted[$key] = $prop[$type] ?? null;
        }
    }
    
    return $formatted;
}

// リクエストメソッドによる処理分岐
$action = $_GET['action'] ?? 'query';

switch ($action) {
    case 'query':
        // データベースをクエリ
        $requestData = [
            'page_size' => 100
        ];
        
        // フィルタやソートの追加（オプション）
        if (isset($_GET['filter'])) {
            $requestData['filter'] = json_decode($_GET['filter'], true);
        }
        if (isset($_GET['sorts'])) {
            $requestData['sorts'] = json_decode($_GET['sorts'], true);
        }
        
        $result = callNotionAPI($notionToken, "/databases/{$databaseId}/query", 'POST', $requestData);
        
        if (!$result['success']) {
            http_response_code($result['http_code'] ?? 500);
            echo json_encode($result, JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        // データを整形（カバー画像とアイコンを含む詳細情報を取得）
        $pages = array_map(function($page) use ($notionToken) {
            $formatted = [
                'id' => $page['id'],
                'created_time' => $page['created_time'],
                'last_edited_time' => $page['last_edited_time'],
                'url' => $page['url'],
                'properties' => formatProperties($page['properties'])
            ];
            
            // ページの詳細情報を取得（カバー画像とアイコンを含む）
            $pageDetail = callNotionAPI($notionToken, "/pages/{$page['id']}", 'GET', null);
            
            if ($pageDetail['success'] && isset($pageDetail['data'])) {
                $pageData = $pageDetail['data'];
                
                // カバー画像を追加
                if (isset($pageData['cover'])) {
                    $coverType = $pageData['cover']['type'] ?? null;
                    if ($coverType === 'external') {
                        $formatted['cover'] = $pageData['cover']['external']['url'] ?? null;
                    } elseif ($coverType === 'file') {
                        $formatted['cover'] = $pageData['cover']['file']['url'] ?? null;
                    }
                }
                
                // アイコンを追加
                if (isset($pageData['icon'])) {
                    $iconType = $pageData['icon']['type'] ?? null;
                    if ($iconType === 'emoji') {
                        $formatted['icon'] = $pageData['icon']['emoji'] ?? null;
                    } elseif ($iconType === 'external') {
                        $formatted['icon'] = $pageData['icon']['external']['url'] ?? null;
                    } elseif ($iconType === 'file') {
                        $formatted['icon'] = $pageData['icon']['file']['url'] ?? null;
                    }
                }
            }
            
            return $formatted;
        }, $result['data']['results']);
        
        echo json_encode([
            'success' => true,
            'count' => count($pages),
            'has_more' => $result['data']['has_more'],
            'data' => $pages
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        break;
    
    case 'database':
        // データベース情報を取得
        $result = callNotionAPI($notionToken, "/databases/{$databaseId}", 'GET', null);
        
        if (!$result['success']) {
            http_response_code($result['http_code'] ?? 500);
            echo json_encode($result, JSON_UNESCAPED_UNICODE);
            exit;
        }
        
        echo json_encode([
            'success' => true,
            'data' => [
                'id' => $result['data']['id'],
                'title' => $result['data']['title'][0]['plain_text'] ?? 'Untitled',
                'created_time' => $result['data']['created_time'],
                'last_edited_time' => $result['data']['last_edited_time'],
                'properties' => $result['data']['properties']
            ]
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        break;
    
    default:
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => '無効なアクションです'
        ], JSON_UNESCAPED_UNICODE);
}

