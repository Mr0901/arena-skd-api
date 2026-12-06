# PRODUCT REQUIREMENTS DOCUMENT (PRD)
**Nama Produk:** Arena SKD (Platform Simulasi CAT CPNS & Gamified Learning)
**Platform:** Android (Flutter), Web CBT (Flutter Web), Backend & Admin Panel (Laravel 11 + MySQL)
**Versi Dokumen:** 1.0
**Target Rilis:** MVP Phase 1

---

## 1. Latar Belakang & Tujuan Produk
Pendaftaran CPNS 2026 (dengan jadwal SKD Februari 2027) membutuhkan sarana simulasi ujian yang menyerupai sistem Computer Assisted Test (CAT) BKN asli, akurat secara regulasi, bebas dari kunci jawaban yang keliru, dan tidak membosankan. Arena SKD hadir menyatukan konten edukasi animasi YouTube **Arena SKD** dengan platform latihan interaktif lintas perangkat (Android & Web).

### Tujuan Utama:
1. Menyediakan simulasi ujian CAT berstandar **KepmenPANRB Nomor 674 Tahun 2026**.
2. Menjamin akurasi soal 100% melalui sistem *Quality Assurance* (QA) berlapis di panel admin.
3. Meningkatkan retensi belajar harian melalui mekanisme *gamification* (*Daily Streak*, *Weekly League*, XP).

---

## 2. Standar Nasional Ujian SKD (KepmenPANRB No. 674 Tahun 2026)
Sistem mesin ujian (*CBT Engine*) wajib mengikuti parameter resmi berikut:

| Subtes | Jumlah Soal | Durasi Total | Sistem Penilaian | Ambang Batas (Formasi Umum) | Skor Maksimal |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **TWK** (Tes Wawasan Kebangsaan) | 30 Soal | **100 Menit** (Gabungan seluruh subtes; 130 menit khusus disabilitas netra) | Benar = **+5**, Salah/Kosong = **0** | **65** (Min. 13 soal benar) | 150 |
| **TIU** (Tes Intelegensia Umum) | 35 Soal | *(Menyatu dalam 100 menit)* | Benar = **+5**, Salah/Kosong = **0** | **80** (Min. 16 soal benar) | 175 |
| **TKP** (Tes Karakteristik Pribadi) | 45 Soal | *(Menyatu dalam 100 menit)* | Skala bobot opsi **1 s.d. 5**, Kosong = **0** | **166** | 225 |
| **TOTAL** | **110 Soal** | **100 Menit** | **Tanpa sistem minus** | **Wajib lolos ketiga subtes** | **550** |

*Catatan Kategori Khusus:* Sistem juga mendukung filter rapor untuk formasi **Cumlaude/Diaspora** (Kumulatif min. 311, TIU min. 85) dan **Disabilitas/Putra-Putri Papua** (Kumulatif min. 286, TIU min. 60).

---

## 3. Cakupan Kisi-Kisi Materi Resmi (Bank Soal)
Admin wajib mengategorikan setiap butir soal ke dalam sub-materi resmi berikut agar grafik analisis kelemahan pengguna akurat:
1. **TWK (30 Soal):** Nasionalisme, Integritas, Bela Negara, Empat Konsensus Kebangsaan (Pancasila, UUD 1945, NKRI, Bhinneka Tunggal Ika), dan Bahasa Indonesia.
2. **TIU (35 Soal):**
   * *Verbal:* Silogisme, Penalaran Induktif, Penalaran Analitis.
   * *Numerik:* Berhitung Cepat, Deret Angka, Perbandingan Kuantitatif, Soal Cerita.
   * *Figural:* Serial Gambar, Analogi Gambar, Penalaran Matriks (Wajib mendukung rendering gambar SVG/PNG resolusi tinggi).
3. **TKP (45 Soal):** Pelayanan Publik, Jejaring Kerja, Sosial Budaya, Teknologi Informasi dan Komunikasi (TIK), Profesionalisme, dan Anti Radikalisme.

---

## 4. Fitur Utama Aplikasi (User / Peserta)

### A. Autentikasi & Sinkronisasi Lintas Perangkat
* Login cepat menggunakan **Google Sign-In** dan Email/Password.
* Satu akun tersinkronisasi penuh antara Aplikasi Android dan Website (riwayat skor, *streak*, dan paket premium langsung terbuka di kedua platform).
* Fitur **Hapus Akun Permanen** di menu Profil (Wajib untuk kepatuhan kebijakan Google Play Store).

### B. Mode Belajar & Simulasi Ujian
1. **Latihan Harian Kilat (Mini Quiz — 5 hingga 10 Soal):**
   * Didesain untuk pengguna kasual dan penonton YouTube Arena SKD agar bisa latihan 5 menit sambil menjaga *Daily Streak*.
2. **Simulasi CAT BKN Standar Nasional (110 Soal / 100 Menit):**
   * Antarmuka bersih, *timer* hitung mundur server-side (anti-curang jika aplikasi ditutup/refresh), navigasi nomor soal 1–110 dengan indikator warna (Hijau: Dijawab, Kuning: Ragu-ragu, Putih: Belum Dijawab).
   * Dukungan *zoom* pada gambar soal TIU Figural.
3. **Tryout Akbar Nasional Serentak:**
   * Jadwal buka-tutup serentak, perhitungan peringkat nasional real-time, dan sertifikat kelulusan simulasi digital (PDF).

### C. Rapor Analisis & Pembahasan Interaktif
* **Status Kelulusan Otomatis:** Indikator jelas **LULUS PASSING GRADE** atau **TIDAK LULUS** berdasarkan syarat pemenuhan ketiga subtes sekaligus.
* **Grafik Radar/Bar Kelemahan Materi:** Menampilkan persentase akurasi per sub-topik (misal: *"Lemah di Silogisme 40%, Kuat di Bela Negara 90%"*).
* **Pembahasan Teks + Video Animasi:** Penjelasan langkah demi langkah untuk setiap soal, dilengkapi tombol *"Tonton Video Pembahasan Arena SKD"* (embed YouTube).
* **Tombol "Lapor Soal Keliru" (Crowd-Verification):** Pengguna dapat melaporkan jika menemukan *typo* atau keraguan kunci jawaban langsung dari halaman pembahasan.

### D. Gamification (Retensi Pengguna)
* **Daily Streak (Api Semangat):** Menyala jika menyelesaikan minimal 1 sesi latihan per hari.
* **Tier Liga Mingguan:** Perunggu → Perak → Emas → Berlian → Garuda. Pengguna mengumpulkan XP dari latihan untuk naik kasta setiap Minggu malam.

---

## 5. Sistem Jaminan Akurasi Soal (Admin Panel Laravel)
Untuk menjaga kredibilitas Arena SKD agar bebas dari kesalahan soal/kunci:
1. **Status Publikasi Berjenjang (`Draft` → `In Review` → `Verified` → `Published`):** Soal tidak bisa tayang ke aplikasi jika belum berstatus `Verified`.
2. **Validasi Otomatis Laravel:**
   * Untuk soal TWK/TIU: Sistem memaksa tepat 1 opsi bernilai `5` dan 4 opsi lainnya bernilai `0`.
   * Untuk soal TKP: Sistem memaksa 5 opsi memiliki bobot unik `5, 4, 3, 2, 1` tanpa duplikasi nilai.
   * Wajib mengisi kolom `Pembahasan` dan `Referensi Dasar Hukum/Rumus` sebelum tombol *Publish* aktif.
3. **Manajemen Tiket Laporan Soal:** Notifikasi khusus di dashboard admin jika ada laporan soal dari peserta untuk segera diperbaiki dan melakukan kalkulasi ulang skor otomatis jika diperlukan.

---

## 6. Model Bisnis & Monetisasi
1. **Freemium:** 2 Paket Tryout CAT Penuh (110 soal) gratis + Latihan Harian gratis setiap hari.
2. **Rewarded Ads (AdMob - Khusus Android):** Menonton iklan 15–30 detik untuk membuka pembahasan soal gratis atau memulihkan *Daily Streak* yang putus.
3. **Paket Akses Premium (Beli Putus / Sekali Bayar per Musim CPNS):**
   * Membuka 15+ Paket Tryout CAT Standar BKN, bebas iklan, dan akses penuh statistik analisis.
   * Pembayaran terintegrasi via **Midtrans / Tripay** (QRIS, Virtual Account, E-Wallet) untuk Web & Android, serta Google Play Billing.

---

## 7. Struktur Database Inti (MySQL)
* `users`: `id`, `name`, `email`, `google_id`, `role` (enum: admin, user), `formasi_target` (enum: umum, cumlaude, disabilitas), `xp_points`, `current_streak`, `last_activity_date`, `league_tier`, `is_premium`.
* `tryout_packages`: `id`, `title`, `type` (enum: cat_full, mini_quiz, akbar), `duration_minutes` (default: 100), `is_free`, `price`, `start_at`, `end_at`, `is_active`.
* `questions`: `id`, `tryout_package_id`, `category` (enum: TWK, TIU, TKP), `sub_category`, `question_text`, `image_path`, `explanation_text`, `reference_source`, `youtube_video_id`, `status` (enum: draft, in_review, verified, published).
* `question_options`: `id`, `question_id`, `option_label` (A–E), `option_text`, `image_path`, `score_weight` (0 atau 5 untuk TWK/TIU; 1–5 untuk TKP).
* `exam_sessions`: `id`, `user_id`, `tryout_package_id`, `started_at`, `finished_at`, `score_twk`, `score_tiu`, `score_tkp`, `total_score`, `is_passed`.
* `exam_answers`: `id`, `exam_session_id`, `question_id`, `selected_option_id`, `is_doubtful`, `earned_score`.
* `question_reports`: `id`, `user_id`, `question_id`, `reason`, `status` (enum: open, resolved).

---

## 8. Panduan UI/UX (User-Friendly untuk Semua Kalangan)
* **Palet Warna:** Mengikuti identitas visual maskot **Arena SKD** (Biru KORPRI `#1E40AF` untuk kesan profesional/terpercaya, dipadukan aksen Emas/Kuning `#F59E0B` untuk elemen gamifikasi dan XP).
* **Tipografi Jelas:** Ukuran font soal minimal `16sp` dengan jarak baris `1.5` agar nyaman dibaca mata selama 100 menit tanpa cepat lelah.
* **Ramah Pemula:** Halaman utama hanya memiliki 3 fokus utama: tombol besar **"Mulai Latihan Hari Ini"**, kartu **"Simulasi CAT 110 Soal"**, dan indikator **"Target Passing Grade"** milik pengguna.