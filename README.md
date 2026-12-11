<p align="center">
  <h1 align="center">💰 CATATUANG</h1>
  <p align="center">
    <strong>Kelola Uang Makin Gampang</strong><br>
    Aplikasi web modern untuk mencatat keuangan pribadi, mengelola arus kas, dan memantau pengeluaran harian.
  </p>
</p>
<p align="center">
  <img src="https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/Supabase-3ECF8E?style=for-the-badge&logo=supabase&logoColor=white" alt="Supabase">
</p>


## About CATATUANG

**CATATUANG** adalah aplikasi pencatatan keuangan pribadi (*personal finance tracker*) berbasis web. Dirancang dengan antarmuka yang bersih, intuitif, dan responsif untuk membantu pengguna mengontrol arus kas masuk dan keluar secara rapi dan disiplin demi mencapai tujuan finansial yang sehat.

## Main Feature

- 💸 **Pencatatan Pemasukan & Pengeluaran:** Catat setiap transaksi harian dengan cepat dan kategorisasi yang jelas.
- 📊 **Laporan & Ringkasan Keuangan:** Pantau saldo bersih, total pengeluaran, dan pemasukan dalam periode tertentu.
- 🧮 **Simulasi & Kalkulator Keuangan:** Fitur kalkulator praktis untuk estimasi tabungan dan perencanaan anggaran.
- 🌓 **Dark & Light Mode:** Tampilan nyaman di mata dengan dukungan tema gelap dan terang yang tersinkronisasi.
- 🔐 **Autentikasi Aman:** Sistem akun untuk memastikan privasi data keuangan masing-masing pengguna.
- 🛡️ **Login & Panel Admin:** Autentikasi berbasis peran (*role-based*) khusus admin untuk memantau dashboard & status layanan AI, mengelola pengguna (ubah status aktif, ubah role, hapus akun), serta mengatur master kategori default.
- 📱 **Desain Responsif:** Tampilan optimal baik diakses melalui smartphone, tablet, maupun komputer.

## Technology used CATATUANG

- **Backend:** [Laravel](https://laravel.com/) (PHP Framework)
- **Frontend:** Blade Templating, [Tailwind CSS](https://tailwindcss.com/), JavaScript
- **Database:** [Supabase](https://supabase.com/) (PostgreSQL) / SQLite
- **Icons & Font:** Heroicons, Google Fonts (*Kantumruy Pro* & *Manrope*)

## How To Work

### 1. Prasyarat Sistem
Pastikan komputer Anda sudah terinstal:
- PHP >= 8.2
- [Composer](https://getcomposer.org/)
- [Node.js & NPM](https://nodejs.org/)
- Akun & database [Supabase](https://supabase.com/) (PostgreSQL)

### 2. Langkah Instalasi
1. **Clone repository ini:**
   ```bash
   git clone https://github.com/BrightAlvinn/Projek_aplikasi_web
   cd Projek_aplikasi_web
   ```
2. **Instalasi dependensi & konfigurasi environment:**
   ```bash
   composer install
   npm install
   cp .env.example .env
   php artisan key:generate
   ```
3. **Konfigurasi database Supabase di `.env`**, lalu jalankan migrasi dan seeder:
   ```bash
   php artisan migrate --seed
   ```
4. **Jalankan aplikasi:**
   ```bash
   composer run dev
   ```

### 3. Akun Login Admin Default
Setelah menjalankan `php artisan migrate --seed`, Anda dapat masuk ke Panel Admin (`/admin/dashboard`) melalui halaman login menggunakan kredensial default berikut:
- **Email:** `admin@catatuang.com`
- **Password:** `password123`

## 👤 Team Developer

-  Muhammad Rifqi Destama (UI/UX Designer & Prototype Specialist) Prototype, layout, pengalaman pengguna, Database configuration, dan rancangan antarmuka.

-  Raushanfikri Abdillah	(Product Concept & User Flow Designer) Ide produk, kebutuhan fitur, struktur navigasi, dan alur pengguna.

-  Dhiyan Sigit Dzaqita (Visual Design & Design System Specialist) Palet warna, identitas visual, design token, dan konsistensi tampilan.

-  Bright Alvindra Pradipta (Lead Developer & Repository Administrator) Inisialisasi Laravel, integrasi teknis, GitHub, dan workflow development.

-  Arifan Ismail ( 0 ).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
