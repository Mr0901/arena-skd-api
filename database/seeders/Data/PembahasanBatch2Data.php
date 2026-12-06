<?php

namespace Database\Seeders\Data;

/**
 * Pembahasan terstruktur 4 bagian untuk 30 soal BatchSoalSkd2Seeder (8 TWK, 10 TIU, 12 TKP).
 */
class PembahasanBatch2Data
{
    /**
     * @return array<string, array{core_answer: string, step_by_step: list<string>, distractor_notes: string, quick_tip: string}>
     */
    public static function entries(): array
    {
        return [
            // 8 SOAL TWK
            'Dalam proyek strategis pembangunan bendungan di daerah pedalaman, masyarakat adat setempat sempat khawatir situs budaya leluhur mereka terganggu. Pemerintah daerah bersama kementerian teknis mengundang tetua adat untuk memetakan ulang zona aman situs sekaligus mengintegrasikan kearifan lokal pengelolaan air. Sikap tersebut mencerminkan prinsip nasionalisme berupa...' => [
                'core_answer' => 'Musyawarah dengan tetua adat mencerminkan nasionalisme inklusif yang menghormati hak adat (Opsi B).',
                'step_by_step' => [
                    'Proyek strategis nasional dijalankan tanpa mengorbankan **situs budaya leluhur** masyarakat adat (**Pasal 18B ayat 2 UUD 1945**).',
                    'Mengundang **tetua adat** untuk memetakan zona aman sekaligus memadukan **kearifan lokal** menumbuhkan persatuan pembangunan (**Opsi B**).',
                ],
                'distractor_notes' => 'Opsi A dan D bersifat koersif/sepihak; Opsi C mendahulukan primordialisme di atas kepentingan nasional; Opsi E menolak seluruh pembangunan modern.',
                'quick_tip' => 'Nasionalisme pembangunan selalu memadukan kemajuan proyek negara dengan dialog penghormatan hak masyarakat adat.',
            ],
            'Seorang kepala subbagian umum menggunakan kendaraan dinas operasional berpelat merah beserta kartu bahan bakar kantor untuk perjalanan wisata keluarga ke luar provinsi selama masa cuti bersama. Perbuatan tersebut merupakan pelanggaran nilai integritas ASN, khususnya dalam aspek...' => [
                'core_answer' => 'Pemakaian mobil dinas dan BBM kantor untuk wisata melanggar kejujuran dan akuntabilitas aset (Opsi D).',
                'step_by_step' => [
                    'Identifikasi objek pelanggaran: **kendaraan dinas berpelat merah** dan **kartu BBM kantor** adalah aset negara khusus tugas kedinasan.',
                    'Menggunakannya untuk **wisata keluarga** saat cuti bersama mencampuradukkan fasilitas jabatan dengan kepentingan pribadi (**Opsi D**).',
                ],
                'distractor_notes' => 'Opsi A, B, C, dan E adalah pembenaran keliru karena cuti maupun status struktural tidak memberi hak pakai aset negara untuk rekreasi pribadi.',
                'quick_tip' => 'Fasilitas pelat merah hanya sah untuk dinas; memakainya untuk mudik atau wisata selalu melanggar integritas akuntabilitas.',
            ],
            'Menghadapi potensi krisis pangan akibat perubahan iklim global, para penyuluh pertanian ASN bersama gabungan kelompok tani mengembangkan varietas benih lokal tahan kekeringan dan membangun lumbung pangan desa berbasis koperasi. Upaya tersebut merupakan wujud bela negara karena...' => [
                'core_answer' => 'Pengembangan benih tahan kekeringan memperkuat ketahanan pangan sebagai bela negara sesuai profesi (Opsi A).',
                'step_by_step' => [
                    'Kenali jenis ancaman: **krisis pangan** akibat perubahan iklim adalah **ancaman nonmiliter** bagi stabilitas nasional.',
                    'Sesuai **Pasal 6 ayat (2) huruf d UU 23/2019**, penyuluh pertanian melaksanakan **bela negara melalui pengabdian profesi** (**Opsi A**).',
                ],
                'distractor_notes' => 'Opsi B dan E salah karena tugas militer/pertahanan bersenjata tetap di TNI; Opsi C dan D justru mendistorsi tata kelola distribusi pangan.',
                'quick_tip' => 'Inovasi profesi sipil untuk ketahanan pangan, kesehatan, atau energi termasuk bela negara menghadapi ancaman nonmiliter.',
            ],
            'Seorang polisi kehutanan secara konsisten melakukan patroli pencegahan pembalakan liar di kawasan hutan lindung sekaligus mengedukasi masyarakat penyangga tentang bahaya pembukaan lahan dengan cara membakar. Kontribusi tersebut mencerminkan kesadaran bela negara dalam menghadapi ancaman nir-militer berupa...' => [
                'core_answer' => 'Patroli cegah pembalakan liar dan karhutla menangkal ancaman kerusakan ekologis dan bencana (Opsi E).',
                'step_by_step' => [
                    'Cermati fokus tugas: melindungi **hutan lindung** dari **pembalakan liar** dan **pembakaran lahan**.',
                    'Dampak langsung pelanggaran tersebut ialah **kerusakan ekologis**, kabut asap, serta bencana alam yang mengancam keselamatan warga (**Opsi E**).',
                ],
                'distractor_notes' => 'Opsi A merupakan ancaman militer, sedangkan Opsi B, C, dan D tidak berkaitan dengan perlindungan hutan lindung maupun kebakaran lahan.',
                'quick_tip' => 'Kata kunci hutan lindung, karhutla, atau pencemaran pada soal bela negara selalu merujuk pada ancaman nir-militer ekologis.',
            ],
            'Kebijakan penyesuaian subsidi energi agar lebih tepat sasaran—dengan mengalihkan sebagian dana untuk bantuan langsung produktif bagi nelayan kecil, petani prasejahtera, dan pelaku usaha mikro—mencerminkan pengamalan nilai Pancasila yang menekankan pada...' => [
                'core_answer' => 'Pengalihan subsidi untuk nelayan kecil dan UMKM mengamalkan Sila Kelima Keadilan Sosial (Opsi C).',
                'step_by_step' => [
                    'Analisis tujuan kebijakan: mengalihkan subsidi agar dinikmati **nelayan kecil, petani prasejahtera, dan usaha mikro**.',
                    'Pemerataan akses ekonomi yang berpihak kepada **kelompok rentan** adalah wujud **Sila Kelima Pancasila** dan **Pasal 34 UUD 1945** (**Opsi C**).',
                ],
                'distractor_notes' => 'Opsi A menolak perlindungan negara; Opsi B membagi rata tanpa keadilan proporsional; Opsi D dan E bertentangan dengan semangat ekonomi kerakyatan.',
                'quick_tip' => 'Kata kunci "tepat sasaran bagi rakyat prasejahtera/kelompok rentan" selalu mencerminkan Sila Kelima Pancasila.',
            ],
            'Sesuai Pasal 18 ayat (5) UUD NRI Tahun 1945, pemerintah daerah menjalankan otonomi seluas-luasnya dalam kerangka NKRI, kecuali urusan pemerintahan yang oleh undang-undang ditentukan sebagai urusan Pemerintah Pusat. Manakah kelompok urusan pemerintahan absolut yang tetap menjadi kewenangan mutlak Pemerintah Pusat?' => [
                'core_answer' => 'Enam urusan absolut Pusat ialah politik luar negeri, pertahanan, keamanan, yustisi, moneter-fiskal, dan agama (Opsi B).',
                'step_by_step' => [
                    'Rujuk **Pasal 10 ayat (1) UU No. 23 Tahun 2014** sebagai aturan pelaksana **Pasal 18 ayat (5) UUD 1945**.',
                    'Terdapat **6 urusan absolut** Pemerintah Pusat: **politik luar negeri, pertahanan, keamanan, yustisi, moneter-fiskal nasional, dan agama** (**Opsi B**).',
                ],
                'distractor_notes' => 'Opsi A, C, D, dan E semuanya merupakan urusan pemerintahan konkuren yang diserahkan kepada pemerintah daerah provinsi maupun kabupaten/kota.',
                'quick_tip' => 'Hafalkan akronim 6 urusan absolut Pusat: POL-HAN-KAM-YUS-MON-GA (Polugri, Pertahanan, Keamanan, Yustisi, Moneter/Fiskal, Agama).',
            ],
            'Ungkapan "Bhinneka Tunggal Ika Tan Hana Dharma Mangrwa" dalam Kitab Sutasoma karya Mpu Tantular awalnya mengajarkan kerukunan antarumat beragama pada masa Majapahit. Dalam konteks kehidupan bernegara masa kini, prinsip Bhinneka Tunggal Ika menuntut warga negara untuk...' => [
                'core_answer' => 'Bhinneka Tunggal Ika menuntut pengakuan atas kemajemukan tanpa mengorbankan persatuan nasional (Opsi D).',
                'step_by_step' => [
                    'Pahami makna **Bhinneka Tunggal Ika**: berbeda-beda namun tetap satu jua dalam bingkai **NKRI**.',
                    'Kemajemukan **suku, agama, ras, dan budaya** dirawat sebagai kekayaan bersama sambil tetap setia pada **persatuan nasional** (**Opsi D**).',
                ],
                'distractor_notes' => 'Opsi A memaksakan penyeragaman budaya; Opsi B mengarah pada segregasi sosial; Opsi C diskriminatif terhadap minoritas; Opsi E memupuk primordialisme sempit.',
                'quick_tip' => 'Bhinneka Tunggal Ika menolak penyeragaman paksa sekaligus menolak perpecahan: beragam dalam ekspresi, satu dalam kedaulatan.',
            ],
            'Bacalah paragraf berikut dengan saksama: "Penerapan sistem tanda tangan elektronik tersertifikasi di lingkungan kementerian memangkas waktu pengesahan surat dinas dari rata-rata tiga hari menjadi kurang dari dua jam. Selain menjamin keaslian identitas penanda tangan melalui enkripsi kriptografi, dokumen elektronik juga menghilangkan risiko pemalsuan tanda tangan basah. Meski investasi infrastruktur awalnya relatif besar, efisiensi biaya cetak dan pengiriman kertas dalam jangka panjang terbukti jauh lebih hemat." Ide pokok paragraf tersebut adalah...' => [
                'core_answer' => 'Kalimat utama di awal memuat gagasan efisiensi dan keamanan tanda tangan elektronik kementerian (Opsi A).',
                'step_by_step' => [
                    'Identifikasi jenis paragraf: kalimat pertama bersifat **umum (deduktif)** tentang pemangkasan waktu pengesahan surat dinas.',
                    'Kalimat kedua dan ketiga merinci bukti penjelas berupa **keamanan kriptografi** dan **efisiensi biaya**.',
                    'Maka ide pokoknya adalah **manfaat efisiensi dan keamanan tanda tangan elektronik tersertifikasi di kementerian** (**Opsi A**).',
                ],
                'distractor_notes' => 'Opsi B hanya mencuplik bagian penjelas kalimat ketiga; Opsi C, D, dan E membahas hal yang tidak dijelaskan dalam paragraf.',
                'quick_tip' => 'Untuk mencari ide pokok, temukan kalimat yang paling umum di awal/akhir lalu rangkum semua kalimat penjelasnya.',
            ],

            // 10 SOAL TIU
            'Jika tingkat kepatuhan pajak meningkat, maka penerimaan kas negara bertambah. Jika penerimaan kas negara bertambah, maka anggaran pembangunan infrastruktur daerah dapat diperluas. Faktanya, anggaran pembangunan infrastruktur daerah tidak dapat diperluas. Simpulan yang paling tepat adalah...' => [
                'core_answer' => 'Silogisme hipotesis dan Modus Tollens menyimpulkan tingkat kepatuhan pajak tidak meningkat (Opsi C).',
                'step_by_step' => [
                    'Gabungkan premis implikasi berantai: **P (kepatuhan pajak naik) -> Q (kas naik) -> R (anggaran infrastruktur meluas)**, ringkasnya **P -> R**.',
                    'Fakta menunjukkan **~R** (anggaran pembangunan infrastruktur tidak dapat diperluas).',
                    'Dengan **Modus Tollens**, disimpulkan **~P**, yakni **tingkat kepatuhan pajak tidak meningkat** (**Opsi C**).',
                ],
                'distractor_notes' => 'Opsi A, B, D, dan E bertentangan dengan kesimpulan valid Modus Tollens (~R menghasilkan ~P, bukan P atau Q).',
                'quick_tip' => 'Pada rantai P -> Q -> R dengan fakta ~R, coret bagian tengah Q dan langsung simpulkan ~P.',
            ],
            'Semua arsiparis madya menguasai sistem kearsipan elektronik. Sebagian pegawai Sekretariat Daerah adalah arsiparis madya. Tidak ada arsiparis madya yang berstatus tenaga kontrak harian. Simpulan yang paling sah adalah...' => [
                'core_answer' => 'Sebagian pegawai Setda adalah arsiparis madya yang mahir kearsipan elektronik dan bukan kontrak (Opsi E).',
                'step_by_step' => [
                    'Kelompok irisan adalah **sebagian pegawai Sekretariat Daerah** yang merupakan **arsiparis madya**.',
                    'Seluruh arsiparis madya pasti **menguasai sistem kearsipan elektronik** sekaligus **bukan tenaga kontrak harian**.',
                    'Maka kesimpulan tepat: **sebagian pegawai Sekretariat Daerah menguasai kearsipan elektronik dan bukan kontrak harian** (**Opsi E**).',
                ],
                'distractor_notes' => 'Opsi A menggeneralisasi "semua"; Opsi B membalik himpunan secara salah; Opsi C dan D bertentangan langsung dengan premis.',
                'quick_tip' => 'Irisan "sebagian X adalah Y" mewarisi seluruh sifat mutlak milik Y, baik sifat positif maupun larangannya.',
            ],
            'Enam kepala bidang (A, B, C, D, E, dan F) duduk mengelilingi meja bundar pada kursi bernomor 1 sampai 6 berurutan searah jarum jam dengan ketentuan: (1) A duduk di kursi nomor 1 berhadapan langsung dengan D di kursi nomor 4; (2) C duduk bersebelahan dengan D, dan F duduk berhadapan langsung dengan C; (3) B duduk berhadapan langsung dengan E, dan B tidak bersebelahan dengan D; (4) Jika bergerak searah jarum jam dari A menuju D (1 -> 2 -> 3 -> 4), urutan kursi melewati B terlebih dahulu sebelum C. Siapakah yang duduk berhadapan langsung dengan B sekaligus bersebelahan dengan F?' => [
                'core_answer' => 'Susunan melingkar 1-A, 2-B, 3-C, 4-D, 5-E, 6-F menunjuk E di kursi 5 (Opsi D).',
                'step_by_step' => [
                    'Kunci dari syarat (1): **1 = A** dan **4 = D** (pada meja 6 kursi, pasangan berhadapan selisih 3 nomor).',
                    'Dari syarat (2) dan (4), searah jarum jam 1 -> 2 -> 3 -> 4 melewati B lalu C di sebelah D, maka **2 = B** dan **3 = C**.',
                    'Berhadapan dengan C (3) adalah **6 = F**; berhadapan dengan B (2) adalah **5 = E** (yang bersebelahan dengan F di 6, **Opsi D**).',
                ],
                'distractor_notes' => 'B duduk di kursi nomor 2; satu-satunya kursi yang tepat berhadapan dengan nomor 2 pada lingkaran 6 kursi adalah nomor 5 (E).',
                'quick_tip' => 'Pada meja bundar 6 kursi, posisi berhadapan selalu berselisih 3 nomor: (1,4), (2,5), dan (3,6).',
            ],
            'Sebuah instansi akan membentuk tim audit beranggotakan tepat 4 orang dari 3 auditor senior (Adi, Budi, Cici) dan 3 auditor junior (Dani, Eka, Fani) dengan aturan: (1) Tim wajib terdiri atas tepat 2 auditor senior dan 2 auditor junior; (2) Jika Adi terpilih, maka Dani tidak boleh dipilih; (3) Budi dan Cici tidak boleh dipilih secara bersamaan. Berdasarkan aturan tersebut, manakah pernyataan yang PASTI BENAR?' => [
                'core_answer' => 'Larangan Budi-Cici bersama memaksa Adi masuk sehingga Dani gugur dan Eka-Fani pasti terpilih (Opsi B).',
                'step_by_step' => [
                    'Butuh **2 senior** dari Adi, Budi, Cici, namun **Budi dan Cici tidak boleh bersama**; artinya **Adi PASTI terpilih**.',
                    'Karena **Adi terpilih**, syarat (2) menggugurkan **Dani** dari kandidat auditor junior.',
                    'Karena butuh **2 junior** dari Dani, Eka, Fani sementara Dani gugur, maka **Eka dan Fani PASTI terpilih** bersama Adi (**Opsi B**).',
                ],
                'distractor_notes' => 'Opsi A melanggar syarat (2) karena Adi pasti masuk; Opsi C, D, dan E bertentangan dengan kewajiban terpilihnya Adi, Eka, dan Fani.',
                'quick_tip' => 'Saat dua dari tiga kandidat tidak boleh berduet, kandidat ketiga di grup itu otomatis wajib terpilih.',
            ],
            'Hitunglah hasil operasi bilangan berikut: (5/8) x 128 + 37,5% x 80 - (3/4) x 36 = ...' => [
                'core_answer' => 'Konversi 37,5% = 3/8 menyederhanakan perhitungan menjadi 80 + 30 - 27 = 83 (Opsi C).',
                'step_by_step' => [
                    'Suku 1: **(5/8) x 128 = 5 x 16 = 80**.',
                    'Suku 2: konversi **37,5% = 3/8**, lalu **(3/8) x 80 = 3 x 10 = 30**.',
                    'Suku 3: **(3/4) x 36 = 3 x 9 = 27**, sehingga hasil akhir **80 + 30 - 27 = 83** (**Opsi C**).',
                ],
                'distractor_notes' => 'Opsi A (79), B (81), D (85), dan E (87) timbul bila salah mengonversi 37,5% atau keliru membagi 128 dengan 8.',
                'quick_tip' => 'Hafal cepat persen istimewa: 12,5% = 1/8, 25% = 2/8, 37,5% = 3/8, 62,5% = 5/8, 87,5% = 7/8.',
            ],
            'Nilai dari 2 1/4 x 16 + 0,625 x 48 - 18 : 0,75 adalah...' => [
                'core_answer' => 'Mengubah pecahan campuran dan desimal ke pecahan biasa memberi 36 + 30 - 24 = 42 (Opsi C).',
                'step_by_step' => [
                    'Suku 1: ubah **2 1/4 = 9/4**, lalu **(9/4) x 16 = 9 x 4 = 36**.',
                    'Suku 2: ubah **0,625 = 5/8**, lalu **(5/8) x 48 = 5 x 6 = 30**.',
                    'Suku 3: **18 : (3/4) = 18 x (4/3) = 24**, sehingga hasil akhir **36 + 30 - 24 = 42** (**Opsi C**).',
                ],
                'distractor_notes' => 'Kesalahan sering muncul saat menghitung 18 : 0,75 menjadi 18 x 0,75 = 13,5 bukan dikali kebalikannya (4/3).',
                'quick_tip' => 'Pembagian dengan 0,75 selalu ekuivalen dengan perkalian 4/3, sehingga angka membesar bukan mengecil.',
            ],
            'Tentukan angka yang tepat untuk melengkapi deret berikut: 2, 5, 12, 27, 58, 121, ...' => [
                'core_answer' => 'Pola rekursif (x2 + n) menghasilkan suku ketujuh 121 x 2 + 6 = 248 (Opsi D).',
                'step_by_step' => [
                    'Uji kelipatan mendekati **x 2**: **2x2+1 = 5**, **5x2+2 = 12**, **12x2+3 = 27**, **27x2+4 = 58**, **58x2+5 = 121**.',
                    'Amati penambahnya naik berurutan **+1, +2, +3, +4, +5**, sehingga berikutnya **+6**.',
                    'Hitung suku berikutnya: **121 x 2 + 6 = 242 + 6 = 248** (**Opsi D**).',
                ],
                'distractor_notes' => 'Opsi A (242) lupa menambahkan +6; Opsi B (246), C (247), dan E (250) meleset pada nilai penambah urutan ke-6.',
                'quick_tip' => 'Jika angka deret naik hampir dua kali lipat setiap langkah, langsung uji pola Un+1 = 2 x Un + selisih.',
            ],
            'Sebuah tangki air dapat diisi penuh oleh keran A saja dalam 6 jam, sedangkan keran B saja dapat mengisinya penuh dalam 4 jam. Jika kedua keran dibuka bersamaan dari kondisi tangki kosong, P adalah waktu (dalam menit) yang dibutuhkan hingga tangki penuh dan Q = 150 menit. Hubungan yang tepat antara P dan Q adalah...' => [
                'core_answer' => 'Gabungan 6 jam dan 4 jam mengisi tangki dalam 2,4 jam (144 menit), sehingga P < Q (Opsi B).',
                'step_by_step' => [
                    'Hitung laju gabungan per jam: **1/6 + 1/4 = (2 + 3)/12 = 5/12 tangki/jam**.',
                    'Balikkan laju untuk memperoleh waktu penuh: **12/5 jam = 2,4 jam**.',
                    'Konversi ke menit: **P = 2,4 x 60 = 144 menit**; dibandingkan **Q = 150 menit**, maka **P < Q** (**Opsi B**).',
                ],
                'distractor_notes' => 'Opsi A, C, D, dan E salah karena waktu kerja gabungan selalu lebih singkat dari 3 jam dan bernilai eksak 144 menit.',
                'quick_tip' => 'Rumus cepat kerja gabungan 2 keran: t = (A x B)/(A + B) = (6 x 4)/(6 + 4) = 24/10 = 2,4 jam.',
            ],
            'Seorang pedagang membeli 40 kg beras dengan harga total Rp480.000. Sebanyak 30 kg beras dijual dengan harga Rp14.000 per kg, sedangkan sisa 10 kg dijual dengan harga Rp10.800 per kg. Berapakah persentase keuntungan atau kerugian pedagang tersebut?' => [
                'core_answer' => 'Total jual Rp528.000 dikurangi beli Rp480.000 memberi untung Rp48.000 atau 10% (Opsi A).',
                'step_by_step' => [
                    'Hitung total penjualan: **(30 x Rp14.000) + (10 x Rp10.800) = Rp420.000 + Rp108.000 = Rp528.000**.',
                    'Hitung selisih untung terhadap modal **Rp480.000**: **Rp528.000 - Rp480.000 = Rp48.000**.',
                    'Hitung persentase laba: **(48.000 / 480.000) x 100% = Untung 10%** (**Opsi A**).',
                ],
                'distractor_notes' => 'Opsi B (12%) dan C (8%) keliru mengalikan penjualan sisa; Opsi D dan E salah tanda karena harga jual lebih tinggi dari modal.',
                'quick_tip' => 'Persentase untung/rugi selalu dihitung terhadap modal awal (harga beli), bukan terhadap total harga jual.',
            ],
            'Lima tahun yang lalu, perbandingan usia Andi dan Budi adalah 3 : 4. Jika jumlah usia mereka berdua saat ini adalah 45 tahun, berapakah usia Budi pada 3 tahun yang akan datang?' => [
                'core_answer' => 'Jumlah umur 5 tahun lalu 35 tahun memberi Budi 25 tahun kini dan 28 tahun nanti (Opsi D).',
                'step_by_step' => [
                    'Tarik mundur jumlah usia **5 tahun lalu** (2 orang x 5 tahun): **45 - 10 = 35 tahun**.',
                    'Bagi sesuai rasio **3 : 4** (total **7 bagian**): **1 bagian = 35 / 7 = 5 tahun**.',
                    'Usia Budi 5 tahun lalu = **4 x 5 = 20 tahun**; usia kini = **25 tahun**; usia **3 tahun mendatang = 28 tahun** (**Opsi D**).',
                ],
                'distractor_notes' => 'Opsi B (25 tahun) adalah usia Budi saat ini; Opsi A, C, dan E lupa menggeser total usia -10 atau menambah +3.',
                'quick_tip' => 'Samakan titik waktu terlebih dulu: saat mundur 5 tahun, total umur 2 orang selalu dikurangi 2 x 5 = 10 tahun.',
            ],

            // 12 SOAL TKP
            'Seorang warga tunarungu datang ke meja informasi layanan kependudukan untuk mengurus pembaruan kartu keluarga, namun belum tersedia juru bahasa isyarat di ruangan tersebut pada hari itu. Sebagai petugas layanan, tindakan Anda adalah...' => [
                'core_answer' => 'Menyambut ramah serta memandu proses lewat media tulis atau aplikasi teks memberi layanan inklusif (Opsi B, skor 5).',
                'step_by_step' => [
                    'Nilai **Pelayanan Publik** menjamin akses setara bagi **penyandang disabilitas** tanpa penundaan.',
                    'Menggunakan **media tulis atau aplikasi teks** secara ramah memastikan pemohon tunarungu terlayani tuntas hari itu juga (**Opsi B**).',
                ],
                'distractor_notes' => 'Skor 5: B (media tulis/teks + pandu tuntas); Skor 4: D (cari rekan paham isyarat dasar); Skor 3: A (beri brosur saja); Skor 2: E (suruh bawa keluarga); Skor 1: C (suruh pulang).',
                'quick_tip' => 'Saat melayani penyandang disabilitas tanpa alat bantu ideal, ciptakan jembatan komunikasi instan hari itu juga.',
            ],
            'Anda menerima pengaduan daring dari masyarakat yang mengeluhkan lambatnya penerbitan surat keterangan di unit Anda karena formulir unggahan pada situs web sulit dipahami oleh pengguna awam. Sikap Anda yang paling tepat adalah...' => [
                'core_answer' => 'Menanggapi ramah, membantu pengadu hingga tuntas, dan meneruskan evaluasi formulir ke tim web (Opsi C, skor 5).',
                'step_by_step' => [
                    'Gabungkan solusi **jangka pendek** (membantu pengajuan berkas warga) dengan **perbaikan sistem jangka panjang**.',
                    'Meneruskan masukan perbaikan tampilan formulir ke **tim pengelola situs web** mencegah keluhan serupa berulang (**Opsi C**).',
                ],
                'distractor_notes' => 'Skor 5: C (layani tuntas + teruskan evaluasi ke tim web); Skor 4: A (pandu pengisian saja); Skor 3: E (kirim PDF panduan); Skor 2: D (kaku aturan pusat); Skor 1: B (abaikan).',
                'quick_tip' => 'Keluhan pengguna sistem di TKP Pelayanan Publik terjawab optimal oleh kombinasi bantu warga plus perbaikan sistem.',
            ],
            'Dalam sebuah tim gabungan antardivisi, salah satu divisi menunda membagikan data mentah yang Anda butuhkan untuk analisis karena khawatir terjadi kesalahpahaman interpretasi angka. Tindakan Anda untuk menjaga sinergi kerja sama adalah...' => [
                'core_answer' => 'Berdiskusi menyepakati tujuan analisis serta melibatkan mitra memverifikasi interpretasi membangun kepercayaan (Opsi E, skor 5).',
                'step_by_step' => [
                    'Pahami akar kekhawatiran divisi mitra: takut terjadi **kesalahpahaman interpretasi angka**.',
                    'Mengajak berdiskusi dan melibatkan mereka **memverifikasi interpretasi** sebelum finalisasi langsung menghilangkan hambatan ego data (**Opsi E**).',
                ],
                'distractor_notes' => 'Skor 5: E (dialog + libatkan verifikasi interpretasi); Skor 4: B (minta atasan berkomunikasi); Skor 3: D (kirim surat resmi); Skor 2: A (pakai data perkiraan lama); Skor 1: C (tuduh tidak kooperatif).',
                'quick_tip' => 'Atasi resistensi berbagi data antarunit dengan transparansi tujuan dan pelibatan verifikasi bersama.',
            ],
            'Ketika tim Anda berhasil meraih penghargaan inovasi pelayanan terbaik tingkat nasional, beberapa staf pendukung dari bagian teknologi informasi merasa kontribusi teknis mereka kurang disebut dalam sambutan pimpinan. Sebagai ketua tim pelaksana, sikap Anda adalah...' => [
                'core_answer' => 'Mengapresiasi terbuka di forum internal serta mencantumkan nama tim IT di laporan resmi menjaga solidaritas (Opsi A, skor 5).',
                'step_by_step' => [
                    'Aspek **Jejaring Kerja** menghargai kontribusi seluruh elemen pendukung di balik keberhasilan tim.',
                    'Mengakui peran mereka secara terbuka serta memastikan pencatatan di **laporan kontributor resmi** memberi pengakuan formal dan bermartabat (**Opsi A**).',
                ],
                'distractor_notes' => 'Skor 5: A (apresiasi terbuka + catat di laporan resmi); Skor 4: C (datangi pribadi ucapkan terima kasih); Skor 3: E (ajak makan bersama); Skor 2: B (berdalih waktu terbatas); Skor 1: D (klaim milik tim inti).',
                'quick_tip' => 'Pengakuan kontribusi rekan di TKP bernilai 5 bila bersifat terbuka dan tercatat secara formal dalam dokumentasi kerja.',
            ],
            'Anda ditugaskan selama enam bulan di daerah terpencil yang masyarakatnya memegang teguh tradisi musyawarah adat sebelum menerima program pemerintah baru. Padahal, jadwal pelaksanaan program dari pusat sudah sangat mepet. Sikap Anda...' => [
                'core_answer' => 'Bersilaturahmi dengan tokoh adat menjelaskan manfaat program mempercepat dukungan musyawarah adat (Opsi D, skor 5).',
                'step_by_step' => [
                    'Hormati kearifan lokal (**musyawarah adat**) tanpa mengorbankan target waktu program pemerintah.',
                    'Komunikasi santun dan langsung kepada **tokoh adat** menjembatani pemahaman manfaat program agar izin adat cepat tercapai (**Opsi D**).',
                ],
                'distractor_notes' => 'Skor 5: D (silaturahmi tokoh adat + dukung musyawarah cepat); Skor 4: B (hadiri pertemuan + sesuaikan bertahap); Skor 3: A (minta kades terabas adat); Skor 2: C (jalan sepihak); Skor 1: E (mengeluh).',
                'quick_tip' => 'Jangan pernah menerabas atau menjelekkan tradisi adat; jadikan tokoh adat mitra strategis percepatan program.',
            ],
            'Salah satu rekan kerja satu tim sedang menjalankan ibadah puasa wajib menjelang hari raya besarnya, sementara tim harus menyelenggarakan rapat evaluasi maraton seharian penuh dengan konsumsi makan siang disediakan di ruang rapat. Sikap Anda yang paling tepat adalah...' => [
                'core_answer' => 'Mengatur jeda hormati ibadahnya dan menyiapkan konsumsi kemasan untuk berbuka wujud toleransi tertinggi (Opsi B, skor 5).',
                'step_by_step' => [
                    'Aspek **Sosial Budaya** menuntut empati nyata terhadap rekan kerja yang sedang **menjalankan ibadah puasa**.',
                    'Menyesuaikan **jeda ibadah** dan mengemas **paket konsumsi agar bisa dibawa berbuka** menjaga produktivitas rapat sekaligus kenyamanan hati (**Opsi B**).',
                ],
                'distractor_notes' => 'Skor 5: B (jeda ibadah + kemasan konsumsi berbuka); Skor 4: D (tanya kenyamanan + minta izin sopan); Skor 3: A (makan di kantin); Skor 2: C (biarkan seperti biasa); Skor 1: E (suruh batal puasa).',
                'quick_tip' => 'Toleransi beragama terbaik dalam rapat tim tampak dari penyesuaian jadwal ibadah dan perhatian terhadap bekal berbuka.',
            ],
            'Anda menerima surel (email) yang mengatasnamakan bagian kepegawaian pusat berisi tautan pembaruan kata sandi akun kepegawaian dengan tenggat waktu 2 jam, padahal alamat pengirimnya menggunakan domain asing mencurigakan. Tindakan Anda yang paling tepat adalah...' => [
                'core_answer' => 'Tidak mengeklik tautan, memverifikasi kanal resmi, dan melapor phishing ke tim TI melindungi instansi (Opsi C, skor 5).',
                'step_by_step' => [
                    'Kenali ciri serangan **phishing**: urgensi semu (**2 jam**), meminta **kata sandi**, dan memakai **domain pengirim mencurigakan**.',
                    'Lindungi diri serta pegawai lain: **jangan klik tautan**, verifikasi lewat **kanal resmi**, dan lapor ke **tim keamanan TI** (**Opsi C**).',
                ],
                'distractor_notes' => 'Skor 5: C (tolak klik + verifikasi resmi + lapor tim TI); Skor 4: A (konfirmasi + hapus); Skor 3: E (tandai spam pribadi); Skor 2: D (sebar tautan ke grup); Skor 1: B (klik tautan).',
                'quick_tip' => 'Hadapi email phishing di TKP TIK dengan 3 langkah: jangan klik, verifikasi resmi, lalu lapor tim IT untuk peringatan massal.',
            ],
            'Instansi Anda berencana mengintegrasikan aplikasi pengaduan warga ke sistem dashboard pimpinan berbasis cloud agar tindak lanjut laporan lebih cepat dipantau. Sebagai staf pelaksana yang terlibat, kontribusi terbaik Anda adalah...' => [
                'core_answer' => 'Aktif mempelajari alur, menguji sinkronisasi data operasional, dan memberi masukan ke tim pengembang (Opsi A, skor 5).',
                'step_by_step' => [
                    'Aspek **TIK/SPBE** menilai keterlibatan aktif ASN dalam adopsi dan penyempurnaan **aplikasi berbasis cloud**.',
                    'Ikut **menguji akurasi sinkronisasi data** dan memberi **umpan balik teknis** membuat dashboard benar-benar siap pakai (**Opsi A**).',
                ],
                'distractor_notes' => 'Skor 5: A (pelajari + uji sinkronisasi + beri masukan); Skor 4: C (ikut sosialisasi + jalankan panduan); Skor 3: E (bantu jika ditugaskan); Skor 2: D (tunggu stabil); Skor 1: B (menolak).',
                'quick_tip' => 'Dalam implementasi aplikasi baru, nilai 5 selalu milik pegawai yang mau belajar, menguji coba, dan memberi umpan balik.',
            ],
            'Dalam sebuah tim kerja, Anda melihat rekan satu bidang sering datang terlambat dan menunda penyelesaian bagian pekerjaannya sehingga membebani anggota lain menjelang tenggat waktu. Sikap profesional Anda adalah...' => [
                'core_answer' => 'Mengajak bicara empat mata secara asertif dan menyepakati jadwal progres menjaga tanggung jawab tim (Opsi D, skor 5).',
                'step_by_step' => [
                    'Hindari menggosip atau melapor sepihak sebelum berupaya **komunikasi langsung secara profesional**.',
                    'Dialog **empat mata secara santun dan asertif** menggali kendala rekan sekaligus menumbuhkan **komitmen jadwal jelas** (**Opsi D**).',
                ],
                'distractor_notes' => 'Skor 5: D (bicara empat mata asertif + komitmen jadwal); Skor 4: B (ingatkan di rapat tim); Skor 3: A (ambil alih diam-diam); Skor 2: E (lapor langsung atasan); Skor 1: C (biarkan + menggunjing).',
                'quick_tip' => 'Menegur rekan kerja indisipliner terbaik adalah empat mata dengan nada asertif, fokus solusi jadwal, bukan menghakimi.',
            ],
            'Anda ditunjuk mengikuti pelatihan peningkatan kompetensi selama 3 hari di luar kota, namun pada saat bersamaan terdapat berkas perizinan rutin yang biasanya Anda verifikasi. Langkah profesional yang Anda lakukan sebelum berangkat adalah...' => [
                'core_answer' => 'Menuntaskan berkas mendesak, serah terima rinci ke pengganti seizin atasan, dan siap diklarifikasi (Opsi E, skor 5).',
                'step_by_step' => [
                    'Pastikan peningkatan kompetensi tidak memutus **kontinuitas pelayanan perizinan** di kantor.',
                    'Selesaikan tugas mendesak, lakukan **serah terima terperinci seizin atasan**, dan tetap terbuka untuk **klarifikasi penting** (**Opsi E**).',
                ],
                'distractor_notes' => 'Skor 5: E (bereskan mendesak + serah terima resmi + siap dihubungi); Skor 4: C (serahkan ke rekan dengan catatan singkat); Skor 3: B (batal pelatihan); Skor 2: A (tunda 3 hari); Skor 1: D (berangkat tanpa info).',
                'quick_tip' => 'Dinas luar kota tidak boleh menghentikan layanan: kunci profesionalismenya ialah serah terima rapi atas persetujuan atasan.',
            ],
            'Seorang tetangga di kompleks tempat tinggal Anda mengajak Anda menghadiri kajian tertutup yang materi awalnya menanamkan kebencian terhadap aparatur negara dan menolak keabsahan hukum nasional. Sebagai seorang ASN, sikap Anda adalah...' => [
                'core_answer' => 'Menolak tegas dan santun serta melapor ke saluran kewaspadaan dini menjaga ideologi Pancasila (Opsi B, skor 5).',
                'step_by_step' => [
                    'Ajakan membenci negara dan menolak **keabsahan hukum nasional** adalah indikasi nyata **paham radikal**.',
                    'Sikap ASN sejati: **menolak tegas secara santun**, tidak ikut serta, dan melapor ke **saluran kewaspadaan dini** (**Opsi B**).',
                ],
                'distractor_notes' => 'Skor 5: B (tolak tegas + tidak terlibat + lapor kewaspadaan dini); Skor 4: A (tolak tegas + nyatakan setia Pancasila); Skor 3: D (tolak beralasan lembur); Skor 2: C (menghindar ambigu); Skor 1: E (ikut karena sungkan).',
                'quick_tip' => 'Untuk indikasi radikalisme lingkungan, sikap menolak tanpa dalih ditambah pelaporan resmi selalu meraih poin penuh.',
            ],
            'Dalam rapat penyusunan modul orientasi pegawai baru, salah satu anggota tim mengusulkan penambahan kutipan artikel dari situs anonim yang memuat sentimen negatif terhadap kelompok minoritas tertentu. Sikap Anda adalah...' => [
                'core_answer' => 'Menolak kutipan SARA secara objektif dan merekomendasikan sumber resmi inklusif menjaga modul ASN (Opsi C, skor 5).',
                'step_by_step' => [
                    'Modul orientasi pegawai baru membentuk karakter ASN, sehingga harus steril dari **sentimen SARA** dan **sumber anonim**.',
                    'Ajukan penolakan **objektif**, jelaskan risikonya bagi **nilai kebangsaan ASN**, dan tawarkan **sumber resmi inklusif** sebagai pengganti (**Opsi C**).',
                ],
                'distractor_notes' => 'Skor 5: C (tolak konten SARA + edukasi nilai ASN + beri sumber resmi); Skor 4: A (tolak karena situs anonim); Skor 3: E (serahkan penyaringan akhir ke pimpinan); Skor 2: D (diam saja); Skor 1: B (setujui).',
                'quick_tip' => 'Tolak konten intoleran di forum kerja dengan argumen objektif dan sertakan alternatif materi resmi yang inklusif.',
            ],
        ];
    }
}
