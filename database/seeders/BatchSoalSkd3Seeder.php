<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsSkdQuestionBatch;
use Illuminate\Database\Seeder;

class BatchSoalSkd3Seeder extends Seeder
{
    use SeedsSkdQuestionBatch;

    /**
     * Tambahkan 30 soal HOTS baru (7 TWK, 10 TIU, 13 TKP) untuk menggenapkan
     * total bank soal paket Tryout Gratis menjadi tepat 110 soal standar BKN
     * (30 TWK, 35 TIU, 45 TKP).
     */
    public function run(): void
    {
        $this->seedQuestionsToFreePackage($this->questions());
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function questions(): array
    {
        return [
            // =====================================================================
            // 7 SOAL TWK HOTS — Bobot tepat 5 (benar) dan 0 (salah)
            // =====================================================================
            [
                'category' => 'TWK',
                'sub_category' => 'Nasionalisme',
                'question_text' => 'Pada Kongres Pemuda II tanggal 28 Oktober 1928, para pemuda mengikrarkan Bahasa Indonesia sebagai bahasa persatuan alih-alih memilih bahasa daerah dengan jumlah penutur terbanyak pada masa itu. Keputusan bersejarah tersebut menunjukkan visi nasionalisme yang matang, yaitu...',
                'legal_reference' => 'Ikrar Sumpah Pemuda 28 Oktober 1928 & Pasal 36 UUD NRI Tahun 1945',
                'explanation_text' => 'Langkah 1: Bahasa Jawa memiliki penutur terbanyak saat itu, namun para pemuda memilih Bahasa Melayu yang berkembang menjadi Bahasa Indonesia. Langkah 2: Tujuannya adalah menciptakan alat komunikasi pemersatu yang setara tanpa dominasi satu suku tertentu. Langkah 3: Visi ini menempatkan persatuan dan kesetaraan antardaerah di atas kepentingan primordial kelompok mayoritas agar seluruh suku merasa memiliki bangsa yang sama (Opsi C).',
                'options' => [
                    ['label' => 'A', 'text' => 'Menghapus penggunaan seluruh bahasa daerah agar tidak menghambat komunikasi modern.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Menunjukkan bahwa bahasa daerah lain tidak memiliki kaidah tata bahasa yang baku.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Menempatkan persatuan dan kesetaraan antardaerah di atas kepentingan primordial kelompok mayoritas agar seluruh suku merasa memiliki bangsa yang sama.', 'weight' => 5],
                    ['label' => 'D', 'text' => 'Meniru kebijakan bahasa resmi pemerintah kolonial Belanda di sekolah bumiputra.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Membatasi penggunaan bahasa persatuan hanya bagi kalangan terpelajar di Pulau Jawa.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Integritas',
                'question_text' => 'Seorang pejabat administrator di unit perizinan secara konsisten melaporkan Laporan Harta Kekayaan Penyelenggara Negara (LHKPN) secara jujur dan tepat waktu serta membiasakan pola hidup sederhana di ruang publik maupun media sosial. Keteladanan ini memperkuat integritas birokrasi karena...',
                'legal_reference' => 'UU Nomor 28 Tahun 1999 tentang Penyelenggara Negara yang Bersih dan Bebas dari KKN & SE MenPANRB tentang Pola Hidup Sederhana ASN',
                'explanation_text' => 'Langkah 1: Pelaporan LHKPN merupakan instrumen keterbukaan asal-usul harta pejabat publik untuk mencegah praktik korupsi dan pencucian uang. Langkah 2: Pola hidup sederhana mencegah kesenjangan sosial dan kecurigaan publik atas penyalahgunaan wewenang. Langkah 3: Kedua hal ini membangun transparansi aset, mencegah penyalahgunaan wewenang, dan menjaga kepercayaan masyarakat (Opsi A).',
                'options' => [
                    ['label' => 'A', 'text' => 'Membangun transparansi aset pejabat publik, mencegah penyalahgunaan wewenang, dan menjaga kepercayaan masyarakat terhadap aparatur negara.', 'weight' => 5],
                    ['label' => 'B', 'text' => 'Menghilangkan kewajiban pemeriksaan anggaran internal oleh Inspektorat Jenderal.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Menjamin pejabat tersebut kebal terhadap proses hukum apabila terjadi kekeliruan administrasi.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Membatasi hak pejabat negara untuk memiliki tabungan pribadi yang sah menurut hukum.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Sekadar memenuhi syarat formal pencitraan instansi menjelang penilaian akhir tahun.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Bela Negara',
                'question_text' => 'Kebijakan pemerintah mewajibkan instansi pusat dan daerah memprioritaskan produk berlabel Tingkat Komponen Dalam Negeri (TKDN) tinggi dalam pengadaan perangkat teknologi dan sarana layanan publik merupakan wujud nyata bela negara karena...',
                'legal_reference' => 'PP Nomor 29 Tahun 2018 tentang Pemberdayaan Industri & Pasal 27 ayat (3) UUD NRI Tahun 1945',
                'explanation_text' => 'Langkah 1: Ketergantungan berlebihan pada produk dan teknologi impor membuat perekonomian rentan terhadap krisis pasokan global. Langkah 2: Pengadaan berbasis TKDN menggerakkan industri nasional, membuka lapangan kerja, dan memperkuat kemandirian ekonomi. Langkah 3: Hal tersebut memperkuat ketahanan ekonomi negara sebagai bagian dari bela negara (Opsi E).',
                'options' => [
                    ['label' => 'A', 'text' => 'Menutup seluruh akses masuk teknologi mutakhir dari luar negeri ke Indonesia.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Membebaskan penyedia barang dalam negeri dari kewajiban uji standar mutu.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Mengalihkan fungsi anggaran belanja operasional instansi untuk pembiayaan militer.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Mewajibkan seluruh ASN memproduksi sendiri perangkat keras komputer instansinya.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Menggerakkan industri strategis nasional, menekan ketergantungan impor, dan memperkuat kemandirian ekonomi bangsa.', 'weight' => 5],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Empat Konsensus Kebangsaan',
                'question_text' => 'Setiap warga negara memiliki hak asasi atas kebebasan menyampaikan pendapat sebagaimana dijamin UUD NRI Tahun 1945. Namun, Pasal 28J ayat (2) UUD NRI Tahun 1945 menegaskan bahwa pelaksanaan hak dan kebebasan tersebut wajib tunduk pada pembatasan yang ditetapkan undang-undang dengan tujuan...',
                'legal_reference' => 'Pasal 28J ayat (2) UUD NRI Tahun 1945',
                'explanation_text' => 'Langkah 1: Hak asasi manusia dalam konstitusi Indonesia bukanlah hak tanpa batas yang boleh melanggar hak orang lain. Langkah 2: Pasal 28J ayat (2) UUD NRI Tahun 1945 menyebutkan pembatasan dilakukan semata-mata untuk menjamin pengakuan serta penghormatan atas hak dan kebebasan orang lain serta memenuhi tuntutan yang adil sesuai pertimbangan moral, nilai agama, keamanan, dan ketertiban umum (Opsi B).',
                'options' => [
                    ['label' => 'A', 'text' => 'Memberikan kewenangan penuh kepada eksekutif untuk mencabut hak warga tanpa dasar undang-undang.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Menjamin pengakuan dan penghormatan atas hak serta kebebasan orang lain dan memenuhi tuntutan keadilan sesuai moral, nilai agama, keamanan, dan ketertiban umum.', 'weight' => 5],
                    ['label' => 'C', 'text' => 'Menghapus hak warga negara dalam mengkritik kebijakan publik pemerintah daerah maupun pusat.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Memprioritaskan kebebasan individu secara mutlak di atas ketertiban umum masyarakat.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Menyerahkan pengaturan hak asasi warga sepenuhnya kepada peraturan kepala daerah masing-masing.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Empat Konsensus Kebangsaan',
                'question_text' => 'Dalam rapat penyusunan rencana tata ruang desa, kelompok mayoritas mendesak agar keputusan langsung diambil melalui pemungutan suara cepat tanpa mendengarkan keberatan warga yang lahannya terdampak. Jika berpedoman pada Sila Keempat Pancasila, tindakan pimpinan rapat seharusnya...',
                'legal_reference' => 'Sila Keempat Pancasila & Pembukaan UUD NRI Tahun 1945 Alinea IV',
                'explanation_text' => 'Langkah 1: Sila Keempat Pancasila menekankan kerakyatan yang dipimpin oleh hikmat kebijaksanaan dalam permusyawaratan/perwakilan. Langkah 2: Pemungutan suara (voting) merupakan jalan terakhir apabila mufakat benar-benar tidak tercapai setelah dialog. Langkah 3: Pimpinan rapat harus mengutamakan musyawarah yang partisipatif dan bijaksana untuk mencapai mufakat terlebih dahulu (Opsi D).',
                'options' => [
                    ['label' => 'A', 'text' => 'Langsung mengesahkan usulan kelompok mayoritas agar rapat selesai lebih cepat.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Mengabaikan aspirasi warga terdampak karena jumlahnya lebih sedikit daripada kelompok mayoritas.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Membubarkan rapat secara sepihak dan menetapkan tata ruang tanpa persetujuan warga.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Mengutamakan musyawarah yang dilandasi hikmat kebijaksanaan serta partisipasi seluruh pemangku kepentingan untuk mencapai mufakat sebelum opsi pemungutan suara.', 'weight' => 5],
                    ['label' => 'E', 'text' => 'Melaksanakan pemungutan suara tertutup tanpa sesi penyampaian keberatan warga terdampak.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Empat Konsensus Kebangsaan',
                'question_text' => 'Pasal 33 ayat (3) UUD NRI Tahun 1945 menegaskan bahwa bumi, air, dan kekayaan alam yang terkandung di dalamnya dikuasai oleh negara dan dipergunakan untuk sebesar-besar kemakmuran rakyat. Makna konstitusional dari frasa "dikuasai oleh negara" tersebut adalah...',
                'legal_reference' => 'Pasal 33 ayat (3) UUD NRI Tahun 1945 & Putusan Mahkamah Konstitusi RI tentang Penguasaan Negara',
                'explanation_text' => 'Langkah 1: Konsep penguasaan oleh negara dalam Pasal 33 ayat (3) bukan berarti negara memiliki secara privat layaknya korporasi komersial atau dikuasai pejabat tertentu. Langkah 2: Negara memegang mandat konstitusional untuk merumuskan kebijakan (beleid), mengurus (bestuursdaad), mengatur (regelendaad), mengelola (beheersdaad), dan mengawasi (toezichthoudensdaad). Langkah 3: Tujuannya adalah memastikan hasil pengelolaan sumber daya alam merata demi kemakmuran rakyat (Opsi C).',
                'options' => [
                    ['label' => 'A', 'text' => 'Seluruh sumber daya alam menjadi hak milik pribadi penyelenggara negara yang sedang menjabat.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Swasta dan koperasi dilarang keras terlibat dalam pengelolaan sektor usaha sumber daya alam.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Negara berwenang mengatur, mengurus, mengelola, dan mengawasi pemanfaatan sumber daya alam agar hasilnya merata bagi kemakmuran rakyat.', 'weight' => 5],
                    ['label' => 'D', 'text' => 'Pemerintah pusat wajib menjual seluruh aset tambang kepada investor agar segera menghasilkan devisa.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Setiap daerah penghasil tambang berhak memisahkan pengelolaan kekayaan alamnya dari kerangka NKRI.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Bahasa Indonesia',
                'question_text' => 'Manakah kalimat berikut yang penulisan gelar akademik, imbuhan, serta kata bakunya paling tepat sesuai Ejaan Bahasa Indonesia yang Disempurnakan (EYD) Edisi V?',
                'legal_reference' => 'EYD Edisi V (Penulisan Gelar Akademik, Imbuhan di-, dan Kata Baku KBBI)',
                'explanation_text' => 'Langkah 1: Periksa setiap opsi berdasarkan EYD V. Opsi B salah karena penulisan imbuhan pasif "di tandatangani" dipisah (seharusnya serangkai "ditandatangani") dan gelar "M.Pd" kehilangan tanda titik akhir. Opsi C salah karena "S.H" tidak diikuti titik menjadi "S.H.". Opsi D salah karena menggunakan kata tidak baku "fotocopy" (seharusnya "fotokopi") dan "dilegalisir" (seharusnya "dilegalisasi"). Opsi E salah karena tidak membubuhkan tanda koma sebelum gelar "S.Kom.". Langkah 2: Opsi A tepat seluruhnya ("ditandatangani", "Dr. Ratna Sari, M.Pd.").',
                'options' => [
                    ['label' => 'A', 'text' => 'Dokumen hasil kajian tersebut telah ditandatangani oleh Dr. Ratna Sari, M.Pd.', 'weight' => 5],
                    ['label' => 'B', 'text' => 'Dokumen hasil kajian tersebut telah di tandatangani oleh Dr. Ratna Sari, M.Pd', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Sertifikat pelatihan diserahkan langsung kepada Prof. dr. Hendrawan, S.H, M.H.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Para peserta diwajibkan menyerahkan fotocopy ijazah yang telah dilegalisir panitia.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Surat resmi itu dikirimkan kepada Yth. Bpk. Ahmad Fauzi S.Kom.', 'weight' => 0],
                ],
            ],

            // =====================================================================
            // 10 SOAL TIU HOTS — Bobot tepat 5 (benar) dan 0 (salah)
            // =====================================================================
            [
                'category' => 'TIU',
                'sub_category' => 'Verbal - Silogisme',
                'question_text' => 'Setiap ASN yang bertugas di unit pelayanan langsung wajib mengikuti pelatihan komunikasi publik. Sebagian staf Dinas Kependudukan bertugas di unit pelayanan langsung. Tidak ada staf yang mengikuti pelatihan komunikasi publik yang belum tersertifikasi pelayanan prima. Simpulan yang paling tepat adalah...',
                'legal_reference' => 'Silogisme Rantai Kategorial dan Ekuivalensi Negasi Ganda',
                'explanation_text' => 'Langkah 1: Sebagian staf Dinas Kependudukan bertugas di unit pelayanan langsung, sehingga mereka wajib mengikuti pelatihan komunikasi publik. Langkah 2: Kalimat "Tidak ada staf yang mengikuti pelatihan komunikasi publik yang belum tersertifikasi pelayanan prima" berarti seluruh peserta pelatihan komunikasi publik SUDAH tersertifikasi pelayanan prima. Langkah 3: Oleh karena itu, sebagian staf Dinas Kependudukan sudah tersertifikasi pelayanan prima (Opsi D).',
                'options' => [
                    ['label' => 'A', 'text' => 'Semua staf Dinas Kependudukan wajib bertugas di unit pelayanan langsung.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Semua yang sudah tersertifikasi pelayanan prima adalah staf Dinas Kependudukan.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Tidak ada staf Dinas Kependudukan yang mengikuti pelatihan komunikasi publik.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Sebagian staf Dinas Kependudukan sudah tersertifikasi pelayanan prima.', 'weight' => 5],
                    ['label' => 'E', 'text' => 'Semua staf Dinas Kependudukan belum tersertifikasi pelayanan prima.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Verbal - Silogisme',
                'question_text' => 'Jika rapat koordinasi dipimpin oleh Direktur Utama, maka seluruh kepala divisi wajib hadir dan membawa laporan triwulan. Pada rapat koordinasi hari ini, diketahui terdapat satu kepala divisi yang tidak membawa laporan triwulan. Simpulan yang pasti benar adalah...',
                'legal_reference' => 'Modus Tollens dan Hukum De Morgan: P -> (Q ^ R), ~R => ~P',
                'explanation_text' => 'Langkah 1: Misalkan P = rapat dipimpin Direktur Utama, Q = seluruh kepala divisi hadir, R = seluruh kepala divisi membawa laporan triwulan. Pola: P -> (Q dan R). Langkah 2: Karena ada satu kepala divisi yang tidak membawa laporan triwulan, maka konjungsi (Q dan R) bernilai salah (~R). Langkah 3: Berdasarkan Modus Tollens, ~P bernilai benar, artinya rapat koordinasi hari ini tidak dipimpin oleh Direktur Utama (Opsi B).',
                'options' => [
                    ['label' => 'A', 'text' => 'Rapat koordinasi hari ini tetap dipimpin oleh Direktur Utama tanpa laporan triwulan.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Rapat koordinasi hari ini tidak dipimpin oleh Direktur Utama.', 'weight' => 5],
                    ['label' => 'C', 'text' => 'Kepala divisi tersebut pasti tidak menghadiri rapat koordinasi hari ini.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Seluruh kepala divisi tidak membawa laporan triwulan pada hari ini.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Jika seluruh kepala divisi hadir, maka Direktur Utama pasti memimpin rapat.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Verbal - Penalaran Analitis',
                'question_text' => 'Sebuah gedung instansi berlantai 5 (lantai 1 hingga lantai 5 dari bawah ke atas) ditempati oleh lima unit kerja berbeda: Arsip, Hukum, Keuangan, Perencanaan, dan SDM. Ketentuannya: (1) Unit Keuangan berada tepat satu lantai di atas Unit Arsip; (2) Unit Hukum tidak berada di lantai 1 maupun lantai 5; (3) Unit Perencanaan berada di lantai 5; (4) Unit SDM berada tepat di bawah Unit Hukum; (5) Unit Arsip berada di lantai yang lebih tinggi daripada Unit Hukum. Unit apakah yang menempati lantai 3 dan lantai 1 secara berurutan?',
                'legal_reference' => 'Penalaran Analitis Penempatan Bertingkat',
                'explanation_text' => 'Langkah 1: Dari (3), lantai 5 = Perencanaan. Langkah 2: Dari (1) dan (4), terdapat dua pasangan berurutan vertikal: (Arsip, Keuangan) dan (SDM, Hukum) pada lantai 1 sampai 4. Langkah 3: Karena (5) menyatakan Arsip lebih tinggi daripada Hukum, maka pasangan (Arsip, Keuangan) harus menempati lantai (3, 4) dan (SDM, Hukum) menempati lantai (1, 2). Cek syarat (2): Hukum di lantai 2 (bukan 1 atau 5), terpenuhi. Susunan dari bawah ke atas: 1-SDM, 2-Hukum, 3-Arsip, 4-Keuangan, 5-Perencanaan. Jadi lantai 3 adalah Unit Arsip dan lantai 1 adalah Unit SDM (Opsi C).',
                'options' => [
                    ['label' => 'A', 'text' => 'Unit Keuangan dan Unit SDM', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Unit Hukum dan Unit Arsip', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Unit Arsip dan Unit SDM', 'weight' => 5],
                    ['label' => 'D', 'text' => 'Unit Arsip dan Unit Hukum', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Unit SDM dan Unit Keuangan', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Verbal - Penalaran Analitis',
                'question_text' => 'Empat petugas layanan (Rina, Soni, Tari, dan Udin) dijadwalkan piket harian dari hari Senin hingga Kamis (masing-masing tepat satu hari berbeda). Diketahui: (1) Rina tidak bertugas pada hari Senin maupun Kamis; (2) Soni bertugas tepat satu hari setelah Tari; (3) Udin bertugas pada hari Senin. Siapakah petugas piket pada hari Rabu dan Kamis secara berturut-turut?',
                'legal_reference' => 'Penalaran Analitis Jadwal Harian',
                'explanation_text' => 'Langkah 1: Dari syarat (3), Senin = Udin. Tersisa hari Selasa, Rabu, dan Kamis untuk Rina, Soni, dan Tari. Langkah 2: Dari syarat (2), (Tari, Soni) harus berurutan pada dua hari berturut-turut, yaitu kemungkinan (Selasa, Rabu) atau (Rabu, Kamis). Langkah 3: Jika (Tari, Soni) = (Selasa, Rabu), maka Rina tersisa pada hari Kamis, yang melanggar syarat (1). Maka wajib (Tari, Soni) = (Rabu, Kamis) dan Rina = Selasa. Susunan lengkap: Senin-Udin, Selasa-Rina, Rabu-Tari, Kamis-Soni. Jadi hari Rabu dan Kamis adalah Tari dan Soni (Opsi A).',
                'options' => [
                    ['label' => 'A', 'text' => 'Tari dan Soni', 'weight' => 5],
                    ['label' => 'B', 'text' => 'Rina dan Soni', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Soni dan Tari', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Rina dan Tari', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Udin dan Tari', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Numerik - Berhitung Cepat',
                'question_text' => 'Hitunglah nilai dari akar(625) + 12^2 : 6 - (2/7) x 56 = ...',
                'legal_reference' => 'Operasi Akar Kuadrat, Pangkat Dua, dan Pecahan',
                'explanation_text' => 'Langkah 1: Hitung akar kuadrat: akar(625) = 25. Langkah 2: Hitung perpangkatan dan pembagian: 12^2 : 6 = 144 : 6 = 24. Langkah 3: Hitung perkalian pecahan: (2/7) x 56 = 2 x 8 = 16. Langkah 4: Jumlahkan dan kurangkan: 25 + 24 - 16 = 49 - 16 = 33 (Opsi E).',
                'options' => [
                    ['label' => 'A', 'text' => '27', 'weight' => 0],
                    ['label' => 'B', 'text' => '29', 'weight' => 0],
                    ['label' => 'C', 'text' => '31', 'weight' => 0],
                    ['label' => 'D', 'text' => '32', 'weight' => 0],
                    ['label' => 'E', 'text' => '33', 'weight' => 5],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Numerik - Deret Angka',
                'question_text' => 'Tentukan bilangan berikutnya yang tepat untuk melengkapi pola deret angka berikut: 1, 1, 2, 4, 7, 13, 24, 44, ...',
                'legal_reference' => 'Pola Deret Tribonacci: U(n) = U(n-1) + U(n-2) + U(n-3)',
                'explanation_text' => 'Langkah 1: Amati hubungan setiap suku mulai suku ke-4 terhadap tiga suku sebelumnya: 1 + 1 + 2 = 4; 1 + 2 + 4 = 7; 2 + 4 + 7 = 13; 4 + 7 + 13 = 24; 7 + 13 + 24 = 44. Langkah 2: Maka suku berikutnya adalah penjumlahan tiga suku terakhir: 13 + 24 + 44 = 37 + 44 = 81 (Opsi B).',
                'options' => [
                    ['label' => 'A', 'text' => '75', 'weight' => 0],
                    ['label' => 'B', 'text' => '81', 'weight' => 5],
                    ['label' => 'C', 'text' => '84', 'weight' => 0],
                    ['label' => 'D', 'text' => '88', 'weight' => 0],
                    ['label' => 'E', 'text' => '91', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Numerik - Perbandingan Kuantitatif',
                'question_text' => 'Rata-rata nilai 5 peserta bimbingan belajar SKD adalah 78. Ketika nilai seorang peserta baru ditambahkan, rata-rata nilai keenam peserta tersebut menjadi 80. Jika P adalah nilai peserta baru tersebut dan Q = 88, manakah pernyataan yang benar mengenai hubungan P dan Q?',
                'legal_reference' => 'Rumus Rata-Rata Gabungan: Total Nilai = Jumlah Data x Rata-Rata',
                'explanation_text' => 'Langkah 1: Hitung jumlah nilai 5 peserta awal = 5 x 78 = 390. Langkah 2: Hitung jumlah nilai 6 peserta setelah peserta baru bergabung = 6 x 80 = 480. Langkah 3: Nilai peserta baru P = 480 - 390 = 90. Langkah 4: Bandingkan P = 90 dengan Q = 88, maka P > Q (Opsi A).',
                'options' => [
                    ['label' => 'A', 'text' => 'P > Q', 'weight' => 5],
                    ['label' => 'B', 'text' => 'P < Q', 'weight' => 0],
                    ['label' => 'C', 'text' => 'P = Q', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Q - P = 2', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Informasi tidak cukup untuk menentukan hubungan P dan Q.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Numerik - Soal Cerita',
                'question_text' => 'Jarak antara Kota P dan Kota Q adalah 275 km. Pada pukul 07.00 WIB, mobil A berangkat dari Kota P menuju Kota Q dengan kecepatan rata-rata 60 km/jam. Pada waktu yang sama, mobil B berangkat dari Kota Q menuju Kota P melalui rute yang sama dengan kecepatan rata-rata 50 km/jam. Pada pukul berapakah kedua mobil berpapasan?',
                'legal_reference' => 'Rumus Berpapasan Waktu Sama: t = Jarak Total / (v1 + v2)',
                'explanation_text' => 'Langkah 1: Karena berangkat pada waktu yang sama dan bergerak saling mendekat, kecepatan gabungan = 60 + 50 = 110 km/jam. Langkah 2: Waktu tempuh hingga berpapasan = 275 / 110 = 2,5 jam = 2 jam 30 menit. Langkah 3: Pukul 07.00 WIB + 2 jam 30 menit = pukul 09.30 WIB (Opsi D). Pembuktian: dalam 2,5 jam, mobil A menempuh 150 km dan mobil B menempuh 125 km (total 275 km).',
                'options' => [
                    ['label' => 'A', 'text' => '08.45 WIB', 'weight' => 0],
                    ['label' => 'B', 'text' => '09.00 WIB', 'weight' => 0],
                    ['label' => 'C', 'text' => '09.15 WIB', 'weight' => 0],
                    ['label' => 'D', 'text' => '09.30 WIB', 'weight' => 5],
                    ['label' => 'E', 'text' => '10.00 WIB', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Numerik - Soal Cerita',
                'question_text' => 'Persediaan logistik pangan di posko pengungsian cukup untuk memenuhi kebutuhan 80 orang selama 18 hari. Setelah berjalan selama 3 hari, sebanyak 20 orang pengungsi dipindahkan ke posko lain sehingga tersisa 60 orang. Berapa hari lagikah sisa persediaan logistik pangan tersebut dapat mencukupi kebutuhan pengungsi yang tersisa?',
                'legal_reference' => 'Perbandingan Berbalik Nilai dengan Penyesuaian Sisa Waktu',
                'explanation_text' => 'Langkah 1: Total porsi logistik awal = 80 orang x 18 hari = 1.440 orang-hari. Langkah 2: Porsi yang telah dikonsumsi selama 3 hari = 80 x 3 = 240 orang-hari, sehingga sisa logistik = 1.440 - 240 = 1.200 orang-hari. Langkah 3: Jumlah pengungsi tersisa = 80 - 20 = 60 orang. Langkah 4: Lama persediaan cukup untuk 60 orang = 1.200 / 60 = 20 hari (Opsi C).',
                'options' => [
                    ['label' => 'A', 'text' => '15 hari', 'weight' => 0],
                    ['label' => 'B', 'text' => '18 hari', 'weight' => 0],
                    ['label' => 'C', 'text' => '20 hari', 'weight' => 5],
                    ['label' => 'D', 'text' => '22 hari', 'weight' => 0],
                    ['label' => 'E', 'text' => '24 hari', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Numerik - Soal Cerita',
                'question_text' => 'Sebuah koperasi pegawai menjual satu unit printer operasional seharga Rp2.280.000 dan dari penjualan tersebut koperasi memperoleh keuntungan sebesar 20% dari harga pembeliannya. Berapakah harga pembelian awal printer tersebut?',
                'legal_reference' => 'Rumus Harga Beli dari Persentase Untung: Harga Beli = Harga Jual / (100% + %Untung)',
                'explanation_text' => 'Langkah 1: Karena memperoleh untung 20%, maka Harga Jual = (100% + 20%) x Harga Beli = 120% x Harga Beli = 1,2 x Harga Beli. Langkah 2: Harga Beli = Rp2.280.000 / 1,2 = Rp22.800.000 / 12 = Rp1.900.000 (Opsi B). Pembuktian: Rp1.900.000 + (20% x Rp1.900.000) = Rp1.900.000 + Rp380.000 = Rp2.280.000.',
                'options' => [
                    ['label' => 'A', 'text' => 'Rp1.824.000', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Rp1.900.000', 'weight' => 5],
                    ['label' => 'C', 'text' => 'Rp1.950.000', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Rp2.000.000', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Rp2.080.000', 'weight' => 0],
                ],
            ],

            // =====================================================================
            // 13 SOAL TKP HOTS — Bobot berjenjang unik 5, 4, 3, 2, 1
            // =====================================================================
            [
                'category' => 'TKP',
                'sub_category' => 'Pelayanan Publik',
                'question_text' => 'Anda bertugas di loket informasi rumah sakit daerah. Seorang ibu muda tampak panik mencari ruang IGD sementara keluarganya sedang memerlukan penanganan darurat di pintu samping. Tindakan cepat dan tepat yang Anda lakukan adalah...',
                'legal_reference' => 'Indikator TKP Pelayanan Publik: Kecepatan Tanggap Darurat dan Kepedulian',
                'explanation_text' => 'Dalam situasi darurat kesehatan, respons terbaik adalah segera mengantar/mengarahkan langsung ke petugas triase IGD terdekat sambil menenangkan keluarga agar pasien tertangani detik itu juga (bobot 5 di A). Menunjukkan arah lorong sambil memanggil perawat terdekat di bobot 4 (C), menjelaskan letak ruang IGD di papan denah di bobot 3 (E), meminta mengisi registrasi dulu di bobot 2 (B), dan menyuruh bertanya ke satpam depan di bobot 1 (D).',
                'options' => [
                    ['label' => 'A', 'text' => 'Segera menenangkannya dan bergegas mengantar atau menghubungkannya langsung dengan petugas triase IGD terdekat agar keluarganya segera ditangani.', 'weight' => 5],
                    ['label' => 'B', 'text' => 'Memintanya mengambil nomor antrean pendaftaran pasien terlebih dahulu sebelum menuju ruang IGD.', 'weight' => 2],
                    ['label' => 'C', 'text' => 'Menunjukkan arah lorong menuju IGD dengan jelas sekaligus memanggil perawat terdekat agar segera membantu.', 'weight' => 4],
                    ['label' => 'D', 'text' => 'Memintanya bertanya kepada petugas keamanan di pintu gerbang luar karena meja Anda khusus melayani administrasi rawat jalan.', 'weight' => 1],
                    ['label' => 'E', 'text' => 'Menunjukkan posisi ruang IGD pada papan denah gedung yang terpasang di dekat meja informasi.', 'weight' => 3],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Pelayanan Publik',
                'question_text' => 'Saat Anda sedang melayani warga di loket, seorang kenalan lama datang dan menyapa dari samping sambil meminta berkasnya langsung dicetakkan tanpa mengantre. Sikap Anda yang paling tepat adalah...',
                'legal_reference' => 'Indikator TKP Pelayanan Publik: Non-Diskriminasi dan Keadilan Antrean Layanan',
                'explanation_text' => 'Prinsip keadilan layanan melarang nepotisme antrean: menyapa dengan ramah namun tetap menolak secara santun permintaan menerobos antrean serta memintanya mengambil nomor antrean sebagaimana warga lainnya (bobot 5 di D). Meminta menunggu sampai antrean loket kosong lalu melayaninya di bobot 4 (B), mengalihkan ke loket lain agar ikut antre di bobot 3 (A), mempercepat sedikit di sela-sela waktu istirahat di bobot 2 (C), dan langsung melayaninya karena kenal di bobot 1 (E).',
                'options' => [
                    ['label' => 'A', 'text' => 'Mengarahkan kenalan tersebut menuju loket layanan lain yang antreannya lebih pendek.', 'weight' => 3],
                    ['label' => 'B', 'text' => 'Menyapanya dengan sopan dan memintanya menunggu hingga seluruh warga yang sudah mengantre lebih dulu selesai dilayani.', 'weight' => 4],
                    ['label' => 'C', 'text' => 'Menitipkan berkasnya di meja Anda untuk diproses diam-diam saat jam istirahat agar warga lain tidak melihat.', 'weight' => 2],
                    ['label' => 'D', 'text' => 'Menyapanya dengan ramah, menolak permintaan mendahului secara santun, serta memintanya mengambil nomor antrean sesuai prosedur yang berlaku bagi semua warga.', 'weight' => 5],
                    ['label' => 'E', 'text' => 'Segera memproses berkasnya terlebih dahulu demi menjaga hubungan baik dengan kenalan lama.', 'weight' => 1],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Jejaring Kerja',
                'question_text' => 'Dalam persiapan acara pameran inovasi daerah yang melibatkan banyak unit kerja, rekan penanggung jawab dekorasi stan mengalami kendala mendadak karena vendor utamanya membatalkan pengiriman sehari sebelum acara. Sikap Anda yang paling tepat adalah...',
                'legal_reference' => 'Indikator TKP Jejaring Kerja: Solidaritas Lintas Unit dan Pemecahan Masalah Bersama',
                'explanation_text' => 'Bentuk jejaring kerja terbaik adalah turun tangan membantu koordinasi solusi darurat bersama rekan tersebut, menghubungi jaringan vendor cadangan/unit lain, dan berbagi peran agar acara sukses bersama (bobot 5 di C). Membantu mencarikan kontak vendor alternatif di bobot 4 (E), memberi saran tata letak sederhana menggunakan perlengkapan kantor di bobot 3 (A), menyemangati tanpa membantu mencari solusi di bobot 2 (B), dan bersikap masa bodoh karena bukan tugas Anda di bobot 1 (D).',
                'options' => [
                    ['label' => 'A', 'text' => 'Menyarankan rekan tersebut memanfaatkan spanduk dan perlengkapan yang sudah tersedia di gudang kantor.', 'weight' => 3],
                    ['label' => 'B', 'text' => 'Memberikan semangat kepadanya sambil berfokus menata materi presentasi unit Anda sendiri.', 'weight' => 2],
                    ['label' => 'C', 'text' => 'Segera membantu berkoordinasi dengan jaringan vendor cadangan dan mengajak rekan unit lain bergotong royong menyiapkan solusi darurat agar stan tetap siap tepat waktu.', 'weight' => 5],
                    ['label' => 'D', 'text' => 'Membiarkan rekan tersebut menanggung risiko keterlambatan karena dekorasi bukan bagian dari uraian tugas Anda.', 'weight' => 1],
                    ['label' => 'E', 'text' => 'Mengirimkan daftar nomor kontak vendor percetakan kenalan Anda agar dapat segera dihubungi oleh rekan tersebut.', 'weight' => 4],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Jejaring Kerja',
                'question_text' => 'Atasan menugaskan Anda bekerja berpasangan dengan seorang rekan kerja yang pernah berselisih paham dengan Anda beberapa bulan lalu mengenai pembagian beban kerja. Sikap Anda menghadapi penugasan tersebut adalah...',
                'legal_reference' => 'Indikator TKP Jejaring Kerja: Profesionalitas Relasi dan Rekonsiliasi Kolaboratif',
                'explanation_text' => 'ASN profesional tidak mencampuradukkan sentimen pribadi ke dalam tugas: membuka komunikasi kerja yang netral dan santun, menyepakati pembagian tugas secara transparan, serta berfokus pada keberhasilan target bersama (bobot 5 di B). Tetap bekerja sama sesuai porsi tugas masing-masing tanpa menyinggung masa lalu di bobot 4 (D), berkomunikasi seperlunya melalui pesan tertulis agar terhindar dari konflik di bobot 3 (A), meminta atasan mengganti pasangan kerja di bobot 2 (E), dan menolak bekerja sama di bobot 1 (C).',
                'options' => [
                    ['label' => 'A', 'text' => 'Berkomunikasi seperlunya saja melalui pesan singkat agar terhindar dari potensi perdebatan langsung.', 'weight' => 3],
                    ['label' => 'B', 'text' => 'Mengesampingkan perbedaan masa lalu, berinisiatif membuka komunikasi kerja yang santun, dan menyepakati pembagian tugas secara jelas demi target bersama.', 'weight' => 5],
                    ['label' => 'C', 'text' => 'Menolak penugasan tersebut dan menyatakan tidak dapat bekerja satu tim dengannya.', 'weight' => 1],
                    ['label' => 'D', 'text' => 'Menerima penugasan tersebut dan menjalankan bagian pekerjaan masing-masing secara profesional sesuai arahan atasan.', 'weight' => 4],
                    ['label' => 'E', 'text' => 'Meminta atasan secara halus agar memindahkan Anda ke pasangan kerja lain demi kenyamanan suasana kerja.', 'weight' => 2],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Sosial Budaya',
                'question_text' => 'Saat Anda ditugaskan menjadi panitia kegiatan sosialisasi kebijakan publik di daerah yang sebagian besar warganya merupakan masyarakat lanjut usia dengan kebiasaan berbicara pelan dan menghormati tata krama lokal, sikap Anda sebagai narasumber adalah...',
                'legal_reference' => 'Indikator TKP Sosial Budaya: Penyesuaian Komunikasi dan Empati Sosial',
                'explanation_text' => 'Menyesuaikan gaya komunikasi dengan menyapa sesuai tata krama lokal, berbicara dengan tempo jelas dan bahasa sederhana, serta mendengarkan aspirasi warga dengan sabar merupakan wujud kepekaan sosial budaya tertinggi (bobot 5 di E). Menggunakan bahasa Indonesia sederhana dan intonasi ramah di bobot 4 (A), menyiapkan selebaran bergambar dengan huruf besar di bobot 3 (C), menyampaikan materi sesuai naskah paparan resmi kantor di bobot 2 (D), dan mempercepat penyampaian agar acara cepat selesai di bobot 1 (B).',
                'options' => [
                    ['label' => 'A', 'text' => 'Menyampaikan materi menggunakan bahasa Indonesia yang sederhana, lugas, dan intonasi yang ramah.', 'weight' => 4],
                    ['label' => 'B', 'text' => 'Mempercepat pembacaan materi paparan agar peserta lanjut usia tidak terlalu lama duduk di aula.', 'weight' => 1],
                    ['label' => 'C', 'text' => 'Membagikan selebaran ringkasan materi berhuruf besar agar peserta dapat membacanya ulang di rumah.', 'weight' => 3],
                    ['label' => 'D', 'text' => 'Menyampaikan materi persis sesuai istilah teknis dalam naskah paparan resmi kantor pusat.', 'weight' => 2],
                    ['label' => 'E', 'text' => 'Menyapa warga dengan tata krama lokal yang santun, berbicara dengan tempo jelas dan bahasa sederhana, serta sabar mendengarkan pertanyaan mereka.', 'weight' => 5],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Sosial Budaya',
                'question_text' => 'Di lingkungan kerja baru Anda terdapat tradisi rutin arisan atau penggalangan dana sukarela untuk menjenguk rekan kerja yang sedang sakit atau tertimpa musibah, sementara Anda belum terbiasa dengan mekanisme tersebut. Sikap Anda adalah...',
                'legal_reference' => 'Indikator TKP Sosial Budaya: Adaptasi Lingkungan Kerja dan Kepedulian Sosial',
                'explanation_text' => 'Beradaptasi secara positif dengan turut berpartisipasi sesuai kemampuan pada kegiatan kepedulian sosial serta ikut menjalin silaturahmi untuk memperkuat ikatan kekeluargaan tim (bobot 5 di A). Ikut menyumbang dana sukarela saat ada rekan yang tertimpa musibah di bobot 4 (D), mengamati aturan pengelolaannya terlebih dahulu sebelum memutuskan ikut di bobot 3 (B), hanya mengucapkan doa melalui grup percakapan tanpa berpartisipasi di bobot 2 (C), dan menganggap tradisi tersebut mengganggu gaji pribadi di bobot 1 (E).',
                'options' => [
                    ['label' => 'A', 'text' => 'Beradaptasi secara positif dengan berpartisipasi sesuai kemampuan dalam kegiatan sosial tersebut serta ikut menjaga semangat kebersamaan di kantor.', 'weight' => 5],
                    ['label' => 'B', 'text' => 'Mengamati terlebih dahulu transparansi pengelolaan iurannya sebelum memutuskan untuk ikut bergabung.', 'weight' => 3],
                    ['label' => 'C', 'text' => 'Tidak berpartisipasi sama sekali dan cukup menyampaikan ucapan simpati di grup percakapan.', 'weight' => 2],
                    ['label' => 'D', 'text' => 'Turut menyumbang secara sukarela setiap kali ada rekan kerja yang sakit atau mengalami musibah.', 'weight' => 4],
                    ['label' => 'E', 'text' => 'Menolak tradisi tersebut secara terang-terangan karena dianggap membebani keuangan pegawai.', 'weight' => 1],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Teknologi Informasi dan Komunikasi',
                'question_text' => 'Saat aplikasi layanan daring instansi mengalami kendala pembaruan sistem sehingga terjadi perlambatan proses verifikasi selama beberapa jam, sejumlah warganet mulai menanyakan status pengajuan mereka di media sosial resmi instansi. Sebagai admin media sosial resmi, tindakan Anda adalah...',
                'legal_reference' => 'Indikator TKP TIK: Komunikasi Digital Publik yang Transparan dan Responsif',
                'explanation_text' => 'Transparansi digital yang baik adalah segera berkoordinasi dengan tim teknis untuk mengetahui estimasi pemulihan, mengumumkan pemeliharaan sistem secara resmi dan santun di kanal media sosial, serta mengarahkan kanal bantuan darurat yang aktif (bobot 5 di C). Membalas satu per satu pertanyaan warganet dengan permohonan maaf agar bersabar di bobot 4 (E), memasang pengumuman singkat bahwa sistem sedang gangguan di bobot 3 (A), menutup sementara kolom komentar agar tidak ramai keluhan di bobot 2 (B), dan membiarkannya sampai sistem pulih sendiri di bobot 1 (D).',
                'options' => [
                    ['label' => 'A', 'text' => 'Mengunggah pengumuman singkat bahwa sistem sedang mengalami gangguan teknis tanpa informasi tindak lanjut.', 'weight' => 3],
                    ['label' => 'B', 'text' => 'Menutup sementara kolom komentar akun resmi instansi agar tidak dipenuhi keluhan warganet.', 'weight' => 2],
                    ['label' => 'C', 'text' => 'Segera berkoordinasi dengan tim teknis mengenai estimasi perbaikan, merilis pemberitahuan resmi yang santun dan transparan, serta menyediakan kanal bantuan alternatif.', 'weight' => 5],
                    ['label' => 'D', 'text' => 'Tidak merespons pertanyaan warganet hingga sistem kembali normal sepenuhnya.', 'weight' => 1],
                    ['label' => 'E', 'text' => 'Membalas komentar warganet satu per satu dengan permohonan maaf dan meminta mereka menunggu beberapa saat.', 'weight' => 4],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Teknologi Informasi dan Komunikasi',
                'question_text' => 'Komputer kerja Anda menampilkan peringatan pembaruan keamanan sistem operasi (security patch) saat Anda sedang menyusun laporan penting yang tidak terlalu mendesak tenggatnya. Sikap terbaik Anda terkait pemeliharaan perangkat TI kantor adalah...',
                'legal_reference' => 'Indikator TKP TIK: Pemeliharaan Keamanan Perangkat dan Tata Kelola TI Instansi',
                'explanation_text' => 'Menyimpan dan mencadangkan dokumen terlebih dahulu lalu segera menjalankan pembaruan keamanan sistem pada jeda kerja terdekat agar perangkat terlindungi dari kerentanan siber adalah praktik TI terbaik (bobot 5 di D). Menunda sebentar hingga pekerjaan laporan selesai sore ini lalu langsung memperbarui sistem sebelum mematikan komputer di bobot 4 (B), meminta tim IT memeriksa notifikasi pembaruan di bobot 3 (A), terus menunda pembaruan selama berminggu-minggu karena khawatir memakan waktu di bobot 2 (E), dan mematikan fitur pembaruan otomatis secara permanen di bobot 1 (C).',
                'options' => [
                    ['label' => 'A', 'text' => 'Membiarkan notifikasi tersebut hingga petugas TI datang melakukan pemeriksaan rutin perangkat.', 'weight' => 3],
                    ['label' => 'B', 'text' => 'Menyelesaikan penyusunan laporan hari ini terlebih dahulu lalu menjalankan pembaruan keamanan sebelum mematikan komputer.', 'weight' => 4],
                    ['label' => 'C', 'text' => 'Menonaktifkan fitur pembaruan keamanan sistem operasi secara permanen agar tidak mengganggu aktivitas kerja.', 'weight' => 1],
                    ['label' => 'D', 'text' => 'Segera menyimpan serta mencadangkan dokumen kerja ke penyimpanan aman kantor lalu menjalankan pembaruan keamanan sistem agar perangkat terlindungi dari kerentanan siber.', 'weight' => 5],
                    ['label' => 'E', 'text' => 'Terus menekan tombol tunda pembaruan setiap hari selama berbulan-bulan karena khawatir prosesnya lama.', 'weight' => 2],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Profesionalisme',
                'question_text' => 'Anda menerima kritik tajam dari pimpinan mengenai struktur laporan evaluasi program yang Anda susun karena dianggap belum menampilkan data capaian secara terukur. Reaksi profesional yang paling tepat adalah...',
                'legal_reference' => 'Indikator TKP Profesionalisme: Sikap Terbuka terhadap Evaluasi dan Perbaikan Mutu Kerja',
                'explanation_text' => 'Sikap profesional terhadap kritik adalah mendengarkan secara terbuka tanpa defensif, meminta klarifikasi indikator data yang diharapkan pimpinan, serta segera memperbaiki laporan dengan menyertakan metrik terukur (bobot 5 di A). Menerima masukan tersebut dan segera merevisi bagian data yang kurang di bobot 4 (C), meminta bantuan rekan kerja untuk menilai bagian mana yang perlu diubah di bobot 3 (E), berargumen bahwa format tersebut mengikuti contoh tahun lalu di bobot 2 (B), dan merasa tersinggung lalu bekerja setengah hati di bobot 1 (D).',
                'options' => [
                    ['label' => 'A', 'text' => 'Menerima masukan dengan lapang dada tanpa bersikap defensif, meminta arahan indikator data yang diharapkan, dan segera menyempurnakan laporan secara terukur.', 'weight' => 5],
                    ['label' => 'B', 'text' => 'Menjelaskan kepada pimpinan bahwa format laporan tersebut sudah mengikuti contoh laporan tahun sebelumnya.', 'weight' => 2],
                    ['label' => 'C', 'text' => 'Mencatat kritik pimpinan dengan baik dan segera merevisi bagian angka capaian pada draf laporan tersebut.', 'weight' => 4],
                    ['label' => 'D', 'text' => 'Merasa kecewa terhadap pimpinan karena menganggap kerja keras Anda tidak dihargai.', 'weight' => 1],
                    ['label' => 'E', 'text' => 'Meminta pendapat rekan kerja satu ruangan mengenai bagian laporan mana yang sekiranya perlu diperbaiki.', 'weight' => 3],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Profesionalisme',
                'question_text' => 'Menjelang akhir tahun anggaran, beban verifikasi dokumen pertanggungjawaban meningkat drastis sementara Anda ditawari rekan luar kantor pekerjaan sampingan dengan bayaran tinggi yang menyita waktu malam dan akhir pekan. Sikap Anda yang paling tepat adalah...',
                'legal_reference' => 'Indikator TKP Profesionalisme: Komitmen Kinerja Utama ASN dan Manajemen Energi Kerja',
                'explanation_text' => 'ASN harus memprioritaskan ketuntasan tugas pokok dan kualitas pelayanan instansi terutama pada masa puncak beban kerja akhir tahun: menolak sementara pekerjaan sampingan agar kondisi fisik dan ketelitian verifikasi tetap terjaga 100% (bobot 5 di E). Membatasi atau menunda pekerjaan sampingan hingga masa tutup buku anggaran selesai di bobot 4 (B), menerima pekerjaan sampingan dengan porsi sangat kecil jika tugas kantor sudah beres di bobot 3 (C), menerima keduanya dan mengandalkan begadang setiap malam di bobot 2 (A), dan mengutamakan pekerjaan sampingan yang bayarannya lebih besar di bobot 1 (D).',
                'options' => [
                    ['label' => 'A', 'text' => 'Menerima pekerjaan sampingan tersebut secara penuh meskipun berisiko kurang tidur saat bekerja di kantor.', 'weight' => 2],
                    ['label' => 'B', 'text' => 'Menunda rencana pekerjaan sampingan tersebut hingga seluruh proses pertanggungjawaban akhir tahun di kantor tuntas.', 'weight' => 4],
                    ['label' => 'C', 'text' => 'Menerima porsi kecil pekerjaan di akhir pekan dengan syarat tidak mengganggu kewajiban kantor.', 'weight' => 3],
                    ['label' => 'D', 'text' => 'Memprioritaskan pekerjaan sampingan tersebut dan menyerahkan sebagian tugas verifikasi kantor kepada rekan kerja.', 'weight' => 1],
                    ['label' => 'E', 'text' => 'Menolak tawaran pekerjaan sampingan tersebut demi menjaga fokus, ketelitian verifikasi, serta komitmen penyelesaian target akhir tahun instansi secara optimal.', 'weight' => 5],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Profesionalisme',
                'question_text' => 'Dalam rapat penetapan standar operasional prosedur (SOP) baru, usulan perbaikan alur kerja yang Anda ajukan berdasarkan data lapangan tidak terpilih karena mayoritas peserta rapat memilih alternatif usulan lain. Sikap Anda setelah keputusan ditetapkan adalah...',
                'legal_reference' => 'Indikator TKP Profesionalisme: Sportivitas Organisasi dan Komitmen Pelaksanaan Keputusan Bersama',
                'explanation_text' => 'Profesionalisme dalam organisasi ditunjukkan dengan menerima keputusan bersama secara sportif, melaksanakannya dengan penuh tanggung jawab, serta mencatat dampak implementasinya sebagai bahan evaluasi objektif di periode mendatang (bobot 5 di B). Menerima keputusan rapat dan menjalankannya sesuai prosedur baru di bobot 4 (D), menjalankan SOP baru sambil tetap menyimpan catatan usulan lama di bobot 3 (A), melaksanakan SOP baru dengan setengah hati karena merasa usulan sendiri lebih tepat di bobot 2 (C), dan menolak menerapkan SOP baru di unit sendiri di bobot 1 (E).',
                'options' => [
                    ['label' => 'A', 'text' => 'Menjalankan SOP baru sesuai hasil rapat sembari menyimpan catatan pribadi tentang potensi kendala di lapangan.', 'weight' => 3],
                    ['label' => 'B', 'text' => 'Menerima keputusan rapat dengan lapang dada, berkomitmen melaksanakan SOP terpilih secara optimal, serta menyiapkan catatan evaluasi objektif untuk penyempurnaan berkala.', 'weight' => 5],
                    ['label' => 'C', 'text' => 'Menjalankan SOP baru seadanya sambil menunjukkan kepada rekan lain bahwa usulan Anda sebenarnya lebih baik.', 'weight' => 2],
                    ['label' => 'D', 'text' => 'Menghormati keputusan mayoritas peserta rapat dan melaksanakan SOP yang telah ditetapkan dengan baik.', 'weight' => 4],
                    ['label' => 'E', 'text' => 'Tetap menggunakan alur kerja lama versi Anda sendiri karena merasa paling efektif.', 'weight' => 1],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Anti Radikalisme',
                'question_text' => 'Anda menemukan selebaran anonim yang diletakkan di area musala kantor berisi ajakan boikot terhadap kegiatan bakti sosial lintas agama yang diselenggarakan oleh instansi Anda. Tindakan yang paling tepat Anda lakukan adalah...',
                'legal_reference' => 'Indikator TKP Anti Radikalisme: Pencegahan Provokasi Intoleransi di Lingkungan Kerja',
                'explanation_text' => 'Langkah pencegahan radikalisme yang tepat adalah mengamankan selebaran sebagai barang bukti, tidak menyebarkannya ke pegawai lain, segera melaporkannya kepada pimpinan/bagian keamanan instansi untuk penelusuran dan pembinaan, serta mendukung kegiatan lintas agama yang mempererat persatuan (bobot 5 di C). Mengamankan selebaran dan menyerahkannya kepada pimpinan atau petugas keamanan di bobot 4 (A), membuang selebaran tersebut agar tidak dibaca rekan lain di bobot 3 (E), memotret dan membagikannya di grup kantor untuk menanyakan pelakunya di bobot 2 (D), dan membiarkan selebaran tetap tergeletak di sana di bobot 1 (B).',
                'options' => [
                    ['label' => 'A', 'text' => 'Mengambil selebaran tersebut agar tidak menimbulkan keresahan lalu menyerahkannya kepada petugas keamanan atau pimpinan unit.', 'weight' => 4],
                    ['label' => 'B', 'text' => 'Membiarkan selebaran tersebut tetap berada di sana karena bukan tugas Anda mengurus kebersihan musala.', 'weight' => 1],
                    ['label' => 'C', 'text' => 'Mengamankan selebaran sebagai bukti tanpa menyebarkan isinya, segera melaporkannya kepada pimpinan/keamanan instansi, dan tetap mendukung penuh kegiatan sosial lintas agama tersebut.', 'weight' => 5],
                    ['label' => 'D', 'text' => 'Memotret selebaran tersebut lalu menyebarkannya ke berbagai grup percakapan pegawai untuk mencari tahu siapa pelakunya.', 'weight' => 2],
                    ['label' => 'E', 'text' => 'Langsung merobek dan membuangnya ke tempat sampah tanpa melaporkannya kepada pihak mana pun.', 'weight' => 3],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Anti Radikalisme',
                'question_text' => 'Seorang kenalan mengirimkan pesan berantai berisi berita bohong (hoaks) yang mengadu domba masyarakat dengan narasi kekerasan terhadap kelompok tertentu disertai ajakan "sebarkan sebelum dihapus". Sebagai ASN yang menjunjung nilai kebangsaan, sikap Anda adalah...',
                'legal_reference' => 'Indikator TKP Anti Radikalisme: Literasi Digital Anti-Hoaks dan Penjaga Persatuan Bangsa',
                'explanation_text' => 'ASN berperan sebagai simpul pemersatu dan penyaring disinformasi: menghentikan rantai penyebaran pesan provokatif, memverifikasi fakta melalui kanal resmi pemeriksa fakta, memberikan klarifikasi edukatif kepada pengirim agar tidak meneruskan hoaks berbau kekerasan, serta melaporkan akun/konten berbahaya jika bersifat masif (bobot 5 di D). Tidak meneruskan pesan dan mengingatkan pengirim agar memverifikasi kebenarannya di bobot 4 (B), menghapus pesan tersebut tanpa ikut menyebarkannya di bobot 3 (A), menanyakan kebenaran isi pesan dengan meneruskannya ke grup teman di bobot 2 (C), dan langsung menyebarkannya ke grup keluarga agar waspada di bobot 1 (E).',
                'options' => [
                    ['label' => 'A', 'text' => 'Mengabaikan dan menghapus pesan berantai tersebut tanpa meneruskannya kepada siapa pun.', 'weight' => 3],
                    ['label' => 'B', 'text' => 'Tidak meneruskan pesan tersebut dan mengingatkan pengirim secara santun agar selalu memeriksa kebenaran informasi sebelum membagikan.', 'weight' => 4],
                    ['label' => 'C', 'text' => 'Meneruskan pesan tersebut ke grup teman untuk menanyakan apakah berita itu benar atau hoaks.', 'weight' => 2],
                    ['label' => 'D', 'text' => 'Menghentikan penyebarannya, memeriksa fakta melalui kanal resmi, mengedukasi pengirim secara santun tentang bahaya hoaks adu domba, serta melaporkan konten provokatif jika beredar luas.', 'weight' => 5],
                    ['label' => 'E', 'text' => 'Segera menyebarkannya ke grup keluarga agar semua anggota keluarga ikut berhati-hati.', 'weight' => 1],
                ],
            ],
        ];
    }
}
