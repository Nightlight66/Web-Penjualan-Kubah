# Web Penjualan Kubah

Aplikasi e-commerce untuk penjualan kubah masjid berbasis Laravel. Pengguna dapat melihat katalog produk, mencari dan melihat detail kubah, memesan produk, membuat pesanan kubah custom, serta melakukan pembayaran melalui Midtrans.

![Tampilan Kubah](public/masjid1.jpeg)

## Fitur

- Registrasi dan login pengguna
- Pencarian dan katalog produk kubah
- Halaman detail dan deskripsi produk
- Pemesanan produk beserta jumlah pesanan
- Pemesanan kubah custom berdasarkan nama, diameter, bahan, dan warna
- Integrasi pembayaran Midtrans Snap
- Riwayat transaksi dan struk pesanan
- Dashboard admin untuk mengelola produk
- Tambah, ubah, hapus, dan cari data produk

## Teknologi

- Laravel 10
- PHP 8.1
- MySQL
- Bootstrap 5
- Vite
- Midtrans PHP SDK
- PHPUnit

## Persyaratan

Pastikan perangkat Anda telah memiliki:

- PHP 8.1 atau lebih baru
- Composer
- Node.js dan npm
- MySQL
- Akun Midtrans untuk mendapatkan API key pada mode Sandbox

## Instalasi

1. Clone repository ini.

   ```bash
   git clone https://github.com/Nightlight66/Web-Penjualan-Kubah.git
   cd Web-Penjualan-Kubah
   ```

2. Instal dependency PHP dan JavaScript.

   ```bash
   composer install
   npm install
   ```

3. Buat file konfigurasi environment.

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Pada Windows Command Prompt, gunakan:

   ```cmd
   copy .env.example .env
   php artisan key:generate
   ```

4. Buat database MySQL, misalnya `web_penjualan_kubah`, lalu sesuaikan konfigurasi database pada file `.env`.

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=web_penjualan_kubah
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Jalankan migrasi dan data awal.

   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. Buat symbolic link penyimpanan untuk gambar yang diunggah.

   ```bash
   php artisan storage:link
   ```

7. Tambahkan konfigurasi Midtrans Sandbox ke file `.env`.

   ```dotenv
   MIDTRANS_MERCHANT_ID=your_merchant_id
   MIDTRANS_CLIENT_KEY=your_client_key
   MIDTRANS_SERVER_KEY=your_server_key
   ```

   Jangan gunakan server key produksi pada pengembangan lokal dan jangan memasukkan credential rahasia ke repository.

8. Jalankan server Laravel dan asset Vite.

   ```bash
   php artisan serve
   ```

   Pada terminal terpisah:

   ```bash
   npm run dev
   ```

9. Buka aplikasi melalui `http://127.0.0.1:8000`.

## Akun Demo

Akun berikut tersedia melalui `DatabaseSeeder`:

| Peran | Username | Password |
|---|---|---|
| Admin | `admin` | `adminkubah` |
| Pengguna | `user` | `userabc` |

Sebelum dipublikasikan atau digunakan di lingkungan produksi, akun demo tersebut sebaiknya diubah atau dihapus.

## Pengujian

Jalankan pengujian aplikasi dengan:

```bash
php artisan test
```

## Struktur Utama

```text
app/
  Http/Controllers/  # Controller login, katalog, CRUD, dan transaksi
  Models/            # Model kartu produk, transaksi, dan custom
database/
  migrations/        # Skema tabel produk, transaksi, dan pesanan custom
  seeders/           # Data awal aplikasi
resources/views/     # Tampilan pengguna dan admin
routes/web.php       # Rute aplikasi
public/uploads/      # Berkas produk dan aset publik
```

## Skrip Pengembangan

```bash
npm run dev    # Menjalankan Vite development server
npm run build  # Membuat asset produksi
php artisan serve
```

## Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
