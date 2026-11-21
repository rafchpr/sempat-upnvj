# SEMPAT (UPNVJ)

Web buat bantu mahasiswa UPNVJ nentuin jam berangkat ideal ke kampus sama milih parkiran, berdasarkan jadwal kuliah, daerah asal, kendaraan (`motor` atau `mobil`), dan jam rawan macet.

Stack yang dipakai di project ini: Laravel 13, MySQL, Tailwind CSS v4, Chart.js, sama Alpine.js.

## Yang udah disiapin di repo

Biar kalian nggak perlu bikin ulang dari nol, bagian dasarnya udah dimasukin ke sini:
- Migrasi database dan model buat semua tabel (`origin_areas`, `buildings`, `parking_areas`, `building_parking_distances`, `traffic_patterns`, `travel_profiles`, `class_schedules`, `parking_rules`).
- Seeder berisi data dummy UPNVJ Pondok Labu (8 daerah asal, 6 gedung, 5 area parkir, pola macet Senin sampai Sabtu jam 06.00 sampai 19.00, aturan parkir, sama 1 akun demo). Jadi kalian bisa langsung ngoding fitur masing-masing tanpa nunggu hasil kuesioner selesai.
- `chart.js` dan `alpinejs` udah ke-install dan didaftarin di `resources/js/app.js`, tinggal langsung dipakai di Blade.

## Yang perlu di-install dulu

Pastikan di laptop kalian udah ada:
- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- MySQL (bebas mau pakai Laragon, XAMPP, atau Herd)
- Git

## Cara setup di laptop masing-masing

Jalankan langkah ini urut dari awal:

1. Clone repo terus masuk ke foldernya:
   ```bash
   git clone https://github.com/rafchpr/sempat-upnvj.git
   cd sempat-upnvj
   ```

2. Install package PHP dan JavaScript:
   ```bash
   composer install
   npm install
   ```

3. Salin file `.env.example` jadi `.env`:
   - Kalau pakai Git Bash / Mac / Linux:
     ```bash
     cp .env.example .env
     ```
   - Kalau pakai PowerShell / CMD di Windows:
     ```powershell
     copy .env.example .env
     ```

4. Generate `APP_KEY`:
   ```bash
   php artisan key:generate
   ```

5. Nyalain MySQL XAMPP, terus bikin database baru namanya `db_sempat` lewat phpMyAdmin. Kalau MySQL di laptop kalian pakai password atau username selain `root`, sesuaikan dulu `DB_USERNAME` dan `DB_PASSWORD` di file `.env`.

6. Jalanin migrasi dan isi data awal (dummy UPNVJ):
   ```bash
   php artisan migrate:fresh --seed
   ```

7. Cek apakah setup database udah aman (opsional, tapi disarankan):
   ```bash
   php artisan test
   ```
   Kalau semuanya hijau/passed, berarti aman.

8. Buat jalanin projectnya:
   ```bash
   composer run dev
   ```
   Kalau `composer run dev` bermasalah di terminal Windows kalian, bisa juga jalanin manual di 2 terminal terpisah:
   - Terminal 1: `php artisan serve`
   - Terminal 2: `npm run dev`

   Buat ngestop tinggal CTRL+C di terminal.

9. Buka `http://localhost:8000` di browser.

### Akun demo buat ngetes

Udah otomatis kebikin pas jalanin `--seed`:
- Email: `mahasiswa@upnvj.ac.id`
- Password: `password`

## Cara kerja Git harian

1. Ambil daftar branch dari GitHub lalu pindah ke branch kalian:
   ```bash
   git fetch origin
   git checkout feat/1-class-schedule
   ```
   (ganti `feat/1-class-schedule` sesuai branch masing-masing).

2. Biasakan tarik update dulu sebelum mulai ngoding:
   ```bash
   git pull origin feat/1-class-schedule
   ```

3. Kalau ada fitur yang udah di-merge ke `dev` (misalnya layout & auth dari Shabrina udah kelar), tarik juga update dari `dev` ke branch kalian biar sinkron:
   ```bash
   git pull origin dev
   ```

4. Setelah selesai ngerjain perubahan, commit lalu push ke branch masing-masing:
   ```bash
   git add .
   git commit -m "Tambah form input jadwal kuliah"
   git push origin feat/1-class-schedule
   ```

5. Buka **Pull Request** di GitHub dengan target ke branch `dev` (bukan `main`), nanti dicek dulu sebelum di-merge.

Jangan pernah push langsung ke `main` atau `dev`, dan jangan commit file `.env`, `vendor/`, atau `node_modules/` (udah otomatis di-ignore di `.gitignore`).

## Kalau ketemu error pas setup

- **`Unknown database 'db_sempat'` atau `Connection refused`**: pastiin service MySQL di XAMPP udah nyala, database `db_sempat` udah dibikin, dan `DB_USERNAME` / `DB_PASSWORD` di `.env` udah bener.
- **`Vite manifest not found` atau CSS nggak keload**: pastiin udah jalanin `npm install`, lalu `npm run dev` (atau `composer run dev`) lagi aktif di terminal.
- **`No application encryption key has been specified`**: jalanin `php artisan key:generate`.
- **Error tabel/kolom nggak ketemu habis `git pull`**: jalanin ulang `php artisan migrate:fresh --seed`.
