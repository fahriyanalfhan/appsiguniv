# 🗺️ APPSIGUNIV (Sistem Informasi Geografis Universitas)

![APPSIGUNIV Dashboard](https://i.imgur.com/tSm1gLr.png)

> **Aplikasi pemetaan lokasi universitas berbasis web dengan tampilan modern, interaktif, dan mudah digunakan.**

## 📖 Tentang Project

**APPSIGUNIV** adalah aplikasi berbasis web yang dibangun menggunakan **PHP Native** untuk memetakan sebaran lokasi universitas. Aplikasi ini dirancang dengan antarmuka (UI) modern yang responsif, menggunakan peta interaktif dari **Leaflet.js**, serta fitur manajemen data (CRUD) yang cepat menggunakan Modal Popup.

Project ini cocok untuk referensi belajar Sistem Informasi Geografis (GIS) dasar, tugas kuliah, atau pengembangan lebih lanjut.

## ✨ Fitur Utama

* **🗺️ Interactive Map:** Peta interaktif menggunakan *Leaflet.js* dengan *base map* CartoDB Voyager yang bersih dan elegan.
* **📍 Custom Markers:** Penanda lokasi (Pin) dengan animasi *pulse* (berdenyut) untuk estetika modern.
* **🔍 Smart Search:** Fitur pencarian lokasi kampus real-time yang langsung melakukan *zoom* ke lokasi tujuan.
* **⚡ Modal CRUD:** Tambah, Edit, dan Hapus data universitas tanpa *reload* halaman (Single Page feel) menggunakan Bootstrap Modal.
* **🔔 SweetAlert2:** Notifikasi interaktif dan konfirmasi hapus data yang lebih *stylish*.
* **📱 Responsive Design:** Tampilan dashboard yang rapi di desktop maupun perangkat mobile (Bootstrap 5).
* **📊 Floating Widget:** Statistik jumlah data universitas yang melayang di atas peta.
* **📖 Panduan Integrasi:** Halaman panduan step-by-step untuk membantu admin menginput koordinat.

## 🛠️ Teknologi yang Digunakan

| Kategori | Teknologi |
| :--- | :--- |
| **Backend** | PHP Native (versi 7.4 / 8.x) |
| **Database** | MySQL / MariaDB |
| **Frontend** | HTML5, CSS3, JavaScript |
| **Framework CSS** | Bootstrap 5.1 |
| **Map Library** | Leaflet.js |
| **Icons** | FontAwesome 6 |
| **Alerts** | SweetAlert2 |

## 📂 Struktur Folder

```text
appsiguniv/
├── css/
│   └── styles.css       # Custom styling (Glassmorphism & Layout)
├── js/
│   └── scripts.js       # Bootstrap toggle scripts
├── img/                 # Aset gambar/logo
├── conn.php             # Koneksi Database
├── index.php            # Halaman Utama (Peta Sebaran)
├── data.php             # Halaman Kelola Data (CRUD)
├── panduan.php          # Halaman Panduan Penggunaan
└── README.md            # Dokumentasi Project
```
1. 🚀 Cara Instalasi (Localhost)
Ikuti langkah-langkah berikut untuk menjalankan project ini di komputer Anda:
Clone Repository

Bash
git clone [https://github.com/fahriyanalfhan/appsiguniv.git](https://github.com/fahriyanalfhan/appsiguniv.git)

2. Siapkan Database
* Buka phpMyAdmin (http://localhost/phpmyadmin).
* Buat database baru dengan nama db_sig (atau sesuaikan dengan conn.php).
* Import file SQL berikut atau jalankan query ini:
SQL
CREATE TABLE `tb_univ` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `website` varchar(255) NOT NULL,
  `latitude` varchar(100) NOT NULL,
  `longtitude` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
);

3. Konfigurasi Koneksi Buka file conn.php dan sesuaikan kredensial database Anda:
PHP
$conn = mysqli_connect("localhost", "root", "", "db_sig");

4. Jalankan Project
* Pindahkan folder project ke htdocs (jika menggunakan XAMPP).
* Buka browser dan akses: http://localhost/appsiguniv

🤝 Kontribusi
Kontribusi sangat diterima! Jika Anda ingin menambahkan fitur baru atau memperbaiki bug:
  1. Fork repository ini.
  2. Buat branch fitur baru (git checkout -b fitur-keren).
  3. Commit perubahan Anda (git commit -m 'Menambahkan fitur keren').
  4. Push ke branch (git push origin fitur-keren).
  5. Buat Pull Request.

📄 Lisensi
Project ini bersifat Open Source. Silakan gunakan dan modifikasi sesuai kebutuhan pembelajaran.
<div align="center"> <small>Created by <a href="https://www.google.com/search?q=https://github.com/fahriyanalfhan">Fahriyan Alfhan B</a></small> </div>

<div align="center"> <small>Created with ❤️ by <a href="https://www.google.com/search?q=https://github.com/fahriyanalfhan">Fahriyan Alfhan</a></small> </div>
