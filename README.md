# Instalasi
* Silahkan cloning repository ini
```bash
git clone https://github.com/tedyheriyanto/newsatumipa.git
```
* Install paket composer
```
composer install
```
* Buat file konfigurasi dari contoh file konfigurasi yang sudah tersedia, kemudian buat key
```
cp .env.example .env
php artisan key:generate
```
* Ganti permission dari /storage dan /bootstrap/cache agar bisa ditulis. Untuk hal ini anda dapat menggunakan chmod atau chown

* Lalu konfigurasikan database yang ada di <pre>.env</pre> sesuai dengan konfigurasi database anda. Jangan lupa juga untuk mengganti nama aplikasi yang ada

* Install node module yang dibutuhkan
```bash
npm install && npm run dev
```
* Autoload composernya
```
composer dump-autoload
```
* Lakukan migrasi database
```bash
php artisan migrate
```
menjalankan seeder
```bash
php artisan db:seed
```
- Buat folder `uploads` di `public/`
```
mkdir public/uploads
```

## Menjalankan Server
```
npm run build
php artisan serve
```
