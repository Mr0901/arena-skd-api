<?php

namespace Database\Seeders\Data;

/**
 * Pembahasan terstruktur 4 bagian untuk 20 soal TWK & TIU BatchSoalSkdSeeder.
 */
class PembahasanBatch1TwkTiuData
{
    /**
     * @return array<string, array{core_answer: string, step_by_step: list<string>, distractor_notes: string, quick_tip: string}>
     */
    public static function entries(): array
    {
        return [
            // 10 SOAL TWK
            'Di tengah membanjirnya produk impor berharga murah pada platform lokapasar, sejumlah pelaku UMKM lokal berkolaborasi dengan pemerintah daerah meningkatkan standar mutu kemasan dan memanfaatkan pemasaran digital agar berdaya saing, sementara masyarakat memprioritaskan pembelian produk dalam negeri yang berkualitas. Nilai nasionalisme modern yang tercermin dalam fenomena tersebut adalah...' => [
                'core_answer' => 'Peningkatan mutu UMKM dan cinta produk lokal mencerminkan nasionalisme ekonomi berdaya saing (Opsi C).',
                'step_by_step' => [
                    'Identifikasi tantangan utama: serbuan **produk impor murah** di lokapasar digital.',
                    'Respons kolaboratif berupa peningkatan **standar mutu**, **pemasaran digital**, dan pilihan konsumen pada **produk dalam negeri**.',
                    'Sikap tersebut mewujudkan cinta tanah air lewat **kemandirian ekonomi dan daya saing nasional** (**Opsi C**).',
                ],
                'distractor_notes' => 'Opsi A (chauvinisme) dan E (proteksionisme ekstrem) menolak hubungan internasional secara buta; Opsi B (primordialisme) dan D (etnosentrisme) berfokus pada sentimen sempit suku/golongan.',
                'quick_tip' => 'Bedakan nasionalisme sehat vs chauvinisme: nasionalisme memperkuat kualitas diri agar unggul bersaing, bukan menutup diri ekstrem.',
            ],
            'Deklarasi Djuanda pada 13 Desember 1957 merupakan tonggak strategis nasionalisme maritim Indonesia yang mengubah konsepsi laut teritorial menjadi Negara Kepulauan (Archipelagic State). Pengaruh paling mendasar dari perjuangan diplomasi deklarasi tersebut setelah diakui dalam UNCLOS 1982 adalah...' => [
                'core_answer' => 'UNCLOS 1982 mengakui laut antarpulau Indonesia sebagai kedaulatan utuh NKRI (Opsi D).',
                'step_by_step' => [
                    'Sebelum **Deklarasi Djuanda 1957**, aturan kolonial membatasi laut teritorial **3 mil** tiap pulau sehingga laut di antaranya berstatus **laut bebas**.',
                    'Deklarasi menarik garis pangkal lurus antartitik terluar pulau untuk konsep **Negara Kepulauan** (*Archipelagic State*).',
                    'Pengakuan **UNCLOS 1982** menegaskan laut antarpulau menjadi **wilayah kedaulatan NKRI** yang menyatukan darat dan laut (**Opsi D**).',
                ],
                'distractor_notes' => 'Opsi A keliru karena UNCLOS tetap mengakui hak lintas damai/ALKI; Opsi B keliru karena ZEE justru mencapai 200 mil; Opsi C dan E menyalahi prinsip kedaulatan NKRI.',
                'quick_tip' => 'Ingat inti Deklarasi Djuanda 1957: laut bukan pemisah antarpulau, melainkan pemersatu wilayah kedaulatan NKRI.',
            ],
            'Seorang ketua panitia pengadaan barang dan jasa di suatu kementerian mengetahui bahwa perusahaan milik adik kandungnya lolos tahap prakualifikasi lelang pengadaan server senilai Rp2,4 miliar. Agar integritas dan objektivitas tetap terjaga sesuai tata kelola pemerintahan yang baik, tindakan paling tepat yang harus dilakukan pejabat tersebut adalah...' => [
                'core_answer' => 'Pejabat wajib mendeklarasikan benturan kepentingan tertulis lalu mundur dari panitia lelang (Opsi B).',
                'step_by_step' => [
                    'Kenali risiko etis: keikutsertaan **perusahaan adik kandung** memicu **benturan kepentingan** (*conflict of interest*).',
                    'Menilai sendiri atau menggugurkan peserta tanpa dasar hukum sama-sama melanggar prosedur pengadaan.',
                    'Tindakan paling berintegritas ialah **melaporkan tertulis kepada pimpinan** dan **mengundurkan diri** dari kepanitiaan paket lelang (**Opsi B**).',
                ],
                'distractor_notes' => 'Opsi A dan D membiarkan konflik kepentingan berjalan; Opsi C menyalahi prosedur karena mendiskualifikasi tanpa berita acara sah; Opsi E melanggar etika dengan merekayasa penawaran.',
                'quick_tip' => 'Saat soal integritas memunculkan hubungan keluarga dalam tender/seleksi, jawaban tepat selalu deklarasi tertulis dan pengunduran diri.',
            ],
            'Seorang auditor internal menemukan bukti kuat adanya rekayasa kuitansi perjalanan dinas fiktif oleh kepala bagian keuangan di instansinya. Rekan kerjanya menyarankan agar masalah tersebut diselesaikan secara kekeluargaan demi menjaga citra instansi. Sikap yang mencerminkan integritas tinggi seorang ASN adalah...' => [
                'core_answer' => 'Auditor wajib melaporkan temuan kuitansi fiktif secara objektif lewat jalur pengawasan resmi (Opsi E).',
                'step_by_step' => [
                    'Identifikasi pelanggaran: **kuitansi fiktif** merupakan kecurangan keuangan negara yang tidak boleh diselesaikan **secara kekeluargaan**.',
                    'Menyebarkan bukti ke **media sosial** atau menyimpannya diam-diam melanggar kode etik profesi audit.',
                    'Auditor berintegritas tetap menyusun laporan **objektif berbasis bukti** melalui saluran **pengawasan resmi** (**Opsi E**).',
                ],
                'distractor_notes' => 'Opsi A, C, dan D menutupi penyimpangan sehingga melanggar akuntabilitas; Opsi B tidak etis dan melanggar prosedur pengawasan internal.',
                'quick_tip' => 'Dalam kasus korupsi/kecurangan anggaran, tolak "damai kekeluargaan" maupun "viral medsos", pilih jalur pengawasan resmi.',
            ],
            'Serangan siber berupa penyanderaan data (ransomware) terhadap sistem layanan kependudukan elektronik merupakan ancaman nir-militer yang dapat melumpuhkan pelayanan publik dan membahayakan kedaulatan data nasional. Bentuk pengamalan bela negara paling relevan yang wajib dilakukan oleh seorang ASN pranata komputer untuk menghadapi ancaman tersebut adalah...' => [
                'core_answer' => 'Pranata komputer membela negara lewat enkripsi, audit kerentanan, dan keamanan informasi (Opsi A).',
                'step_by_step' => [
                    'Pahami jenis ancaman: **serangan ransomware** termasuk ancaman **nir-militer** pada kedaulatan data layanan publik.',
                    'Merujuk **Pasal 6 ayat (2) huruf d UU 23/2019**, bela negara sipil diwujudkan lewat **pengabdian sesuai profesi**.',
                    'Bagi pranata komputer, bentuk konkretnya adalah memperkuat **enkripsi, audit kerentanan, dan kepatuhan standar keamanan** (**Opsi A**).',
                ],
                'distractor_notes' => 'Opsi B mengabaikan keahlian profesi; Opsi C mematikan layanan publik; Opsi D dan E justru membahayakan kedaulatan data dan hukum siber.',
                'quick_tip' => 'Soal bela negara bertema profesi spesifik (IT, dokter, guru) selalu dijawab dengan penguatan tugas profesionalnya.',
            ],
            'Pembangunan infrastruktur konektivitas tol laut, pelabuhan, dan jaringan telekomunikasi di wilayah tertinggal, terdepan, dan terluar (3T) merupakan bagian dari strategi bela negara serta ketahanan nasional. Alasan konstitusional utama yang mendasari kebijakan tersebut adalah...' => [
                'core_answer' => 'Konektivitas wilayah 3T menekan kesenjangan sekaligus memperkokoh integrasi sosial, ekonomi, dan pertahanan NKRI (Opsi D).',
                'step_by_step' => [
                    'Pahami posisi strategis **wilayah 3T** sebagai beranda terdepan kedaulatan dan wilayah rawan disparitas ekonomi.',
                    'Infrastruktur **tol laut dan telekomunikasi** menurunkan ketimpangan harga dan membuka keterisolasian warga.',
                    'Hasilnya memperkokoh **integrasi sosial, ekonomi, serta ketahanan wilayah NKRI** secara menyeluruh (**Opsi D**).',
                ],
                'distractor_notes' => 'Opsi A memperburuk ketimpangan Jawa-sentris; Opsi B mengorbankan kedaulatan hukum; Opsi C militerisasi sipil; Opsi E membatasi hak mobilitas warga.',
                'quick_tip' => 'Kata kunci pembangunan daerah 3T dalam TWK adalah "meratakan keadilan ekonomi dan memperkokoh keutuhan NKRI".',
            ],
            'Berdasarkan ketentuan Pasal 8 ayat (3) Undang-Undang Dasar Negara Republik Indonesia Tahun 1945, apabila Presiden dan Wakil Presiden mangkat, berhenti, diberhentikan, atau tidak dapat melakukan kewajibannya dalam masa jabatannya secara bersamaan, maka pelaksana tugas kepresidenan sebelum MPR memilih penggantinya adalah...' => [
                'core_answer' => 'Menlu, Mendagri, dan Menhan menjadi pelaksana tugas kepresidenan bersama sesuai Pasal 8 ayat (3) (Opsi C).',
                'step_by_step' => [
                    'Cermati kondisi **kekosongan jabatan Presiden dan Wakil Presiden secara bersamaan** dalam UUD NRI Tahun 1945.',
                    '**Pasal 8 ayat (3)** menunjuk tiga menteri bidang luar negeri, dalam negeri, dan pertahanan secara kolektif.',
                    'Triumvirat tersebut adalah **Menteri Luar Negeri, Menteri Dalam Negeri, dan Menteri Pertahanan** (**Opsi C**).',
                ],
                'distractor_notes' => 'Opsi A (pimpinan parlemen), Opsi B (yudikatif/kejaksaan), Opsi D, dan Opsi E tidak tercantum dalam Pasal 8 ayat (3) UUD NRI Tahun 1945.',
                'quick_tip' => 'Ingat singkatan "LUDAGRI-HAN" untuk Pasal 8 ayat (3): Menteri Luar Negeri, Dalam Negeri, dan Pertahanan.',
            ],
            'Pasal 7C UUD NRI Tahun 1945 menegaskan bahwa Presiden tidak dapat membekukan dan/atau membubarkan Dewan Perwakilan Rakyat, sementara Pasal 7A–7B mengatur bahwa pemberhentian Presiden oleh MPR hanya dapat dilakukan atas usul DPR setelah melalui putusan hukum Mahkamah Konstitusi. Desain ketatanegaraan tersebut mencerminkan prinsip...' => [
                'core_answer' => 'Ketentuan Pasal 7A–7C menegakkan sistem presidensial dengan mekanisme checks and balances (Opsi B).',
                'step_by_step' => [
                    'Analisis posisi **Presiden dan DPR**: sama-sama dipilih rakyat sehingga sejajar dan **tidak saling menjatuhkan secara politis**.',
                    '**Pasal 7C** melindungi DPR dari pembubaran Presiden; **Pasal 7A–7B** mensyaratkan **putusan hukum MK** sebelum pemberhentian Presiden.',
                    'Keseimbangan kewenangan antarlembaga itu mencerminkan sistem **presidensial dengan *checks and balances*** (**Opsi B**).',
                ],
                'distractor_notes' => 'Opsi A salah karena Indonesia menganut presidensial bukan parlementer; Opsi C keliru setelah amandemen MPR bukan lembaga tertinggi; Opsi D dan E mengabaikan mekanisme pengawasan konstitusional.',
                'quick_tip' => 'Jika Presiden tak bisa membubarkan DPR dan pemakzulan butuh DPR-MK-MPR, kata kuncinya pasti "checks and balances".',
            ],
            'Cermati kalimat-kalimat berikut ini. Kalimat manakah yang penulisan kata serapan, pemakaian huruf kapital, dan tanda bacanya paling tepat sesuai Ejaan Bahasa Indonesia yang Disempurnakan (EYD) Edisi V?' => [
                'core_answer' => 'Opsi A benar dalam penulisan undang-undang, tanda koma awal, dan kata baku profesionalisme.',
                'step_by_step' => [
                    'Verifikasi **EYD V** pada unsur kapitalisasi, kata serapan baku, tanda koma, dan kehematan.',
                    '**Opsi A** menulis kapital nama dokumen resmi (**Undang-Undang Nomor 20 Tahun 2023**), koma setelah keterangan awal, dan serapan baku **profesionalisme**.',
                    'Seluruh opsi lain memiliki cacat ejaan kapital, tanda koma, pleonasme, atau kata tidak baku.',
                ],
                'distractor_notes' => 'Opsi B kurang kapital pada "Kabupaten" dan "Selasa"; Opsi C pleonasme "agar supaya" serta "on-line" tak dimiringkan; Opsi D salah kata "efektifitas" dan "kwalitas"; Opsi E memisah subjek-predikat dengan koma.',
                'quick_tip' => 'Ingat akhiran baku "-ivitas" (efektivitas, bukan efektifitas) dan larangan koma memisahkan subjek dari predikat.',
            ],
            'Perhatikan kutipan paragraf berikut: "Digitalisasi arsip kepegawaian mempercepat proses verifikasi berkas kenaikan pangkat hingga 60 persen. Selain memangkas penggunaan kertas, sistem ini juga memudahkan pelacakan riwayat mutasi pegawai secara akurat. Namun demikian, keberhasilan transformasi tersebut tetap bergantung pada kedisiplinan operator dalam memutakhirkan data secara berkala." Kesalahan kebahasaan yang terdapat dalam paragraf tersebut menurut kaidah EYD V dan kalimat efektif adalah...' => [
                'core_answer' => 'Frasa "Namun demikian" pada awal kalimat ketiga tidak baku dan bersifat rancu (Opsi D).',
                'step_by_step' => [
                    'Periksa unsur yang sudah benar: **"60 persen"**, imbuhan **"memutakhirkan"**, dan preposisi **"bergantung pada"** sudah sesuai kaidah.',
                    'Soroti awal kalimat ketiga yang menggunakan penghubung **"Namun demikian,"**.',
                    'Menurut **EYD V**, kata "namun" tidak dipadukan dengan "demikian"; yang baku adalah **"Namun,"** atau **"Meskipun demikian,"** (**Opsi D**).',
                ],
                'distractor_notes' => 'Opsi A keliru karena "60 persen" dalam teks naratif baku ditulis huruf; Opsi B salah karena konsonan "m" pada mutakhir luluh dengan me- menjadi memutakhirkan; Opsi C dan E bentuk aslinya sudah tepat.',
                'quick_tip' => 'Waspadai konjungsi antarkalimat rancu BKN: jangan gabungkan "Namun demikian", pakailah "Namun," atau "Walaupun demikian,".',
            ],

            // 10 SOAL TIU
            'Semua peserta yang lolos tahap Seleksi Kompetensi Dasar (SKD) berhak mengikuti ujian Seleksi Kompetensi Bidang (SKB). Sebagian pendaftar formasi analis kebijakan tidak berhak mengikuti ujian SKB. Simpulan yang paling sah berdasarkan kedua premis tersebut adalah...' => [
                'core_answer' => 'Berdasarkan Modus Tollens, sebagian pendaftar analis kebijakan tidak lolos tahap SKD (Opsi B).',
                'step_by_step' => [
                    'Ubah Premis 1 menjadi implikasi: **Lolos SKD -> Berhak SKB**.',
                    'Tarik kontraposisi ekuivalennya: **Tidak Berhak SKB -> Tidak Lolos SKD**.',
                    'Gabungkan dengan Premis 2 (**Sebagian pendaftar tidak berhak SKB**), hasilnya **sebagian pendaftar formasi analis kebijakan tidak lolos SKD** (**Opsi B**).',
                ],
                'distractor_notes' => 'Opsi A dan E menyimpulkan "semua/tidak ada" padahal premis kedua partikular; Opsi C membalik implikasi secara keliru; Opsi D mengingkari premis pertama.',
                'quick_tip' => 'Pakai rumus kontraposisi (P -> Q ≡ ~Q -> ~P) dan tetap jaga kuantor "sebagian" jika salah satu premis partikular.',
            ],
            'Jika seorang pelamar terlambat mengunggah surat pernyataan bermeterai atau tidak memenuhi batas usia minimal, maka pelamar tersebut dinyatakan tidak memenuhi syarat (TMS) seleksi administrasi. Diketahui bahwa Sinta lolos seleksi administrasi (tidak dinyatakan TMS). Simpulan yang pasti benar mengenai Sinta adalah...' => [
                'core_answer' => 'Hukum De Morgan menyimpulkan Sinta tidak terlambat unggah surat dan memenuhi batas usia (Opsi C).',
                'step_by_step' => [
                    'Misalkan **P** = terlambat unggah, **Q** = tidak cukup usia, dan **R** = TMS, sehingga **(P atau Q) -> R**.',
                    'Fakta menyatakan Sinta lolos (**~R**); menurut **Modus Tollens**, diperoleh **~(P atau Q)**.',
                    'Sesuai **Hukum De Morgan**, **~(P atau Q) ≡ (~P dan ~Q)**: tidak terlambat unggah surat **dan** memenuhi batas usia (**Opsi C**).',
                ],
                'distractor_notes' => 'Opsi A dan B salah karena menyisakan kemungkinan salah satu syarat dilanggar; Opsi D dan E bertentangan dengan fakta bahwa Sinta tidak dinyatakan TMS.',
                'quick_tip' => 'Ingat Hukum De Morgan: negasi dari "A atau B" selalu berubah menjadi "tidak A DAN tidak B".',
            ],
            'Enam sesi wawancara SKB (P, Q, R, S, T, dan U) dijadwalkan berurutan pada slot ke-1 sampai ke-6 dengan ketentuan: (1) Q dijadwalkan tepat sebelum S; (2) T berada pada slot ke-5; (3) P dijadwalkan lebih awal daripada U, dan di antara P dan U terdapat tepat 2 sesi lain; (4) R hanya dapat dijadwalkan pada slot ke-1 atau slot ke-6. Siapakah yang dijadwalkan pada slot ke-4?' => [
                'core_answer' => 'Susunan unik 1-P, 2-Q, 3-S, 4-U, 5-T, 6-R menempatkan U di slot ke-4 (Opsi D).',
                'step_by_step' => [
                    'Kunci **slot 5 = T**, lalu cari posisi **(P, U)** dengan selisih 3 slot: hanya mungkin **(1, 4)** atau **(3, 6)**.',
                    'Jika **(P, U) = (3, 6)**, blok tepat berurutan **(Q, S)** mengisi **(1, 2)** sehingga R terpaksa ke slot 4 (melanggar syarat R di 1 atau 6).',
                    'Maka wajib **(P, U) = (1, 4)**, diikuti **(Q, S) = (2, 3)** dan **R = 6**; slot ke-4 diisi **U** (**Opsi D**).',
                ],
                'distractor_notes' => 'Susunan akhir bersifat tunggal (1-P, 2-Q, 3-S, 4-U, 5-T, 6-R), sehingga P, Q, S, maupun R tidak mungkin mengisi slot 4.',
                'quick_tip' => 'Cari dulu pasangan berjarak tetap (antara P dan U ada 2 sesi berarti posisi berselisih 3 slot) untuk memangkas cabang.',
            ],
            'Lima peserta simulasi SKD—Fajar, Gita, Hadi, Intan, dan Joko—memperoleh total skor yang berbeda satu sama lain. Diketahui: (1) Skor Gita lebih tinggi daripada skor Fajar, tetapi lebih rendah daripada skor Intan; (2) Skor Joko lebih tinggi daripada skor Intan; (3) Skor Hadi lebih rendah daripada skor Fajar. Jika hanya tiga peserta dengan skor tertinggi yang lolos ke tahap berikutnya, peserta mana sajakah yang TIDAK lolos?' => [
                'core_answer' => 'Urutan Hadi < Fajar < Gita < Intan < Joko membuat Fajar dan Hadi tidak lolos (Opsi B).',
                'step_by_step' => [
                    'Rangkai syarat (1): **Fajar < Gita < Intan**.',
                    'Tambahkan syarat (2) dan (3): **Hadi < Fajar < Gita < Intan < Joko**.',
                    'Ambil 3 tertinggi yang lolos (**Joko, Intan, Gita**), sehingga 2 peserta terbawah yang **tidak lolos** ialah **Fajar dan Hadi** (**Opsi B**).',
                ],
                'distractor_notes' => 'Gita, Intan, dan Joko menempati peringkat 3 besar sehingga ketiganya lolos; hanya peringkat 4 dan 5 (Fajar dan Hadi) yang gugur.',
                'quick_tip' => 'Gabungkan seluruh pertidaksamaan dalam satu garis urutan searah (<) sebelum menentukan batas kelulusan.',
            ],
            'Tentukan dua bilangan berikutnya yang tepat untuk melengkapi pola deret angka berikut: 4, 9, 8, 15, 16, 21, 32, 27, ..., ...' => [
                'core_answer' => 'Dua larik selang-seling menghasilkan 32 x 2 = 64 dan 27 + 6 = 33 (Opsi C).',
                'step_by_step' => [
                    'Pisahkan menjadi **dua larik selang-seling** antara suku posisi ganjil dan posisi genap.',
                    'Larik ganjil: **4, 8, 16, 32** (pola **x 2**), sehingga suku ke-9 adalah **32 x 2 = 64**.',
                    'Larik genap: **9, 15, 21, 27** (pola **+ 6**), sehingga suku ke-10 adalah **27 + 6 = 33** (**Opsi C**).',
                ],
                'distractor_notes' => 'Opsi A (48) dan D (56) salah mengalikan larik ganjil; Opsi B (31) dan E (35) salah menjumlahkan +6 pada larik genap.',
                'quick_tip' => 'Jika deret naik-turun atau meminta 2 angka sekaligus, segera uji pola 2 larik lompat satu suku.',
            ],
            'Tentukan angka yang tepat untuk melanjutkan barisan bilangan bertingkat berikut: 5, 7, 13, 25, 45, 75, ...' => [
                'core_answer' => 'Selisih tingkat kedua naik +2 sehingga 75 + (30 + 12) = 117 (Opsi D).',
                'step_by_step' => [
                    'Hitung selisih tingkat 1: **+2, +6, +12, +20, +30**.',
                    'Hitung selisih tingkat 2: **+4, +6, +8, +10** (selalu naik **+2**).',
                    'Lanjutkan pola: tingkat 2 berikutnya **+12**, tingkat 1 menjadi **30 + 12 = 42**, lalu **75 + 42 = 117** (**Opsi D**).',
                ],
                'distractor_notes' => 'Opsi A (105) hanya menambah +30; Opsi B (112), C (115), dan E (121) keliru menghitung lonjakan selisih tingkat kedua.',
                'quick_tip' => 'Jika selisih pertama belum teratur, tulis baris selisih kedua di bawahnya hingga ditemukan beda konstan.',
            ],
            'Diketahui bilangan x > 0 dan y > 0 memenuhi sistem persamaan 3x + 2y = 26 serta x - y = 2. Jika P = x^2 - y^2 dan Q = 30, manakah hubungan yang benar antara kuantitas P dan Q?' => [
                'core_answer' => 'Diperoleh x = 6 dan y = 4 sehingga P = 20 lebih kecil dari Q = 30 (Opsi B).',
                'step_by_step' => [
                    'Dari **x - y = 2**, substitusi **x = y + 2** ke **3x + 2y = 26**: **3(y + 2) + 2y = 26 -> 5y = 20 -> y = 4**.',
                    'Dapatkan nilai **x = 4 + 2 = 6**.',
                    'Hitung **P = (x - y)(x + y) = 2 x 10 = 20**; bandingkan dengan **Q = 30**, maka **P < Q** (**Opsi B**).',
                ],
                'distractor_notes' => 'Opsi A, C, D, dan E salah karena sistem SPLDV menghasilkan nilai tunggal P = 20 yang pasti kurang dari 30.',
                'quick_tip' => 'Gunakan identitas x^2 - y^2 = (x - y)(x + y) untuk menghemat waktu pemangkatan.',
            ],
            'Harga awal sebuah perangkat komputer operasional sebelum diskon dan pajak adalah Rp10.000.000. Toko memberikan diskon sebesar 20%, kemudian total harga setelah diskon dikenakan Pajak Pertambahan Nilai (PPN) sebesar 11%. Jika P adalah harga akhir yang harus dibayar dan Q = Rp8.880.000, maka hubungan antara P dan Q adalah...' => [
                'core_answer' => 'Diskon 20% lalu PPN 11% menghasilkan harga akhir P = Rp8.880.000 sama dengan Q (Opsi C).',
                'step_by_step' => [
                    'Hitung harga setelah diskon **20%**: **Rp10.000.000 x 80% = Rp8.000.000**.',
                    'Tambahkan **PPN 11%** dari harga terdiskon: **11% x Rp8.000.000 = Rp880.000**.',
                    'Total bayar **P = Rp8.880.000**; karena **Q = Rp8.880.000**, maka **P = Q** (**Opsi C**).',
                ],
                'distractor_notes' => 'Kesalahan umum terjadi bila langsung mengurangi 20% - 11% = 9% (menghasilkan Rp9.100.000) karena PPN dihitung dari harga setelah diskon.',
                'quick_tip' => 'Persentase berurutan tidak dijumlah/dikurang langsung: kalikan faktor berantai 0,80 x 1,11 = 0,888.',
            ],
            'Seorang kurir dokumen berangkat dari Kantor Pusat menuju Kantor Wilayah pada pukul 07.30 WIB dengan kecepatan rata-rata 50 km/jam. Tiga puluh menit kemudian, seorang pegawai menyusul melalui rute yang sama menggunakan mobil dengan kecepatan rata-rata 70 km/jam. Pada pukul berapakah pegawai kedua tepat menyusul kurir tersebut?' => [
                'core_answer' => 'Selisih jarak 25 km dibagi selisih kecepatan 20 km/jam memberi waktu susul pukul 09.15 WIB (Opsi C).',
                'step_by_step' => [
                    'Hitung jarak awal kurir selama **0,5 jam** sebelum pukul **08.00 WIB**: **50 x 0,5 = 25 km**.',
                    'Terapkan rumus susul: **t = Selisih Jarak / (v2 - v1) = 25 / (70 - 50) = 1,25 jam = 1 jam 15 menit**.',
                    'Tambahkan ke jam berangkat penyusul: **08.00 + 1 jam 15 menit = 09.15 WIB** (**Opsi C**).',
                ],
                'distractor_notes' => 'Opsi B (09.00) muncul jika keliru mengira waktu susul 1 jam; Opsi A, D, dan E salah menambah dari jam berangkat pertama (07.30).',
                'quick_tip' => 'Waktu susul selalu dihitung dari jam berangkat orang kedua (yang menyusul), bukan jam berangkat orang pertama.',
            ],
            'Sebuah proyek renovasi ruang pelayanan publik ditargetkan selesai dalam waktu 30 hari oleh 20 pekerja. Setelah bekerja selama 12 hari, pekerjaan terpaksa dihentikan selama 6 hari karena kendala pengiriman material. Agar proyek tetap selesai tepat waktu sesuai target awal, berapakah jumlah pekerja tambahan yang harus didatangkan?' => [
                'core_answer' => 'Sisa beban 360 orang-hari dalam 12 hari butuh 30 pekerja, sehingga tambahannya 10 orang (Opsi C).',
                'step_by_step' => [
                    'Hitung sisa beban kerja setelah 12 hari: **600 - (12 x 20) = 360 orang-hari** (atau **18 hari x 20 = 360**).',
                    'Hitung sisa hari efektif setelah libur 6 hari: **30 - 12 - 6 = 12 hari**.',
                    'Total pekerja dibutuhkan **360 / 12 = 30 pekerja**, sehingga tambahannya **30 - 20 = 10 orang** (**Opsi C**).',
                ],
                'distractor_notes' => 'Opsi E (30 orang) adalah total pekerja bukan pekerja tambahan; Opsi A, B, dan D keliru menghitung sisa hari efektif.',
                'quick_tip' => 'Rumus cepat pekerja tambahan terhenti: Pekerja Awal x Hari Libur / Sisa Hari Efektif = 20 x 6 / 12 = 10.',
            ],
        ];
    }
}
