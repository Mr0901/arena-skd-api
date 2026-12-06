# PROJECT RULES & ARCHITECTURE: ARENA SKD (BACKEND API & ADMIN PANEL)

Dokumen ini menjadi pedoman wajib bagi AI Agent (Google Antigravity) dan pengembang dalam menulis kode, merancang skema database, dan membangun endpoint API untuk platform **Arena SKD**.

---

## 1. Identitas & Konteks Sistem
* **Nama Proyek:** Arena SKD
* **Stack Utama:** Laravel 11.x (PHP 8.2+), MySQL 8.0, Laravel Sanctum (REST API Auth), Blade / Livewire atau Filament (Admin Panel).
* **Klien Konsumen API:** Aplikasi Mobile Android (Flutter) & Web CBT (Flutter Web).
* **Standar Ujian:** KepmenPANRB Nomor 674 Tahun 2026 (Simulasi CAT CPNS SKD).

---

## 2. Aturan Bisnis & Logika Ujian (Strict Domain Rules)
Setiap kode yang berkaitan dengan manajemen soal dan kalkulasi ujian **WAJIB** mematuhi aturan berikut tanpa pengecualian:

1. **Komposisi Paket Ujian CAT Standar (`cat_full`):**
   * Total soal wajib **110 butir** per paket ujian penuh.
   * **TWK (Tes Wawasan Kebangsaan):** 30 soal.
   * **TIU (Tes Intelegensia Umum):** 35 soal.
   * **TKP (Tes Karakteristik Pribadi):** 45 soal.
   * **Durasi Ujian:** 100 menit (umum) atau 130 menit (khusus formasi disabilitas sensorik netra).
2. **Aturan Bobot Nilai (`score_weight` pada `question_options`):**
   * **TWK & TIU:** Wajib memiliki tepat **1 opsi benar** bernilai `5`, dan **4 opsi salah** bernilai `0`. Tidak ada pengurangan nilai untuk jawaban salah/kosong.
   * **TKP:** Wajib memiliki **5 opsi berjenjang** dengan nilai unik `5, 4, 3, 2, 1` (tidak boleh ada dua opsi dengan bobot sama dalam satu soal TKP). Jawaban kosong bernilai `0`.
3. **Aturan Ambang Batas Kelulusan (Passing Grade):**
   * **Formasi Umum:** TWK $\ge 65$, TIU $\ge 80$, TKP $\ge 166$. Peserta dinyatakan `is_passed = true` **HANYA JIKA** ketiga nilai memenuhi ambang batas secara bersamaan.
   * **Formasi Cumlaude / Diaspora:** TIU $\ge 85$, Nilai Kumulatif (TWK + TIU + TKP) $\ge 311$.
   * **Formasi Disabilitas / Putra-Putri Papua:** TIU $\ge 60$, Nilai Kumulatif $\ge 286$.
4. **Quality Assurance (QA) Bank Soal:**
   * Soal memiliki status `draft`, `in_review`, `verified`, dan `published`.
   * Endpoint publik/peserta hanya boleh mengambil soal dengan status `published` dari paket yang aktif.
   * Integrasi YouTube Arena SKD: Kolom `youtube_video_id` pada tabel `questions` bersifat opsional (nullable), menyimpan ID video YouTube (contoh: `dQw4w9WgXcQ`) untuk tautan video animasi pembahasan.

---

## 3. Standar Desain REST API (Untuk Klien Flutter Android & Web)
1. **Prefix & Versioning:** Semua endpoint API ditempatkan di bawah `/api/v1/...` (contoh: `/api/v1/auth/login`, `/api/v1/exams/start`).
2. **Format Respons JSON Konsisten:**
   * **Sukses:**
     ```json
     {
       "success": true,
       "message": "Pesan deskriptif singkat dalam Bahasa Indonesia",
       "data": { ... }
     }
     ```
   * **Error / Validasi Gagal:**
     ```json
     {
       "success": false,
       "message": "Ringkasan kesalahan",
       "errors": { "field": ["Detail error"] }
     }
     ```
3. **Keamanan & Anti-Curang Ujian:**
   * **JANGAN PERNAH** mengirimkan kolom `score_weight` atau kunci jawaban pada endpoint pengambilan soal ujian berlangsung (`GET /api/v1/exams/{session_id}/questions`).
   * Kolom `score_weight` dan `explanation_text` **HANYA** dikirimkan pada endpoint pembahasan setelah `exam_sessions.finished_at` terisi (ujian selesai).
   * Perhitungan sisa waktu ujian wajib divalidasi berdasarkan `started_at` di server (`now()->diffInSeconds($session->started_at)`), bukan semata-mata percaya pada timer klien.

---

## 4. Konvensi Penulisan Kode Laravel
1. **Fat Models / Services, Skinny Controllers:**
   * Gunakan **Form Request** (`app/Http/Requests/...`) untuk seluruh validasi input.
   * Pisahkan logika bisnis kompleks ke dalam **Service Classes** (`app/Services/...`), seperti `ExamScoringService.php`, `GamificationService.php`, dan `QuestionValidationService.php`.
   * Gunakan **API Resources** (`app/Http/Resources/...`) untuk memformat seluruh output JSON ke Flutter agar struktur data terjamin dan aman.
2. **Database & Migrasi:**
   * Gunakan `DB::transaction()` untuk operasi yang melibatkan multi-tabel (seperti submit ujian + update XP + update Daily Streak + kalkulasi liga).
   * Gunakan Soft Deletes (`$table->softDeletes()`) pada tabel `users`, `tryout_packages`, dan `questions` untuk mencegah kehilangan data historis ujian.
3. **Bahasa:**
   * Nama tabel, kolom database, variabel, fungsi, dan kelas menggunakan **Bahasa Inggris** (`camelCase` untuk variabel/method, `snake_case` untuk database/kolom).
   * Pesan respons API (`message`), label UI admin, dan dokumentasi menggunakan **Bahasa Indonesia** yang jelas dan formal.

---

## 5. Instruksi Kerja untuk Google Antigravity
* Sebelum membuat tabel atau migrasi baru, selalu periksa struktur migrasi yang sudah ada di folder `database/migrations/`.
* Setiap kali membuat fitur baru yang menyentuh alur ujian atau penilaian, wajib membuatkan **Feature Test** menggunakan Pest atau PHPUnit di `tests/Feature/` untuk memverifikasi akurasi perhitungan skor TWK, TIU, TKP, dan status kelulusan.
* Jangan menginstal paket pihak ketiga tanpa memastikan kompatibilitasnya dengan PHP 8.2+ dan lingkungan Laragon Windows.