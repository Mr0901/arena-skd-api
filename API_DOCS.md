# DOKUMENTASI REST API — ARENA SKD (v1)

Dokumentasi resmi endpoint REST API **Arena SKD** untuk integrasi klien **Flutter Android** dan **Flutter Web CBT**, menggunakan autentikasi **Laravel Sanctum** (Bearer Token) dan standar ujian **KepmenPANRB Nomor 674 Tahun 2026**.

---

## 1. Base URL & Versioning

Seluruh endpoint tersedia pada prefix **`/api/...`** dan alias berversi **`/api/v1/...`** (keduanya identik):

| Lingkungan | Base URL |
| :--- | :--- |
| **Laragon Virtual Host (Web / Desktop)** | `http://arena-skd-api.test/api` atau `http://arena-skd-api.test/api/v1` |
| **Android Emulator** | `http://10.0.2.2:8000/api` |
| **Perangkat HP Fisik (Wi-Fi Lokal)** | `http://<IPv4-Lokal-PC>:8000/api` |

---

## 2. Header Standar

| Header | Nilai | Keterangan |
| :--- | :--- | :--- |
| `Accept` | `application/json` | Wajib disertakan pada seluruh request |
| `Content-Type` | `application/json` | Wajib untuk request body JSON (`POST`, `PUT`, `PATCH`, `DELETE`) |
| `Authorization` | `Bearer {access_token}` | Wajib untuk seluruh endpoint terproteksi Sanctum |

---

## 3. Format Respons JSON Standar

### Sukses
```json
{
  "success": true,
  "message": "Pesan deskriptif singkat dalam Bahasa Indonesia.",
  "data": {}
}
```

### Error / Validasi Gagal (`401`, `403`, `404`, `422`)
```json
{
  "success": false,
  "message": "Data yang dikirim tidak valid.",
  "errors": {
    "email": [
      "Email sudah terdaftar."
    ]
  }
}
```

---

## 4. Ringkasan Daftar Endpoint

| Grup | Method | Endpoint | Auth | Deskripsi |
| :--- | :--- | :--- | :--- | :--- |
| **Auth** | `POST` | `/api/auth/register` | Publik | Registrasi akun peserta baru |
| **Auth** | `POST` | `/api/auth/login` | Publik | Login dan terbitkan Sanctum token |
| **Auth** | `POST` | `/api/auth/logout` | Sanctum | Logout dan cabut token aktif |
| **User** | `GET` | `/api/profile` | Sanctum | Ambil data profil peserta |
| **User** | `PUT/PATCH` | `/api/profile/formasi` | Sanctum | Ubah `formasi_target` (`umum`/`cumlaude`/`disabilitas`) |
| **User** | `DELETE` | `/api/profile` | Sanctum | Hapus akun permanen (kepatuhan Google Play Store) |
| **Dashboard** | `GET` | `/api/dashboard` | Sanctum | Ringkasan XP, Daily Streak, League Tier, dan statistik ujian |
| **Paket** | `GET` | `/api/packages` | Sanctum | Daftar paket tryout aktif (`?type=`, `?is_free=`) |
| **Paket** | `GET` | `/api/packages/{package_id}` | Sanctum | Detail paket tryout tertentu |
| **CBT Engine** | `POST` | `/api/exams/{package_id}/start` | Sanctum | Mulai sesi ujian baru & ambil soal (tanpa bobot/pembahasan) |
| **CBT Engine** | `POST` | `/api/exams/quick-practice/start` | Sanctum | Mulai Latihan Kilat dinamis 10 soal campuran (3 TWK, 3 TIU, 4 TKP · 9 menit) |
| **CBT Engine** | `POST` | `/api/exams/subtest/{category}/start` | Sanctum | Mulai latihan dinamis per subtes (`TWK`: 30 soal/27 mnt, `TIU`: 35 soal/32 mnt, `TKP`: 45 soal/41 mnt) |
| **CBT Engine** | `GET` | `/api/exams/sessions/{session_id}/questions` | Sanctum | Ambil soal & jawaban tersimpan pada sesi berjalan |
| **CBT Engine** | `POST` | `/api/exams/sessions/{session_id}/answer` | Sanctum | Simpan/update jawaban & status `is_doubtful` |
| **CBT Engine** | `POST` | `/api/exams/sessions/{session_id}/finish` | Sanctum | Kunci sesi, hitung skor SKD, evaluasi passing grade, update XP & streak |
| **Review** | `GET` | `/api/exams/sessions/{session_id}/review` | Sanctum | Pembahasan lengkap, bobot skor, dasar hukum, & `youtube_video_id` |
| **Crowd QA** | `POST` | `/api/questions/{question_id}/report` | Sanctum | Kirim laporan kesalahan soal/kunci |

---

## 5. Detail Endpoint, Request & Response

### A. Auth & User

#### 1) Register Peserta
`POST /api/auth/register`

**Request Body:**
```json
{
  "name": "Budi Santoso",
  "email": "budi@arenaskd.id",
  "password": "password123",
  "password_confirmation": "password123",
  "formasi_target": "umum",
  "device_name": "flutter-android"
}
```

**Response (`201 Created`):**
```json
{
  "success": true,
  "message": "Registrasi berhasil. Selamat datang di Arena SKD!",
  "data": {
    "token": "1|xYzAbCdEfGhIjKlMnOpQrStUvWxYz",
    "token_type": "Bearer",
    "user": {
      "id": 3,
      "name": "Budi Santoso",
      "email": "budi@arenaskd.id",
      "role": "user",
      "formasi_target": "umum",
      "xp_points": 0,
      "current_streak": 0,
      "last_activity_date": null,
      "league_tier": "perunggu",
      "is_premium": false,
      "created_at": "2026-12-03T15:55:00+07:00"
    }
  }
}
```

#### 2) Login
`POST /api/auth/login`

**Request Body:**
```json
{
  "email": "peserta@arenaskd.id",
  "password": "password123",
  "device_name": "flutter-web"
}
```

**Response (`200 OK`):**
```json
{
  "success": true,
  "message": "Login berhasil.",
  "data": {
    "token": "2|AbCdEfGhIjKlMnOpQrStUvWxYz123",
    "token_type": "Bearer",
    "user": {
      "id": 2,
      "name": "Peserta Uji Coba",
      "email": "peserta@arenaskd.id",
      "role": "user",
      "formasi_target": "umum",
      "xp_points": 150,
      "current_streak": 3,
      "last_activity_date": "2026-12-03",
      "league_tier": "perunggu",
      "is_premium": false,
      "created_at": "2026-12-03T15:53:04+07:00"
    }
  }
}
```

#### 3) Logout
`POST /api/auth/logout` *(Bearer Token)*

**Response (`200 OK`):**
```json
{
  "success": true,
  "message": "Logout berhasil. Token akses telah dicabut.",
  "data": null
}
```

#### 4) Get Profile
`GET /api/profile` *(Bearer Token)*

**Response (`200 OK`):**
```json
{
  "success": true,
  "message": "Data profil berhasil diambil.",
  "data": {
    "id": 2,
    "name": "Peserta Uji Coba",
    "email": "peserta@arenaskd.id",
    "role": "user",
    "formasi_target": "umum",
    "xp_points": 150,
    "current_streak": 3,
    "last_activity_date": "2026-12-03",
    "league_tier": "perunggu",
    "is_premium": false,
    "created_at": "2026-12-03T15:53:04+07:00"
  }
}
```

#### 5) Update Target Formasi
`PUT /api/profile/formasi` atau `PATCH /api/profile/formasi` *(Bearer Token)*

Nilai valid `formasi_target`: `umum`, `cumlaude`, `disabilitas`.

**Request Body:**
```json
{
  "formasi_target": "cumlaude"
}
```

**Response (`200 OK`):**
```json
{
  "success": true,
  "message": "Target formasi berhasil diperbarui.",
  "data": {
    "id": 2,
    "name": "Peserta Uji Coba",
    "email": "peserta@arenaskd.id",
    "role": "user",
    "formasi_target": "cumlaude",
    "xp_points": 150,
    "current_streak": 3,
    "last_activity_date": "2026-12-03",
    "league_tier": "perunggu",
    "is_premium": false,
    "created_at": "2026-12-03T15:53:04+07:00"
  }
}
```

#### 6) Delete Account Permanen (Google Play Store Compliance)
`DELETE /api/profile` *(Bearer Token)*

**Request Body (opsional verifikasi password untuk akun lokal):**
```json
{
  "password": "password123"
}
```

**Response (`200 OK`):**
```json
{
  "success": true,
  "message": "Akun beserta seluruh data terkait telah dihapus secara permanen.",
  "data": null
}
```

---

### B. Dashboard & Paket Tryout

#### 1) Dashboard Progres User
`GET /api/dashboard` *(Bearer Token)*

**Response (`200 OK`):**
```json
{
  "success": true,
  "message": "Ringkasan dashboard berhasil diambil.",
  "data": {
    "progress": {
      "xp_points": 150,
      "current_streak": 3,
      "last_activity_date": "2026-12-03",
      "league_tier": "perunggu",
      "formasi_target": "umum",
      "is_premium": false
    },
    "statistics": {
      "total_sessions_completed": 1,
      "passed_sessions_count": 0,
      "best_total_score": 55,
      "average_total_score": 55,
      "active_packages_count": 1
    },
    "recent_sessions": [
      {
        "id": 1,
        "package_id": 1,
        "package": {
          "id": 1,
          "title": "Tryout Gratis Simulasi SKD CPNS 2026 (Sampel 15 Soal)",
          "description": "Paket tryout gratis berstandar KepmenPANRB No. 674 Tahun 2026...",
          "type": "mini_quiz",
          "duration_minutes": 20,
          "is_free": true,
          "price": 0,
          "is_active": true,
          "is_accessible": true,
          "is_open_now": true,
          "start_at": null,
          "end_at": null
        },
        "started_at": "2026-12-03T15:40:00+07:00",
        "expires_at": "2026-12-03T16:00:00+07:00",
        "finished_at": "2026-12-03T15:50:12+07:00",
        "remaining_seconds": 0,
        "score_twk": 20,
        "score_tiu": 15,
        "score_tkp": 20,
        "total_score": 55,
        "is_passed": false
      }
    ]
  }
}
```

#### 2) Daftar Paket Tryout
`GET /api/packages` *(Bearer Token; query opsional: `?type=cat_full|mini_quiz|akbar&is_free=1`)*

**Response (`200 OK`):**
```json
{
  "success": true,
  "message": "Daftar paket tryout berhasil diambil.",
  "data": [
    {
      "id": 1,
      "title": "Tryout Gratis Simulasi SKD CPNS 2026 (Sampel 15 Soal)",
      "description": "Paket tryout gratis berstandar KepmenPANRB No. 674 Tahun 2026...",
      "type": "mini_quiz",
      "duration_minutes": 20,
      "is_free": true,
      "price": 0,
      "is_active": true,
      "is_accessible": true,
      "is_open_now": true,
      "published_questions_count": 15,
      "start_at": null,
      "end_at": null
    }
  ]
}
```

---

### C. CBT Engine (Simulasi Ujian)

#### 1) Mulai / Lanjutkan Ujian
`POST /api/exams/{package_id}/start` *(Bearer Token)*

Membuat sesi ujian baru dengan `expires_at` berbasis waktu server (`Asia/Jakarta`) — otomatis **100 menit (6000 detik)** untuk formasi `umum`/`cumlaude` dan **130 menit (7800 detik)** untuk formasi `disabilitas` pada paket penuh (110 soal) — dan mengembalikan daftar soal berstatus `published` **tanpa** kolom `score_weight`, `explanation_text`, `legal_reference`, ataupun `youtube_video_id`.

Jika peserta masih memiliki sesi berjalan (`finished_at = null` dan `expires_at > now()`), endpoint ini mengembalikan sesi yang sama (`200 OK`, `is_resumed: true`) beserta `remaining_seconds` aktual dan `saved_answers` agar timer tidak ter-reset saat browser di-refresh atau aplikasi ditutup.

**Response (`201 Created` untuk sesi baru / `200 OK` untuk resume):**
```json
{
  "success": true,
  "message": "Sesi ujian berhasil dimulai.",
  "data": {
    "session": {
      "id": 10,
      "package_id": 1,
      "package": {
        "id": 1,
        "title": "Tryout Gratis Simulasi SKD CPNS 2026 (Sampel 15 Soal)",
        "description": "Paket tryout gratis berstandar KepmenPANRB No. 674 Tahun 2026...",
        "type": "mini_quiz",
        "duration_minutes": 20,
        "is_free": true,
        "price": 0,
        "is_active": true,
        "is_accessible": true,
        "is_open_now": true,
        "start_at": null,
        "end_at": null
      },
      "started_at": "2026-12-03T15:56:00+07:00",
      "expires_at": "2026-12-03T16:16:00+07:00",
      "finished_at": null,
      "remaining_seconds": 1200
    },
    "questions": [
      {
        "id": 1,
        "category": "TWK",
        "sub_category": "Empat Konsensus Kebangsaan",
        "question_text": "Berdasarkan Pasal 1 ayat (3) Undang-Undang Dasar Negara Republik Indonesia Tahun 1945 hasil amandemen, ditegaskan secara eksplisit bahwa Negara Indonesia adalah negara...",
        "image_url": null,
        "options": [
          {
            "id": 1,
            "option_label": "A",
            "option_text": "Kesatuan yang berbentuk republik",
            "image_url": null
          },
          {
            "id": 2,
            "option_label": "B",
            "option_text": "Hukum",
            "image_url": null
          }
        ]
      }
    ]
  }
}
```

#### 2) Ambil Soal & Progres Sesi Berjalan (Resume Ujian)
`GET /api/exams/sessions/{session_id}/questions` *(Bearer Token)*

Mengembalikan `remaining_seconds` terbaru dari server, daftar soal (tetap tanpa bobot/pembahasan), dan `saved_answers` untuk sinkronisasi saat aplikasi di-refresh/dibuka ulang.

#### 3) Simpan / Perbarui Jawaban Sementara
`POST /api/exams/sessions/{session_id}/answer` *(Bearer Token)*

**Request Body:**
```json
{
  "question_id": 1,
  "selected_option_id": 2,
  "is_doubtful": false
}
```

**Response (`200 OK`):**
```json
{
  "success": true,
  "message": "Jawaban berhasil disimpan.",
  "data": {
    "session_id": 10,
    "question_id": 1,
    "selected_option_id": 2,
    "is_doubtful": false,
    "remaining_seconds": 1142
  }
}
```

#### 4) Selesaikan Ujian & Hitung Rapor
`POST /api/exams/sessions/{session_id}/finish` *(Bearer Token)*

Mengunci sesi ujian, menghitung skor TWK/TIU/TKP dari bobot database di dalam `DB::transaction()`, mengevaluasi **Passing Grade KepmenPANRB No. 674 Tahun 2026** sesuai `formasi_target` user (`umum`: TWK >= 65, TIU >= 80, TKP >= 166; `cumlaude`: TIU >= 85 & Total >= 311; `disabilitas`: TIU >= 60 & Total >= 286), serta memperbarui `xp_points`, `current_streak`, dan `league_tier`.

**Response (`200 OK`):**
```json
{
  "success": true,
  "message": "Ujian berhasil diselesaikan. Rapor hasil telah diterbitkan.",
  "data": {
    "session": {
      "id": 10,
      "package_id": 1,
      "started_at": "2026-12-03T15:56:00+07:00",
      "expires_at": "2026-12-03T16:16:00+07:00",
      "finished_at": "2026-12-03T16:05:10+07:00",
      "remaining_seconds": 0,
      "score_twk": 25,
      "score_tiu": 25,
      "score_tkp": 23,
      "total_score": 73,
      "is_passed": false
    },
    "package": {
      "id": 1,
      "title": "Tryout Gratis Simulasi SKD CPNS 2026 (Sampel 15 Soal)",
      "type": "mini_quiz",
      "duration_minutes": 20,
      "is_free": true
    },
    "scores": {
      "twk": 25,
      "tiu": 25,
      "tkp": 23,
      "total": 73
    },
    "passing_grade": {
      "formasi_target": "umum",
      "is_passed": false,
      "thresholds": {
        "twk": 65,
        "tiu": 80,
        "tkp": 166
      },
      "subtests": {
        "twk": { "score": 25, "min": 65, "passed": false },
        "tiu": { "score": 25, "min": 80, "passed": false },
        "tkp": { "score": 23, "min": 166, "passed": false },
        "total": { "score": 73, "min": null, "passed": false }
      }
    },
    "topic_breakdown": [
      {
        "category": "TWK",
        "sub_category": "Empat Konsensus Kebangsaan",
        "total_questions": 1,
        "answered_count": 1,
        "achieved_score": 5,
        "max_score": 5,
        "accuracy_percentage": 100
      }
    ],
    "gamification": {
      "xp_earned": 32,
      "total_xp": 182,
      "current_streak": 3,
      "league_tier": "perunggu"
    }
  }
}
```

---

### D. Pembahasan & Crowd-Verification

#### 1) Pembahasan Lengkap Ujian
`GET /api/exams/sessions/{session_id}/review` *(Bearer Token — hanya dapat diakses setelah `finished_at` terisi, jika belum akan mengembalikan `403`)*

**Response (`200 OK`):**
```json
{
  "success": true,
  "message": "Pembahasan soal berhasil diambil.",
  "data": {
    "session": {
      "id": 10,
      "package_id": 1,
      "started_at": "2026-12-03T15:56:00+07:00",
      "expires_at": "2026-12-03T16:16:00+07:00",
      "finished_at": "2026-12-03T16:05:10+07:00",
      "remaining_seconds": 0,
      "score_twk": 25,
      "score_tiu": 25,
      "score_tkp": 23,
      "total_score": 73,
      "is_passed": false
    },
    "passing_grade": {
      "formasi_target": "umum",
      "is_passed": false,
      "thresholds": { "twk": 65, "tiu": 80, "tkp": 166 },
      "subtests": {
        "twk": { "score": 25, "min": 65, "passed": false },
        "tiu": { "score": 25, "min": 80, "passed": false },
        "tkp": { "score": 23, "min": 166, "passed": false },
        "total": { "score": 73, "min": null, "passed": false }
      }
    },
    "topic_breakdown": [
      {
        "category": "TWK",
        "sub_category": "Empat Konsensus Kebangsaan",
        "total_questions": 1,
        "answered_count": 1,
        "achieved_score": 5,
        "max_score": 5,
        "accuracy_percentage": 100
      }
    ],
    "questions": [
      {
        "id": 1,
        "category": "TWK",
        "sub_category": "Empat Konsensus Kebangsaan",
        "question_text": "Berdasarkan Pasal 1 ayat (3) Undang-Undang Dasar Negara Republik Indonesia Tahun 1945 hasil amandemen, ditegaskan secara eksplisit bahwa Negara Indonesia adalah negara...",
        "image_url": null,
        "explanation_text": "[CORE_ANSWER]\nPasal 1 ayat (3) UUD 1945 menegaskan Indonesia sebagai negara hukum (Opsi B).\n\n[STEP_BY_STEP]\n- Identifikasi ayat pada **Pasal 1 UUD 1945** setelah amandemen ketiga.\n- **Ayat (1)** mengatur negara kesatuan berbentuk republik, sedangkan **ayat (2)** mengatur kedaulatan rakyat.\n- **Ayat (3)** menegaskan bahwa Negara Indonesia adalah **negara hukum** (*rechtsstaat*).\n\n[DISTRACTOR_NOTES]\nOpsi A merupakan bunyi Pasal 1 ayat (1), Opsi C berasal dari Pasal 1 ayat (2), sedangkan Opsi D (federal) dan E keliru menurut konstitusi.\n\n[QUICK_TIP]\nHafalkan trias Pasal 1 UUD 1945 berurutan: Ayat 1 Kesatuan-Republik, Ayat 2 Kedaulatan Rakyat, Ayat 3 Negara Hukum.",
        "explanation_structured": {
          "core_answer": "Pasal 1 ayat (3) UUD 1945 menegaskan Indonesia sebagai negara hukum (Opsi B).",
          "step_by_step": [
            "Identifikasi ayat pada **Pasal 1 UUD 1945** setelah amandemen ketiga.",
            "**Ayat (1)** mengatur negara kesatuan berbentuk republik, sedangkan **ayat (2)** mengatur kedaulatan rakyat.",
            "**Ayat (3)** menegaskan bahwa Negara Indonesia adalah **negara hukum** (*rechtsstaat*)."
          ],
          "distractor_notes": "Opsi A merupakan bunyi Pasal 1 ayat (1), Opsi C berasal dari Pasal 1 ayat (2), sedangkan Opsi D (federal) dan E keliru menurut konstitusi.",
          "quick_tip": "Hafalkan trias Pasal 1 UUD 1945 berurutan: Ayat 1 Kesatuan-Republik, Ayat 2 Kedaulatan Rakyat, Ayat 3 Negara Hukum."
        },
        "legal_reference": "Pasal 1 ayat (3) UUD NRI Tahun 1945",
        "youtube_video_id": null,
        "user_answer": {
          "selected_option_id": 2,
          "is_doubtful": false,
          "earned_score": 5
        },
        "options": [
          {
            "id": 1,
            "option_label": "A",
            "option_text": "Kesatuan yang berbentuk republik",
            "image_url": null,
            "score_weight": 0,
            "is_max_score": false
          },
          {
            "id": 2,
            "option_label": "B",
            "option_text": "Hukum",
            "image_url": null,
            "score_weight": 5,
            "is_max_score": true
          }
        ]
      }
    ]
  }
}
```

#### 2) Lapor Soal Keliru (Crowd-Verification)
`POST /api/questions/{question_id}/report` *(Bearer Token)*

**Request Body:**
```json
{
  "reason": "Terdapat kesalahan ketik pada pasal rujukan di bagian pembahasan."
}
```

**Response (`201 Created`):**
```json
{
  "success": true,
  "message": "Laporan soal berhasil dikirim dan akan ditinjau oleh tim QA.",
  "data": {
    "id": 1,
    "user_id": 2,
    "question_id": 1,
    "reason": "Terdapat kesalahan ketik pada pasal rujukan di bagian pembahasan.",
    "status": "open",
    "created_at": "2026-12-03T16:08:00+07:00"
  }
}
```
