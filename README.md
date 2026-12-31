# ✨ NEXORA POS

### Sistem Kasir Digital Modern

**Manage Smarter. Sell Better.**

NEXORA POS merupakan aplikasi Point of Sale (POS) yang dirancang untuk membantu pengelolaan bisnis, transaksi penjualan, data produk, pelanggan, pengiriman, dan laporan secara lebih praktis dan terorganisir.

Dibangun dengan antarmuka modern, responsif, serta mengutamakan kemudahan penggunaan. NEXORA POS dapat dijalankan langsung melalui browser tanpa harus memasang aplikasi desktop. Bagi pengguna yang menginginkan pengalaman seperti aplikasi komputer, tersedia juga versi desktop yang dapat diunduh dan diinstal.

---

## 🖥️ Preview Aplikasi

### Dashboard NEXORA POS

Dashboard menyajikan ringkasan informasi bisnis dalam satu halaman sehingga pengguna dapat memantau kondisi operasional dengan lebih mudah.

![NEXORA POS Dashboard](frontend/public/dashboard1.png)

**Penjelasan tampilan Dashboard:**

1. **Informasi Transaksi** — Menampilkan jumlah transaksi yang tercatat dalam sistem.
2. **Total Pendapatan** — Menampilkan akumulasi pendapatan dari transaksi penjualan.
3. **Total Customer** — Menampilkan jumlah pelanggan yang terdaftar.
4. **Grafik Pengiriman Produk** — Menampilkan informasi produk yang dikirim berdasarkan periode harian, mingguan, bulanan, dan tahunan.
5. **Grafik Penjualan Produk** — Menampilkan data penjualan produk beserta jumlahnya berdasarkan periode yang dipilih.
6. **10 Produk Terlaris** — Menampilkan daftar produk dengan jumlah penjualan tertinggi, termasuk kode produk, nama produk, jumlah terjual, dan total penjualan.
7. **Ringkasan Aktivitas** — Menampilkan aktivitas transaksi dan pengiriman terbaru.
8. **Informasi Sistem** — Menampilkan tanggal, waktu server, versi aplikasi, serta status server.

### Detail Dashboard

![NEXORA POS Dashboard Detail](frontend/public/dashboard2.png.png)

Tampilan dashboard dirancang dengan pembagian informasi yang terstruktur agar pengguna dapat membaca data secara cepat. Grafik dan tabel membantu memberikan gambaran mengenai aktivitas penjualan serta pengiriman produk.

---

## 🚀 Fitur Utama

| Fitur       | Deskripsi                                                         | Status             |
| ----------- | ----------------------------------------------------------------- | ------------------ |
| Dashboard   | Ringkasan transaksi, pendapatan, pelanggan, dan aktivitas bisnis. | Selesai            |
| Master Data | Pengelolaan data produk dan pelanggan.                            | Selesai            |
| Penjualan   | Pencatatan dan pengelolaan transaksi penjualan.                   | Selesai            |
| Pengiriman  | Pengelolaan data pengiriman produk.                               | Selesai            |
| Laporan     | Penyajian informasi transaksi dan data operasional.               | Dalam pengembangan |
| Login       | Autentikasi dan pengelolaan akses pengguna.                       | Dalam pengembangan |
| Grafik      | Visualisasi penjualan dan pengiriman berdasarkan periode.         | Selesai            |
| Cetak Nota  | Mendukung pencetakan nota transaksi.                              | Selesai            |

---

## 💻 Pilihan Penggunaan

NEXORA POS menyediakan dua pilihan penggunaan yang dapat disesuaikan dengan kebutuhan.

### 1. Versi Web

Aplikasi dapat dijalankan langsung melalui browser seperti Google Chrome atau Microsoft Edge.

- Tidak perlu menginstal aplikasi desktop.
- Lebih ringan karena berjalan melalui browser.
- Dapat diakses dari perangkat lain selama terhubung ke jaringan dan server yang sama.
- Pembaruan aplikasi dapat dilakukan melalui server.

### 2. Versi Desktop

NEXORA POS juga menyediakan aplikasi desktop berbasis Electron yang dapat diunduh dan diinstal pada komputer Windows.

- Tampilan aplikasi seperti perangkat lunak desktop.
- Dapat dibuka melalui shortcut aplikasi.
- Tidak perlu membuka browser secara manual.
- Tetap membutuhkan koneksi ke server backend dan database yang digunakan NEXORA POS.

> **Catatan:** Versi web menjadi pilihan yang lebih ringan untuk penggunaan sehari-hari. Versi desktop disediakan sebagai alternatif bagi pengguna yang lebih nyaman menggunakan aplikasi terinstal. Kedua versi tetap terhubung ke backend dan database yang dikonfigurasi.

---

## 🌐 Konfigurasi Server

NEXORA POS memberikan fleksibilitas dalam menentukan server backend yang digunakan.

Aplikasi tidak harus selalu terhubung ke server bawaan pengembang. Pengguna dapat menggunakan server milik sendiri, baik server lokal maupun server yang dihosting, dengan menyesuaikan alamat API pada file konfigurasi frontend.

Contoh konfigurasi alamat server:

```javascript
const API_URL = 'http://localhost:8000/api';
```

Jika backend dijalankan pada server lain, alamat tersebut dapat disesuaikan, misalnya:

```javascript
const API_URL = 'http://192.168.1.10:8000/api';
```

Ganti alamat contoh tersebut dengan alamat IP atau domain server milik pengguna.

**Hal yang perlu diperhatikan:**

- Pastikan backend Laravel berjalan pada server tujuan.
- Pastikan database telah dikonfigurasi dan tersedia.
- Pastikan perangkat pengguna dapat menjangkau server melalui jaringan.
- Sesuaikan konfigurasi CORS dan keamanan API jika diperlukan.
- Jika menggunakan versi desktop, lakukan build ulang setelah mengubah konfigurasi alamat server yang tertanam dalam aplikasi.

Dengan konfigurasi ini, NEXORA POS dapat disesuaikan untuk berbagai lingkungan penggunaan dan kebutuhan infrastruktur.

---

## 🛠️ Teknologi yang Digunakan

**Frontend**
- Vue.js
- Vite
- Bootstrap
- Bootstrap Icons
- Chart.js
- JavaScript

**Backend**
- PHP
- Laravel
- Laravel Sanctum
- REST API

**Database**
- MySQL

**Desktop Application**
- Electron
- Electron Builder

---

## 📦 Instalasi dan Menjalankan Proyek

### Persyaratan

Pastikan perangkat telah memiliki:

- Node.js dan npm
- PHP
- Composer
- MySQL
- Git

### 1. Clone Repository

```bash
git clone https://github.com/nurusfalahdev/NEXORA-POS.git

cd NEXORA-POS
```

### 2. Menjalankan Backend

```bash
cd backend/posNew

composer install

cp .env.example .env

php artisan key:generate
```

Atur konfigurasi database pada file `.env`, kemudian jalankan:

```bash
php artisan migrate

php artisan serve
```

### 3. Menjalankan Frontend

Buka terminal baru:

```bash
cd frontend

npm install

npm run dev
```

Sesuaikan alamat API frontend dengan alamat server backend yang digunakan.

### 4. Build Aplikasi Desktop

Untuk membuat installer aplikasi desktop Windows:

```bash
cd frontend

npm run desktop:build
```

Hasil build akan tersedia pada folder `frontend/release` sesuai konfigurasi Electron Builder.

---

## 📁 Struktur Proyek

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
│   ├── src/
│   ├── electron/
│   ├── package.json
│   └── ...
│
├── docs/
│   └── images/
│       ├── dashboard.png
│       └── dashboard-detail.png
│
└── README.md
```

---

## 🤖 Proses Pengembangan

Pengembangan NEXORA POS dilakukan melalui proses perancangan, implementasi, pengujian, dan penyempurnaan secara bertahap.

Dalam proses pengembangannya, proyek ini turut memanfaatkan teknologi **Artificial Intelligence (AI)** sebagai pendukung untuk membantu eksplorasi solusi teknis, penyusunan kode, pemecahan masalah, serta penyempurnaan tampilan aplikasi.

Pemanfaatan AI menjadi bagian dari proses pengembangan, sementara penyesuaian, integrasi, pengujian, dan keputusan implementasi tetap dilakukan oleh pengembang.

---

## 📌 Status Pengembangan

**NEXORA POS v1.0.1**

<badge color="success">Fitur utama tersedia</badge>

NEXORA POS masih terus dikembangkan dan disempurnakan. Saat ini, terdapat dua bagian yang masih dalam proses pengembangan:

- **Laporan:** Penyempurnaan fitur penyajian dan pengelolaan laporan bisnis.
- **Login:** Pengembangan fitur autentikasi serta pengelolaan akses pengguna.

Fitur lainnya akan terus dievaluasi dan dikembangkan untuk meningkatkan kenyamanan, keandalan, serta fungsionalitas aplikasi.

---

## 👨‍💻 Developer

**NEXORA POS**  
Developed by **Nurus Falah Aditya Hidayat**

GitHub: [@nurusfalahdev](https://github.com/nurusfalahdev)

Repository: [NEXORA-POS](https://github.com/nurusfalahdev/NEXORA-POS)

---

<p align="center">
  <strong>NEXORA POS</strong><br>
  Manage Smarter. Sell Better.
</p>