# Sistem Manajemen Produk — PasarNusantara

![PHP](https://img.shields.io/badge/PHP-Native%20(MVC)-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.x-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

Aplikasi web manajemen inventaris dan katalog produk berbasis arsitektur **MVC (*Model-View-Controller*)** menggunakan PHP Native untuk pengelolaan stok dan data barang **PasarNusantara** secara terstruktur, cepat, dan aman.

## Fitur Utama
* **Manajemen Produk (CRUD):** Tambah, lihat, ubah, dan hapus data produk secara langsung.
* **Identifikasi Barcode:** Pencarian dan pengelolaan produk berbasis kode *barcode* unik.
* **Pemantauan Stok & Harga:** Pemformatan mata uang otomatis dan pemantauan stok *real-time*.
* **Keamanan Input & Output:** Sanitasi XSS (`htmlspecialchars`), pengkodean parameter URL (`urlencode`), dan dialog konfirmasi penghapusan data.

## Teknologi
* **Backend:** PHP Native (Pola Arsitektur MVC & Custom Routing)
* **Frontend:** HTML5, CSS3, Bootstrap 5
* **Database:** MySQL / MariaDB

## Skema Basis Data (`products`)
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT (PK, AI)` | Identitas unik sistem |
| `barcode` | `VARCHAR (Unique)` | Kode unik *barcode* produk |
| `name` | `VARCHAR` | Nama produk |
| `price` | `DECIMAL / DOUBLE` | Harga satuan produk |
| `stock` | `INT` | Jumlah stok tersedia |
| `created_at` | `TIMESTAMP` | Waktu pencatatan data |

## Tampilan Aplikasi
Halaman Daftar Produk
<img width="1876" height="821" alt="image" src="https://github.com/user-attachments/assets/c473ff7d-c81e-40e6-a8ad-2c3cee494c71" />
Halaman Tambah Produk
<img width="1877" height="806" alt="image" src="https://github.com/user-attachments/assets/b4cae7df-b8db-4836-9152-96f11323e3dc" />
Halaman Edit Produk
<img width="1873" height="873" alt="image" src="https://github.com/user-attachments/assets/5ec5d054-408c-49f8-b257-b934c7846bce" />


## Instalasi Lokal
1. **Clone repository** ke direktori web server lokal (`htdocs` / `www`):
   ```bash
   git clone [https://github.com/baihaqirachman9/Sistem_Manajemen_PasarNusantara.git](https://github.com/baihaqirachman9/Sistem_Manajemen_PasarNusantara.git)
2. Konfigurasi database: Buat database baru di phpMyAdmin (misal: db_pasarnusantara) dan impor file .sql yang tersedia.
3. Atur konfigurasi: Sesuaikan kredensial database dan konstanta BASE_URL pada file konfigurasi proyek.
4. Jalankan: Aktifkan Apache & MySQL, lalu akses http://localhost/Sistem_Manajemen_PasarNusantara/index.php?route=products.

Baihaqi Rachman — https://www.linkedin.com/in/baihaqirachman | https://github.com/baihaqirachman9/
