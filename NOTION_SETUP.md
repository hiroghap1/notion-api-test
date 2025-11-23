# Notion API セットアップガイド

このガイドでは、Notion APIを使用するための設定手順を説明します。

## 1. Notion インテグレーションの作成

### ステップ 1: Notion Developers ページにアクセス
1. ブラウザで https://www.notion.so/my-integrations にアクセス
2. Notionアカウントでログイン

### ステップ 2: 新しいインテグレーションを作成
1. 「+ 新しいインテグレーション」または「New integration」ボタンをクリック
2. 以下の情報を入力:
   - **名前**: 任意の名前（例: "My API Integration"）
   - **ロゴ**: オプション（スキップ可能）
   - **関連するワークスペース**: 使用するワークスペースを選択
3. 「送信」または「Submit」をクリック

### ステップ 3: インテグレーショントークンを取得
1. インテグレーションが作成されると、「Internal Integration Token」が表示されます
2. 「Show」をクリックしてトークンを表示
3. 「Copy」をクリックしてトークンをコピー
4. **このトークンを安全な場所に保存してください**（後で使用します）

## 2. Notionデータベースの準備

### ステップ 1: データベースを作成または選択
1. Notionで新しいページを作成するか、既存のページを開く
2. データベースを作成（テーブル、ボード、リストなど）
3. データベースに任意のプロパティとデータを追加

### ステップ 2: データベースIDを取得
1. データベースページを開く
2. ブラウザのURLバーからURLをコピー
3. URLの形式: `https://www.notion.so/workspace-name/DATABASE_ID?v=VIEW_ID`
4. DATABASE_IDの部分をコピー（32文字の英数字）
   - 例: `1234567890abcdef1234567890abcdef`

### ステップ 3: インテグレーションにアクセス権を付与
1. データベースページの右上にある「...」（その他）メニューをクリック
2. 「接続」または「Connections」を選択
3. 作成したインテグレーション名を検索して選択
4. 「確認」または「Confirm」をクリック

## 3. 環境ファイルの設定

プロジェクトフォルダに `.env` ファイルを作成し、以下の内容を記入してください:

```
NOTION_API_TOKEN=your_integration_token_here
NOTION_DATABASE_ID=your_database_id_here
```

**重要**: 
- `your_integration_token_here` を実際のトークンに置き換えてください
- `your_database_id_here` を実際のデータベースIDに置き換えてください
- `.env` ファイルは `.gitignore` に追加して、Gitにコミットしないようにしてください

## 4. 動作確認

1. ローカルサーバーを起動（PHPの組み込みサーバーを使用）:
   ```bash
   php -S localhost:8000
   ```

2. ブラウザで `http://localhost:8000` にアクセス

3. Notionデータベースのデータが表示されることを確認

## トラブルシューティング

### エラー: "unauthorized"
- インテグレーショントークンが正しいか確認
- データベースにインテグレーションの接続が追加されているか確認

### エラー: "object_not_found"
- データベースIDが正しいか確認
- データベースが削除されていないか確認

### データが表示されない
- データベースに実際にデータが入っているか確認
- ブラウザのコンソールでエラーメッセージを確認

## 参考リンク

- [Notion API 公式ドキュメント](https://developers.notion.com/)
- [API リファレンス](https://developers.notion.com/reference/intro)

