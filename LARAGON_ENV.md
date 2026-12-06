# LARAGON LOCAL DEVELOPMENT ENVIRONMENT: ARENA SKD

Dokumen ini menjelaskan konfigurasi server lokal menggunakan **Laragon (Windows)** agar Google Antigravity dapat menjalankan perintah terminal, migrasi, pengujian, dan konfigurasi URL/CORS dengan tepat.

---

## 1. Spesifikasi Lingkungan Lokal
* **Sistem Operasi:** Windows 10 / 11
* **Web Server Stack:** Laragon Full (Apache / Nginx)
* **Direktori Root Proyek:** `C:\laragon\www\arena-skd-api`
* **Versi PHP:** PHP 8.2 atau PHP 8.3 (aktif melalui Laragon Menu → PHP)
* **Database Engine:** MySQL 8.0 (Port default: `3306`)
* **Pretty URL Lokal (Auto Virtual Host):** `http://arena-skd-api.test`

---

## 2. Konfigurasi `.env` Lokal
Gunakan pengaturan dasar berikut pada file `.env` selama tahap pengembangan di Laragon:

```env
APP_NAME="Arena SKD"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_TIMEZONE=Asia/Jakarta
APP_URL=http://arena-skd-api.test

LOG_CHANNEL=stack
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=arena_skd_db
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

# Konfigurasi Sanctum & CORS untuk Flutter Web Lokal
SANCTUM_STATEFUL_DOMAINS=localhost,localhost:8080,127.0.0.1,arena-skd-api.test
```

*Catatan Timezone:* `APP_TIMEZONE=Asia/Jakarta` (WIB) wajib digunakan agar pencatatan **Daily Streak** harian pengguna dan jadwal **Tryout Akbar Nasional** sinkron dengan waktu Indonesia Barat.

---

## 3. Pengaturan Akses Flutter (Android Emulator, HP Fisik, & Web)
Karena aplikasi **Arena SKD** diakses dari berbagai perangkat selama pengembangan lokal, perhatikan pemetaan alamat IP berikut:

1. **Flutter Web (Chrome di PC yang sama):**
   * Base URL API: `http://arena-skd-api.test/api/v1` atau `http://127.0.0.1:8000/api/v1`
   * Pastikan file `config/cors.php` mengizinkan `paths => ['api/*', 'sanctum/csrf-cookie']` serta `allowed_origins => ['*']` selama mode `local`.
2. **Android Emulator (Android Studio):**
   * Gunakan IP khusus jembatan emulator: `http://10.0.2.2:8000/api/v1` (jalankan `php artisan serve --host=0.0.0.0 --port=8000` di terminal Laragon).
3. **Perangkat HP Android Fisik (Satu Jaringan Wi-Fi):**
   * Cek IPv4 lokal PC via `ipconfig` (misal `192.168.1.15`), lalu akses melalui `http://192.168.1.15:8000/api/v1`.

---

## 4. Perintah Terminal Rutin (Laragon Terminal / Cmder)
AI Agent dapat langsung mengeksekusi perintah berikut di dalam folder `C:\laragon\www\arena-skd-api`:

* **Inisialisasi & Migrasi Segar beserta Data Contoh Soal:**
  ```bash
  php artisan migrate:fresh --seed
  ```
* **Menjalankan Server API agar Bisa Diakses HP/Emulator:**
  ```bash
  php artisan serve --host=0.0.0.0 --port=8000
  ```
* **Membuat Symbolic Link untuk Gambar Soal TIU Figural:**
  ```bash
  php artisan storage:link
  ```
* **Menjalankan Automated Test (Verifikasi Rumus Skor SKD):**
  ```bash
  php artisan test
  ```
* **Membersihkan Cache Konfigurasi & Route:**
  ```bash
  php artisan optimize:clear
  ```

---

## 5. Manajemen Aset Media (Gambar Soal TIU Figural)
* Gambar soal figural disimpan pada disk `public` di direktori `storage/app/public/questions/`.
* URL gambar yang dikirimkan ke API Flutter wajib menggunakan helper `asset('storage/' . $question->image_path)` sehingga otomatis mengarah ke `APP_URL/storage/questions/namafile.png`.