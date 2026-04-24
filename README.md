# test_mangaapp

モノレポ構成です。

- `backend/` Laravel（漫画CMS + 公開閲覧 + JSON API）
- `ios/` SwiftUI（閲覧アプリ雛形）

## backend（Laravel）

```bash
cd backend
composer install
php artisan migrate
php artisan storage:link
php artisan db:seed
php artisan serve
```

フロントも動かすなら:

```bash
cd backend
npm install
npm run dev
```

### 管理者ログイン

- Email: `admin@example.com`
- Password: `password`

### 作品分析（デモ）

Seederで「デモ作者」の自分の作品と、閲覧/いいね/コメントのサンプルデータが入ります。

- **デモ作者ログイン**
  - Email: `demo_author@example.com`
  - Password: `password`
- **デモ作者ログイン（複数）**
  - Email: `demo_author_{account}@example.com`（例: `demo_author_suzuki_demo@example.com`）
  - Password: `password`
- **画面**: ログイン後に `mypage` → `作品分析`（`/mypage/analytics`）

データを入れ直したい場合は以下がおすすめです。

```bash
cd backend
php artisan migrate:fresh --seed
```

ログインだけ先に用意したい（作品データ投入を待ちたくない）場合は以下でデモ作者だけ作れます。

```bash
cd backend
php artisan db:seed --class=Database\\Seeders\\DemoAuthorSeeder
```

## ios（SwiftUI）

手順は `ios/README.md` を見てください。

