<?php

namespace Database\Seeders\Data;

/**
 * Pembahasan terstruktur 4 bagian untuk 30 soal BatchSoalSkd3Seeder (7 TWK, 10 TIU, 13 TKP).
 */
class PembahasanBatch3Data
{
    /**
     * @return array<string, array{core_answer: string, step_by_step: list<string>, distractor_notes: string, quick_tip: string}>
     */
    public static function entries(): array
    {
        return [
            // 7 SOAL TWK
            'Pada Kongres Pemuda II tanggal 28 Oktober 1928, para pemuda mengikrarkan Bahasa Indonesia sebagai bahasa persatuan alih-alih memilih bahasa daerah dengan jumlah penutur terbanyak pada masa itu. Keputusan bersejarah tersebut menunjukkan visi nasionalisme yang matang, yaitu...' => [
                'core_answer' => 'Pemilihan Bahasa Indonesia mengutamakan persatuan setara antardaerah di atas kepentingan primordial mayoritas (Opsi C).',
                'step_by_step' => [
                    'Meskipun **Bahasa Jawa** memiliki penutur terbanyak pada 1928, **Kongres Pemuda II** memilih akar **Bahasa Melayu** sebagai Bahasa Indonesia.',
                    'Langkah strategis itu mencegah dominasi satu suku sehingga seluruh daerah merasa **setara dan memiliki bangsa yang sama** (**Opsi C**).',
                ],
                'distractor_notes' => 'Opsi A keliru karena UUD 1945 Pasal 32 menghormati bahasa daerah; Opsi B, D, dan E menyalahi fakta sejarah Sumpah Pemuda.',
                'quick_tip' => 'Inti Sumpah Pemuda pada pemilihan Bahasa Indonesia adalah kesetaraan antarsuku untuk persatuan, bukan dominasi jumlah.',
            ],
            'Seorang pejabat administrator di unit perizinan secara konsisten melaporkan Laporan Harta Kekayaan Penyelenggara Negara (LHKPN) secara jujur dan tepat waktu serta membiasakan pola hidup sederhana di ruang publik maupun media sosial. Keteladanan ini memperkuat integritas birokrasi karena...' => [
                'core_answer' => 'Pelaporan LHKPN jujur dan hidup sederhana membangun transparansi aset serta kepercayaan publik (Opsi A).',
                'step_by_step' => [
                    '**LHKPN** merupakan instrumen keterbukaan asal-usul harta penyelenggara negara untuk mencegah penyalahgunaan wewenang.',
                    'Dipadukan dengan **pola hidup sederhana**, pejabat menutup celah kecurigaan publik dan menjaga **kepercayaan masyarakat** (**Opsi A**).',
                ],
                'distractor_notes' => 'Opsi B dan C keliru karena LHKPN tidak memberi kekebalan audit maupun hukum; Opsi D dan E salah memahami fungsi pencegahan korupsi.',
                'quick_tip' => 'Kata kunci LHKPN + pola hidup sederhana selalu bermuara pada transparansi harta dan kepercayaan publik terhadap birokrasi.',
            ],
            'Kebijakan pemerintah mewajibkan instansi pusat dan daerah memprioritaskan produk berlabel Tingkat Komponen Dalam Negeri (TKDN) tinggi dalam pengadaan perangkat teknologi dan sarana layanan publik merupakan wujud nyata bela negara karena...' => [
                'core_answer' => 'Prioritas produk TKDN tinggi memperkuat industri nasional, menekan impor, dan menjaga kemandirian ekonomi (Opsi E).',
                'step_by_step' => [
                    'Belanja pemerintah berlabel **TKDN tinggi** mengalihkan perputaran anggaran kepada **produsen dan tenaga kerja dalam negeri**.',
                    'Hal ini mengurangi **ketergantungan impor** sekaligus membangun ketahanan ekonomi nasional sebagai wujud **bela negara** (**Opsi E**).',
                ],
                'distractor_notes' => 'Opsi A keliru karena TKDN tetap bertahap dan selektif; Opsi B mengorbankan mutu; Opsi C dan D menyimpang dari tata kelola pengadaan.',
                'quick_tip' => 'Kebijakan TKDN dalam TWK bela negara selalu dikaitkan dengan kemandirian industri dan ketahanan ekonomi nasional.',
            ],
            'Setiap warga negara memiliki hak asasi atas kebebasan menyampaikan pendapat sebagaimana dijamin UUD NRI Tahun 1945. Namun, Pasal 28J ayat (2) UUD NRI Tahun 1945 menegaskan bahwa pelaksanaan hak dan kebebasan tersebut wajib tunduk pada pembatasan yang ditetapkan undang-undang dengan tujuan...' => [
                'core_answer' => 'Pasal 28J ayat (2) membatasi hak asasi untuk menghormati hak orang lain dan ketertiban umum (Opsi B).',
                'step_by_step' => [
                    'Ham dalam konstitusi Indonesia bersifat **tidak absolut** karena berbatasan dengan hak sesama warga.',
                    '**Pasal 28J ayat (2) UUD 1945** menetapkan pembatasan lewat undang-undang demi **menghormati hak orang lain** serta pertimbangan **moral, agama, keamanan, dan ketertiban umum** (**Opsi B**).',
                ],
                'distractor_notes' => 'Opsi A, C, D, dan E bertentangan dengan bunyi eksplisit Pasal 28J ayat (2) serta prinsip negara hukum demokratis.',
                'quick_tip' => 'Hafalkan unsur pembatas HAM pada Pasal 28J ayat (2): hak orang lain, moral, nilai agama, keamanan, dan ketertiban umum.',
            ],
            'Dalam rapat penyusunan rencana tata ruang desa, kelompok mayoritas mendesak agar keputusan langsung diambil melalui pemungutan suara cepat tanpa mendengarkan keberatan warga yang lahannya terdampak. Jika berpedoman pada Sila Keempat Pancasila, tindakan pimpinan rapat seharusnya...' => [
                'core_answer' => 'Sila Keempat menuntut musyawarah hikmat kebijaksanaan untuk mufakat sebelum menempuh voting (Opsi D).',
                'step_by_step' => [
                    'Rujuk **Sila Keempat Pancasila**: kerakyatan dipimpin **hikmat kebijaksanaan** dalam **permusyawaratan/perwakilan**.',
                    'Hak warga terdampak harus didengar melalui **musyawarah partisipatif** demi **mufakat**, sementara voting hanyalah jalan terakhir (**Opsi D**).',
                ],
                'distractor_notes' => 'Opsi A, B, dan E mengabaikan suara minoritas terdampak lewat tirani mayoritas; Opsi C bersikap otoriter tanpa mufakat.',
                'quick_tip' => 'Dalam demokrasi Pancasila, voting hanya sah bila musyawarah sungguh-sungguh sudah ditempuh dan gagal mencapai mufakat.',
            ],
            'Pasal 33 ayat (3) UUD NRI Tahun 1945 menegaskan bahwa bumi, air, dan kekayaan alam yang terkandung di dalamnya dikuasai oleh negara dan dipergunakan untuk sebesar-besar kemakmuran rakyat. Makna konstitusional dari frasa "dikuasai oleh negara" tersebut adalah...' => [
                'core_answer' => 'Dikuasai negara berarti kewenangan mengatur, mengurus, mengelola, dan mengawasi SDA demi kemakmuran rakyat (Opsi C).',
                'step_by_step' => [
                    'Pahami tafsir **Mahkamah Konstitusi** atas frasa **dikuasai oleh negara** pada **Pasal 33 ayat (3) UUD 1945**.',
                    'Negara memegang lima fungsi konstitusional: **kebijakan, pengurusan, pengaturan, pengelolaan, dan pengawasan** agar SDA menyejahterakan **seluruh rakyat** (**Opsi C**).',
                ],
                'distractor_notes' => 'Opsi A salah mengira kepemilikan pribadi pejabat; Opsi B melarang peran koperasi/swasta yang sah; Opsi D dan E bertentangan dengan keutuhan nasional dan kemakmuran rakyat.',
                'quick_tip' => 'Kunci "dikuasai negara" (Pasal 33) bukan negara memiliki privat atau memonopoli kaku, melainkan mengatur-mengawasi demi rakyat.',
            ],
            'Manakah kalimat berikut yang penulisan gelar akademik, imbuhan, serta kata bakunya paling tepat sesuai Ejaan Bahasa Indonesia yang Disempurnakan (EYD) Edisi V?' => [
                'core_answer' => 'Opsi A baku dalam imbuhan pasif "ditandatangani" dan penulisan gelar "Dr. Ratna Sari, M.Pd.".',
                'step_by_step' => [
                    'Terapkan kaidah **EYD V**: awalan **di-** dirangkai pada kata kerja pasif (**ditandatangani**), dan gelar di belakang nama didahului **tanda koma**.',
                    '**Opsi A** menulis tepat **Dr. Ratna Sari, M.Pd.** lengkap dengan titik akhir singkatan gelar (**Opsi A**).',
                ],
                'distractor_notes' => 'Opsi B memisah "di tandatangani" dan kurang titik di "M.Pd"; Opsi C kurang titik setelah "S.H"; Opsi D memakai kata tak baku ("fotocopy", "dilegalisir"); Opsi E kurang koma sebelum "S.Kom.".',
                'quick_tip' => 'Cek gelar EYD V: tanda koma wajib memisahkan nama dan gelar belakang, serta setiap huruf singkatan dua huruf berakhiran titik (S.H., M.Pd.).',
            ],

            // 10 SOAL TIU
            'Setiap ASN yang bertugas di unit pelayanan langsung wajib mengikuti pelatihan komunikasi publik. Sebagian staf Dinas Kependudukan bertugas di unit pelayanan langsung. Tidak ada staf yang mengikuti pelatihan komunikasi publik yang belum tersertifikasi pelayanan prima. Simpulan yang paling tepat adalah...' => [
                'core_answer' => 'Rantai deduktif menunjukkan sebagian staf Dinas Kependudukan sudah tersertifikasi pelayanan prima (Opsi D).',
                'step_by_step' => [
                    'Rangkai syarat: **Staf pelayanan langsung -> wajib ikut pelatihan komunikasi publik**.',
                    'Ubah kalimat negasi ganda menjadi positif: **tidak ada peserta pelatihan yang belum tersertifikasi = semua peserta pelatihan SUDAH tersertifikasi pelayanan prima**.',
                    'Karena **sebagian staf Disduk** di pelayanan langsung, maka **sebagian staf Dinas Kependudukan sudah tersertifikasi pelayanan prima** (**Opsi D**).',
                ],
                'distractor_notes' => 'Opsi A dan E memakai kuantor "semua" yang melampaui premis partikular; Opsi B membalik himpunan; Opsi C bertentangan langsung dengan rantai premis.',
                'quick_tip' => 'Segera ubah kalimat "Tidak ada A yang belum B" menjadi bentuk positif sederhana "Semua A sudah B".',
            ],
            'Jika rapat koordinasi dipimpin oleh Direktur Utama, maka seluruh kepala divisi wajib hadir dan membawa laporan triwulan. Pada rapat koordinasi hari ini, diketahui terdapat satu kepala divisi yang tidak membawa laporan triwulan. Simpulan yang pasti benar adalah...' => [
                'core_answer' => 'Karena syarat membawa laporan dilanggar satu kepala divisi, rapat tidak dipimpin Direktur Utama (Opsi B).',
                'step_by_step' => [
                    'Modelkan logika: **P (Dirut memimpin) -> (Q semua hadir DAN R semua bawa laporan)**.',
                    'Fakta menyatakan ada **satu kepala divisi tidak membawa laporan** (**~R**), sehingga konjungsi **(Q dan R) bernilai salah**.',
                    'Sesuai **Modus Tollens**, diperoleh **~P**: **rapat koordinasi hari ini tidak dipimpin oleh Direktur Utama** (**Opsi B**).',
                ],
                'distractor_notes' => 'Opsi A dan E melanggar implikasi; Opsi C belum tentu karena ia bisa saja hadir tanpa membawa laporan; Opsi D menyimpulkan seluruh padahal hanya satu orang.',
                'quick_tip' => 'Konjungsi "A DAN B" langsung gugur jika salah satu komponen saja dilanggar oleh minimal satu anggota.',
            ],
            'Sebuah gedung instansi berlantai 5 (lantai 1 hingga lantai 5 dari bawah ke atas) ditempati oleh lima unit kerja berbeda: Arsip, Hukum, Keuangan, Perencanaan, dan SDM. Ketentuannya: (1) Unit Keuangan berada tepat satu lantai di atas Unit Arsip; (2) Unit Hukum tidak berada di lantai 1 maupun lantai 5; (3) Unit Perencanaan berada di lantai 5; (4) Unit SDM berada tepat di bawah Unit Hukum; (5) Unit Arsip berada di lantai yang lebih tinggi daripada Unit Hukum. Unit apakah yang menempati lantai 3 dan lantai 1 secara berurutan?' => [
                'core_answer' => 'Susunan lantai 1-SDM, 2-Hukum, 3-Arsip, 4-Keuangan, 5-Perencanaan menjawab Arsip dan SDM (Opsi C).',
                'step_by_step' => [
                    'Kunci **Lantai 5 = Perencanaan** (syarat 3), sehingga tersisa lantai 1 sampai 4.',
                    'Syarat (1) dan (4) membentuk dua blok berdempet vertikal: **(Arsip di bawah, Keuangan di atas)** dan **(SDM di bawah, Hukum di atas)**.',
                    'Syarat (5) menempatkan Arsip lebih tinggi dari Hukum, sehingga **1-SDM, 2-Hukum, 3-Arsip, 4-Keuangan**; lantai 3 dan 1 ialah **Arsip dan SDM** (**Opsi C**).',
                ],
                'distractor_notes' => 'Jika urutan blok dibalik, Hukum menjadi di lantai 4 (lebih tinggi dari Arsip) sehingga melanggar syarat (5); susunan bersifat tunggal.',
                'quick_tip' => 'Kelompokkan syarat "tepat di atas/bawah" sebagai dua blok kaku dua-lantai sebelum mengurutkan ketinggiannya.',
            ],
            'Empat petugas layanan (Rina, Soni, Tari, dan Udin) dijadwalkan piket harian dari hari Senin hingga Kamis (masing-masing tepat satu hari berbeda). Diketahui: (1) Rina tidak bertugas pada hari Senin maupun Kamis; (2) Soni bertugas tepat satu hari setelah Tari; (3) Udin bertugas pada hari Senin. Siapakah petugas piket pada hari Rabu dan Kamis secara berturut-turut?' => [
                'core_answer' => 'Jadwal Senin-Udin, Selasa-Rina, Rabu-Tari, Kamis-Soni menempatkan Tari dan Soni di Rabu-Kamis (Opsi A).',
                'step_by_step' => [
                    'Kunci **Senin = Udin** (syarat 3); sisa hari adalah Selasa, Rabu, Kamis.',
                    'Syarat (2) membuat blok berurutan **(Tari, Soni)** hanya mungkin di **(Selasa, Rabu)** atau **(Rabu, Kamis)**.',
                    'Jika **(Tari, Soni)** di **(Selasa, Rabu)**, Rina terdesak ke **Kamis** (melanggar syarat 1); maka **Selasa = Rina**, **Rabu = Tari**, **Kamis = Soni** (**Opsi A**).',
                ],
                'distractor_notes' => 'Susunan jadwal tunggal adalah Senin-Udin, Selasa-Rina, Rabu-Tari, Kamis-Soni sehingga Rina tidak mungkin di Kamis dan urutan bukan Soni-Tari.',
                'quick_tip' => 'Saat ada larangan hari untuk satu orang, tempatkan blok berurutan agar orang tersebut jatuh di slot yang dibolehkan.',
            ],
            'Hitunglah nilai dari akar(625) + 12^2 : 6 - (2/7) x 56 = ...' => [
                'core_answer' => 'Menghitung akar dan pangkat terlebih dahulu memberi 25 + 24 - 16 = 33 (Opsi E).',
                'step_by_step' => [
                    'Hitung akar dan pangkat: **akar(625) = 25** dan **12^2 : 6 = 144 : 6 = 24**.',
                    'Hitung perkalian pecahan: **(2/7) x 56 = 2 x 8 = 16**.',
                    'Gabungkan operasi tambah-kurang: **25 + 24 - 16 = 49 - 16 = 33** (**Opsi E**).',
                ],
                'distractor_notes' => 'Opsi A (27), B (29), C (31), dan D (32) terjadi jika keliru menghitung akar(625) = 15 atau salah membagi 144 dengan 6.',
                'quick_tip' => 'Hafalkan bilangan kuadrat 11^2 hingga 30^2 (25^2 = 625) agar penarikan akar berakhiran 25 langsung ketemu.',
            ],
            'Tentukan bilangan berikutnya yang tepat untuk melengkapi pola deret angka berikut: 1, 1, 2, 4, 7, 13, 24, 44, ...' => [
                'core_answer' => 'Pola Tribonacci menjumlahkan tiga suku terakhir 13 + 24 + 44 = 81 (Opsi B).',
                'step_by_step' => [
                    'Cek hubungan setiap suku dengan **tiga suku sebelumnya**: **1+1+2 = 4**, **1+2+4 = 7**, **2+4+7 = 13**, **4+7+13 = 24**, **7+13+24 = 44**.',
                    'Pola mengikuti deret **Tribonacci**: **U(n) = U(n-1) + U(n-2) + U(n-3)**.',
                    'Jumlahkan tiga suku terakhir: **13 + 24 + 44 = 81** (**Opsi B**).',
                ],
                'distractor_notes' => 'Opsi A (75), C (84), D (88), dan E (91) keliru karena hanya menjumlahkan 2 suku terakhir (Fibonacci) bukan 3 suku.',
                'quick_tip' => 'Jika dua suku awal sama (1, 1, 2, ...) lalu melonjak lebih cepat dari Fibonacci, segera uji penjumlahan 3 suku (Tribonacci).',
            ],
            'Rata-rata nilai 5 peserta bimbingan belajar SKD adalah 78. Ketika nilai seorang peserta baru ditambahkan, rata-rata nilai keenam peserta tersebut menjadi 80. Jika P adalah nilai peserta baru tersebut dan Q = 88, manakah pernyataan yang benar mengenai hubungan P dan Q?' => [
                'core_answer' => 'Selisih total 480 - 390 menghasilkan nilai baru P = 90 yang lebih besar dari Q = 88 (Opsi A).',
                'step_by_step' => [
                    'Hitung total nilai awal 5 orang: **5 x 78 = 390**.',
                    'Hitung total nilai baru 6 orang: **6 x 80 = 480**.',
                    'Nilai peserta ke-6: **P = 480 - 390 = 90**; bandingkan dengan **Q = 88**, maka **P > Q** (**Opsi A**).',
                ],
                'distractor_notes' => 'Opsi D (Q - P = 2) terbalik tanda karena P - Q = 2 bukan sebaliknya; Opsi B, C, dan E tidak sesuai hasil 90 vs 88.',
                'quick_tip' => 'Cara cepat nilai masuk: Rata-rata baru + (Banyak orang awal x Kenaikan rata-rata) = 80 + (5 x 2) = 90.',
            ],
            'Jarak antara Kota P dan Kota Q adalah 275 km. Pada pukul 07.00 WIB, mobil A berangkat dari Kota P menuju Kota Q dengan kecepatan rata-rata 60 km/jam. Pada waktu yang sama, mobil B berangkat dari Kota Q menuju Kota P melalui rute yang sama dengan kecepatan rata-rata 50 km/jam. Pada pukul berapakah kedua mobil berpapasan?' => [
                'core_answer' => 'Jarak 275 km dibagi kecepatan total 110 km/jam memberi waktu berpapasan 2,5 jam atau pukul 09.30 WIB (Opsi D).',
                'step_by_step' => [
                    'Karena berangkat **bersamaan (07.00 WIB)** dan saling mendekat, jumlahkan kecepatan: **60 + 50 = 110 km/jam**.',
                    'Hitung waktu tempuh berpapasan: **t = 275 / 110 = 2,5 jam = 2 jam 30 menit**.',
                    'Tambahkan ke jam berangkat: **07.00 + 2 jam 30 menit = 09.30 WIB** (**Opsi D**).',
                ],
                'distractor_notes' => 'Opsi A (08.45), B (09.00), C (09.15), dan E (10.00) muncul bila salah membagi 275 dengan selisih kecepatan atau keliru konversi 0,5 jam.',
                'quick_tip' => 'Ingat perbedaan: gerak saling mendekat (berpapasan) kecepatan DIJUMLAH, sedangkan gerak searah (menyusul) kecepatan DIKURANG.',
            ],
            'Persediaan logistik pangan di posko pengungsian cukup untuk memenuhi kebutuhan 80 orang selama 18 hari. Setelah berjalan selama 3 hari, sebanyak 20 orang pengungsi dipindahkan ke posko lain sehingga tersisa 60 orang. Berapa hari lagikah sisa persediaan logistik pangan tersebut dapat mencukupi kebutuhan pengungsi yang tersisa?' => [
                'core_answer' => 'Sisa stok 1.200 orang-hari dibagi 60 pengungsi mencukupi kebutuhan selama 20 hari (Opsi C).',
                'step_by_step' => [
                    'Hitung sisa hari awal setelah berjalan 3 hari: **18 - 3 = 15 hari** untuk **80 orang**, sehingga sisa stok = **80 x 15 = 1.200 orang-hari**.',
                    'Pengungsi tersisa menjadi **80 - 20 = 60 orang**.',
                    'Lama kecukupan baru: **1.200 / 60 = 20 hari** (**Opsi C**).',
                ],
                'distractor_notes' => 'Opsi E (24 hari) keliru karena langsung membagi total awal 1.440 / 60 tanpa mengurangkan logistik 3 hari yang sudah dimakan.',
                'quick_tip' => 'Selalu kurangkan hari yang sudah berjalan sebelum mengalikan atau membagi porsi: 80 x (18 - 3) = 60 x t.',
            ],
            'Sebuah koperasi pegawai menjual satu unit printer operasional seharga Rp2.280.000 dan dari penjualan tersebut koperasi memperoleh keuntungan sebesar 20% dari harga pembeliannya. Berapakah harga pembelian awal printer tersebut?' => [
                'core_answer' => 'Harga jual Rp2.280.000 setara 120% harga beli sehingga harga beli awalnya Rp1.900.000 (Opsi B).',
                'step_by_step' => [
                    'Karena untung **20%**, maka **Harga Jual = 120% x Harga Beli = 1,2 x Harga Beli**.',
                    'Cari harga beli: **Rp2.280.000 / 1,2 = Rp22.800.000 / 12 = Rp1.900.000** (**Opsi B**).',
                ],
                'distractor_notes' => 'Opsi A (Rp1.824.000) adalah jebakan klasik bila mengalikan 80% x Rp2.280.000 secara keliru.',
                'quick_tip' => 'Jangan pernah kurangi harga jual langsung dengan persentase untung; selalu bagi harga jual dengan (100% + %Untung).',
            ],

            // 13 SOAL TKP
            'Anda bertugas di loket informasi rumah sakit daerah. Seorang ibu muda tampak panik mencari ruang IGD sementara keluarganya sedang memerlukan penanganan darurat di pintu samping. Tindakan cepat dan tepat yang Anda lakukan adalah...' => [
                'core_answer' => 'Menenangkan sekaligus langsung mengantar atau menghubungkan ke petugas triase IGD menyelamatkan situasi darurat (Opsi A, skor 5).',
                'step_by_step' => [
                    'Dalam **situasi darurat medis**, kecepatan tindakan berempati menjadi prioritas absolut layanan publik.',
                    'Mengantar atau menghubungkan langsung ke **petugas triase IGD** memastikan pasien segera ditangani tanpa hambatan birokrasi (**Opsi A**).',
                ],
                'distractor_notes' => 'Skor 5: A (tenangkan + antar/hubung langsung ke triase); Skor 4: C (tunjuk arah + panggil perawat); Skor 3: E (tunjuk denah); Skor 2: B (suruh ambil antrean); Skor 1: D (lempar ke satpam).',
                'quick_tip' => 'Untuk kasus darurat nyawa/kesehatan di TKP, singkirkan antrean administratif dan beri aksi penyelamatan langsung.',
            ],
            'Saat Anda sedang melayani warga di loket, seorang kenalan lama datang dan menyapa dari samping sambil meminta berkasnya langsung dicetakkan tanpa mengantre. Sikap Anda yang paling tepat adalah...' => [
                'core_answer' => 'Menyapa ramah namun menolak santun permintaan menerobos dan memintanya mengambil nomor antrean (Opsi D, skor 5).',
                'step_by_step' => [
                    'Prinsip **non-diskriminasi dan keadilan layanan** melarang hak istimewa antrean bagi kenalan atau kerabat.',
                    'Tetap jaga kesantunan dengan menyapa ramah sembari tegas mengarahkannya ke **prosedur nomor antrean** (**Opsi D**).',
                ],
                'distractor_notes' => 'Skor 5: D (ramah + tolak santun + wajib antre); Skor 4: B (minta tunggu hingga antrean habis); Skor 3: A (arahkan loket lain); Skor 2: C (titip diproses istirahat); Skor 1: E (langsung proses).',
                'quick_tip' => 'Tolak nepotisme antrean dengan dua sisi seimbang: sikap tetap ramah, tetapi prosedur antrean tidak ditawar.',
            ],
            'Dalam persiapan acara pameran inovasi daerah yang melibatkan banyak unit kerja, rekan penanggung jawab dekorasi stan mengalami kendala mendadak karena vendor utamanya membatalkan pengiriman sehari sebelum acara. Sikap Anda yang paling tepat adalah...' => [
                'core_answer' => 'Turun tangan mengoordinasikan vendor cadangan dan mengajak gotong royong menyelamatkan pameran bersama (Opsi C, skor 5).',
                'step_by_step' => [
                    'Aspek **Jejaring Kerja** menguji solidaritas lintas unit saat terjadi **krisis H-1 acara bersama**.',
                    'Menggerakkan jaringan **vendor cadangan** serta **gotong royong tim** jauh lebih berdampak daripada sekadar memberi saran verbal (**Opsi C**).',
                ],
                'distractor_notes' => 'Skor 5: C (koordinasi vendor cadangan + gotong royong); Skor 4: E (beri kontak vendor); Skor 3: A (saran pakai stok gudang); Skor 2: B (sekadar semangati); Skor 1: D (masa bodoh).',
                'quick_tip' => 'Saat rekan lintas unit mengalami keadaan darurat kerja bersama, pilih aksi kolaboratif nyata ketimbang sekadar memberi saran.',
            ],
            'Atasan menugaskan Anda bekerja berpasangan dengan seorang rekan kerja yang pernah berselisih paham dengan Anda beberapa bulan lalu mengenai pembagian beban kerja. Sikap Anda menghadapi penugasan tersebut adalah...' => [
                'core_answer' => 'Mengesampingkan ego pribadi, membuka komunikasi santun, dan menyepakati pembagian tugas demi target (Opsi B, skor 5).',
                'step_by_step' => [
                    'Profesionalitas ASN menuntut pemisahan tegas antara **sentimen pribadi masa lalu** dan **amanah tugas organisasi**.',
                    'Berinisiatif membuka **komunikasi santun** serta **pembagian tugas transparan** mencegah konflik lama terulang (**Opsi B**).',
                ],
                'distractor_notes' => 'Skor 5: B (esampingkan masalah + inisiatif komunikasi + bagi tugas jelas); Skor 4: D (terima dan kerja sesuai porsi); Skor 3: A (chat seperlunya); Skor 2: E (minta pindah); Skor 1: C (menolak).',
                'quick_tip' => 'Saat dipasangkan dengan rekan bermasalah di masa lalu, nilai 5 selalu milik sikap proaktif berdamai dan membagi tugas jelas.',
            ],
            'Saat Anda ditugaskan menjadi panitia kegiatan sosialisasi kebijakan publik di daerah yang sebagian besar warganya merupakan masyarakat lanjut usia dengan kebiasaan berbicara pelan dan menghormati tata krama lokal, sikap Anda sebagai narasumber adalah...' => [
                'core_answer' => 'Menyapa sesuai tata krama lokal, berbicara pelan-jelas, dan sabar mendengar menyentuh audiens lansia (Opsi E, skor 5).',
                'step_by_step' => [
                    'Sesuaikan strategi komunikasi sosial budaya dengan karakter audiens: **masyarakat lanjut usia** di daerah setempat.',
                    'Memakai **tata krama lokal**, tempo bicara **jelas dan sederhana**, serta **sabar mendengarkan** memastikan pesan kebijakan diterima hangat (**Opsi E**).',
                ],
                'distractor_notes' => 'Skor 5: E (tata krama lokal + bahasa sederhana + sabar mendengar); Skor 4: A (bahasa Indonesia sederhana ramah); Skor 3: C (bagi selebaran); Skor 2: D (bahasa teknis pusat); Skor 1: B (mempercepat bicara).',
                'quick_tip' => 'Komunikasi Sosial Budaya terbaik memadukan adaptasi adat lokal sekaligus kesesuaian gaya dengan kondisi audiens.',
            ],
            'Di lingkungan kerja baru Anda terdapat tradisi rutin arisan atau penggalangan dana sukarela untuk menjenguk rekan kerja yang sedang sakit atau tertimpa musibah, sementara Anda belum terbiasa dengan mekanisme tersebut. Sikap Anda adalah...' => [
                'core_answer' => 'Beradaptasi positif dengan berpartisipasi sesuai kemampuan menjaga kebersamaan dan empati kantor (Opsi A, skor 5).',
                'step_by_step' => [
                    'Tradisi menjenguk rekan sakit bernilai **empati sosial** dan mempererat ikatan kekeluargaan unit kerja.',
                    'Menyesuaikan diri dengan ikut **berpartisipasi sesuai kemampuan** menunjukkan kecerdasan **adaptasi sosial budaya** (**Opsi A**).',
                ],
                'distractor_notes' => 'Skor 5: A (adaptasi positif + ikut sesuai kemampuan); Skor 4: D (ikut menyumbang saat musibah); Skor 3: B (amati dulu); Skor 2: C (hanya doa di grup); Skor 1: E (tolak terang-terangan).',
                'quick_tip' => 'Selama tradisi kantor positif dan bersifat sosial-kebersamaan, pilih opsi beradaptasi dan ikut serta sesuai kemampuan.',
            ],
            'Saat aplikasi layanan daring instansi mengalami kendala pembaruan sistem sehingga terjadi perlambatan proses verifikasi selama beberapa jam, sejumlah warganet mulai menanyakan status pengajuan mereka di media sosial resmi instansi. Sebagai admin media sosial resmi, tindakan Anda adalah...' => [
                'core_answer' => 'Berkoordinasi dengan tim TI, merilis info resmi transparan, dan menyediakan kanal bantuan aktif (Opsi C, skor 5).',
                'step_by_step' => [
                    'Komunikasi digital publik membutuhkan **kejelasan estimasi perbaikan**, bukan sekadar permintaan maaf pasif.',
                    'Koordinasi dengan **tim teknis**, rilis **pengumuman resmi transparan**, serta info **kanal bantuan alternatif** meredakan keresahan warganet (**Opsi C**).',
                ],
                'distractor_notes' => 'Skor 5: C (koordinasi teknis + info resmi + kanal alternatif); Skor 4: E (balas komentar satu per satu); Skor 3: A (pengumuman tanpa tindak lanjut); Skor 2: B (tutup komentar); Skor 1: D (abaikan).',
                'quick_tip' => 'Saat layanan digital gangguan, publik butuh kejelasan estimasi pulih dan saluran darurat, bukan penutupan kolom komentar.',
            ],
            'Komputer kerja Anda menampilkan peringatan pembaruan keamanan sistem operasi (security patch) saat Anda sedang menyusun laporan penting yang tidak terlalu mendesak tenggatnya. Sikap terbaik Anda terkait pemeliharaan perangkat TI kantor adalah...' => [
                'core_answer' => 'Mencadangkan dokumen ke penyimpanan aman lalu segera memperbarui keamanan sistem menjaga aset TI (Opsi D, skor 5).',
                'step_by_step' => [
                    'Laporan saat ini **tidak mendesak**, sementara **security patch** krusial menutup celah serangan siber.',
                    '**Cadangkan dokumen** ke media aman kantor lalu segera jalankan **pembaruan sistem** agar produktivitas dan keamanan sama-sama terjaga (**Opsi D**).',
                ],
                'distractor_notes' => 'Skor 5: D (backup dokumen + update segera); Skor 4: B (update sebelum pulang); Skor 3: A (tunggu petugas TI); Skor 2: E (tunda berbulan-bulan); Skor 1: C (matikan auto-update).',
                'quick_tip' => 'Pemeliharaan keamanan TI mendapat skor 5 jika mendahulukan pencadangan data aman sebelum segera memasang pembaruan.',
            ],
            'Anda menerima kritik tajam dari pimpinan mengenai struktur laporan evaluasi program yang Anda susun karena dianggap belum menampilkan data capaian secara terukur. Reaksi profesional yang paling tepat adalah...' => [
                'core_answer' => 'Menerima lapang dada tanpa defensif, meminta arahan metrik, dan merevisi laporan terukur (Opsi A, skor 5).',
                'step_by_step' => [
                    'Kritik pimpinan adalah masukan peningkatan **mutu kinerja**, bukan serangan personal.',
                    'Menghindari sikap **defensif**, meminta klarifikasi **indikator terukur**, dan **segera menyempurnakan laporan** mencerminkan profesionalisme tinggi (**Opsi A**).',
                ],
                'distractor_notes' => 'Skor 5: A (lapang dada + klarifikasi metrik + revisi terukur); Skor 4: C (catat kritik + revisi angka); Skor 3: E (tanya rekan); Skor 2: B (berdalih contoh lama); Skor 1: D (tersinggung).',
                'quick_tip' => 'Respons ideal terhadap kritik atasan di TKP: dengarkan terbuka, klarifikasi ekspektasi standar, dan perbaiki cepat.',
            ],
            'Menjelang akhir tahun anggaran, beban verifikasi dokumen pertanggungjawaban meningkat drastis sementara Anda ditawari rekan luar kantor pekerjaan sampingan dengan bayaran tinggi yang menyita waktu malam dan akhir pekan. Sikap Anda yang paling tepat adalah...' => [
                'core_answer' => 'Menolak tawaran sampingan demi menjaga fokus, ketelitian verifikasi, dan target akhir tahun instansi (Opsi E, skor 5).',
                'step_by_step' => [
                    'Masa tutup tahun anggaran menuntut **ketelitian penuh** dan kebugaran kerja agar tidak terjadi salah verifikasi keuangan negara.',
                    '**Menolak tawaran sampingan** menegaskan prioritas mutlak pada **tanggung jawab utama ASN** (**Opsi E**).',
                ],
                'distractor_notes' => 'Skor 5: E (tolak demi fokus dan akurasi instansi); Skor 4: B (tunda hingga selesai tutup tahun); Skor 3: C (ambil porsi kecil); Skor 2: A (ambil penuh dan begadang); Skor 1: D (utamakan sampingan).',
                'quick_tip' => 'Ketika kerja sampingan membahayakan kualitas tugas utama negara di masa puncak, menolak adalah wujud profesionalisme tertinggi.',
            ],
            'Dalam rapat penetapan standar operasional prosedur (SOP) baru, usulan perbaikan alur kerja yang Anda ajukan berdasarkan data lapangan tidak terpilih karena mayoritas peserta rapat memilih alternatif usulan lain. Sikap Anda setelah keputusan ditetapkan adalah...' => [
                'core_answer' => 'Menerima sportif, menjalankan SOP terpilih optimal, dan mencatat evaluasi objektif untuk perbaikan berkala (Opsi B, skor 5).',
                'step_by_step' => [
                    'Sportivitas organisasi menuntut ketaatan penuh terhadap **keputusan kolektif rapat**, meski ide pribadi tidak terpilih.',
                    'Menjalankan SOP terpilih dengan komitmen penuh sambil menyiapkan **catatan evaluasi objektif** berguna bagi penyempurnaan di masa depan (**Opsi B**).',
                ],
                'distractor_notes' => 'Skor 5: B (lapang dada + jalankan optimal + catatan evaluasi); Skor 4: D (hormati dan jalankan); Skor 3: A (jalankan + catat kendala); Skor 2: C (setengah hati); Skor 1: E (pakai cara lama).',
                'quick_tip' => 'Saat ide kalah suara di rapat, jalankan keputusan final dengan komitmen 100% dan evaluasi secara konstruktif.',
            ],
            'Anda menemukan selebaran anonim yang diletakkan di area musala kantor berisi ajakan boikot terhadap kegiatan bakti sosial lintas agama yang diselenggarakan oleh instansi Anda. Tindakan yang paling tepat Anda lakukan adalah...' => [
                'core_answer' => 'Mengamankan selebaran sebagai bukti tanpa menyebarkannya, melapor pimpinan, dan mendukung baksos (Opsi C, skor 5).',
                'step_by_step' => [
                    'Selebaran boikot lintas agama termasuk **provokasi intoleransi** di lingkungan kantor yang perlu ditelusuri secara tertib.',
                    '**Amankan bukti**, cegah penyebaran rumor, **lapor ke pimpinan/keamanan**, dan tetap dukung kegiatan **persatuan lintas agama** (**Opsi C**).',
                ],
                'distractor_notes' => 'Skor 5: C (amankan bukti + stop sebar + lapor + dukung baksos); Skor 4: A (ambil + serahkan pimpinan); Skor 3: E (buang tanpa lapor); Skor 2: D (foto dan sebar di grup); Skor 1: B (biarkan saja).',
                'quick_tip' => 'Jangan memotret dan menyebar selebaran provokatif ke grup WA; amankan sebagai barang bukti untuk pimpinan.',
            ],
            'Seorang kenalan mengirimkan pesan berantai berisi berita bohong (hoaks) yang mengadu domba masyarakat dengan narasi kekerasan terhadap kelompok tertentu disertai ajakan "sebarkan sebelum dihapus". Sebagai ASN yang menjunjung nilai kebangsaan, sikap Anda adalah...' => [
                'core_answer' => 'Menghentikan sebaran, cek fakta resmi, mengedukasi pengirim santun, dan melapor konten provokatif (Opsi D, skor 5).',
                'step_by_step' => [
                    'Kalimat **"sebarkan sebelum dihapus"** adalah ciri khas **hoaks adu domba** pemecah belah persatuan.',
                    'Putus rantai pesan, verifikasi lewat **kanal pemeriksa fakta**, beri **edukasi santun** ke pengirim, serta lapor bila beredar masif (**Opsi D**).',
                ],
                'distractor_notes' => 'Skor 5: D (putus rantai + cek fakta + edukasi + lapor); Skor 4: B (tidak teruskan + ingatkan verifikasi); Skor 3: A (hapus diam); Skor 2: C (tanya dengan meneruskan); Skor 1: E (sebar ke keluarga).',
                'quick_tip' => 'Jangan membantu penyebar hoaks dengan dalih "sekadar bertanya di grup"; verifikasi di kanal resmi dan edukasi pengirim.',
            ],
        ];
    }
}
