POS Backend (Laravel API)

Backend API untuk aplikasi Point of Sale (POS) Minimarket menggunakan Laravel.
Menyediakan fitur autentikasi OTP via email, manajemen produk, supplier, pembelian, penjualan, dan inventory.

Fitur Utama

Login dengan Email + OTP

Token autentikasi menggunakan Laravel Sanctum

Manajemen produk

Manajemen supplier

Transaksi pembelian (purchase)

Transaksi penjualan (sale)

Stok otomatis bertambah/berkurang

History transaksi

Detail transaksi

Delete transaksi dengan rollback stok

Upload gambar produk ke MinIO

Teknologi

Laravel

MySQL

Laravel Sanctum (API Token)

Gmail SMTP (OTP Email)

MinIO (Object Storage)

Persyaratan Sistem

PHP ≥ 8.1

Composer

MySQL

XAMPP/Laragon/Valet (opsional)

MinIO (opsional untuk upload gambar)

Instalasi
1. Clone repository
git clone https://github.com/username/pos-backend.git
cd pos-backend

2. Install dependency
composer install

3. Copy file environment
cp .env.example .env

4. Generate app key
php artisan key:generate

Konfigurasi Database

Edit file .env:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bukuku
DB_USERNAME=root
DB_PASSWORD=


Jalankan migrasi:

php artisan migrate

Konfigurasi Email OTP (Gmail)

Edit file .env:

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=youremail@gmail.com
MAIL_PASSWORD=yourapppassword
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=youremail@gmail.com
MAIL_FROM_NAME="POS App"


Gunakan App Password Gmail, bukan password biasa.

Konfigurasi Timezone

Tambahkan di .env:

APP_TIMEZONE=Asia/Jakarta


Di config/app.php:

'timezone' => env('APP_TIMEZONE', 'UTC'),

Konfigurasi MinIO (Opsional)

Jika menggunakan upload gambar produk:

FILESYSTEM_DISK=minio

AWS_ACCESS_KEY_ID=minioadmin
AWS_SECRET_ACCESS_KEY=minioadmin
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=products
AWS_ENDPOINT=http://127.0.0.1:9000
AWS_USE_PATH_STYLE_ENDPOINT=true


Pastikan disk minio ada di:

config/filesystems.php

Konfigurasi Sanctum

Install Sanctum:

composer require laravel/sanctum


Publish config:

php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"


Jalankan migrasi:

php artisan migrate

Bersihkan Cache Konfigurasi

Setelah mengubah .env:

php artisan config:clear
php artisan cache:clear
php artisan config:cache

Menjalankan Server
php artisan serve


Akses API:

http://127.0.0.1:8000

Autentikasi
Register
POST /api/register


Body:

{
  "name": "User",
  "email": "user@email.com",
  "password": "123456"
}

Login (Kirim OTP)
POST /api/login


Body:

{
  "email": "user@email.com",
  "password": "123456"
}


OTP akan dikirim ke email.

Verifikasi OTP
POST /api/verify-otp


Body:

{
  "email": "user@email.com",
  "otp": "123456"
}


Response:

{
  "message": "Login success",
  "token": "your_api_token"
}


Gunakan token di header:

Authorization: Bearer TOKEN

Endpoint API
Produk
Method	Endpoint	Deskripsi
GET	/api/products	Ambil semua produk
POST	/api/products	Tambah produk
GET	/api/products/{id}	Detail produk
PATCH	/api/products/{id}/stock	Update stok
DELETE	/api/products/{id}	Hapus produk
Supplier
Method	Endpoint	Deskripsi
GET	/api/suppliers	List supplier
POST	/api/suppliers	Tambah supplier
Purchase
Method	Endpoint	Deskripsi
GET	/api/purchases	List purchase
GET	/api/purchases/{id}	Detail purchase
POST	/api/purchases	Buat purchase
DELETE	/api/purchases/{id}	Hapus purchase
Sale
Method	Endpoint	Deskripsi
GET	/api/sales	List sale
GET	/api/sales/{id}	Detail sale
POST	/api/sales	Buat sale
DELETE	/api/sales/{id}	Hapus sale
Struktur Database (Ringkas)
-----
users

id
name
email
password
otp
otp_expires_at
-----
products

id
name
price
stock
image
-----
suppliers

id
name
phone
address
purchases
id
supplier_id
date
-----
purchase_items

id
purchase_id
product_id
qty
price
sales
id
total
-----
sale_items

id
sale_id
product_id
qty
price
subtotal
Catatan Sistem

#OTP berlaku 30 detik
#Delete sale akan mengembalikan stok
#Delete purchase akan mengurangi stok kembali
#Semua transaksi menggunakan database transaction

Author

Developed by:
Your Name