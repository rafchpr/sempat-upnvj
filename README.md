# SEMPAT — Prediksi Macet & Waktu Berangkat ke UPNVJ

> *"Sempat sarapan, sempat parkir, tepat waktu masuk kelas"*

**SEMPAT** adalah aplikasi web berbasis **Laravel 13 + MySQL + Tailwind CSS v4 + Chart.js + Alpine.js** yang membantu mahasiswa UPNVJ menentukan jam berangkat ideal dan pilihan area parkir terbaik berdasarkan jadwal kuliah, kawasan asal, moda kendaraan (`motor`/`mobil`), dan tren kemacetan per jam.

---

## Pembagian Tugas & Branch GitHub

| Branch | Fitur / Cakupan | Anggota Tim | Folder Utama |
| :--- | :--- | :--- | :--- |
| `main` | Branch utama siap demo (hanya merge via PR) | Rafael Christian Pramuditya | Seluruh repo |
| `dev` | Branch integrasi tim sebelum merge ke `main` | Rafael Christian Pramuditya | Seluruh repo |
| `feat/auth-and-layout` | UI Layout utama, Navbar, Login & Register | Shabrina Hikmah Shafiyyah | `resources/views/layouts/`, `resources/views/auth/`, `app/Http/Controllers/Auth/` |
| `feat/1-class-schedule` | Fitur 1: Input / Edit / Hapus Jadwal Kuliah | Shabrina (UI) + Ahmad Nafis (CRUD) | `resources/views/schedules/`, `app/Http/Controllers/ClassScheduleController.php` |
| `feat/2-travel-profile` | Fitur 2: Form & Update Profil Perjalanan | Shabrina (UI) + Ahmad Nafis (CRUD) | `resources/views/profile/`, `app/Http/Controllers/TravelProfileController.php` |
| `feat/3-departure-recommendation` | Fitur 3: Mesin Rekomendasi Jam Berangkat & Kartu Hasil | Ardaffa (Logic) + Edwardus (UI) | `app/Services/DepartureRecommendationService.php`, `resources/views/dashboard/` |
| `feat/4-traffic-chart` | Fitur 4: Endpoint & Grafik Prediksi Macet (Chart.js) | Ahmad Nafis (API) + Edwardus (Chart) | `app/Http/Controllers/TrafficChartController.php`, `resources/views/traffic/` |
| `feat/5-parking-info` | Fitur 5: Endpoint & Katalog Info Parkir | Ahmad Nafis (API) + Edwardus (UI) | `app/Http/Controllers/ParkingCatalogController.php`, `resources/views/parking/` |
| `feat/6-parking-advice` | Fitur 6: Aturan Saran Waktu Parkir & Kartu Hasil | Ardaffa (Rules) + Edwardus (UI) | `app/Services/ParkingRecommendationService.php`, `resources/views/dashboard/` |
| `data/survey-seeders` | Data kuesioner waktu tempuh & survei parkir UPNVJ | Yohanes Steven Hasiolan + Rafael | `database/seeders/` |

---

## Panduan Setup Pertama Kali (Untuk Anggota Tim)

Pastikan sudah menginstal **PHP 8.3+**, **Composer**, **Node.js**, **MySQL** (XAMPP / Laragon / Herd), dan **Git**.

```bash
# 1. Clone repository
git clone <URL_GITHUB_REPO>
cd <nama-folder-repo>

# 2. Install dependency PHP & JavaScript
composer install
npm install

# 3. Salin file konfigurasi environment & buat APP_KEY
cp .env.example .env
php artisan key:generate

# 4. Buat database MySQL bernama `sempat1234` (via phpMyAdmin atau terminal)
#    Lalu sesuaikan DB_USERNAME & DB_PASSWORD di .env jika perlu.

# 5. Jalankan migrasi & isi data awal (dummy UPNVJ)
php artisan migrate:fresh --seed

# 6. Jalankan server pengembangan (Laravel + Vite)
composer run dev
```

Buka `http://localhost:8000` di browser.

### Akun Demo (Dari `DatabaseSeeder`)
- **Email:** `mahasiswa@upnvj.ac.id`
- **Password:** `password`

---

## Alur Kerja Git Harian

1. Pindah ke branch fitur masing-masing:
   ```bash
   git checkout feat/1-class-schedule
   ```
2. Tarik update terbaru sebelum mulai ngoding:
   ```bash
   git pull origin feat/1-class-schedule
   ```
3. Simpan perubahan dan push ke GitHub:
   ```bash
   git add .
   git commit -m "Deskripsi singkat perubahan"
   git push origin feat/1-class-schedule
   ```
4. Buka **Pull Request** di GitHub dengan target ke branch `dev` agar direview oleh Project Leader.

> **Penting:** Jangan pernah commit `.env`, `vendor/`, atau `node_modules/` (sudah otomatis diabaikan di `.gitignore`).
