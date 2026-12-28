# 🚀 NEXORA POS

<div align="center">

  <img src="frontend/public/logo.png" width="420" alt="Logo NEXORA POS">

  # NEXORA POS

  ### Manage Smarter. Sell Better.

  **Aplikasi Desktop untuk Pengelolaan Penjualan dan Operasional Bisnis**

  NEXORA POS merupakan aplikasi Point of Sale (POS) yang dirancang untuk mempermudah pengelolaan transaksi penjualan, data produk, pelanggan, pengiriman, serta administrasi bisnis melalui satu sistem terintegrasi.

  <br>

  ![Status](https://img.shields.io/badge/STATUS-BETA-orange?style=for-the-badge)
  ![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
  ![Vue.js](https://img.shields.io/badge/Vue.js-3-42B883?style=for-the-badge&logo=vuedotjs&logoColor=white)
  ![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
  ![Electron](https://img.shields.io/badge/Electron-Desktop-47848F?style=for-the-badge&logo=electron&logoColor=white)

  <br>

  **[📥 Unduh Aplikasi](https://github.com/nurusfalahdev/NEXORA-POS/releases)**

  **[📂 Lihat Repository](https://github.com/nurusfalahdev/NEXORA-POS)**

</div>

---

## 📖 Tentang NEXORA POS

**NEXORA POS** adalah aplikasi Point of Sale (POS) berbasis desktop yang dikembangkan untuk membantu bisnis dalam mengelola transaksi penjualan, inventaris produk, data pelanggan, pengiriman barang, dan informasi operasional secara terintegrasi.

Dibangun menggunakan teknologi modern dengan arsitektur REST API, NEXORA POS menggabungkan antarmuka aplikasi desktop yang responsif dengan backend Laravel dan database MySQL terpusat.

Aplikasi ini dirancang untuk memberikan pengalaman pengelolaan bisnis yang lebih praktis, efisien, terstruktur, dan mudah digunakan.

### ⚠️ Status Pengembangan

NEXORA POS saat ini masih berada dalam tahap **BETA**.

Beberapa fitur utama sudah dapat digunakan, sedangkan sejumlah modul lainnya masih dalam proses pengembangan, pengujian, dan penyempurnaan.

Oleh karena itu, masih terdapat kemungkinan perubahan tampilan, penambahan fitur, maupun perbaikan fungsi pada versi berikutnya.

## 🖥️ Pratinjau Aplikasi

### Halaman Penjualan

Berikut merupakan contoh tampilan halaman Penjualan pada aplikasi NEXORA POS.

<div align="center">

  <img src="frontend/public/contoh.png" width="100%" alt="Tampilan Halaman Penjualan NEXORA POS">

  **Gambar 1. Halaman Penjualan NEXORA POS**

  <sub>Antarmuka pengelolaan transaksi penjualan dengan fitur pencarian, filter, ringkasan transaksi, ekspor Excel, dan pencetakan.</sub>

</div>

### Fitur Halaman Penjualan

| Fitur               | Keterangan                                                                          |
| ------------------- | ----------------------------------------------------------------------------------- |
| Ringkasan Transaksi | Menampilkan jumlah seluruh transaksi.                                               |
| Status Terbayar     | Menampilkan jumlah transaksi yang telah dibayar.                                    |
| Status Pending      | Menampilkan jumlah transaksi yang masih menunggu pembayaran.                        |
| Total Customer      | Menampilkan jumlah pelanggan dalam data penjualan.                                  |
| Pencarian           | Memudahkan pencarian transaksi berdasarkan kata kunci.                              |
| Filter Tanggal      | Menampilkan transaksi berdasarkan rentang tanggal tertentu.                         |
| Filter Keterangan   | Menyaring transaksi berdasarkan status atau keterangan.                             |
| Daftar Penjualan    | Menampilkan nomor nota, tanggal, pelanggan, jenis, keterangan, dan total transaksi. |
| Detail Transaksi    | Melihat informasi lengkap transaksi penjualan.                                      |
| Hapus Transaksi     | Menghapus data transaksi yang dipilih.                                              |
| Ekspor Excel        | Mengunduh data penjualan dalam format Excel.                                        |
| Cetak               | Mencetak informasi data penjualan.                                                  |

## ✨ Fitur Utama

NEXORA POS memiliki beberapa modul utama untuk mendukung pengelolaan operasional bisnis.

### 1. Dashboard

Menyediakan halaman ringkasan informasi bisnis yang dirancang untuk membantu pengguna memantau aktivitas operasional.

Rencana pengembangan meliputi:

- Ringkasan transaksi.
- Statistik penjualan.
- Informasi aktivitas bisnis.
- Visualisasi data operasional.

<sub>Status: Dalam Pengembangan.</sub>

### 2. Master Data

Modul untuk mengelola informasi dasar yang digunakan dalam kegiatan operasional bisnis.

**A. Pengelolaan Produk**

- Menambahkan data produk.
- Mengubah informasi produk.
- Melihat daftar produk.
- Menghapus data produk.
- Mengelola kode dan nama produk.
- Mengelola ukuran produk.
- Mengelola harga dan satuan produk.
- Impor data produk.
- Ekspor data produk.

**B. Pengelolaan Customer**

- Menambahkan data pelanggan.
- Mengubah informasi pelanggan.
- Melihat daftar pelanggan.
- Menghapus data pelanggan.
- Mengelola kode pelanggan.
- Mengelola nama pelanggan.
- Mengelola alamat pelanggan.
- Mengelola nomor telepon pelanggan.

**C. Pengelolaan Toko**

- Mengelola informasi toko.
- Mengelola data toko atau tujuan pengiriman.
- Memelihara informasi operasional toko.

### 3. Pengiriman

Modul untuk mengelola transaksi pengiriman barang beserta informasi terkait.

Fitur yang tersedia:

- Melihat daftar data pengiriman.
- Menambahkan data pengiriman.
- Mengelola informasi pelanggan.
- Menambahkan produk ke dalam transaksi.
- Mengatur jumlah barang.
- Menghitung subtotal dan total transaksi.
- Mengubah data pengiriman.
- Melihat detail transaksi pengiriman.
- Mencetak nota pengiriman.

### 4. Penjualan

Modul untuk mengelola dan memantau data transaksi penjualan.

Fitur yang tersedia:

- Melihat daftar transaksi penjualan.
- Mencari data transaksi.
- Memfilter transaksi berdasarkan rentang tanggal.
- Memfilter transaksi berdasarkan keterangan.
- Melihat ringkasan jumlah transaksi.
- Melihat status pembayaran.
- Melihat informasi pelanggan.
- Melihat detail transaksi.
- Menghapus transaksi.
- Mengekspor data penjualan ke Excel.
- Mencetak data penjualan.

### 5. Laporan

Modul yang dirancang untuk membantu pengguna memperoleh informasi dan evaluasi kegiatan bisnis.

Pengembangan modul ini mencakup:

- Penyajian informasi transaksi.
- Ringkasan aktivitas penjualan.
- Pengolahan data laporan.
- Analisis informasi bisnis.

<sub>Status: Dalam Pengembangan.</sub>

### 6. Invoice

Modul untuk mengelola dan menampilkan informasi invoice atau nota transaksi.

Fitur yang direncanakan dan dikembangkan meliputi:

- Menampilkan data invoice.
- Mengakses informasi transaksi.
- Menampilkan detail barang.
- Menyediakan dokumentasi transaksi.

## 📊 Status Pengembangan Fitur

Berikut merupakan status pengembangan modul NEXORA POS.

| No. | Modul                | Status             |
| --- | -------------------- | ------------------ |
| 1   | Master Data          | Tersedia           |
| 2   | Pengelolaan Produk   | Tersedia           |
| 3   | Pengelolaan Customer | Tersedia           |
| 4   | Pengelolaan Toko     | Tersedia           |
| 5   | Pengiriman           | Tersedia           |
| 6   | Penjualan            | Tersedia           |
| 7   | Invoice              | Tersedia           |
| 8   | Dashboard            | Dalam Pengembangan |
| 9   | Laporan              | Dalam Pengembangan |
| 10  | Login                | Dalam Pengembangan |

**Keterangan:**

- **Tersedia:** Modul telah memiliki fungsi utama yang dapat digunakan.
- **Dalam Pengembangan:** Modul masih dalam proses pengerjaan, pengujian, atau penyempurnaan.

Status tersebut menunjukkan kondisi pengembangan saat ini dan dapat berubah pada rilis berikutnya.

## 🛠️ Teknologi yang Digunakan

NEXORA POS dikembangkan menggunakan beberapa teknologi berikut.

### Backend

| Teknologi       | Kegunaan                                |
| --------------- | --------------------------------------- |
| Laravel 13      | Kerangka kerja backend aplikasi.        |
| PHP             | Bahasa pemrograman backend.             |
| MySQL           | Sistem manajemen basis data.            |
| Laravel Sanctum | Infrastruktur autentikasi API.          |
| REST API        | Komunikasi antara frontend dan backend. |

### Frontend

| Teknologi       | Kegunaan                                   |
| --------------- | ------------------------------------------ |
| Vue.js 3        | Kerangka kerja antarmuka aplikasi.         |
| JavaScript      | Bahasa pemrograman frontend.               |
| Bootstrap 6     | Kerangka kerja desain antarmuka.           |
| Bootstrap Icons | Ikon antarmuka aplikasi.                   |
| Vite            | Perangkat pengembangan dan build frontend. |
| SweetAlert2     | Notifikasi dan dialog interaktif.          |

### Aplikasi Desktop

| Teknologi | Kegunaan                                        |
| --------- | ----------------------------------------------- |
| Electron  | Mengemas aplikasi web menjadi aplikasi desktop. |
| Windows   | Sistem operasi target aplikasi desktop.         |

## 🏗️ Arsitektur Sistem

NEXORA POS menggunakan arsitektur **Client-Server** dengan sistem pengelolaan data terpusat.

```text
       KOMPUTER PENGGUNA 1
          NEXORA POS
               |
               |
       KOMPUTER PENGGUNA 2
          NEXORA POS
               |
               |
       KOMPUTER PENGGUNA 3
          NEXORA POS
               |
               |
          REST API
               |
               |
       SERVER NEXORA POS
               |
        Laravel Backend
               |
               |
         MySQL Database
```

### Penjelasan Arsitektur

- **Client:** Aplikasi NEXORA POS yang dipasang pada komputer pengguna.
- **REST API:** Penghubung komunikasi antara aplikasi desktop dan server.
- **Backend:** Laravel bertugas memproses permintaan dan mengelola logika aplikasi.
- **Database:** MySQL menyimpan data transaksi, produk, pelanggan, dan informasi lainnya.
- **Server:** Menyediakan layanan backend dan database yang digunakan secara terpusat.

### Sistem Penggunaan Multi-Client

NEXORA POS dirancang agar beberapa komputer dapat menggunakan aplikasi yang sama dengan terhubung ke satu server pusat.

Dengan sistem ini:

- Aplikasi dapat dipasang pada beberapa komputer.
- Setiap komputer dapat mengakses server yang sama.
- Data dikelola melalui database terpusat.
- Pengguna tidak perlu membuat database terpisah pada setiap komputer.

**Catatan:** Komputer pengguna harus memiliki koneksi jaringan ke server NEXORA POS. Server harus tetap aktif agar aplikasi dapat mengakses data dan menjalankan fungsi yang membutuhkan backend.

## 📦 Unduh dan Instalasi

### Untuk Pengguna

Aplikasi NEXORA POS dapat diperoleh melalui halaman GitHub Releases.

**Langkah instalasi:**

1. Buka halaman [NEXORA POS Releases](https://github.com/nurusfalahdev/NEXORA-POS/releases).
2. Pilih versi aplikasi terbaru.
3. Unduh file instalasi pada bagian Assets.
4. Jalankan file instalasi yang telah diunduh.
5. Ikuti petunjuk instalasi hingga selesai.
6. Buka aplikasi NEXORA POS melalui Desktop atau Start Menu.

**Catatan penting:**

- Pastikan komputer memiliki koneksi ke server NEXORA POS.
- Pastikan server backend sedang berjalan.
- Pastikan konfigurasi alamat server sudah sesuai.
- Ketersediaan layanan bergantung pada koneksi ke server pusat.

### Pembaruan Aplikasi

Untuk mendapatkan versi terbaru NEXORA POS:

1. Buka halaman GitHub Releases.
2. Periksa versi terbaru yang tersedia.
3. Unduh paket instalasi terbaru.
4. Jalankan installer versi terbaru.
5. Buka kembali aplikasi setelah proses instalasi selesai.

Pastikan versi aplikasi desktop kompatibel dengan versi backend yang digunakan.

## 👨‍💻 Panduan Pengembangan

Bagian ini ditujukan bagi pengembang yang ingin menjalankan atau memodifikasi source code NEXORA POS.

### Persyaratan

Pastikan perangkat telah memiliki:

- PHP.
- Composer.
- Node.js dan npm.
- MySQL.
- Git.

### 1. Clone Repository

```bash
git clone https://github.com/nurusfalahdev/NEXORA-POS.git

cd NEXORA-POS
```

### 2. Konfigurasi Backend

Masuk ke direktori Laravel:

```bash
cd backend/posNew
```

Instal dependensi:

```bash
composer install
```

Buat file environment:

```bash
cp .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

Atur konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nexora_pos
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi database:

```bash
php artisan migrate
```

Jalankan backend:

```bash
php artisan serve
```

### 3. Konfigurasi Frontend

Buka terminal baru dan masuk ke direktori frontend:

```bash
cd frontend
```

Instal dependensi:

```bash
npm install
```

Jalankan development server:

```bash
npm run dev
```

### 4. Pengembangan Aplikasi Desktop

NEXORA POS menggunakan Electron untuk menjalankan aplikasi dalam lingkungan desktop.

Konfigurasi dan perintah untuk menjalankan maupun membangun aplikasi desktop dapat dilihat pada konfigurasi Electron dan `package.json` di direktori frontend.

## 📁 Struktur Direktori Proyek

```text
NEXORA-POS/
│
├── backend/
│   └── posNew/
│       ├── app/
│       ├── database/
│       ├── routes/
│       └── ...
│
├── frontend/
│   ├── public/
│   │   └── logo.png
│   │
│   ├── src/
│   ├── electron/
│   ├── package.json
│   └── ...
│
├── docs/
│   └── images/
│       └── penjualan.png
│
├── .gitignore
└── README.md
```

## 🔄 Rilis dan Versi

Distribusi aplikasi NEXORA POS dilakukan melalui GitHub Releases.

Setiap rilis dapat mencakup:

- Informasi versi aplikasi.
- Catatan perubahan.
- Penambahan fitur.
- Peningkatan tampilan dan pengalaman pengguna.
- Perbaikan kesalahan sistem.
- Paket instalasi aplikasi desktop.

Untuk melihat versi terbaru, kunjungi:

**[Halaman GitHub Releases NEXORA POS](https://github.com/nurusfalahdev/NEXORA-POS/releases)**

## ⚠️ Informasi Versi BETA

NEXORA POS saat ini masih berada dalam tahap pengembangan BETA.

Walaupun beberapa modul utama telah tersedia, aplikasi masih membutuhkan pengujian dan penyempurnaan sebelum mencapai versi stabil.

Pengguna perlu memperhatikan beberapa hal berikut:

1. Beberapa fitur masih dalam proses pengembangan.
2. Tampilan dan fungsi aplikasi dapat mengalami perubahan.
3. Kesalahan sistem atau perilaku yang tidak terduga masih mungkin terjadi.
4. Disarankan untuk melakukan pencadangan database secara berkala.
5. Pastikan server dan database berjalan dengan baik sebelum menggunakan aplikasi.
6. Gunakan versi terbaru untuk memperoleh perbaikan dan peningkatan yang tersedia.

Pengembangan akan terus dilakukan untuk meningkatkan stabilitas, keamanan, fungsionalitas, dan pengalaman pengguna.

## 👨‍💻 Pengembang

<div align="center">

  ### Nurus Falah Aditya Hidayat

  **Mahasiswa Sistem Informasi**

  Universitas Terbuka

  <br>

  [![GitHub](https://img.shields.io/badge/GitHub-nurusfalahdev-181717?style=for-the-badge&logo=github)](https://github.com/nurusfalahdev)

</div>

---

<div align="center">

  **NEXORA POS**

  *Manage Smarter. Sell Better.*

  Dikembangkan dengan ❤️ menggunakan Laravel, Vue.js, dan Electron.

  **© 2026 NEXORA POS. Hak Cipta Dilindungi.**

</div>