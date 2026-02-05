# 📌 Web Iuran Desa

Website aplikasi untuk **mengelola iuran warga desa** berbasis web.

Project ini dibuat sebagai sistem informasi untuk memudahkan pencatatan dan pembayaran iuran masyarakat desa secara digital.

---

## 📄 Daftar Isi

1. 🧩 Tentang Proyek
2. 🛠️ Fitur Utama
3. ⚙️ Teknologi & Tools
4. 🚀 Instalasi & Setup
5. 🗂️ Struktur Folder
6. 🧑‍💻 Kontribusi
7. 📜 Lisensi

---

## 📌 1. Tentang Proyek

Web Iuran Desa adalah sebuah aplikasi **web berbasis PHP + Nginx + Docker** untuk:

* Mengelola data anggota warga
* Menyimpan status iuran warga
* Mempermudah tracking pembayaran iuran
* Disiapkan untuk dijalankan melalui Docker

Proyek ini masih berkembang dan bersifat **open-source**, sehingga siapa saja boleh membantu pengembangan.

---

## ⭐ 2. Fitur Utama

* 🧑‍🤝‍🧑 Manajemen pengguna/warga
* 💳 Pencatatan status pembayaran iuran
* 📊 Dashboard ringkasan statistik
* 🔐 Autentikasi (login/logout)
* 🗃️ Integrasi dengan Database
* ⚙️ Siap dijalankan di Docker

*(Ini asumsi fitur umum aplikasi iuran; sesuaikan dengan fitur yang kamu buat)*

---

## 🛠️ 3. Teknologi & Tools

### 💻 Bahasa & Framework

| Komponen                    | Keterangan            |
| --------------------------- | --------------------- |
| **PHP**                     | Bahasa backend server |
| **HTML, CSS, JavaScript**   | UI & frontend         |
| **Nginx**                   | Web Server            |
| **Docker & Docker Compose** | Containerization      |
| **MySQL / MariaDB**         | Database              |

### 🧰 Tools Utama

* Docker — Container environment
* Docker Compose — Orkestrasi multi-container
* Nginx — Web server
* PHP — Backend application
* GitHub — Version control & repository hosting
* Visual Studio Code (direkomendasikan)

---

## 🧩 4. Instalasi & Setup

### 💡 Prasyarat

Pastikan sudah terinstall:

* **Docker & Docker Compose**
* **Git**
* **PHP** (jika perlu testing lokal)

---

### 📥 Clone Repository

```bash
git clone https://github.com/piowarior/Web_iurandesa.git
cd Web_iurandesa
```

---

### 🐳 Jalankan dengan Docker

```bash
docker compose up -d
```

> Server akan berjalan di container menggunakan nginx + php.
> Database juga otomatis berjalan (tergantung konfigurasi di `docker-compose.yml`)

---

### 📌 Akses Aplikasi

Setelah setup selesai, buka:

```
http://localhost
```

atau alamat yang diset di konfigurasi `nginx`.

---

## 🗂️ 5. Struktur Project

```
📦 Web_iurandesa
├── nginx/                # config Nginx web server
├── php/                  # setup PHP
├── src/                  # source aplikasi
├── template/             # frontend templating
├── docker-compose.yml    # konfigurasi Docker Compose
└── Catatan.md
```

---

