# iOS（SwiftUI）クライアント

このフォルダには、Laravel漫画API（`/api/...`）を読む **SwiftUI閲覧アプリの雛形**を置いています。

## 1) Laravel側（このリポジトリ）

以下のAPIが追加されています。

- `GET /api/mangas`
- `GET /api/mangas/{slug}`
- `GET /api/mangas/{slug}/chapters`
- `GET /api/mangas/{slug}/chapters/{chapterId}`

画像URLは `storage:link` 済み（`public/storage`）前提で、`image_url` に **絶対URL** を返します。

起動例:

```bash
cd backend
php artisan serve
```

## 2) Xcode（iOSアプリ）

Xcodeで新規に `App`（SwiftUI）プロジェクトを作成し、以下のファイルをプロジェクトに追加してください。

- `MangaReaderSwiftUI/App/` 配下の `.swift` 一式

## 3) APIの接続先（重要）

`ios/MangaReaderSwiftUI/App/APIClient.swift` の `baseURL` を環境に合わせて変更します。

- **iOSシミュレータ**: `http://127.0.0.1:8000`
- **実機**: MacのLAN IP（例 `http://192.168.0.10:8000`）にする必要があります

