# StokKu

StokKu adalah aplikasi manajemen inventori dan kasir berbasis **PHP Native** dan **MySQL**. Aplikasi ini dibuat untuk membantu pengelolaan produk, supplier, stok masuk, stok keluar, serta pengguna.

## 🛠️ Tech Stack

* PHP 8+
* MySQL / MariaDB
* HTML5
* CSS3
* JavaScript
* Composer
* npm
* phpdotenv

## 📋 Requirements

Pastikan sudah terinstall:

* PHP 8+
* Composer
* Node.js & npm
* MySQL / MariaDB
* Apache (XAMPP/Laragon)

Cek versi:

```bash
php -v
composer -V
node -v
npm -v
```

## 🚀 Installation

### 1. Clone Repository

```bash
git clone <repository-url>
cd stokkuv2
```

### 2. Install PHP Dependencies

Install dependency Composer:

```bash
composer install
```

Jika `phpdotenv` belum tersedia:

```bash
composer require vlucas/phpdotenv
```

Dependency akan disimpan di folder:

```text
vendor/
```

### 3. Install Node Dependencies

Install dependency JavaScript:

```bash
npm install
```

Dependency Node.js akan disimpan di:

```text
node_modules/
```

### 4. Setup Environment

Buat file `.env` berdasarkan konfigurasi database:

```env
DB_HOST=127.0.0.1
DB_USER=root
DB_PASSWORD=
DB_NAME=yourdatabase
```



### 5. Setup Database

Buat database:

```sql
CREATE DATABASE stokku;
```

Kemudian jalankan migration SQL yang tersedia di folder:

```text
database/
```

Contoh:

```text
database/migration.sql
```

Pastikan konfigurasi database pada `.env` sesuai dengan database lokal.
Untuk database yang sudah dibuat sebelumnya, jalankan satu kali `database/employee_delete_migration.sql` agar akun karyawan yang sudah tercatat di transaksi bisa dihapus tanpa menghapus riwayat stoknya.

### 6. Jalankan Aplikasi

Jika menggunakan PHP built-in server:

```bash
php -S localhost:8000 -t public
```

Kemudian buka:

```text
http://localhost:8000
```

## 📁 Project Structure

```text
stokkuv2/
├── app/
│   ├── Controllers/
│   ├── Models/
│   └── ...
├── config/
│   └── database.php
├── database/
│   ├── migration.sql
│   └── employee_delete_migration.sql
├── public/
│   └── index.php
├── views/
│   ├── auth/
│   └── dashboard/
├── vendor/
├── node_modules/
├── .env
├── .gitignore
├── composer.json
├── package.json
└── README.md
```

## 🔐 Authentication

StokKu menggunakan session-based authentication untuk proses login.

Password pengguna disimpan dalam bentuk hash menggunakan:

```php
password_hash()
```

Password diverifikasi menggunakan:

```php
password_verify()
```

Role pengguna yang tersedia:

* `owner`
* `employee`

## 🧪 Testing Backend

Backend dapat diuji menggunakan **Postman**.

Contoh endpoint login:

```text
POST /login
```

Request menggunakan:

```text
Content-Type: application/x-www-form-urlencoded
```

Parameter:

```text
email
password
csrf_token
```

Karena login menggunakan session dan CSRF protection, request Postman harus mempertahankan cookie `PHPSESSID`.

## 📦 Git Ignore

File dan folder berikut tidak perlu di-commit:

```gitignore
.env
/node_modules/
/vendor/
```

## 👨‍💻 Development

Untuk menjalankan project selama development:

```bash
php -S localhost:8000 -t public
```

Untuk dependency PHP:

```bash
composer install
```

Untuk dependency JavaScript:

```bash
npm install
```

## 📌 Status

Project masih dalam tahap pengembangan.
