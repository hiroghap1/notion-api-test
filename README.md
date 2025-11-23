# Notion API データビューア

このプロジェクトは、Notion APIを使用してNotionデータベースからデータを取得し、美しいUIで表示するWebアプリケーションです。

## 🎯 機能

- ✅ Notionデータベースからのデータ取得
- ✅ リアルタイムデータ表示
- ✅ データベース情報の確認
- ✅ レスポンシブデザイン（スマホ対応）
- ✅ 美しく使いやすいUI

## 📋 必要要件

- PHP 7.0以上（cURL拡張機能が有効）
- Notionアカウント
- Notionインテグレーション（APIトークン）

## 🚀 セットアップ手順

### 1. Notion側の設定

詳細な手順は `NOTION_SETUP.md` を参照してください。

**概要:**
1. https://www.notion.so/my-integrations にアクセス
2. 新しいインテグレーションを作成
3. インテグレーショントークンをコピー
4. データベースIDを取得
5. データベースにインテグレーションを接続

### 2. 環境変数の設定

プロジェクトのルートディレクトリに `.env` ファイルを作成します:

```bash
# .envファイルを作成
touch .env
```

`.env` ファイルに以下の内容を記述します:

```
NOTION_API_TOKEN=your_integration_token_here
NOTION_DATABASE_ID=your_database_id_here
```

**重要:** 
- `your_integration_token_here` を実際のNotionインテグレーショントークンに置き換えてください
- `your_database_id_here` を実際のNotionデータベースIDに置き換えてください

### 3. ローカルサーバーの起動

PHPの組み込みサーバーを使用します:

```bash
php -S localhost:8000
```

### 4. ブラウザでアクセス

ブラウザで以下のURLにアクセスします:

```
http://localhost:8000
```

## 📁 ファイル構成

```
NotionAPI/
├── index.html          # フロントエンド（UIとJavaScript）
├── api.php            # バックエンド（Notion APIとの通信）
├── .env               # 環境変数（APIトークンなど）※作成する必要があります
├── .gitignore         # Gitで無視するファイル
├── README.md          # このファイル
└── NOTION_SETUP.md    # Notion側の詳細な設定手順
```

## 🎨 使い方

1. **データを読み込む**: 「🔄 データを読み込む」ボタンをクリックして、Notionデータベースからデータを取得します

2. **データベース情報**: 「ℹ️ データベース情報」ボタンをクリックして、データベースの詳細情報を確認できます

3. **Notionで開く**: 各カードの下部にある「Notionで開く」リンクをクリックすると、該当のNotionページを開けます

## 🔧 カスタマイズ

### データのフィルタリング

`api.php` でフィルタを追加できます。例えば、特定の条件でデータを絞り込むには:

```javascript
// index.htmlのloadData関数内で
const response = await fetch(API_URL + '?action=query&filter=' + 
    encodeURIComponent(JSON.stringify({
        property: "Status",
        select: {
            equals: "完了"
        }
    }))
);
```

### データのソート

ソートを追加する例:

```javascript
const response = await fetch(API_URL + '?action=query&sorts=' + 
    encodeURIComponent(JSON.stringify([{
        property: "作成日時",
        direction: "descending"
    }]))
);
```

## 🐛 トラブルシューティング

### エラー: "unauthorized"

**原因:** インテグレーショントークンが無効、またはデータベースへのアクセス権がない

**解決策:**
- `.env` ファイルのトークンが正しいか確認
- Notionデータベースにインテグレーションが接続されているか確認

### エラー: "object_not_found"

**原因:** データベースIDが間違っている、または削除されている

**解決策:**
- `.env` ファイルのデータベースIDが正しいか確認
- Notionでデータベースがまだ存在するか確認

### データが表示されない

**原因:** データベースが空、またはプロパティの形式が想定と異なる

**解決策:**
- Notionデータベースに実際にデータが入っているか確認
- ブラウザの開発者ツール（F12）でコンソールエラーを確認

### PHPエラー: "cURL extension not found"

**原因:** PHPのcURL拡張機能が有効になっていない

**解決策:**
```bash
# macOS (Homebrew)
brew install php

# Ubuntu/Debian
sudo apt-get install php-curl

# php.iniでcURLを有効化
extension=curl
```

## 📚 参考リンク

- [Notion API 公式ドキュメント](https://developers.notion.com/)
- [Notion API リファレンス](https://developers.notion.com/reference/intro)
- [データベースクエリAPI](https://developers.notion.com/reference/post-database-query)

## 🔒 セキュリティに関する注意

- `.env` ファイルは**絶対に**Gitにコミットしないでください
- APIトークンは第三者と共有しないでください
- 本番環境では適切なアクセス制御を実装してください

## 📝 ライセンス

このプロジェクトはMITライセンスの下で公開されています。

## 🤝 サポート

問題が発生した場合は、以下を確認してください:
1. `NOTION_SETUP.md` の設定手順を再確認
2. `.env` ファイルの設定を確認
3. ブラウザの開発者ツールでエラーメッセージを確認
4. PHPのエラーログを確認

---

**Enjoy coding! 🚀**

