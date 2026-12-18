# Konfigurasi database Supabase

Setelah setup, buka `.env` di folder `JelajahAcehApp` dan sesuaikan bagian berikut dengan **Session pooler** dari Supabase (jangan menebak host/username/password):

```env
DB_CONNECTION=pgsql
DB_HOST=HOST_SESSION_POOLER_DARI_SUPABASE
DB_PORT=6543
DB_DATABASE=postgres
DB_USERNAME=USERNAME_POOLER_DARI_SUPABASE
DB_PASSWORD=PASSWORD_DATABASE_SUPABASE
DB_SSLMODE=require
SESSION_DRIVER=cookie
```

Pastikan ekstensi PHP `pdo_pgsql` aktif. Periksa dengan `php -m`. Setelah `.env` disimpan:

```powershell
php artisan config:clear
php artisan migrate --seed
php artisan serve
```

Akun contoh: `demo@jelajahaceh.test` / `password123`.
