# Sistem Booking Tiket Wisata

Sistem Booking Tiket Wisata adalah platform berbasis web untuk melayani pemesanan tiket masuk destinasi wisata secara cepat, praktis, dan aman. Pengguna dapat memesan tiket tanpa harus melakukan registrasi/login terlebih dahulu, serta mendapatkan bukti booking berformat PDF yang dilengkapi dengan QR Code untuk ditunjukkan di gerbang masuk. Administrator tempat wisata dapat memproses transaksi, memvalidasi tiket masuk menggunakan fitur pemindai (scanner) kamera QR Code bawaan, dan memperbarui informasi profil tempat wisata secara dinamis.

![Tampilan Sistem](public/assets/img/sc1.webp)

---

## Fitur Utama

### Sisi Pengunjung (Landing Page)
- Desain Minimalis Premium: Tampilan yang bersih, modern, dan sangat responsif, didominasi warna biru-putih dengan tipografi Baloo 2.
- List Tiket Wisata: Menampilkan daftar jenis tiket aktif lengkap dengan rincian harga, deskripsi fasilitas, dan tombol pemesanan.
- Booking Tanpa Login: Memesan tiket dengan mudah hanya dengan memasukkan informasi data diri (Nama, Email, WhatsApp) dan memilih tanggal kunjungan serta jumlah tiket.
- Bukti Booking dan Unduh PDF: Bukti pemesanan instan setelah transaksi berhasil, dilengkapi kode booking unik dan QR Code dinamis berbasis SVG yang dienkapsulasi ke dalam file PDF unduhan (menggunakan DomPDF).
- Pencarian Tiket: Pengunjung dapat melacak dan melihat kembali bukti booking mereka sewaktu-waktu dengan mencari menggunakan Kode Booking, Email, atau Nomor WhatsApp.

### S Sisi Admin (Dashboard dan Control Panel)
- Dashboard Statistik Keuangan: Ringkasan total pemesanan tiket, jumlah tiket pending, lunas, serta kalkulasi pendapatan lunas dan estimasi pendapatan pending secara realtime.
- Pemindai Kamera QR Code: Integrasi scanner kamera langsung di browser untuk memindai QR Code tiket pengunjung, mencocokkan data secara otomatis, serta melakukan pembaruan status pembayaran (Lunas/Pending) dengan satu klik.
- Kelola Tiket (CRUD): Membuat, melihat, memperbarui, atau menghapus jenis tiket masuk beserta harganya.
- Pengaturan Informasi Wisata (Dinamis): Mengubah profil publik tempat wisata (Nama Wisata, Alamat, Nomor Telepon, WhatsApp Hubungi Kami, Email, Jam Operasional, dan Deskripsi Wisata).

---

## Stack Teknologi

- Backend: Laravel 13
- Database: MySQL (Eloquent ORM)
- PHP Version: PHP 8.3
- Frontend: Blade Templating, Tailwind CSS v4, Vite, Google Fonts (Baloo 2)
- PDF Engine: DomPDF (Barryvdh laravel-dompdf)
- QR Engine: Bacon QrCode (SimpleSoftwareIO laravel-qrcode)
- Scan Engine: HTML5-QRCode Scanner Library

---

## Panduan Instalasi dan Penggunaan

### 1. Klon dan Setup Environment
Pastikan Anda memiliki PHP (>= 8.3) dan Composer terpasang di sistem.

```bash
# Klon repositori
git clone https://github.com/danendra-nr/sistem-booking-tiket-wisata
cd sistem-booking-tiket-wisata

# Pasang dependensi
composer install

# Salin konfigurasi env
cp .env.example .env
```

Buka berkas `.env` yang baru disalin, cari bagian koneksi database dan sesuaikan nilainya (buat database baru di MySQL bernama `db_sistem_booking_tiket_wisata` lalu ubah nilainya):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_sistem_booking_tiket_wisata
DB_USERNAME=root
DB_PASSWORD=root
```

Setelah itu, buat application key:

```bash
# Generate Key aplikasi
php artisan key:generate
```

### 2. Migrasi dan Seeder Database
Menjalankan migrasi tabel settings, tickets, dan bookings sekaligus mengisi data pengujian awal.

```bash
# Jalankan migrasi dan seeder
php artisan migrate --seed
# Atau jika ingin membersihkan database
php artisan migrate:fresh --seed
```

### 3. Menjalankan Server Lokal & Build Assets
```bash
# Menjalankan Laravel Development Server
php artisan serve

# Menjalankan compiler frontend assets (Vite)
npm install
npm run build
```
Aplikasi dapat diakses di http://127.0.0.1:8000/.

---

## Kredensial Akses Admin

Gunakan informasi berikut untuk masuk ke portal administrator (http://127.0.0.1:8000/admin/login):
- Email: admin@gmail.com
- Password: admin123
