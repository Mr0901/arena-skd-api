<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\TryoutPackage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class TryoutSampleSeeder extends Seeder
{
    /**
     * Seed 1 paket Tryout Gratis berisi 15 contoh soal SKD (5 TWK, 5 TIU, 5 TKP)
     * sesuai standar KepmenPANRB Nomor 674 Tahun 2026.
     */
    public function run(): void
    {
        DB::transaction(function () {
            $package = TryoutPackage::updateOrCreate(
                ['title' => 'Tryout Gratis Simulasi SKD CPNS 2026 (Sampel 15 Soal)'],
                [
                    'description' => 'Paket tryout gratis berstandar KepmenPANRB No. 674 Tahun 2026 yang mencakup 5 soal TWK, 5 soal TIU, dan 5 soal TKP lengkap dengan pembahasan, dasar hukum, dan pembobotan resmi BKN.',
                    'type' => 'mini_quiz',
                    'duration_minutes' => 20,
                    'is_free' => true,
                    'price' => 0,
                    'start_at' => null,
                    'end_at' => null,
                    'is_active' => true,
                ]
            );

            // Hindari duplikasi soal jika seeder dijalankan ulang tanpa migrate:fresh
            $package->questions()->forceDelete();

            foreach ($this->sampleQuestions() as $item) {
                $this->assertValidOptionWeights($item['category'], $item['options']);

                $question = Question::create([
                    'tryout_package_id' => $package->id,
                    'category' => $item['category'],
                    'sub_category' => $item['sub_category'],
                    'question_text' => $item['question_text'],
                    'image_path' => null,
                    'explanation_text' => $item['explanation_text'],
                    'legal_reference' => $item['legal_reference'],
                    'youtube_video_id' => $item['youtube_video_id'] ?? null,
                    'status' => 'published',
                ]);

                foreach ($item['options'] as $option) {
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'option_label' => $option['label'],
                        'option_text' => $option['text'],
                        'image_path' => null,
                        'score_weight' => $option['weight'],
                    ]);
                }
            }
        });
    }

    /**
     * Validasi ketat bobot nilai sesuai standar KepmenPANRB No. 674 Tahun 2026.
     *
     * @param  array<int, array{label: string, text: string, weight: int}>  $options
     */
    private function assertValidOptionWeights(string $category, array $options): void
    {
        if (count($options) !== 5) {
            throw new RuntimeException("Soal {$category} wajib memiliki tepat 5 opsi (A-E).");
        }

        $weights = array_column($options, 'weight');
        sort($weights);

        if (in_array($category, ['TWK', 'TIU'], true)) {
            if ($weights !== [0, 0, 0, 0, 5]) {
                throw new RuntimeException("Soal {$category} wajib memiliki tepat 1 opsi bernilai 5 dan 4 opsi bernilai 0.");
            }

            return;
        }

        if ($category === 'TKP' && $weights !== [1, 2, 3, 4, 5]) {
            throw new RuntimeException('Soal TKP wajib memiliki bobot unik 1, 2, 3, 4, dan 5.');
        }
    }

    /**
     * Daftar 15 soal asli standar KepmenPANRB No. 674 Tahun 2026 (5 TWK, 5 TIU, 5 TKP).
     *
     * @return array<int, array<string, mixed>>
     */
    private function sampleQuestions(): array
    {
        return [
            // =========================================================================
            // TWK (5 SOAL) — Bobot: Benar = 5, Salah = 0
            // =========================================================================
            [
                'category' => 'TWK',
                'sub_category' => 'Empat Konsensus Kebangsaan',
                'question_text' => 'Berdasarkan Pasal 1 ayat (3) Undang-Undang Dasar Negara Republik Indonesia Tahun 1945 hasil amandemen, ditegaskan secara eksplisit bahwa Negara Indonesia adalah negara...',
                'legal_reference' => 'Pasal 1 ayat (3) UUD NRI Tahun 1945',
                'explanation_text' => 'Pasal 1 UUD NRI Tahun 1945 memuat tiga ketentuan fundamental: ayat (1) menyatakan Negara Indonesia ialah Negara Kesatuan, yang berbentuk Republik; ayat (2) menyatakan kedaulatan berada di tangan rakyat dan dilaksanakan menurut UUD; dan ayat (3) menegaskan bahwa Negara Indonesia adalah negara hukum (rechtsstaat).',
                'options' => [
                    ['label' => 'A', 'text' => 'Kesatuan yang berbentuk republik', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Hukum', 'weight' => 5],
                    ['label' => 'C', 'text' => 'Berkedaulatan rakyat', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Federal yang demokratis', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Konstitusional berdasarkan asas kekeluargaan', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Nasionalisme',
                'question_text' => 'Organisasi pergerakan nasional pertama di Indonesia yang berdiri pada 20 Mei 1908 dengan struktur organisasi modern dan memelopori kebangkitan kesadaran berbangsa melalui kemajuan pendidikan serta kebudayaan adalah...',
                'legal_reference' => 'Keppres Nomor 316 Tahun 1959 tentang Hari Kebangkitan Nasional',
                'explanation_text' => 'Budi Utomo didirikan oleh dr. Soetomo dan para mahasiswa STOVIA atas gagasan dr. Wahidin Sudirohusodo pada 20 Mei 1908. Tanggal berdirinya Budi Utomo ditetapkan sebagai Hari Kebangkitan Nasional karena menjadi tonggak awal organisasi modern di Indonesia.',
                'options' => [
                    ['label' => 'A', 'text' => 'Sarekat Islam', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Indische Partij', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Budi Utomo', 'weight' => 5],
                    ['label' => 'D', 'text' => 'Perhimpunan Indonesia', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Taman Siswa', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Integritas',
                'question_text' => 'Seorang Pejabat Pembuat Komitmen (PPK) menolak pemberian parsel hari raya senilai Rp3.500.000 dari salah satu penyedia barang yang sedang mengikuti proses tender di instansinya. Sikap pejabat tersebut mencerminkan nilai integritas serta kepatuhan terhadap larangan...',
                'legal_reference' => 'Pasal 12B UU Nomor 20 Tahun 2001 tentang Pemberantasan Tindak Pidana Korupsi',
                'explanation_text' => 'Pemberian dalam arti luas (termasuk uang, barang, parsel, atau fasilitas) kepada pegawai negeri atau penyelenggara negara yang berhubungan dengan jabatannya dan berlawanan dengan kewajiban atau tugasnya merupakan gratifikasi. Penolakan tersebut merupakan bentuk pencegahan tindak pidana korupsi.',
                'options' => [
                    ['label' => 'A', 'text' => 'Penggelapan dalam jabatan', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Pemerasan administratif', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Gratifikasi yang berhubungan dengan jabatan', 'weight' => 5],
                    ['label' => 'D', 'text' => 'Perbuatan curang pemborong', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Benturan kepentingan keluarga', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Bela Negara',
                'question_text' => 'Mengacu pada Pasal 27 ayat (3) UUD NRI Tahun 1945 dan Undang-Undang Nomor 23 Tahun 2019 tentang Pengelolaan Sumber Daya Nasional untuk Pertahanan Negara, keikutsertaan warga negara dalam usaha bela negara diselenggarakan melalui berbagai jalur berikut, KECUALI...',
                'legal_reference' => 'Pasal 6 ayat (2) UU Nomor 23 Tahun 2019 tentang PSDN untuk Pertahanan Negara',
                'explanation_text' => 'Pasal 6 ayat (2) UU Nomor 23 Tahun 2019 menyebutkan 4 jalur keikutsertaan warga negara dalam usaha bela negara: (1) pendidikan kewarganegaraan, (2) pelatihan dasar kemiliteran secara wajib, (3) pengabdian sebagai prajurit TNI secara sukarela atau wajib, dan (4) pengabdian sesuai dengan profesi. Pembentukan milisi sipil bersenjata di luar sistem pertahanan negara bukan jalur bela negara yang sah.',
                'options' => [
                    ['label' => 'A', 'text' => 'Pendidikan kewarganegaraan', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Pelatihan dasar kemiliteran secara wajib', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Pengabdian sebagai prajurit Tentara Nasional Indonesia secara sukarela atau secara wajib', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Pengabdian sesuai dengan profesi', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Pembentukan milisi sipil bersenjata di luar sistem pertahanan negara', 'weight' => 5],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Bahasa Indonesia',
                'question_text' => 'Manakah di antara kalimat berikut yang penulisannya sesuai dengan Ejaan Bahasa Indonesia yang Disempurnakan (EYD) Edisi V dan kaidah kalimat efektif?',
                'legal_reference' => 'Keputusan Kepala Badan Pengembangan dan Pembinaan Bahasa Nomor 0424/I/BS.00.01/2022 (EYD Edisi V)',
                'explanation_text' => 'Opsi C benar dan efektif karena memiliki struktur S-P-O-K yang jelas serta penulisan gabungan kata berimbuhan apitan "mempertanggungjawabkan" ditulis serangkai. Opsi A mengandung pleonasme ("para peserta-peserta"); opsi B memiliki konjungsi ganda ("meskipun... namun"); opsi D tidak memiliki subjek akibat kata depan "dalam"; opsi E memakai bentuk tidak baku ("analisa" seharusnya "analisis", "kwalitas" seharusnya "kualitas").',
                'options' => [
                    ['label' => 'A', 'text' => 'Para peserta-peserta seleksi CPNS diwajibkan membawa kartu ujian asli.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Meskipun hujan deras mengguyur kota, namun upacara peringatan tetap berlangsung khidmat.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Semua pegawai negeri sipil harus mempertanggungjawabkan kinerja masing-masing secara transparan.', 'weight' => 5],
                    ['label' => 'D', 'text' => 'Dalam rapat koordinasi tersebut membahas strategi peningkatan kualitas pelayanan publik.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Analisa mendalam diperlukan untuk menentukan kwalitas data kepegawaian nasional.', 'weight' => 0],
                ],
            ],

            // =========================================================================
            // TIU (5 SOAL) — Bobot: Benar = 5, Salah = 0
            // =========================================================================
            [
                'category' => 'TIU',
                'sub_category' => 'Verbal - Silogisme',
                'question_text' => 'Semua aparatur sipil negara wajib menjunjung tinggi netralitas. Sebagian peserta diklat kepemimpinan adalah aparatur sipil negara. Simpulan yang paling tepat berdasarkan kedua premis tersebut adalah...',
                'legal_reference' => 'Logika Deduktif Kategorial (Silogisme)',
                'explanation_text' => 'Premis 1: Semua A adalah B (ASN -> wajib menjunjung netralitas). Premis 2: Sebagian C adalah A (Peserta diklat -> ASN). Karena premis kedua bersifat partikular (sebagian), kesimpulan yang sah juga bersifat partikular: "Sebagian peserta diklat kepemimpinan wajib menjunjung tinggi netralitas."',
                'options' => [
                    ['label' => 'A', 'text' => 'Semua peserta diklat kepemimpinan wajib menjunjung tinggi netralitas.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Sebagian peserta diklat kepemimpinan wajib menjunjung tinggi netralitas.', 'weight' => 5],
                    ['label' => 'C', 'text' => 'Semua yang menjunjung tinggi netralitas adalah peserta diklat kepemimpinan.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Tidak ada peserta diklat kepemimpinan yang menjadi aparatur sipil negara.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Sebagian aparatur sipil negara tidak wajib menjunjung tinggi netralitas.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Verbal - Penalaran Analitis',
                'question_text' => 'Lima peserta SKD—Andi, Bima, Citra, Dika, dan Eka—duduk berjajar di lima kursi bernomor 1 sampai 5 dari kiri ke kanan. Diketahui: (1) Citra duduk tepat di sebelah kiri Eka; (2) Andi duduk di kursi nomor 1; (3) Dika tidak duduk bersebelahan dengan Bima; (4) Bima duduk di kursi nomor 2. Di kursi nomor berapakah Citra duduk?',
                'legal_reference' => 'Penalaran Analitis Urutan Posisi',
                'explanation_text' => 'Dari syarat (2) dan (4), kursi 1 ditempati Andi dan kursi 2 ditempati Bima. Kursi tersisa adalah 3, 4, dan 5 untuk Citra, Dika, dan Eka. Karena Dika tidak bersebelahan dengan Bima (kursi 2), maka Dika tidak boleh di kursi 3. Selain itu, Citra harus tepat di sebelah kiri Eka. Jika (Citra, Eka) menempati (4, 5), Dika terpaksa di kursi 3 (bersebelahan dengan Bima), sehingga salah. Maka satu-satunya susunan yang memenuhi seluruh syarat adalah: 1-Andi, 2-Bima, 3-Citra, 4-Eka, 5-Dika. Jadi Citra duduk di kursi nomor 3.',
                'options' => [
                    ['label' => 'A', 'text' => 'Kursi nomor 1', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Kursi nomor 2', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Kursi nomor 3', 'weight' => 5],
                    ['label' => 'D', 'text' => 'Kursi nomor 4', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Kursi nomor 5', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Numerik - Deret Angka',
                'question_text' => 'Tentukan angka yang tepat untuk melengkapi pola deret berikut: 3, 6, 11, 18, 27, 38, ...',
                'legal_reference' => 'Pola Barisan Bertingkat (Selisih Bilangan Ganjil Berurutan)',
                'explanation_text' => 'Selisih antar suku berurutan bertambah secara teratur mengikuti bilangan ganjil: 3 (+3) -> 6 (+5) -> 11 (+7) -> 18 (+9) -> 27 (+11) -> 38 (+13) -> 51. Pola ini juga sesuai dengan rumus suku ke-n: Un = n^2 + 2, sehingga U7 = 7^2 + 2 = 49 + 2 = 51.',
                'options' => [
                    ['label' => 'A', 'text' => '47', 'weight' => 0],
                    ['label' => 'B', 'text' => '49', 'weight' => 0],
                    ['label' => 'C', 'text' => '51', 'weight' => 5],
                    ['label' => 'D', 'text' => '53', 'weight' => 0],
                    ['label' => 'E', 'text' => '55', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Numerik - Berhitung Cepat',
                'question_text' => 'Hasil dari 0,375 x 64 + (3/5) x 45 - 12 adalah...',
                'legal_reference' => 'Konversi Pecahan Istimewa dan Operasi Hitung Campuran',
                'explanation_text' => 'Ubah 0,375 menjadi pecahan biasa 3/8. Maka (3/8) x 64 = 3 x 8 = 24. Selanjutnya (3/5) x 45 = 3 x 9 = 27. Hasil akhirnya adalah 24 + 27 - 12 = 51 - 12 = 39.',
                'options' => [
                    ['label' => 'A', 'text' => '35', 'weight' => 0],
                    ['label' => 'B', 'text' => '37', 'weight' => 0],
                    ['label' => 'C', 'text' => '39', 'weight' => 5],
                    ['label' => 'D', 'text' => '41', 'weight' => 0],
                    ['label' => 'E', 'text' => '43', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Numerik - Perbandingan Kuantitatif',
                'question_text' => 'Sebuah proyek digitalisasi arsip dapat diselesaikan oleh 12 pegawai dalam waktu 20 hari. Jika pimpinan menargetkan proyek tersebut selesai dalam waktu 15 hari dengan kecepatan kerja tiap pegawai sama, berapakah jumlah tambahan pegawai yang dibutuhkan?',
                'legal_reference' => 'Rumus Perbandingan Berbalik Nilai (P1 x W1 = P2 x W2)',
                'explanation_text' => 'Semakin sedikit waktu yang tersedia, semakin banyak pegawai yang dibutuhkan (perbandingan berbalik nilai). Total beban kerja = 12 x 20 = 240 orang-hari. Untuk 15 hari, total pegawai yang diperlukan = 240 / 15 = 16 orang. Karena sudah ada 12 pegawai, tambahan pegawai yang dibutuhkan adalah 16 - 12 = 4 orang.',
                'options' => [
                    ['label' => 'A', 'text' => '3 orang', 'weight' => 0],
                    ['label' => 'B', 'text' => '4 orang', 'weight' => 5],
                    ['label' => 'C', 'text' => '6 orang', 'weight' => 0],
                    ['label' => 'D', 'text' => '15 orang', 'weight' => 0],
                    ['label' => 'E', 'text' => '16 orang', 'weight' => 0],
                ],
            ],

            // =========================================================================
            // TKP (5 SOAL) — Bobot berjenjang unik: 5, 4, 3, 2, 1
            // =========================================================================
            [
                'category' => 'TKP',
                'sub_category' => 'Pelayanan Publik',
                'question_text' => 'Antrean loket layanan administrasi kependudukan sedang sangat padat. Tiba-tiba seorang warga lanjut usia datang mendekati meja verifikasi Anda dan tampak kebingungan mengisi formulir pendaftaran digital. Sebagai petugas layanan, tindakan yang paling tepat Anda lakukan adalah...',
                'legal_reference' => 'UU Nomor 25 Tahun 2009 tentang Pelayanan Publik (Asas Fasilitas & Perlakuan Khusus Kelompok Rentan)',
                'explanation_text' => 'Pelayanan publik yang prima mengedepankan keramahan, empati, dan perlakuan khusus bagi kelompok rentan (lansia) tanpa mengorbankan ketertiban antrean pengguna layanan lainnya. Mengarahkan ke layanan prioritas atau membantu secara sigap tanpa mengganggu alur antrean mencerminkan nilai Berorientasi Pelayanan tertinggi (skor 5).',
                'options' => [
                    ['label' => 'A', 'text' => 'Mengarahkan lansia tersebut ke petugas layanan prioritas atau membantunya mengisi formulir secara ramah tanpa mengabaikan ketertiban antrean yang berjalan.', 'weight' => 5],
                    ['label' => 'B', 'text' => 'Meminta lansia tersebut membaca papan petunjuk pengisian formulir yang sudah terpasang di ruang tunggu agar lebih mandiri.', 'weight' => 2],
                    ['label' => 'C', 'text' => 'Menghentikan sementara seluruh antrean loket selama 15 menit khusus untuk mengisikan formulir lansia tersebut dari awal hingga selesai.', 'weight' => 3],
                    ['label' => 'D', 'text' => 'Meminta keluarga atau pendamping yang ikut bersamanya untuk membantu mengisi formulir terlebih dahulu sebelum kembali mengantre.', 'weight' => 4],
                    ['label' => 'E', 'text' => 'Mengatakan bahwa pengisian formulir bukan tugas loket verifikasi dan memintanya kembali saat suasana ruang tunggu sepi.', 'weight' => 1],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Jejaring Kerja',
                'question_text' => 'Anda ditugaskan dalam tim kerja lintas bidang untuk menyusun laporan kinerja tahunan. Salah satu rekan dari bidang lain belum mengirimkan data dukung padahal tenggat pengumpulan tinggal dua hari karena adanya kendala teknis di unitnya. Sikap Anda yang paling tepat adalah...',
                'legal_reference' => 'Nilai Dasar ASN BerAKHLAK: Kolaboratif dan Harmonis',
                'explanation_text' => 'Aspek Jejaring Kerja menilai kemampuan membangun kerja sama dan sinergi lintas unit untuk mencapai tujuan bersama. Menghubungi secara konstruktif, memahami kendala, dan menawarkan bantuan koordinasi (skor 5) jauh lebih efektif dibandingkan sekadar menunggu pasif atau langsung menyalahkan rekan kerja.',
                'options' => [
                    ['label' => 'A', 'text' => 'Segera menghubunginya dengan komunikasi yang konstruktif, menanyakan kendala spesifiknya, dan menawarkan bantuan koordinasi agar data segera rampung bersama.', 'weight' => 5],
                    ['label' => 'B', 'text' => 'Melaporkan keterlambatan tersebut langsung kepada pimpinan agar pimpinan memberikan teguran resmi kepada bidang yang bersangkutan.', 'weight' => 2],
                    ['label' => 'C', 'text' => 'Mengingatkan kembali di grup koordinasi mengenai tenggat waktu yang disepakati serta memantau progresnya secara berkala.', 'weight' => 4],
                    ['label' => 'D', 'text' => 'Menyelesaikan bagian laporan unit sendiri terlebih dahulu sambil menunggu kiriman data dari bidang tersebut hingga batas akhir.', 'weight' => 3],
                    ['label' => 'E', 'text' => 'Mengosongkan data bidang tersebut dan menyerahkan laporan apa adanya karena kendala itu berada di luar tanggung jawab unit Anda.', 'weight' => 1],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Sosial Budaya',
                'question_text' => 'Anda ditempatkan di unit pelayanan daerah baru yang memiliki adat istiadat dan bahasa daerah berbeda dari daerah asal Anda. Saat menghadiri rapat koordinasi bersama perangkat desa, beberapa tokoh masyarakat menyampaikan aspirasi menggunakan bahasa daerah setempat yang belum Anda kuasai. Sikap Anda...',
                'legal_reference' => 'Nilai Dasar ASN BerAKHLAK: Adaptif dan Harmonis dalam Masyarakat Majemuk',
                'explanation_text' => 'Aspek Sosial Budaya mengukur kepekaan, penghormatan, dan kemampuan beradaptasi dalam masyarakat majemuk. Tetap menghormati jalannya forum, meminta bantuan penerjemahan secara santun, serta berinisiatif mempelajari bahasa dan budaya lokal menunjukkan adaptabilitas dan penghormatan tertinggi (skor 5).',
                'options' => [
                    ['label' => 'A', 'text' => 'Mendengarkan dengan penuh hormat, meminta izin secara sopan untuk dibantu penerjemahan poin pentingnya, serta mulai mempelajari bahasa dan budaya setempat.', 'weight' => 5],
                    ['label' => 'B', 'text' => 'Tetap mendengarkan hingga rapat selesai lalu menanyakan ringkasan hasil pembicaraan kepada rekan kerja lokal setelah acara berakhir.', 'weight' => 4],
                    ['label' => 'C', 'text' => 'Meminta panitia rapat mewajibkan seluruh tokoh masyarakat berbicara bahasa Indonesia sepenuhnya tanpa pengecualian.', 'weight' => 2],
                    ['label' => 'D', 'text' => 'Mengikuti rapat seperlunya saja karena merasa pembicaraan para tokoh masyarakat tersebut sulit diikuti.', 'weight' => 1],
                    ['label' => 'E', 'text' => 'Mencatat bagian yang disampaikan dalam bahasa Indonesia saja sambil menyesuaikan diri pada pertemuan berikutnya.', 'weight' => 3],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Teknologi Informasi dan Komunikasi',
                'question_text' => 'Instansi Anda baru saja menerapkan sistem persuratan elektronik (e-Office) guna menggantikan disposisi kertas, namun beberapa pegawai senior di ruangan Anda kesulitan mengoperasikannya dan berniat tetap memakai surat manual. Tindakan Anda yang paling tepat adalah...',
                'legal_reference' => 'Perpres Nomor 95 Tahun 2018 tentang Sistem Pemerintahan Berbasis Elektronik (SPBE)',
                'explanation_text' => 'Aspek TIK menilai kesiapan beradaptasi dengan transformasi digital sekaligus kemampuan membantu lingkungan kerja berkolaborasi memanfaatkannya. Mengajak dan mendampingi secara sabar disertai panduan ringkas yang mudah diikuti (skor 5) mendorong adopsi teknologi secara inklusif.',
                'options' => [
                    ['label' => 'A', 'text' => 'Mengajak dan mendampingi rekan senior mempraktikkan langkah dasar e-Office secara sabar serta membagikan panduan ringkas bergambar yang mudah diikuti.', 'weight' => 5],
                    ['label' => 'B', 'text' => 'Menawarkan diri untuk sesekali membantu memproses surat mereka di aplikasi saat mereka menghadapi situasi mendesak.', 'weight' => 3],
                    ['label' => 'C', 'text' => 'Menyarankan mereka mengikuti jadwal bimbingan teknis ulang dari tim IT sambil memberi contoh penggunaan dasar di waktu luang.', 'weight' => 4],
                    ['label' => 'D', 'text' => 'Membiarkan mereka tetap memakai surat manual karena memaklumi keterbatasan usia dalam beradaptasi dengan teknologi.', 'weight' => 1],
                    ['label' => 'E', 'text' => 'Meminta mereka membaca buku panduan resmi aplikasi dari tim pengembang secara mandiri hingga terbiasa.', 'weight' => 2],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Anti Radikalisme',
                'question_text' => 'Dalam sebuah grup percakapan internal rekan kerja, seseorang membagikan tautan artikel provokatif yang menyudutkan kelompok agama tertentu dan mengajak anggota grup menolak kebijakan toleransi pemerintah. Sebagai seorang ASN, sikap Anda adalah...',
                'legal_reference' => 'SKB Menteri tentang Penanganan Radikalisme ASN & UU Nomor 20 Tahun 2023 tentang ASN',
                'explanation_text' => 'Aspek Anti Radikalisme menilai keteguhan sikap dalam menjaga persatuan bangsa, menolak ujaran kebencian/intoleransi, dan bertindak sesuai prosedur. Menghentikan penyebaran, memberikan klarifikasi objektif secara santun, serta melaporkannya melalui saluran resmi (skor 5) menunjukkan komitmen kebangsaan dan pencegahan radikalisme yang tepat.',
                'options' => [
                    ['label' => 'A', 'text' => 'Tidak menyebarkan tautan tersebut, menyampaikan klarifikasi objektif dan santun bahwa konten tersebut bertentangan dengan nilai kebangsaan ASN, serta melaporkannya ke atasan atau admin grup sesuai prosedur.', 'weight' => 5],
                    ['label' => 'B', 'text' => 'Segera mengingatkan di grup agar tidak membahas topik bernuansa SARA karena melanggar etika komunikasi pegawai.', 'weight' => 4],
                    ['label' => 'C', 'text' => 'Mengabaikan pesan tersebut lalu langsung keluar dari grup percakapan tanpa memberikan tanggapan apa pun.', 'weight' => 2],
                    ['label' => 'D', 'text' => 'Membaca sekilas tanpa berkomentar dan tetap berfokus pada informasi pekerjaan saja.', 'weight' => 3],
                    ['label' => 'E', 'text' => 'Ikut meneruskan artikel tersebut ke grup lain untuk menanyakan kebenaran isinya kepada teman di luar instansi.', 'weight' => 1],
                ],
            ],
        ];
    }
}
