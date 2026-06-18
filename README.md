# 🌌 Gempur Budi Anarki — Personal Portfolio

Sebuah website portofolio kelas elit dan ultra-premium yang dirancang khusus dengan estetika sinematik **Obsidian & Gold**. Sistem ini dikembangkan menggunakan Laravel, Tailwind CSS v4, dan GSAP Engine untuk menghadirkan pengalaman visual yang mewah, responsif, dan interaktif.

*Bukan template murahan, tanpa spam emoji kaku — murni presisi struktural, kode bersih, dan desain web kelas dunia.*

---

## 📸 Tampilan Visual (Screenshots)

### 1. Hero Section (Parallax Asimetris)
Tata letak asimetris premium dengan avatar double-ring menyala, tipografi nama bertumpuk dengan gradasi emas mewah, serta efek pergerakan *mouse parallax 3D* interaktif pada perangkat desktop.
![Hero Section](./public/assets/images/hero.png)

### 2. Proyek & Repositori (Slider Kereta Api)
Lintasan proyek horizontal otomatis (*auto-scroll marquee*) yang berjalan lambat dan elegan. Sorotan kursor (*hover*) akan menghentikan lintasan secara otomatis dan mengaktifkan efek hover glassmorphic border emas murni.
![Projects Section](./public/assets/images/projects.png)

### 3. Tech Stack & Keahlian (Minimalis Progress Bar)
Progress bar modern ultra-tipis (2px) dengan efek *glowing dot* emas di ujungnya. Elemen bar akan memuat secara serentak per kategori saat kontainer kartu memasuki layar kursor (*viewport*).
![Skills Section](./public/assets/images/skills.png)

### 4. Riwayat Pendidikan & Organisasi (Minimalist Timeline)
Timeline minimalis modern menggunakan garis vertikal tipis berwarna emas murni dengan *interactive timeline node dots* yang membesar saat kursor diarahkan ke riwayat akademik.
![Timeline Section](./public/assets/images/timeline.png)

---

## ⚡ Fitur Utama & Keunggulan Sistem

- **Obsidian & Gold Aesthetic**: Skema warna gelap kelas atas yang memikat mata sejak pandangan pertama dengan perpaduan gradasi emas murni.
- **Zero Emojis Policy**: Mengganti semua ikon emoji bawaan sistem dengan SVG kustom minimalis modern untuk menjaga wibawa profesional pengembang.
- **Dinamis GitHub Sync (Dual Account)**: Mengambil data repositori publik secara real-time langsung dari dua akun GitHub Anda (`gempurbudianarki` & `budigempur51-source`), lengkap dengan fallback otomatis ke SQLite lokal jika koneksi terganggu.
- **GSAP & ScrollTrigger Animations**: Animasi transisi reveal section, pengisian progress bar, dan counter angka dinamis yang sangat halus.
- **Desktop Parallax & 3D Tilt**: Interaktivitas mendalam menggunakan pergeseran koordinat kursor mouse pada desktop.
- **Mobile Responsive & Safe Scroll**: Seluruh tata letak grid mengadaptasikan ukuran layar secara dinamis pada ponsel pintar, dan efek 3D tilt dinonaktifkan di HP secara otomatis agar scroll layar sentuh berjalan lancar.

---

## 🛠️ Tech Stack & Spesifikasi

- **Back-End**: PHP 8.3 / Laravel 11+ (Laravel 13 Skeleton)
- **Front-End Styling**: Vanilla CSS & Tailwind CSS v4
- **Animation Engine**: GSAP (GreenSock Animation Platform) & GSAP ScrollTrigger
- **Database System**: SQLite (Ringan, cepat, mandiri)
- **Asset Bundler**: Vite

---

## 🚀 Instalasi & Menjalankan Lokal

Ikuti langkah-langkah di bawah ini untuk menjalankan proyek ini di lingkungan lokal Anda:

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
Bangun file CSS/JS Tailwind dan GSAP yang telah dioptimalkan untuk performa tinggi:
```bash
npm run build
```

### 6. Jalankan Server Lokal
Nyalakan server development Laravel:
```bash
php artisan serve
```
Buka alamat `http://localhost:8000` atau `http://127.0.0.1:8000` pada browser Anda.

---

## 🤝 Kontributor & Hak Cipta

Dirancang dan direkayasa sepenuhnya oleh **Gempur Budi Anarki**. Hak cipta dilindungi undang-undang.
