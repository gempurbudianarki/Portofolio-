# Gempur Budi Anarki — Personal Portfolio
An elite, ultra-premium developer portfolio designed with a cinematic **Obsidian & Gold** aesthetic. Built with Laravel, Tailwind CSS v4, and GSAP. 

No cheap templates, no spam emojis — just sheer architectural precision and clean structural layouts.

---

## 📸 Tampilan Visual (Screenshots)

### 1. Hero Section (Parallax & Asimetris)
Tata letak asimetris premium dengan avatar double-ring menyala, gradasi emas mewah pada nama, dan efek dynamic mouse parallax 3D interaktif pada desktop.
![Hero Section](./public/assets/images/hero.png)

### 2. Proyek & Repositori (Slider Kereta Api)
Lintasan marquee horizontal otomatis (auto-scroll) yang berjalan lambat dan elegan. Sorotan kursor (hover) akan menjeda pergerakan slide secara otomatis dan mengaktifkan efek hover 3D tilt.
![Projects Section](./public/assets/images/projects.png)

### 3. Tech Stack & Keahlian (Minimalis Progress Bar)
Progress bar modern ultra-tipis (2px) dengan efek glowing dot di ujungnya, beranimasi secara serentak per kategori kartu saat memasuki layar.
![Skills Section](./public/assets/images/skills.png)

### 4. Riwayat Pendidikan & Organisasi (Minimalist Timeline)
Timeline minimalis modern menggunakan garis vertikal tipis emas murni dengan interactive timeline node dots.
![Timeline Section](./public/assets/images/timeline.png)

---

## ⚡ Fitur Utama

- **Premium Obsidian & Gold Theme**: Skema warna gelap kelas atas yang memikat mata sejak pandangan pertama.
- **Zero Emojis Policy**: Ikon emoji yang kaku diganti dengan kustom SVG minimalis modern untuk menjaga wibawa profesional.
- **Dinamis GitHub Sync**: Mengambil data repositori publik secara real-time langsung dari dua akun GitHub Anda (`gempurbudianarki` & `budigempur51-source`), lengkap dengan fallback otomatis ke SQLite lokal jika koneksi terganggu.
- **GSAP & ScrollTrigger Animations**: Animasi halus reveal section, pengisian progress bar, dan counter angka dinamis.
- **Desktop Parallax & 3D Tilt**: Interaktivitas mendalam menggunakan pergeseran koordinat kursor mouse.
- **Mobile Responsive**: Seluruh grid layout runtuh secara dinamis pada layar sentuh, dan 3D tilt dinonaktifkan di HP agar scroll layar sentuh berjalan lancar tanpa terganggu.

---

## 🛠️ Tech Stack

- **Back-End**: PHP 8.3 / Laravel 11+ (Laravel 13 skeleton)
- **Front-End Styling**: Vanilla CSS & Tailwind CSS v4
- **Animation Engine**: GSAP (GreenSock Animation Platform) & GSAP ScrollTrigger
- **Database**: SQLite (Ringan, cepat, mandiri)
- **Bundler**: Vite

---

## 🚀 Instalasi & Menjalankan Lokal

Ikuti langkah-langkah berikut untuk menjalankan proyek di komputer lokal Anda:

### 1. Kloning Repositori
```bash
git clone https://github.com/gempurbudianarki/Portofolio-.git
cd Portofolio-
```

### 2. Instalasi Dependensi PHP & JavaScript
```bash
composer install
npm install
```

### 3. Konfigurasi Environment File
Salin file `.env.example` menjadi `.env` dan konfigurasikan database:
```bash
copy .env.example .env
php artisan key:generate
```
Pastikan pengaturan database di `.env` menggunakan SQLite:
```env
DB_CONNECTION=sqlite
```

### 4. Migrasi & Seeding Database
Jalankan migrasi database beserta data default (seeder):
```bash
# Buat file database kosong untuk SQLite
touch database/database.sqlite

# Jalankan seeder
php artisan migrate:fresh --seed
```

### 5. Kompilasi Aset Visual (Vite Build)
Bangun file CSS/JS Tailwind dan GSAP yang telah dioptimalkan:
```bash
npm run build
```

### 6. Jalankan Local Server
Nyalakan server development Laravel:
```bash
php artisan serve
```
Buka alamat `http://localhost:8000` atau `http://127.0.0.1:8000` pada browser Anda.

---

## 🤝 Kontributor & Hak Cipta
Dirancang dan direkayasa oleh **Gempur Budi Anarki** bersama dengan **Antigravity AI**. Hak cipta dilindungi undang-undang.
