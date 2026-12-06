<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\TryoutPackage;
use App\Services\QuestionValidationService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BatchSoalSkdSeeder extends Seeder
{
    /**
     * Tambahkan 35 soal HOTS SKD CPNS baru (10 TWK, 10 TIU, 15 TKP) berstatus 'published'
     * ke paket Tryout Gratis yang sudah ada tanpa menghapus data pengguna maupun soal lama.
     */
    public function run(): void
    {
        $validationService = app(QuestionValidationService::class);

        DB::transaction(function () use ($validationService): void {
            $package = TryoutPackage::query()
                ->where('is_free', true)
                ->where('is_active', true)
                ->orderBy('id')
                ->firstOrFail();

            foreach ($this->batchQuestions() as $item) {
                $formattedForValidation = array_map(
                    static fn (array $opt): array => ['score_weight' => $opt['weight']],
                    $item['options']
                );
                $validationService->validateOptionWeights($item['category'], $formattedForValidation);

                $alreadyExists = Question::query()
                    ->where('tryout_package_id', $package->id)
                    ->where('question_text', $item['question_text'])
                    ->exists();

                if ($alreadyExists) {
                    continue;
                }

                $question = Question::create([
                    'tryout_package_id' => $package->id,
                    'category' => $item['category'],
                    'sub_category' => $item['sub_category'],
                    'question_text' => $item['question_text'],
                    'image_path' => null,
                    'explanation_text' => $item['explanation_text'],
                    'legal_reference' => $item['legal_reference'],
                    'youtube_video_id' => null,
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
     * 35 Soal HOTS SKD CPNS (10 TWK, 10 TIU, 15 TKP) sesuai standar KepmenPANRB No. 674 Tahun 2026.
     *
     * @return array<int, array<string, mixed>>
     */
    private function batchQuestions(): array
    {
        return [
            // =====================================================================
            // 10 SOAL TWK HOTS — Bobot tepat 5 (benar) dan 0 (salah)
            // =====================================================================
            [
                'category' => 'TWK',
                'sub_category' => 'Nasionalisme',
                'question_text' => 'Di tengah membanjirnya produk impor berharga murah pada platform lokapasar, sejumlah pelaku UMKM lokal berkolaborasi dengan pemerintah daerah meningkatkan standar mutu kemasan dan memanfaatkan pemasaran digital agar berdaya saing, sementara masyarakat memprioritaskan pembelian produk dalam negeri yang berkualitas. Nilai nasionalisme modern yang tercermin dalam fenomena tersebut adalah...',
                'legal_reference' => 'Pasal 33 UUD NRI Tahun 1945 & Indikator Nasionalisme KepmenPANRB No. 674 Tahun 2026',
                'explanation_text' => 'Langkah 1: Identifikasi inti masalah, yakni persaingan pasar global yang dihadapi UMKM lokal. Langkah 2: Perhatikan respons kolaboratif produsen (meningkatkan mutu) dan konsumen (memilih produk nasional). Langkah 3: Sikap ini bukan chauvinisme atau penolakan perdagangan luar negeri, melainkan wujud cinta tanah air yang memperkuat kemandirian ekonomi dan daya saing bangsa (Opsi C).',
                'options' => [
                    ['label' => 'A', 'text' => 'Chauvinisme ekonomi dengan menolak seluruh kerja sama perdagangan internasional.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Primordialisme kedaerahan yang hanya mengakui keunggulan produk dari satu suku.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Cinta tanah air yang diwujudkan melalui kemandirian ekonomi bangsa dan daya saing produk nasional.', 'weight' => 5],
                    ['label' => 'D', 'text' => 'Etnosentrisme konsumen yang mengabaikan standar mutu demi sentimen golongan.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Proteksionisme ekstrem dengan melarang seluruh warga menggunakan barang buatan luar negeri.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Nasionalisme',
                'question_text' => 'Deklarasi Djuanda pada 13 Desember 1957 merupakan tonggak strategis nasionalisme maritim Indonesia yang mengubah konsepsi laut teritorial menjadi Negara Kepulauan (Archipelagic State). Pengaruh paling mendasar dari perjuangan diplomasi deklarasi tersebut setelah diakui dalam UNCLOS 1982 adalah...',
                'legal_reference' => 'Deklarasi Djuanda 1957, UU Nomor 17 Tahun 1985 (UNCLOS 1982), & Pasal 25A UUD NRI Tahun 1945',
                'explanation_text' => 'Langkah 1: Sebelum Deklarasi Djuanda, aturan kolonial menetapkan laut teritorial 3 mil dari garis pantai tiap pulau sehingga laut di antara pulau menjadi laut bebas. Langkah 2: Deklarasi Djuanda menarik garis pangkal lurus dari titik terluar pulau-pulau terluar. Langkah 3: Setelah diratifikasi UNCLOS 1982, perairan di antara pulau-pulau Indonesia diakui sebagai wilayah kedaulatan NKRI yang menyatukan darat dan laut (Opsi D).',
                'options' => [
                    ['label' => 'A', 'text' => 'Menutup seluruh alur pelayaran kapal asing secara mutlak tanpa mengakui hak lintas damai.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Mempersempit wilayah Zona Ekonomi Eksklusif Indonesia menjadi maksimal 12 mil laut.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Menghapus seluruh perjanjian batas landas kontinen dengan negara tetangga di Asia Tenggara.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Laut di antara pulau-pulau Indonesia diakui sebagai wilayah kedaulatan NKRI yang menyatukan daratan dan lautan secara utuh.', 'weight' => 5],
                    ['label' => 'E', 'text' => 'Menyerahkan pengelolaan seluruh selat strategis internasional di Nusantara kepada otoritas PBB.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Integritas',
                'question_text' => 'Seorang ketua panitia pengadaan barang dan jasa di suatu kementerian mengetahui bahwa perusahaan milik adik kandungnya lolos tahap prakualifikasi lelang pengadaan server senilai Rp2,4 miliar. Agar integritas dan objektivitas tetap terjaga sesuai tata kelola pemerintahan yang baik, tindakan paling tepat yang harus dilakukan pejabat tersebut adalah...',
                'legal_reference' => 'Pasal 5 huruf k UU Nomor 20 Tahun 2023 tentang ASN & Perpres Nomor 16 Tahun 2018 jo. Perpres Nomor 12 Tahun 2021',
                'explanation_text' => 'Langkah 1: Adanya hubungan keluarga inti dengan peserta tender menimbulkan benturan kepentingan (conflict of interest). Langkah 2: Pejabat tidak boleh menggugurkan peserta secara sepihak tanpa dasar hukum ataupun tetap memimpin lelang. Langkah 3: Prosedur integritas yang tepat adalah menyatakan benturan kepentingan secara tertulis kepada pimpinan dan mengundurkan diri dari kepanitiaan paket tersebut (Opsi B).',
                'options' => [
                    ['label' => 'A', 'text' => 'Tetap memimpin proses lelang secara diam-diam sepanjang ia berjanji menilai sesuai spesifikasi teknis.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Menyatakan adanya benturan kepentingan secara tertulis kepada pimpinan dan mengundurkan diri dari kepanitiaan lelang paket tersebut.', 'weight' => 5],
                    ['label' => 'C', 'text' => 'Langsung menggugurkan perusahaan adiknya sebelum tahap evaluasi administrasi tanpa berita acara.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Melanjutkan proses evaluasi hingga penetapan pemenang baru kemudian melaporkan hubungan keluarga ke inspektorat.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Meminta adiknya menaikkan harga penawaran di atas HPS agar gugur secara alami tanpa kecurigaan.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Integritas',
                'question_text' => 'Seorang auditor internal menemukan bukti kuat adanya rekayasa kuitansi perjalanan dinas fiktif oleh kepala bagian keuangan di instansinya. Rekan kerjanya menyarankan agar masalah tersebut diselesaikan secara kekeluargaan demi menjaga citra instansi. Sikap yang mencerminkan integritas tinggi seorang ASN adalah...',
                'legal_reference' => 'UU Nomor 20 Tahun 2023 tentang ASN (Nilai Dasar Akuntabel) & PP Nomor 94 Tahun 2021 tentang Disiplin PNS',
                'explanation_text' => 'Langkah 1: Manipulasi kuitansi fiktif merupakan pelanggaran integritas dan berpotensi menjadi tindak pidana korupsi yang merugikan keuangan negara. Langkah 2: Penyelesaian kekeluargaan secara tertutup maupun menyebarkannya ke media sosial tidak sesuai koridor hukum. Langkah 3: Auditor wajib menyusun laporan objektif berbasis bukti melalui jalur pengawasan resmi/whistleblowing internal (Opsi E).',
                'options' => [
                    ['label' => 'A', 'text' => 'Menyetujui penyelesaian secara kekeluargaan selama uang negara dikembalikan tanpa dibuatkan berita acara audit.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Mengunggah foto bukti kuitansi fiktif tersebut ke media sosial pribadi agar mendapat perhatian publik.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Menyimpan temuan tersebut sebagai arsip pribadi tanpa dicantumkan dalam laporan resmi audit.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Meminta kepala bagian keuangan mengalihkan sisa anggaran perjalanan dinas untuk kegiatan unit lain.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Tetap menyusun laporan hasil audit secara objektif berbasis bukti dan menyampaikannya melalui saluran pengawasan resmi.', 'weight' => 5],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Bela Negara',
                'question_text' => 'Serangan siber berupa penyanderaan data (ransomware) terhadap sistem layanan kependudukan elektronik merupakan ancaman nir-militer yang dapat melumpuhkan pelayanan publik dan membahayakan kedaulatan data nasional. Bentuk pengamalan bela negara paling relevan yang wajib dilakukan oleh seorang ASN pranata komputer untuk menghadapi ancaman tersebut adalah...',
                'legal_reference' => 'Pasal 27 ayat (3) UUD NRI Tahun 1945 & Pasal 6 ayat (2) huruf d UU Nomor 23 Tahun 2019 tentang PSDN',
                'explanation_text' => 'Langkah 1: Berdasarkan UU No. 23 Tahun 2019 Pasal 6 ayat (2) huruf d, salah satu jalur bela negara warga sipil adalah pengabdian sesuai dengan profesi. Langkah 2: Ancaman siber ditangkal dengan kompetensi teknis pengamanan sistem, bukan senjata fisik atau menghentikan digitalisasi. Langkah 3: Penerapan enkripsi, audit kerentanan, dan kepatuhan standar keamanan informasi merupakan wujud bela negara sesuai profesi (Opsi A).',
                'options' => [
                    ['label' => 'A', 'text' => 'Memperkuat ketahanan siber instansi melalui penerapan enkripsi data, audit kerentanan berkala, dan kepatuhan standar keamanan informasi.', 'weight' => 5],
                    ['label' => 'B', 'text' => 'Mengundurkan diri dari jabatan fungsional teknis untuk mengikuti operasi militer tempur di perbatasan darat.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Menutup seluruh layanan berbasis internet instansi dan kembali ke pencatatan manual secara permanen.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Menyerahkan hak akses penuh basis data kependudukan kepada vendor asing tanpa perjanjian kerahasiaan.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Melakukan serangan siber balasan secara sepihak terhadap situs layanan publik di negara lain.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Bela Negara',
                'question_text' => 'Pembangunan infrastruktur konektivitas tol laut, pelabuhan, dan jaringan telekomunikasi di wilayah tertinggal, terdepan, dan terluar (3T) merupakan bagian dari strategi bela negara serta ketahanan nasional. Alasan konstitusional utama yang mendasari kebijakan tersebut adalah...',
                'legal_reference' => 'Pasal 25A dan Pasal 30 UUD NRI Tahun 1945 serta Konsepsi Wawasan Nusantara',
                'explanation_text' => 'Langkah 1: Wilayah 3T merupakan beranda depan NKRI yang rentan terhadap disparitas ekonomi dan pengaruh eksternal. Langkah 2: Konektivitas mempercepat distribusi logistik sehingga menekan kesenjangan harga antarwilayah. Langkah 3: Pemerataan pembangunan tersebut memperkokoh integrasi sosial, ekonomi, dan pertahanan NKRI sebagai satu kesatuan (Opsi D).',
                'options' => [
                    ['label' => 'A', 'text' => 'Memusatkan seluruh aktivitas industri manufaktur nasional di Pulau Jawa agar biaya logistik lebih hemat.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Membuka wilayah perbatasan sebagai kawasan bebas hukum nasional bagi kapal niaga asing.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Menggantikan seluruh kewenangan pemerintah daerah di wilayah perbatasan dengan komando militer.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Menekan kesenjangan antarwilayah serta memperkokoh integrasi sosial, ekonomi, dan pertahanan di seluruh wilayah NKRI.', 'weight' => 5],
                    ['label' => 'E', 'text' => 'Membatasi mobilitas penduduk antarpulau demi mempermudah pengawasan keamanan nasional.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Empat Konsensus Kebangsaan',
                'question_text' => 'Berdasarkan ketentuan Pasal 8 ayat (3) Undang-Undang Dasar Negara Republik Indonesia Tahun 1945, apabila Presiden dan Wakil Presiden mangkat, berhenti, diberhentikan, atau tidak dapat melakukan kewajibannya dalam masa jabatannya secara bersamaan, maka pelaksana tugas kepresidenan sebelum MPR memilih penggantinya adalah...',
                'legal_reference' => 'Pasal 8 ayat (3) UUD NRI Tahun 1945',
                'explanation_text' => 'Langkah 1: Rujuk langsung naskah UUD NRI Tahun 1945 hasil amandemen tentang kekosongan jabatan Presiden dan Wakil Presiden secara bersamaan. Langkah 2: Pasal 8 ayat (3) menetapkan tiga menteri kunci bidang kedaulatan dan keamanan dalam negeri sebagai pelaksana tugas kolektif. Langkah 3: Ketiga menteri tersebut adalah Menteri Luar Negeri, Menteri Dalam Negeri, dan Menteri Pertahanan secara bersama-sama (Opsi C).',
                'options' => [
                    ['label' => 'A', 'text' => 'Ketua MPR, Ketua DPR, dan Ketua DPD secara bersama-sama.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Ketua Mahkamah Agung, Ketua Mahkamah Konstitusi, dan Jaksa Agung secara bersama-sama.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Menteri Luar Negeri, Menteri Dalam Negeri, dan Menteri Pertahanan secara bersama-sama.', 'weight' => 5],
                    ['label' => 'D', 'text' => 'Menteri Sekretaris Negara, Menteri Keuangan, dan Panglima TNI secara bersama-sama.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Ketua MPR bersama Pimpinan Komisi I Dewan Perwakilan Rakyat.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Empat Konsensus Kebangsaan',
                'question_text' => 'Pasal 7C UUD NRI Tahun 1945 menegaskan bahwa Presiden tidak dapat membekukan dan/atau membubarkan Dewan Perwakilan Rakyat, sementara Pasal 7A–7B mengatur bahwa pemberhentian Presiden oleh MPR hanya dapat dilakukan atas usul DPR setelah melalui putusan hukum Mahkamah Konstitusi. Desain ketatanegaraan tersebut mencerminkan prinsip...',
                'legal_reference' => 'Pasal 7A, Pasal 7B, dan Pasal 7C UUD NRI Tahun 1945',
                'explanation_text' => 'Langkah 1: Presiden dan DPR memiliki kedudukan sejajar karena sama-sama dipilih langsung oleh rakyat (ciri sistem presidensial). Langkah 2: Presiden tidak dapat membubarkan DPR, dan DPR tidak dapat menjatuhkan Presiden hanya karena alasan politik tanpa putusan hukum MK. Langkah 3: Mekanisme ini menegakkan sistem presidensial dengan prinsip saling mengawasi dan mengimbangi atau checks and balances (Opsi B).',
                'options' => [
                    ['label' => 'A', 'text' => 'Sistem pemerintahan parlementer dengan supremasi mutlak di tangan parlemen.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Sistem pemerintahan presidensial dengan mekanisme saling mengawasi dan mengimbangi (checks and balances) antarlembaga negara.', 'weight' => 5],
                    ['label' => 'C', 'text' => 'Kedudukan MPR sebagai lembaga tertinggi negara yang membawahi kekuasaan yudikatif.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Sistem presidensial absolut di mana eksekutif tidak tunduk pada pengawasan konstitusional.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Pemisahan kekuasaan kaku tanpa adanya mekanisme pengawasan lintas cabang kekuasaan.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Bahasa Indonesia',
                'question_text' => 'Cermati kalimat-kalimat berikut ini. Kalimat manakah yang penulisan kata serapan, pemakaian huruf kapital, dan tanda bacanya paling tepat sesuai Ejaan Bahasa Indonesia yang Disempurnakan (EYD) Edisi V?',
                'legal_reference' => 'Keputusan Kepala Badan Pengembangan dan Pembinaan Bahasa Nomor 0424/I/BS.00.01/2022 (EYD Edisi V)',
                'explanation_text' => 'Langkah 1: Periksa setiap opsi terhadap kaidah EYD V. Opsi B salah karena "kabupaten" dan "selasa" seharusnya ditulis kapital ("Kabupaten Semarang", "Selasa"). Opsi C salah karena pleonasme "agar supaya" dan kata asing "on-line" tidak dimiringkan/tidak memakai "daring". Opsi D salah pada kata tidak baku "efektifitas" (seharusnya "efektivitas") dan "kwalitas" (seharusnya "kualitas"). Opsi E salah karena menyisipkan koma antara subjek dan predikat. Langkah 2: Opsi A tepat seluruhnya dalam penulisan nama undang-undang, tanda koma setelah keterangan awal, dan kata baku "profesionalisme".',
                'options' => [
                    ['label' => 'A', 'text' => 'Berdasarkan Undang-Undang Nomor 20 Tahun 2023, setiap ASN wajib memiliki integritas, akuntabilitas, serta profesionalisme dalam melayani masyarakat.', 'weight' => 5],
                    ['label' => 'B', 'text' => 'Gubernur Jawa Tengah menghadiri rapat koordinasi di kabupaten Semarang pada hari selasa kemarin.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Para pegawai diimbau agar supaya segera mengunggah dokumen kepegawaian secara on-line sebelum akhir bulan.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Sistem Pemerintahan Berbasis Elektronik bertujuan untuk meningkatkan efektifitas dan kwalitas layanan publik.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Rapat evaluasi kinerja tersebut, dipimpin langsung oleh sekretaris jenderal kementerian.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Bahasa Indonesia',
                'question_text' => 'Perhatikan kutipan paragraf berikut: "Digitalisasi arsip kepegawaian mempercepat proses verifikasi berkas kenaikan pangkat hingga 60 persen. Selain memangkas penggunaan kertas, sistem ini juga memudahkan pelacakan riwayat mutasi pegawai secara akurat. Namun demikian, keberhasilan transformasi tersebut tetap bergantung pada kedisiplinan operator dalam memutakhirkan data secara berkala." Kesalahan kebahasaan yang terdapat dalam paragraf tersebut menurut kaidah EYD V dan kalimat efektif adalah...',
                'legal_reference' => 'EYD Edisi V & Tata Bahasa Baku Bahasa Indonesia (Konjungsi Antarkalimat)',
                'explanation_text' => 'Langkah 1: Verifikasi seluruh unsur kebahasaan paragraf. Penulisan "60 persen" sudah baku, kata berimbuhan "memutakhirkan" (me- + mutakhir + -kan) sudah benar, dan preposisi "bergantung pada" sudah tepat. Langkah 2: Ungkapan "Namun demikian," pada awal kalimat ketiga bersifat rancu/pleonastis karena "Namun" tidak digabungkan dengan "demikian". Bentuk baku konjungsi antarkalimat adalah "Namun," atau "Meskipun demikian," (Opsi D).',
                'options' => [
                    ['label' => 'A', 'text' => 'Penulisan "60 persen" pada kalimat pertama tidak baku karena wajib ditulis dengan simbol "60%".', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Kata "memutakhirkan" pada kalimat ketiga tidak baku karena seharusnya ditulis "memmutakhirkan".', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Frasa "bergantung pada" pada kalimat ketiga tidak tepat karena seharusnya menggunakan bentuk "tergantung dari".', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Penggunaan penghubung antarkalimat "Namun demikian" pada kalimat ketiga tidak baku karena seharusnya ditulis "Namun," atau "Meskipun demikian,".', 'weight' => 5],
                    ['label' => 'E', 'text' => 'Kata "menggunakan" pada kalimat kedua tidak efektif karena seharusnya diganti kata "memakai".', 'weight' => 0],
                ],
            ],

            // =====================================================================
            // 10 SOAL TIU HOTS — Bobot tepat 5 (benar) dan 0 (salah)
            // =====================================================================
            [
                'category' => 'TIU',
                'sub_category' => 'Verbal - Silogisme',
                'question_text' => 'Semua peserta yang lolos tahap Seleksi Kompetensi Dasar (SKD) berhak mengikuti ujian Seleksi Kompetensi Bidang (SKB). Sebagian pendaftar formasi analis kebijakan tidak berhak mengikuti ujian SKB. Simpulan yang paling sah berdasarkan kedua premis tersebut adalah...',
                'legal_reference' => 'Logika Deduktif (Silogisme Kategorial & Kontraposisi Modus Tollens)',
                'explanation_text' => 'Langkah 1: Premis 1 berbentuk implikasi universal: Jika Lolos SKD, maka Berhak SKB. Kontraposisinya yang ekuivalen adalah: Jika TIDAK Berhak SKB, maka TIDAK Lolos SKD. Langkah 2: Premis 2 menyatakan sebagian pendaftar analis kebijakan TIDAK Berhak SKB. Langkah 3: Dengan menggabungkan kontraposisi dan premis partikular tersebut, disimpulkan bahwa sebagian pendaftar formasi analis kebijakan tidak lolos tahap SKD (Opsi B).',
                'options' => [
                    ['label' => 'A', 'text' => 'Semua pendaftar formasi analis kebijakan tidak lolos tahap SKD.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Sebagian pendaftar formasi analis kebijakan tidak lolos tahap SKD.', 'weight' => 5],
                    ['label' => 'C', 'text' => 'Semua peserta yang berhak mengikuti ujian SKB adalah pendaftar formasi analis kebijakan.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Sebagian peserta yang lolos tahap SKD tidak berhak mengikuti ujian SKB.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Tidak ada pendaftar formasi analis kebijakan yang lolos tahap SKD.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Verbal - Silogisme',
                'question_text' => 'Jika seorang pelamar terlambat mengunggah surat pernyataan bermeterai atau tidak memenuhi batas usia minimal, maka pelamar tersebut dinyatakan tidak memenuhi syarat (TMS) seleksi administrasi. Diketahui bahwa Sinta lolos seleksi administrasi (tidak dinyatakan TMS). Simpulan yang pasti benar mengenai Sinta adalah...',
                'legal_reference' => 'Hukum De Morgan & Modus Tollens: ~(P v Q) <=> (~P ^ ~Q)',
                'explanation_text' => 'Langkah 1: Misalkan P = terlambat mengunggah surat, Q = tidak memenuhi batas usia, dan R = dinyatakan TMS. Premis 1: (P atau Q) -> R. Langkah 2: Premis 2 menyatakan Sinta tidak dinyatakan TMS (~R). Berdasarkan Modus Tollens, maka ~(P atau Q) bernilai benar. Langkah 3: Menurut Hukum De Morgan, ~(P atau Q) ekuivalen dengan (~P dan ~Q), yakni Sinta tidak terlambat mengunggah surat pernyataan bermeterai DAN memenuhi batas usia minimal (Opsi C).',
                'options' => [
                    ['label' => 'A', 'text' => 'Sinta tidak terlambat mengunggah surat pernyataan bermeterai, tetapi belum tentu memenuhi batas usia minimal.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Sinta memenuhi batas usia minimal meskipun terlambat mengunggah surat pernyataan bermeterai.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Sinta tidak terlambat mengunggah surat pernyataan bermeterai dan memenuhi batas usia minimal.', 'weight' => 5],
                    ['label' => 'D', 'text' => 'Sinta terlambat mengunggah surat pernyataan bermeterai atau tidak memenuhi batas usia minimal.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Jika Sinta memenuhi batas usia minimal, ia pasti dinyatakan TMS seleksi administrasi.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Verbal - Penalaran Analitis',
                'question_text' => 'Enam sesi wawancara SKB (P, Q, R, S, T, dan U) dijadwalkan berurutan pada slot ke-1 sampai ke-6 dengan ketentuan: (1) Q dijadwalkan tepat sebelum S; (2) T berada pada slot ke-5; (3) P dijadwalkan lebih awal daripada U, dan di antara P dan U terdapat tepat 2 sesi lain; (4) R hanya dapat dijadwalkan pada slot ke-1 atau slot ke-6. Siapakah yang dijadwalkan pada slot ke-4?',
                'legal_reference' => 'Penalaran Analitis Penjadwalan Berurutan',
                'explanation_text' => 'Langkah 1: Dari syarat (2), slot 5 diisi T. Langkah 2: Dari syarat (3), pasangan (P, U) harus berjarak 3 slot (ada 2 sesi di antaranya) tanpa menempati slot 5, sehingga kemungkinannya hanya (1, 4) atau (3, 6). Langkah 3: Jika (P, U) = (3, 6), slot tersisa adalah 1, 2, 4. Karena Q harus tepat sebelum S (syarat 1), maka (Q, S) = (1, 2) sehingga R = 4; ini melanggar syarat (4) bahwa R harus di slot 1 atau 6. Langkah 4: Maka (P, U) wajib di (1, 4). Slot tersisa adalah 2, 3, 6, sehingga (Q, S) = (2, 3) dan R = 6. Susunan uniknya adalah 1-P, 2-Q, 3-S, 4-U, 5-T, 6-R. Jadi slot ke-4 diisi oleh U (Opsi D).',
                'options' => [
                    ['label' => 'A', 'text' => 'P', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Q', 'weight' => 0],
                    ['label' => 'C', 'text' => 'S', 'weight' => 0],
                    ['label' => 'D', 'text' => 'U', 'weight' => 5],
                    ['label' => 'E', 'text' => 'R', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Verbal - Penalaran Analitis',
                'question_text' => 'Lima peserta simulasi SKD—Fajar, Gita, Hadi, Intan, dan Joko—memperoleh total skor yang berbeda satu sama lain. Diketahui: (1) Skor Gita lebih tinggi daripada skor Fajar, tetapi lebih rendah daripada skor Intan; (2) Skor Joko lebih tinggi daripada skor Intan; (3) Skor Hadi lebih rendah daripada skor Fajar. Jika hanya tiga peserta dengan skor tertinggi yang lolos ke tahap berikutnya, peserta mana sajakah yang TIDAK lolos?',
                'legal_reference' => 'Penalaran Analitis Komparasi Urutan',
                'explanation_text' => 'Langkah 1: Dari syarat (1), diperoleh urutan Fajar < Gita < Intan. Langkah 2: Dari syarat (2), Intan < Joko sehingga menjadi Fajar < Gita < Intan < Joko. Langkah 3: Dari syarat (3), Hadi < Fajar sehingga urutan lengkap dari terendah ke tertinggi adalah Hadi < Fajar < Gita < Intan < Joko. Langkah 4: Tiga peserta tertinggi adalah Joko, Intan, dan Gita, maka dua peserta yang tidak lolos adalah Fajar dan Hadi (Opsi B).',
                'options' => [
                    ['label' => 'A', 'text' => 'Gita dan Fajar', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Fajar dan Hadi', 'weight' => 5],
                    ['label' => 'C', 'text' => 'Intan dan Hadi', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Gita dan Hadi', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Joko dan Intan', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Numerik - Deret Angka',
                'question_text' => 'Tentukan dua bilangan berikutnya yang tepat untuk melengkapi pola deret angka berikut: 4, 9, 8, 15, 16, 21, 32, 27, ..., ...',
                'legal_reference' => 'Pola Deret Larik Ganda (Alternating Sequence)',
                'explanation_text' => 'Langkah 1: Pisahkan barisan menjadi dua larik selang-seling. Langkah 2: Larik suku ganjil (posisi 1, 3, 5, 7, 9): 4, 8, 16, 32, ... memiliki pola dikali 2, sehingga suku ke-9 adalah 32 x 2 = 64. Langkah 3: Larik suku genap (posisi 2, 4, 6, 8, 10): 9, 15, 21, 27, ... memiliki pola ditambah 6, sehingga suku ke-10 adalah 27 + 6 = 33. Jadi jawabannya adalah 64, 33 (Opsi C).',
                'options' => [
                    ['label' => 'A', 'text' => '48, 33', 'weight' => 0],
                    ['label' => 'B', 'text' => '64, 31', 'weight' => 0],
                    ['label' => 'C', 'text' => '64, 33', 'weight' => 5],
                    ['label' => 'D', 'text' => '56, 33', 'weight' => 0],
                    ['label' => 'E', 'text' => '64, 35', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Numerik - Deret Angka',
                'question_text' => 'Tentukan angka yang tepat untuk melanjutkan barisan bilangan bertingkat berikut: 5, 7, 13, 25, 45, 75, ...',
                'legal_reference' => 'Barisan Aritmetika Bertingkat Dua',
                'explanation_text' => 'Langkah 1: Hitung selisih tingkat pertama antar suku: 7 - 5 = 2; 13 - 7 = 6; 25 - 13 = 12; 45 - 25 = 20; 75 - 45 = 30. Langkah 2: Hitung selisih tingkat kedua: 6 - 2 = 4; 12 - 6 = 6; 20 - 12 = 8; 30 - 20 = 10 (selalu bertambah 2). Langkah 3: Selisih tingkat kedua berikutnya adalah 10 + 2 = 12, sehingga selisih tingkat pertama berikutnya adalah 30 + 12 = 42. Langkah 4: Suku berikutnya adalah 75 + 42 = 117 (Opsi D).',
                'options' => [
                    ['label' => 'A', 'text' => '105', 'weight' => 0],
                    ['label' => 'B', 'text' => '112', 'weight' => 0],
                    ['label' => 'C', 'text' => '115', 'weight' => 0],
                    ['label' => 'D', 'text' => '117', 'weight' => 5],
                    ['label' => 'E', 'text' => '121', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Numerik - Perbandingan Kuantitatif',
                'question_text' => 'Diketahui bilangan x > 0 dan y > 0 memenuhi sistem persamaan 3x + 2y = 26 serta x - y = 2. Jika P = x^2 - y^2 dan Q = 30, manakah hubungan yang benar antara kuantitas P dan Q?',
                'legal_reference' => 'Sistem Persamaan Linear Dua Variabel & Identitas Aljabar (x^2 - y^2 = (x - y)(x + y))',
                'explanation_text' => 'Langkah 1: Dari x - y = 2 diperoleh x = y + 2. Langkah 2: Substitusikan ke 3x + 2y = 26 -> 3(y + 2) + 2y = 26 -> 5y + 6 = 26 -> 5y = 20 -> y = 4, sehingga x = 6. Langkah 3: Hitung P = x^2 - y^2 = 6^2 - 4^2 = 36 - 16 = 20 (atau (6 - 4)(6 + 4) = 2 x 10 = 20). Langkah 4: Bandingkan P = 20 dengan Q = 30, sehingga P < Q (Opsi B).',
                'options' => [
                    ['label' => 'A', 'text' => 'P > Q', 'weight' => 0],
                    ['label' => 'B', 'text' => 'P < Q', 'weight' => 5],
                    ['label' => 'C', 'text' => 'P = Q', 'weight' => 0],
                    ['label' => 'D', 'text' => 'P = 2Q', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Informasi yang diberikan tidak cukup untuk menentukan hubungan antara P dan Q.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Numerik - Perbandingan Kuantitatif',
                'question_text' => 'Harga awal sebuah perangkat komputer operasional sebelum diskon dan pajak adalah Rp10.000.000. Toko memberikan diskon sebesar 20%, kemudian total harga setelah diskon dikenakan Pajak Pertambahan Nilai (PPN) sebesar 11%. Jika P adalah harga akhir yang harus dibayar dan Q = Rp8.880.000, maka hubungan antara P dan Q adalah...',
                'legal_reference' => 'Aritmetika Sosial: Harga Akhir = Harga Awal x (1 - %Diskon) x (1 + %PPN)',
                'explanation_text' => 'Langkah 1: Hitung harga setelah diskon 20%: Rp10.000.000 x 80% = Rp8.000.000. Langkah 2: Hitung PPN 11% dari harga setelah diskon: 11% x Rp8.000.000 = Rp880.000. Langkah 3: Harga akhir P = Rp8.000.000 + Rp880.000 = Rp8.880.000. Langkah 4: Karena Q = Rp8.880.000, maka P = Q (Opsi C).',
                'options' => [
                    ['label' => 'A', 'text' => 'P > Q', 'weight' => 0],
                    ['label' => 'B', 'text' => 'P < Q', 'weight' => 0],
                    ['label' => 'C', 'text' => 'P = Q', 'weight' => 5],
                    ['label' => 'D', 'text' => 'P - Q = Rp110.000', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Hubungan P dan Q tidak dapat ditentukan.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Numerik - Soal Cerita',
                'question_text' => 'Seorang kurir dokumen berangkat dari Kantor Pusat menuju Kantor Wilayah pada pukul 07.30 WIB dengan kecepatan rata-rata 50 km/jam. Tiga puluh menit kemudian, seorang pegawai menyusul melalui rute yang sama menggunakan mobil dengan kecepatan rata-rata 70 km/jam. Pada pukul berapakah pegawai kedua tepat menyusul kurir tersebut?',
                'legal_reference' => 'Rumus Susul-Menyusul: Waktu Susul = Selisih Jarak Awal / (v2 - v1)',
                'explanation_text' => 'Langkah 1: Pegawai kedua berangkat 30 menit (0,5 jam) setelah pukul 07.30 WIB, yaitu pukul 08.00 WIB. Langkah 2: Pada pukul 08.00 WIB, kurir sudah menempuh jarak awal = 50 km/jam x 0,5 jam = 25 km. Langkah 3: Waktu menyusul = 25 km / (70 - 50) km/jam = 25 / 20 = 1,25 jam = 1 jam 15 menit. Langkah 4: Pukul 08.00 + 1 jam 15 menit = pukul 09.15 WIB (Opsi C).',
                'options' => [
                    ['label' => 'A', 'text' => '08.45 WIB', 'weight' => 0],
                    ['label' => 'B', 'text' => '09.00 WIB', 'weight' => 0],
                    ['label' => 'C', 'text' => '09.15 WIB', 'weight' => 5],
                    ['label' => 'D', 'text' => '09.30 WIB', 'weight' => 0],
                    ['label' => 'E', 'text' => '09.45 WIB', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Numerik - Soal Cerita',
                'question_text' => 'Sebuah proyek renovasi ruang pelayanan publik ditargetkan selesai dalam waktu 30 hari oleh 20 pekerja. Setelah bekerja selama 12 hari, pekerjaan terpaksa dihentikan selama 6 hari karena kendala pengiriman material. Agar proyek tetap selesai tepat waktu sesuai target awal, berapakah jumlah pekerja tambahan yang harus didatangkan?',
                'legal_reference' => 'Perbandingan Berbalik Nilai (Beban Kerja Total = Pekerja x Hari)',
                'explanation_text' => 'Langkah 1: Total beban kerja awal = 30 hari x 20 pekerja = 600 orang-hari. Langkah 2: Beban kerja yang telah diselesaikan selama 12 hari = 12 x 20 = 240 orang-hari, sehingga sisa beban kerja = 600 - 240 = 360 orang-hari. Langkah 3: Sisa waktu pengerjaan = 30 - 12 - 6 = 12 hari. Langkah 4: Total pekerja yang dibutuhkan = 360 / 12 = 30 pekerja. Langkah 5: Tambahan pekerja = 30 - 20 = 10 orang (Opsi C).',
                'options' => [
                    ['label' => 'A', 'text' => '6 orang', 'weight' => 0],
                    ['label' => 'B', 'text' => '8 orang', 'weight' => 0],
                    ['label' => 'C', 'text' => '10 orang', 'weight' => 5],
                    ['label' => 'D', 'text' => '15 orang', 'weight' => 0],
                    ['label' => 'E', 'text' => '30 orang', 'weight' => 0],
                ],
            ],

            // =====================================================================
            // 15 SOAL TKP HOTS — Bobot berjenjang unik 5, 4, 3, 2, 1
            // =====================================================================
            [
                'category' => 'TKP',
                'sub_category' => 'Pelayanan Publik',
                'question_text' => 'Seorang pemohon layanan perizinan berteriak kesal di depan loket Anda karena sistem antrean daring sempat mengalami gangguan sehingga berkasnya tertunda setengah jam. Di saat yang sama, banyak pemohon lain memperhatikan suasana loket. Sikap paling tepat yang Anda lakukan adalah...',
                'legal_reference' => 'Indikator TKP Pelayanan Publik: Keramahan, Pengendalian Emosi, dan Solusi Cepat (UU No. 25 Tahun 2009)',
                'explanation_text' => 'Pelayanan publik prima menuntut petugas tetap tenang, berempati, menjelaskan kondisi secara jujur, serta segera menghadirkan solusi alternatif yang terukur (bobot 5 di B). Mendengarkan dan mengarahkan ke meja pengaduan berada di bobot 4 (D), meminta menunggu tanpa solusi di bobot 3 (A), menyalahkan sistem pusat tanpa solusi di bobot 2 (E), dan menyuruh pulang di bobot 1 (C).',
                'options' => [
                    ['label' => 'A', 'text' => 'Meminta pemohon duduk kembali di ruang tunggu sampai jaringan sistem pulih agar datanya tidak gagal terinput.', 'weight' => 3],
                    ['label' => 'B', 'text' => 'Menenangkan pemohon dengan empati, memohon maaf atas ketidaknyamanan, menjelaskan kendala teknis secara transparan, dan segera membantu proses alternatif sesuai SOP.', 'weight' => 5],
                    ['label' => 'C', 'text' => 'Meminta pemohon tidak berbicara keras di loket serta menyuruhnya pulang dan datang kembali keesokan harinya.', 'weight' => 1],
                    ['label' => 'D', 'text' => 'Mendengarkan seluruh keluhannya dengan sabar lalu mengarahkannya ke meja pengaduan resmi agar segera dicatat petugas terkait.', 'weight' => 4],
                    ['label' => 'E', 'text' => 'Menjelaskan singkat bahwa gangguan server berasal dari kantor pusat sehingga sepenuhnya di luar kendali petugas loket.', 'weight' => 2],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Pelayanan Publik',
                'question_text' => 'Lima menit menjelang jam tutup loket pelayanan, seorang warga dari daerah pelosok datang tergesa-gesa menyerahkan berkas pengajuan layanan, namun terdapat satu dokumen pendukung yang belum terbawa. Sebagai petugas loket, tindakan Anda adalah...',
                'legal_reference' => 'Indikator TKP Pelayanan Publik: Berorientasi Pelayanan, Empati, dan Kemudahan Akses',
                'explanation_text' => 'ASN yang berorientasi pelayanan memberikan kemudahan maksimal tanpa melanggar aturan (bobot 5 di C): memverifikasi dokumen yang ada, mencatat kekurangannya secara jelas, dan memandu cara melengkapinya secara daring atau di kanal terdekat agar warga tidak menempuh perjalanan jauh sia-sia. Tetap melayani lalu memberi tahu kekurangan di bobot 4 (A), menitipkan catatan antrean besok di bobot 3 (E), langsung menyuruh pulang besok di bobot 2 (D), dan menutup kaku di bobot 1 (B).',
                'options' => [
                    ['label' => 'A', 'text' => 'Tetap memeriksa berkas yang dibawanya meski melewati jam tutup beberapa menit lalu memberitahukan dokumen yang perlu dibawa pada kunjungan berikutnya.', 'weight' => 4],
                    ['label' => 'B', 'text' => 'Menutup loket tepat waktu karena aturan jam kerja harus dijalankan secara kaku tanpa pengecualian.', 'weight' => 1],
                    ['label' => 'C', 'text' => 'Tetap memverifikasi dokumen yang sudah lengkap dengan ramah, mencatat rincian kekurangannya, dan memandu cara melengkapinya lewat layanan daring agar warga tidak kesulitan.', 'weight' => 5],
                    ['label' => 'D', 'text' => 'Menyampaikan bahwa loket sebentar lagi tutup dan menyarankannya kembali besok pagi dengan berkas lengkap.', 'weight' => 2],
                    ['label' => 'E', 'text' => 'Meminta petugas keamanan mencatat namanya agar besok mendapat prioritas antrean awal setelah berkasnya lengkap.', 'weight' => 3],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Pelayanan Publik',
                'question_text' => 'Saat melayani permohonan legalisasi dokumen yang sedang antre panjang, seorang pemohon menyelipkan amplop berisi uang "terima kasih" agar berkasnya didahulukan dari pemohon lain. Tindakan Anda yang paling tepat adalah...',
                'legal_reference' => 'Indikator TKP Pelayanan Publik & Integritas: Keadilan Layanan dan Bebas Pungutan Liar',
                'explanation_text' => 'Petugas wajib menolak gratifikasi/suap secara tegas namun santun sekaligus memberikan edukasi bahwa layanan bebas biaya di luar ketentuan resmi dan adil sesuai urutan antrean (bobot 5 di D). Menolak dan mengarahkan antrean tanpa edukasi di bobot 4 (B), mengembalikan diam-diam di bobot 3 (A), melempar ke rekan lain di bobot 2 (C), dan menerima uang di bobot 1 (E).',
                'options' => [
                    ['label' => 'A', 'text' => 'Mengembalikan amplop tersebut tanpa berkomentar agar tidak menyinggung perasaan pemohon.', 'weight' => 3],
                    ['label' => 'B', 'text' => 'Menolak pemberian tersebut dan memintanya mengambil nomor antrean reguler seperti warga lainnya.', 'weight' => 4],
                    ['label' => 'C', 'text' => 'Meminta rekan loket sebelah untuk memproses berkas pemohon tersebut agar Anda tidak terkena masalah.', 'weight' => 2],
                    ['label' => 'D', 'text' => 'Menolak amplop secara tegas namun santun, menjelaskan bahwa layanan diproses sesuai nomor antrean tanpa biaya tambahan, lalu melayaninya sesuai prosedur.', 'weight' => 5],
                    ['label' => 'E', 'text' => 'Menerima amplop tersebut sebagai bentuk ucapan terima kasih setelah seluruh berkasnya selesai dicetak.', 'weight' => 1],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Jejaring Kerja',
                'question_text' => 'Dalam rapat koordinasi tim lintas instansi untuk penyaluran bantuan sosial, terjadi perdebatan tajam mengenai metode validasi data penerima sehingga rapat hampir menemui jalan buntu. Sebagai perwakilan instansi yang hadir, sikap Anda adalah...',
                'legal_reference' => 'Indikator TKP Jejaring Kerja: Sinergi, Mediasi Konstruktif, dan Orientasi Tujuan Bersama',
                'explanation_text' => 'Kemampuan jejaring kerja terlihat saat mampu menjembatani perbedaan lintas instansi dengan pendekatan berbasis data dan solusi kolaboratif (bobot 5 di A). Mengusulkan pemungutan suara berbasis indikator di bobot 4 (C), menunda keputusan untuk kajian internal di bobot 3 (E), memaksakan usulan sendiri di bobot 2 (B), dan menyerah pasif di bobot 1 (D).',
                'options' => [
                    ['label' => 'A', 'text' => 'Memfasilitasi diskusi berbasis data dari tiap instansi, merangkum titik temu tujuan bersama, dan mengusulkan mekanisme kolaboratif yang memadukan keunggulan kedua pendekatan.', 'weight' => 5],
                    ['label' => 'B', 'text' => 'Tetap mempertahankan metode usulan instansi sendiri karena merasa paling memahami kondisi teknis di lapangan.', 'weight' => 2],
                    ['label' => 'C', 'text' => 'Mendengarkan argumen mitra dengan terbuka lalu mengusulkan pemungutan suara objektif berdasarkan indikator keberhasilan program.', 'weight' => 4],
                    ['label' => 'D', 'text' => 'Menyerahkan seluruh keputusan kepada instansi mitra agar rapat segera selesai tanpa perdebatan berkepanjangan.', 'weight' => 1],
                    ['label' => 'E', 'text' => 'Mengusulkan penundaan rapat agar masing-masing instansi mengkaji ulang usulan secara terpisah.', 'weight' => 3],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Jejaring Kerja',
                'question_text' => 'Seorang pegawai pindahan dari unit lain baru bergabung ke dalam tim proyek Anda dan tampak canggung serta kesulitan mengikuti ritme komunikasi tim. Tindakan terbaik yang Anda lakukan untuk menjaga efektivitas kerja sama tim adalah...',
                'legal_reference' => 'Indikator TKP Jejaring Kerja: Inklusivitas Tim dan Membangun Hubungan Kerja Efektif',
                'explanation_text' => 'Tindakan paling proaktif dalam jejaring kerja adalah menyambut, menjelaskan alur kerja secara terbuka, dan langsung melibatkannya dalam pembagian tugas sesuai keahlian (bobot 5 di E). Mengajaknya makan siang/berkenalan di bobot 4 (B), memberi dokumen panduan mandiri di bobot 3 (D), menunggu ia bertanya di bobot 2 (A), dan bersikap acuh di bobot 1 (C).',
                'options' => [
                    ['label' => 'A', 'text' => 'Menunggu ia bertanya terlebih dahulu apabila mengalami kendala selama pengerjaan proyek berlangsung.', 'weight' => 2],
                    ['label' => 'B', 'text' => 'Mengajaknya makan siang bersama dan memperkenalkannya kepada anggota tim agar ia lebih nyaman berkomunikasi.', 'weight' => 4],
                    ['label' => 'C', 'text' => 'Tetap berfokus menyelesaikan target pekerjaan pribadi karena adaptasi merupakan tanggung jawab masing-masing.', 'weight' => 1],
                    ['label' => 'D', 'text' => 'Mengirimkan dokumen panduan kerja tim kepadanya untuk dipelajari secara mandiri sebelum rapat berikutnya.', 'weight' => 3],
                    ['label' => 'E', 'text' => 'Berinisiatif menyapa, menjelaskan alur kerja tim secara terbuka, serta melibatkannya dalam pembagian tugas yang jelas sesuai keahliannya.', 'weight' => 5],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Jejaring Kerja',
                'question_text' => 'Mitra eksternal mengalami kesalahpahaman mengenai tenggat pengiriman laporan perkembangan kegiatan sehingga berpotensi menghambat peluncuran program bersama pekan depan. Sikap Anda yang paling tepat adalah...',
                'legal_reference' => 'Indikator TKP Jejaring Kerja: Komunikasi Lintas Pihak dan Mitigasi Risiko Bersama',
                'explanation_text' => 'Komunikasi proaktif langsung ke penanggung jawab mitra untuk menyamakan persepsi, menyusun jadwal penyesuaian bersama, serta melapor ke pimpinan adalah solusi tertinggi (bobot 5 di B). Mengirim surat pengingat resmi di bobot 4 (D), menyesuaikan sepihak tanpa koordinasi di bobot 3 (A), menunggu pasif hingga lewat batas waktu di bobot 2 (C), dan membatalkan kerja sama sepihak di bobot 1 (E).',
                'options' => [
                    ['label' => 'A', 'text' => 'Menyesuaikan jadwal internal tim sendiri tanpa berkoordinasi ulang dengan berasumsi mitra akan segera menyusul.', 'weight' => 3],
                    ['label' => 'B', 'text' => 'Segera menghubungi penanggung jawab mitra untuk menyamakan persepsi jadwal, menyusun linimasa penyesuaian bersama, dan melaporkan mitigasinya kepada pimpinan.', 'weight' => 5],
                    ['label' => 'C', 'text' => 'Menunggu konfirmasi dari pihak mitra hingga batas akhir pelaporan tiba baru kemudian memikirkan jalan keluarnya.', 'weight' => 2],
                    ['label' => 'D', 'text' => 'Mengirimkan surat pengingat resmi sesuai jadwal awal yang telah disepakati sambil menanyakan perkembangan kesiapan mitra.', 'weight' => 4],
                    ['label' => 'E', 'text' => 'Membatalkan kerja sama secara sepihak dan menyalahkan mitra atas ketidaksesuaian jadwal tersebut.', 'weight' => 1],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Sosial Budaya',
                'question_text' => 'Di wilayah penempatan Anda, terjadi perselisihan antarwarga mengenai penggunaan aula serbaguna desa untuk kegiatan keagamaan dan acara adat yang waktunya bertepatan. Sebagai aparatur pemerintah di wilayah tersebut, langkah paling bijak yang Anda ambil adalah...',
                'legal_reference' => 'Indikator TKP Sosial Budaya: Toleransi, Kepekaan Konflik, dan Harmoni Masyarakat Majemuk',
                'explanation_text' => 'Dialog inklusif bersama tokoh masyarakat dan kedua perwakilan dengan prinsip saling menghormati untuk menyepakati pembagian waktu atau lokasi alternatif merupakan penyelesaian paling harmonis (bobot 5 di C). Mendengar terpisah dan mengusulkan giliran di bobot 4 (A), melepas ke pengurus desa tanpa membantu mediasi di bobot 3 (E), memprioritaskan kelompok dominan di bobot 2 (D), dan melarang keduanya di bobot 1 (B).',
                'options' => [
                    ['label' => 'A', 'text' => 'Mendengarkan aspirasi kedua kelompok secara terpisah lalu mengusulkan jadwal bergantian berdasarkan urutan pengajuan tertulis.', 'weight' => 4],
                    ['label' => 'B', 'text' => 'Melarang kedua kegiatan tersebut dilaksanakan di aula desa agar tidak memicu keributan warga.', 'weight' => 1],
                    ['label' => 'C', 'text' => 'Mengajak tokoh masyarakat dan perwakilan kedua kelompok berdialog secara inklusif untuk menyepakati pembagian waktu atau alternatif lokasi yang adil.', 'weight' => 5],
                    ['label' => 'D', 'text' => 'Memberikan izin kepada kelompok yang jumlah warganya lebih besar di desa tersebut terlebih dahulu.', 'weight' => 2],
                    ['label' => 'E', 'text' => 'Menyerahkan pengaturan aula sepenuhnya kepada pengurus desa tanpa ikut memfasilitasi proses mediasi.', 'weight' => 3],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Sosial Budaya',
                'question_text' => 'Saat jam istirahat di ruang kerja, seorang rekan melontarkan candaan yang menyinggung stereotip suku tertentu terhadap rekan kerja lain yang berasal dari daerah tersebut. Sikap Anda yang paling tepat adalah...',
                'legal_reference' => 'Indikator TKP Sosial Budaya: Penghargaan terhadap Keberagaman & Etika Pergaulan ASN',
                'explanation_text' => 'Menegur secara santun dan elegan di tempat sekaligus menegaskan pentingnya penghormatan keberagaman menjaga marwah lingkungan kerja inklusif (bobot 5 di D). Mengingatkan empat mata setelah jam istirahat di bobot 4 (B), tidak ikut tertawa dan mengalihkan topik positif di bobot 3 (A), diam pasif di bobot 2 (C), dan ikut menimpali di bobot 1 (E).',
                'options' => [
                    ['label' => 'A', 'text' => 'Tidak ikut menertawakan candaan tersebut dan segera mengajak rekan yang disindir membahas topik pekerjaan.', 'weight' => 3],
                    ['label' => 'B', 'text' => 'Mengajak rekan yang bercanda berbicara empat mata setelah istirahat agar tidak lagi melontarkan lelucon bernuansa suku.', 'weight' => 4],
                    ['label' => 'C', 'text' => 'Berdiam diri saja karena menganggap ucapan itu sekadar gurauan antarrekan kerja yang sudah akrab.', 'weight' => 2],
                    ['label' => 'D', 'text' => 'Menegur secara santun dan elegan untuk menghentikan candaan tersebut serta mengingatkan pentingnya saling menghormati keberagaman di lingkungan ASN.', 'weight' => 5],
                    ['label' => 'E', 'text' => 'Ikut menimpali candaan tersebut agar suasana ruang istirahat tetap terasa cair.', 'weight' => 1],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Teknologi Informasi dan Komunikasi',
                'question_text' => 'Anda mengetahui bahwa seorang rekan kerja terbiasa mengirimkan berkas berisi data kependudukan warga yang sensitif melalui akun surel (email) pribadi dan jaringan Wi-Fi publik agar dapat mengerjakannya di kafe. Tindakan Anda yang paling tepat adalah...',
                'legal_reference' => 'Indikator TKP TIK: Keamanan Informasi dan Perlindungan Data Pribadi (UU No. 27 Tahun 2022)',
                'explanation_text' => 'Memberi edukasi persuasif mengenai risiko kebocoran data, memandu penggunaan jalur resmi terenkripsi (VPN/cloud kantor), dan mengusulkan sosialisasi keamanan siber adalah tindakan paling menyeluruh (bobot 5 di A). Menegur dan meminta menghapus salinan di email pribadi di bobot 4 (C), langsung melapor ke IT untuk memblokir di bobot 3 (E), mengingatkan sekilas soal Wi-Fi di bobot 2 (B), dan meniru kebiasaan tersebut di bobot 1 (D).',
                'options' => [
                    ['label' => 'A', 'text' => 'Mengingatkan risiko kebocoran data secara persuasif, memandunya memakai repositori resmi terenkripsi kantor, dan mengusulkan sosialisasi keamanan informasi unit.', 'weight' => 5],
                    ['label' => 'B', 'text' => 'Mengingatkan sekilas agar ia lebih berhati-hati apabila mengakses jaringan Wi-Fi publik di luar kantor.', 'weight' => 2],
                    ['label' => 'C', 'text' => 'Menegurnya secara langsung dan memintanya segera menghapus data warga dari akun email pribadinya lalu beralih ke sistem resmi instansi.', 'weight' => 4],
                    ['label' => 'D', 'text' => 'Mengikuti cara kerja yang sama saat sedang mengejar tenggat laporan di luar jam kantor.', 'weight' => 1],
                    ['label' => 'E', 'text' => 'Melaporkan kebiasaan tersebut ke tim IT agar seluruh akses pengiriman berkas ke luar jaringan kantor segera diblokir.', 'weight' => 3],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Teknologi Informasi dan Komunikasi',
                'question_text' => 'Teknologi perangkat lunak analisis data terbaru hadir dan berpotensi mempercepat penyusunan laporan bulanan unit Anda yang selama ini sering mengalami kesalahan hitung manual. Sikap Anda menghadapi pembaruan teknologi tersebut adalah...',
                'legal_reference' => 'Indikator TKP TIK & Nilai Adaptif ASN BerAKHLAK',
                'explanation_text' => 'ASN yang adaptif mempelajari teknologi baru dengan tetap mematuhi kebijakan privasi data instansi, membuat uji coba terverifikasi, lalu mengusulkannya dalam rapat tim (bobot 5 di E). Mengikuti pelatihan untuk pemeriksaan silang pribadi di bobot 4 (B), berdiskusi sambil menunggu arahan pimpinan di bobot 3 (D), bertahan pada cara manual di bobot 2 (A), dan mengunggah data rahasia ke layanan publik tanpa izin di bobot 1 (C).',
                'options' => [
                    ['label' => 'A', 'text' => 'Tetap menggunakan metode manual sepenuhnya karena cara lama sudah lebih akrab meskipun membutuhkan waktu lama.', 'weight' => 2],
                    ['label' => 'B', 'text' => 'Mengikuti pelatihan pemanfaatan perangkat analisis data modern dan menggunakannya untuk pengecekan silang akurasi laporan pribadi.', 'weight' => 4],
                    ['label' => 'C', 'text' => 'Langsung mengunggah seluruh data rahasia instansi ke layanan AI gratis di internet tanpa memeriksa keamanan datanya.', 'weight' => 1],
                    ['label' => 'D', 'text' => 'Berdiskusi dengan rekan sejawat mengenai manfaat teknologi tersebut sambil menunggu instruksi resmi dari pimpinan.', 'weight' => 3],
                    ['label' => 'E', 'text' => 'Mempelajari perangkat lunak tersebut dengan tetap mematuhi privasi data instansi, membuat purwarupa alur kerja terverifikasi, lalu mengusulkannya dalam rapat tim.', 'weight' => 5],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Profesionalisme',
                'question_text' => 'Atasan menugaskan Anda menyusun bahan paparan mendadak yang harus selesai sore ini, sementara pada hari yang sama Anda juga memiliki tugas rutin prioritas tinggi yang batas waktunya berakhir besok pagi. Tindakan paling profesional yang Anda lakukan adalah...',
                'legal_reference' => 'Indikator TKP Profesionalisme: Manajemen Prioritas, Komunikasi Terukur, dan Tanggung Jawab Kinerja',
                'explanation_text' => 'Profesionalisme tinggi ditunjukkan dengan sikap positif, pemetaan skala prioritas yang realistis, dan komunikasi yang jelas kepada atasan agar tugas mendadak dan prioritas utama sama-sama terjaga mutunya (bobot 5 di C). Mengerjakan tugas mendadak dulu lalu lembur terukur di bobot 4 (A), meminta bantuan rekan yang longgar di bobot 3 (D), mengerjakan tergesa-gesa tanpa komunikasi di bobot 2 (B), dan menolak tugas di bobot 1 (E).',
                'options' => [
                    ['label' => 'A', 'text' => 'Mengerjakan bahan paparan mendadak terlebih dahulu hingga tuntas lalu melanjutkan tugas rutin dengan waktu lembur terukur.', 'weight' => 4],
                    ['label' => 'B', 'text' => 'Mengerjakan kedua tugas secara bersamaan secara tergesa-gesa tanpa mengomunikasikan kepadatan tenggat kepada atasan.', 'weight' => 2],
                    ['label' => 'C', 'text' => 'Menerima tugas dengan sikap positif, memetakan skala prioritas serta estimasi waktu secara realistis, dan mengomunikasikannya kepada atasan agar keduanya terselesaikan optimal.', 'weight' => 5],
                    ['label' => 'D', 'text' => 'Meminta bantuan rekan tim yang beban kerjanya sedang longgar untuk membantu sebagian tugas rutin Anda.', 'weight' => 3],
                    ['label' => 'E', 'text' => 'Menolak tugas mendadak tersebut karena tidak tercantum dalam rencana kerja harian yang Anda susun di awal pekan.', 'weight' => 1],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Profesionalisme',
                'question_text' => 'Anda menyadari adanya kesalahan penulisan angka pagu anggaran pada draf laporan yang baru saja Anda kirimkan ke tim verifikasi keuangan. Sikap paling profesional yang wajib Anda ambil adalah...',
                'legal_reference' => 'Indikator TKP Profesionalisme & Nilai Dasar Akuntabel ASN',
                'explanation_text' => 'Mengakui kesalahan secara jujur kepada atasan dan tim verifikasi, mengirim revisi terverifikasi, serta mengevaluasi prosedur cek silang agar tidak terulang mencerminkan akuntabilitas penuh (bobot 5 di B). Menarik dan mengganti draf ke tim verifikasi di bobot 4 (E), memperbaiki hanya di arsip internal sambil menunggu koreksi di bobot 3 (A), menyalahkan unit pengirim data awal di bobot 2 (D), dan membiarkan kesalahan di bobot 1 (C).',
                'options' => [
                    ['label' => 'A', 'text' => 'Memperbaiki angka tersebut pada arsip internal lalu menunggu apakah tim verifikasi menemukan selisih angkanya.', 'weight' => 3],
                    ['label' => 'B', 'text' => 'Segera mengakui kekeliruan secara jujur kepada atasan dan tim verifikasi, mengirimkan data revisi terverifikasi, serta memperbaiki prosedur cek silang pribadi.', 'weight' => 5],
                    ['label' => 'C', 'text' => 'Membiarkan draf tersebut apa adanya karena menganggap selisih angkanya tidak terlalu signifikan.', 'weight' => 1],
                    ['label' => 'D', 'text' => 'Menyampaikan kepada atasan bahwa kesalahan angka terjadi akibat data awal dari bidang lain kurang jelas.', 'weight' => 2],
                    ['label' => 'E', 'text' => 'Segera menghubungi tim verifikasi untuk menarik kembali draf tersebut dan menggantinya dengan data revisi yang benar.', 'weight' => 4],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Profesionalisme',
                'question_text' => 'Menjelang pemilihan kepala daerah, seorang kenalan mengunggah ajakan mendukung pasangan calon tertentu di media sosial dan menandai (tag) akun pribadi Anda pada unggahan tersebut. Sebagai seorang ASN, tindakan yang paling tepat adalah...',
                'legal_reference' => 'Pasal 9 ayat (2) UU Nomor 20 Tahun 2023 tentang ASN & SKB Netralitas Pegawai ASN',
                'explanation_text' => 'ASN wajib menjaga netralitas di ruang fisik maupun ruang digital dengan tidak memberi dukungan/komentar berpihak, menghapus penandaan akun, dan menjaga etika publik (bobot 5 di D). Mengabaikan dan mengatur privasi tag di bobot 4 (A), membalas komentar panjang yang memicu debat di bobot 3 (C), memberi like untuk menghargai teman di bobot 2 (B), dan membagikan ulang unggahan di bobot 1 (E).',
                'options' => [
                    ['label' => 'A', 'text' => 'Mengabaikan unggahan tersebut serta mengatur privasi media sosial agar akun tidak sembarang ditandai dalam kampanye.', 'weight' => 4],
                    ['label' => 'B', 'text' => 'Memberikan tanda suka (like) sekadar untuk menghargai teman lama tanpa ikut menuliskan komentar dukungan.', 'weight' => 2],
                    ['label' => 'C', 'text' => 'Menuliskan balasan panjang di kolom komentar tersebut sehingga memicu perdebatan terbuka dengan warganet lain.', 'weight' => 3],
                    ['label' => 'D', 'text' => 'Tidak memberikan tanda suka maupun komentar berpihak, segera menghapus penandaan akun, dan menjaga sikap netral ASN di ruang digital sesuai peraturan.', 'weight' => 5],
                    ['label' => 'E', 'text' => 'Membagikan ulang unggahan tersebut ke lingkaran pertemanan karena dilakukan di luar jam kerja kantor.', 'weight' => 1],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Anti Radikalisme',
                'question_text' => 'Seorang rekan kerja baru secara terbuka sering menolak mengikuti upacara bendera dengan dalih bertentangan dengan paham kelompoknya, serta mulai mengajak rekan lain menjauhi penghormatan terhadap simbol-simbol negara. Sikap Anda yang paling tepat adalah...',
                'legal_reference' => 'SKB Menteri tentang Penanganan Radikalisme ASN & Nilai Dasar ASN Setia pada Pancasila dan UUD 1945',
                'explanation_text' => 'Penanganan indikasi radikalisme ASN memadukan pendekatan dialog persuasif tentang komitmen kebangsaan serta pelaporan berjenjang ke pimpinan/tim pembinaan pegawai sesuai prosedur (bobot 5 di A). Menasihati secara baik-baik tentang kewajiban konstitusional ASN di bobot 4 (C), langsung melapor presensi tanpa komunikasi di bobot 3 (E), menjauh pasif di bobot 2 (B), dan memakluminya di bobot 1 (D).',
                'options' => [
                    ['label' => 'A', 'text' => 'Mengajak berdialog persuasif mengenai komitmen kebangsaan ASN terhadap Pancasila dan UUD 1945 sekaligus melaporkan indikasi paham tersebut secara berjenjang kepada pimpinan.', 'weight' => 5],
                    ['label' => 'B', 'text' => 'Mengabaikan ajakannya dan memilih menjauhi rekan tersebut agar tidak terpengaruh pemikirannya.', 'weight' => 2],
                    ['label' => 'C', 'text' => 'Menasihatinya secara baik-baik bahwa menghormati simbol negara merupakan kewajiban konstitusional setiap ASN.', 'weight' => 4],
                    ['label' => 'D', 'text' => 'Memaklumi sikapnya sebagai bagian dari kebebasan berpendapat pribadi selama tugas administrasinya tetap selesai.', 'weight' => 1],
                    ['label' => 'E', 'text' => 'Melaporkan ketidakhadirannya pada upacara ke bagian kepegawaian sesuai daftar presensi tanpa mengajaknya berdiskusi.', 'weight' => 3],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Anti Radikalisme',
                'question_text' => 'Dalam sebuah forum diskusi daring pelatihan dasar CPNS, seorang peserta menyampaikan narasi bahwa ideologi Pancasila tidak lagi relevan dan mengajak peserta lain mendukung penggantian dasar negara. Sebagai sesama peserta, sikap Anda adalah...',
                'legal_reference' => 'Pasal 2 dan Pasal 4 UU Nomor 20 Tahun 2023 tentang ASN & Ketetapan MPR tentang Pancasila sebagai Dasar Negara',
                'explanation_text' => 'Peserta wajib menjaga komitmen ideologi negara secara aktif, menyampaikan sanggahan yang santun dan konstitusional, mengingatkan etika kebangsaan CPNS, dan melaporkannya kepada panitia/pengampu pelatihan (bobot 5 di B). Menegaskan komitmen Pancasila dan meminta moderator menertibkan forum di bobot 4 (D), diam di forum lalu melapor ke panitia di bobot 3 (A), keluar dari forum tanpa respons di bobot 2 (C), dan membenarkan sebagian argumennya di bobot 1 (E).',
                'options' => [
                    ['label' => 'A', 'text' => 'Tidak menanggapi di forum agar tidak memperpanjang perdebatan, lalu mencatatnya untuk dilaporkan kepada panitia pelatihan.', 'weight' => 3],
                    ['label' => 'B', 'text' => 'Menyampaikan sanggahan secara rasional, santun, dan konstitusional bahwa Pancasila merupakan konsensus final pemersatu bangsa serta melaporkannya kepada panitia pengampu.', 'weight' => 5],
                    ['label' => 'C', 'text' => 'Segera keluar dari ruang diskusi daring tersebut tanpa memberikan tanggapan apa pun.', 'weight' => 2],
                    ['label' => 'D', 'text' => 'Mengingatkan di forum bahwa seluruh peserta CPNS terikat komitmen setia pada Pancasila dan meminta moderator menertibkan topik diskusi.', 'weight' => 4],
                    ['label' => 'E', 'text' => 'Membenarkan sebagian argumen peserta tersebut dengan alasan keterbukaan wawasan ideologi.', 'weight' => 1],
                ],
            ],
        ];
    }
}
