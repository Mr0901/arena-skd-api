<?php

namespace Database\Seeders\Data;

/**
 * Pembahasan terstruktur 4 bagian untuk 15 soal TryoutSampleSeeder (5 TWK, 5 TIU, 5 TKP).
 */
class PembahasanTryoutSampleData
{
    /**
     * @return array<string, array{core_answer: string, step_by_step: list<string>, distractor_notes: string, quick_tip: string}>
     */
    public static function entries(): array
    {
        return [
            // TWK (5 Soal)
            'Berdasarkan Pasal 1 ayat (3) Undang-Undang Dasar Negara Republik Indonesia Tahun 1945 hasil amandemen, ditegaskan secara eksplisit bahwa Negara Indonesia adalah negara...' => [
                'core_answer' => 'Pasal 1 ayat (3) UUD 1945 menegaskan Indonesia sebagai negara hukum (Opsi B).',
                'step_by_step' => [
                    'Identifikasi ayat pada **Pasal 1 UUD 1945** setelah amandemen ketiga.',
                    '**Ayat (1)** mengatur negara kesatuan berbentuk republik, sedangkan **ayat (2)** mengatur kedaulatan rakyat.',
                    '**Ayat (3)** menegaskan bahwa Negara Indonesia adalah **negara hukum** (*rechtsstaat*).',
                ],
                'distractor_notes' => 'Opsi A merupakan bunyi Pasal 1 ayat (1), Opsi C berasal dari Pasal 1 ayat (2), sedangkan Opsi D (federal) dan E keliru menurut konstitusi.',
                'quick_tip' => 'Hafalkan trias Pasal 1 UUD 1945 berurutan: Ayat 1 Kesatuan-Republik, Ayat 2 Kedaulatan Rakyat, Ayat 3 Negara Hukum.',
            ],
            'Organisasi pergerakan nasional pertama di Indonesia yang berdiri pada 20 Mei 1908 dengan struktur organisasi modern dan memelopori kebangkitan kesadaran berbangsa melalui kemajuan pendidikan serta kebudayaan adalah...' => [
                'core_answer' => 'Budi Utomo berdiri pada 20 Mei 1908 sebagai organisasi modern pertama di Indonesia (Opsi C).',
                'step_by_step' => [
                    'Perhatikan petunjuk tanggal **20 Mei 1908** dan fokus awal di bidang **pendidikan serta kebudayaan**.',
                    'Organisasi tersebut dipelopori **dr. Wahidin Sudirohusodo** dan dipimpin **dr. Soetomo** bersama mahasiswa STOVIA.',
                    'Maka jawabannya adalah **Budi Utomo**, yang tanggal berdirinya ditetapkan sebagai **Hari Kebangkitan Nasional**.',
                ],
                'distractor_notes' => 'Opsi A (Sarekat Islam, 1911/1912), Opsi B (Indische Partij, 1912), Opsi D (Perhimpunan Indonesia, 1908/1925 di Belanda), dan Opsi E (Taman Siswa, 1922) berdiri setelah Budi Utomo.',
                'quick_tip' => 'Kata kunci "20 Mei 1908" dan "STOVIA" selalu merujuk langsung pada Budi Utomo dan Hari Kebangkitan Nasional.',
            ],
            'Seorang Pejabat Pembuat Komitmen (PPK) menolak pemberian parsel hari raya senilai Rp3.500.000 dari salah satu penyedia barang yang sedang mengikuti proses tender di instansinya. Sikap pejabat tersebut mencerminkan nilai integritas serta kepatuhan terhadap larangan...' => [
                'core_answer' => 'Penolakan parsel dari peserta tender mematuhi larangan gratifikasi terkait jabatan (Opsi C).',
                'step_by_step' => [
                    'Cermati unsur kasus: pemberian **parsel senilai Rp3.500.000** dari **rekanan tender** kepada **PPK**.',
                    'Menurut **Pasal 12B UU Tipikor**, pemberian uang, barang, atau parsel yang berhubungan dengan jabatan termasuk **gratifikasi**.',
                    'Menolak hadiah tersebut menjadi langkah pencegahan korupsi dan menjaga objektivitas tender (**Opsi C**).',
                ],
                'distractor_notes' => 'Opsi A (penggelapan), Opsi B (pemerasan oleh pejabat), Opsi D (kecurangan pemborong), dan Opsi E tidak menggambarkan pemberian hadiah sukarela dari penyedia kepada pejabat.',
                'quick_tip' => 'Jika soal menyebut "pemberian/parsel/hadiah dari mitra karena jabatan", kunci BKN mengarah pada gratifikasi.',
            ],
            'Mengacu pada Pasal 27 ayat (3) UUD NRI Tahun 1945 dan Undang-Undang Nomor 23 Tahun 2019 tentang Pengelolaan Sumber Daya Nasional untuk Pertahanan Negara, keikutsertaan warga negara dalam usaha bela negara diselenggarakan melalui berbagai jalur berikut, KECUALI...' => [
                'core_answer' => 'Milisi sipil bersenjata ilegal bukan jalur bela negara sah menurut UU 23/2019 (Opsi E).',
                'step_by_step' => [
                    'Tinjau **Pasal 6 ayat (2) UU No. 23 Tahun 2019** tentang empat jalur resmi bela negara.',
                    'Keempat jalur sah mencakup **pendidikan kewarganegaraan**, **pelatihan dasar kemiliteran wajib**, **pengabdian prajurit TNI**, dan **pengabdian sesuai profesi**.',
                    'Soal meminta pengecualian (**KECUALI**), sehingga **pembentukan milisi sipil bersenjata** di luar sistem pertahanan negara adalah jawaban tepat (**Opsi E**).',
                ],
                'distractor_notes' => 'Opsi A, B, C, dan D semuanya tercantum eksplisit sebagai jalur resmi bela negara dalam Pasal 6 ayat (2) UU No. 23 Tahun 2019.',
                'quick_tip' => 'Ingat 4 jalur resmi bela negara: PKn, Latsarmil wajib, TNI sukarela/wajib, dan pengabdian sesuai profesi.',
            ],
            'Manakah di antara kalimat berikut yang penulisannya sesuai dengan Ejaan Bahasa Indonesia yang Disempurnakan (EYD) Edisi V dan kaidah kalimat efektif?' => [
                'core_answer' => 'Opsi C efektif karena berstruktur S-P-O-K jelas dan penulisan gabungannya baku.',
                'step_by_step' => [
                    'Uji kelengkapan unsur inti kalimat (**Subjek + Predikat**) dan ketepatan kata baku sesuai **EYD V**.',
                    'Pada **Opsi C**, subjek ("Semua pegawai negeri sipil") dan predikat ("harus mempertanggungjawabkan") jelas, serta apitan **mempertanggungjawabkan** ditulis serangkai.',
                    'Empat opsi lain mengandung pelanggaran kehematan kata, struktur, atau kebakuan KBBI.',
                ],
                'distractor_notes' => 'Opsi A pleonastis ("para peserta-peserta"); Opsi B memakai konjungsi ganda ("meskipun... namun"); Opsi D tidak bersubjek karena kata depan "dalam"; Opsi E memakai kata tidak baku ("analisa", "kwalitas").',
                'quick_tip' => 'Cek cepat kalimat efektif: buang kalimat berpreposisi di awal sebelum kata kerja aktif dan hindari kata jamak ganda.',
            ],

            // TIU (5 Soal)
            'Semua aparatur sipil negara wajib menjunjung tinggi netralitas. Sebagian peserta diklat kepemimpinan adalah aparatur sipil negara. Simpulan yang paling tepat berdasarkan kedua premis tersebut adalah...' => [
                'core_answer' => 'Simpulan partikular sah menyatakan sebagian peserta diklat wajib menjunjung netralitas (Opsi B).',
                'step_by_step' => [
                    'Petakan premis: **Semua ASN** wajib netral (universal) dan **Sebagian peserta diklat** adalah ASN (partikular).',
                    'Terapkan kaidah silogisme: jika satu premis bersifat **sebagian/partikular**, simpulan wajib bersifat **sebagian**.',
                    'Maka kesimpulan tepat adalah **sebagian peserta diklat kepemimpinan wajib menjunjung tinggi netralitas** (**Opsi B**).',
                ],
                'distractor_notes' => 'Opsi A menggeneralisasi secara keliru ("semua"); Opsi C membalik kuantor tidak sah; Opsi D dan E bertentangan langsung dengan premis.',
                'quick_tip' => 'Hukum emas silogisme: premis universal + premis partikular selalu menghasilkan simpulan partikular ("sebagian").',
            ],
            'Lima peserta SKD—Andi, Bima, Citra, Dika, dan Eka—duduk berjajar di lima kursi bernomor 1 sampai 5 dari kiri ke kanan. Diketahui: (1) Citra duduk tepat di sebelah kiri Eka; (2) Andi duduk di kursi nomor 1; (3) Dika tidak duduk bersebelahan dengan Bima; (4) Bima duduk di kursi nomor 2. Di kursi nomor berapakah Citra duduk?' => [
                'core_answer' => 'Susunan kursi 1-Andi, 2-Bima, 3-Citra, 4-Eka, 5-Dika menempatkan Citra di kursi 3 (Opsi C).',
                'step_by_step' => [
                    'Kunci posisi tetap dari syarat (2) dan (4): **Kursi 1 = Andi**, **Kursi 2 = Bima**.',
                    'Syarat (3) melarang Dika bersebelahan dengan Bima (kursi 2), sehingga **Dika tidak di kursi 3** dan harus berada di kursi 4 atau 5.',
                    'Syarat (1) menuntut blok berurutan **(Citra, Eka)**; agar Dika tidak terdesak ke kursi 3, **(Citra, Eka)** harus di **(3, 4)** dan **Dika = kursi 5**.',
                ],
                'distractor_notes' => 'Kursi 1 dan 2 sudah terisi Andi dan Bima; jika Citra di kursi 4 (Eka di 5), Dika terpaksa di kursi 3 dan melanggar syarat tidak bersebelahan dengan Bima.',
                'quick_tip' => 'Isi posisi absolut lebih dulu, lalu tempatkan blok pasangan berurutan untuk mengeliminasi pelanggaran syarat larangan.',
            ],
            'Tentukan angka yang tepat untuk melengkapi pola deret berikut: 3, 6, 11, 18, 27, 38, ...' => [
                'core_answer' => 'Pola bertambah bilangan ganjil berurutan sehingga 38 + 13 menghasilkan 51 (Opsi C).',
                'step_by_step' => [
                    'Hitung selisih antarsuku berurutan: **+3, +5, +7, +9, +11**.',
                    'Selisih membentuk deret **bilangan ganjil naik +2**, sehingga selisih berikutnya adalah **+13**.',
                    'Hitung suku ke-7: **38 + 13 = 51** (atau gunakan rumus **Un = n^2 + 2 = 7^2 + 2 = 51**).',
                ],
                'distractor_notes' => 'Opsi A (47), B (49), D (53), dan E (55) keliru dalam menjumlahkan lompatan selisih ganjil +13.',
                'quick_tip' => 'Saat selisih deret membesar teratur (+3, +5, +7...), cek pola selisih konstan atau kuadrat n^2 + konstanta.',
            ],
            'Hasil dari 0,375 x 64 + (3/5) x 45 - 12 adalah...' => [
                'core_answer' => 'Mengubah 0,375 menjadi 3/8 menghasilkan 24 + 27 - 12 = 39 (Opsi C).',
                'step_by_step' => [
                    'Konversi desimal istimewa **0,375 = 3/8**, lalu kalikan: **(3/8) x 64 = 3 x 8 = 24**.',
                    'Hitung suku kedua dengan menyederhanakan penyebut: **(3/5) x 45 = 3 x 9 = 27**.',
                    'Selesaikan operasi akhir: **24 + 27 - 12 = 51 - 12 = 39** (**Opsi C**).',
                ],
                'distractor_notes' => 'Opsi A (35), B (37), D (41), dan E (43) muncul jika keliru mengubah desimal 0,375 atau salah mengurang 12.',
                'quick_tip' => 'Hafalkan pecahan perdelapan: 0,125 = 1/8, 0,375 = 3/8, 0,625 = 5/8, dan 0,875 = 7/8 agar langsung dicoret.',
            ],
            'Sebuah proyek digitalisasi arsip dapat diselesaikan oleh 12 pegawai dalam waktu 20 hari. Jika pimpinan menargetkan proyek tersebut selesai dalam waktu 15 hari dengan kecepatan kerja tiap pegawai sama, berapakah jumlah tambahan pegawai yang dibutuhkan?' => [
                'core_answer' => 'Total beban 240 orang-hari dibagi 15 hari butuh 16 pegawai, sehingga tambahannya 4 orang (Opsi B).',
                'step_by_step' => [
                    'Hitung total beban kerja proyek: **12 pegawai x 20 hari = 240 orang-hari**.',
                    'Hitung kebutuhan total pegawai untuk **15 hari**: **240 / 15 = 16 pegawai**.',
                    'Kurangi dengan jumlah pegawai awal untuk mencari tambahan: **16 - 12 = 4 orang** (**Opsi B**).',
                ],
                'distractor_notes' => 'Opsi E (16 orang) adalah jumlah total pegawai bukan tambahan; Opsi A (3), C (6), dan D (15) keliru membaca perbandingan berbalik nilai.',
                'quick_tip' => 'Waspadai jebakan "tambahan pekerja": setelah dapat total pekerja baru, selalu kurangkan dengan pekerja awal.',
            ],

            // TKP (5 Soal)
            'Antrean loket layanan administrasi kependudukan sedang sangat padat. Tiba-tiba seorang warga lanjut usia datang mendekati meja verifikasi Anda dan tampak kebingungan mengisi formulir pendaftaran digital. Sebagai petugas layanan, tindakan yang paling tepat Anda lakukan adalah...' => [
                'core_answer' => 'Pelayanan kelompok rentan menuntut bantuan sigap tanpa mengganggu ketertiban antrean (Opsi A, skor 5).',
                'step_by_step' => [
                    'Identifikasi nilai inti **Pelayanan Publik (BerAKHLAK)**: ramah, responsif, dan memberi fasilitas khusus bagi **lansia**.',
                    'Pastikan bantuan diberikan cepat lewat **petugas layanan prioritas** atau pendampingan tanpa membuat antrean umum berhenti total (**Opsi A**).',
                ],
                'distractor_notes' => 'Skor 5: A (sigap + tertib antrean); Skor 4: D (mengarahkan ke pendamping); Skor 3: C (hentikan antrean 15 menit merugikan warga lain); Skor 2: B (menyuruh baca papan sendiri); Skor 1: E (menolak/mengusir halus).',
                'quick_tip' => 'Pada soal TKP lansia/disabilitas, pilih opsi yang aktif membantu dengan tetap menjaga kelancaran antrean umum.',
            ],
            'Anda ditugaskan dalam tim kerja lintas bidang untuk menyusun laporan kinerja tahunan. Salah satu rekan dari bidang lain belum mengirimkan data dukung padahal tenggat pengumpulan tinggal dua hari karena adanya kendala teknis di unitnya. Sikap Anda yang paling tepat adalah...' => [
                'core_answer' => 'Menghubungi rekan secara konstruktif dan menawarkan bantuan koordinasi menjaga sinergi tim (Opsi A, skor 5).',
                'step_by_step' => [
                    'Kenali fokus aspek **Jejaring Kerja**: kolaborasi proaktif untuk menyelamatkan **tenggat bersama (2 hari)**.',
                    'Komunikasi terbuka untuk menggali **kendala spesifik** dan menawarkan **bantuan koordinasi** menunjukkan kepemimpinan kolaboratif (**Opsi A**).',
                ],
                'distractor_notes' => 'Skor 5: A (komunikasi konstruktif + bantu koordinasi); Skor 4: C (ingatkan berkala di grup); Skor 3: D (menunggu pasif); Skor 2: B (langsung lapor teguran pimpinan); Skor 1: E (mengosongkan data rekan).',
                'quick_tip' => 'Jika rekan tim terkendala, hindari menyalahkan atau pasif menunggu; pilih opsi yang menawarkan bantuan solusi.',
            ],
            'Anda ditempatkan di unit pelayanan daerah baru yang memiliki adat istiadat dan bahasa daerah berbeda dari daerah asal Anda. Saat menghadiri rapat koordinasi bersama perangkat desa, beberapa tokoh masyarakat menyampaikan aspirasi menggunakan bahasa daerah setempat yang belum Anda kuasai. Sikap Anda...' => [
                'core_answer' => 'Menghormati forum, meminta bantuan terjemahan santun, dan belajar bahasa lokal mencerminkan adaptabilitas (Opsi A, skor 5).',
                'step_by_step' => [
                    'Aspek **Sosial Budaya** menilai sikap hormat pada keberagaman sekaligus efektivitas penyerapan **aspirasi warga**.',
                    'Meminta izin santun untuk **penerjemahan poin penting** dan berinisiatif **belajar bahasa lokal** memberi solusi langsung dan jangka panjang (**Opsi A**).',
                ],
                'distractor_notes' => 'Skor 5: A (hormat + minta terjemah sopan + mau belajar); Skor 4: B (tanya ringkasan usai rapat); Skor 3: E (catat seadanya); Skor 2: C (memaksa bahasa Indonesia kaku); Skor 1: D (mengikuti seperlunya).',
                'quick_tip' => 'Soal TKP penempatan daerah baru mengutamakan rasa hormat pada budaya lokal disertai inisiatif belajar beradaptasi.',
            ],
            'Instansi Anda baru saja menerapkan sistem persuratan elektronik (e-Office) guna menggantikan disposisi kertas, namun beberapa pegawai senior di ruangan Anda kesulitan mengoperasikannya dan berniat tetap memakai surat manual. Tindakan Anda yang paling tepat adalah...' => [
                'core_answer' => 'Pendampingan sabar disertai panduan ringkas bergambar mempercepat adopsi e-Office secara inklusif (Opsi A, skor 5).',
                'step_by_step' => [
                    'Aspek **TIK** menuntut kesiapan diri beradaptasi dengan **SPBE/e-Office** sekaligus mendorong rekan kerja ikut bertransformasi.',
                    'Mendampingi **pegawai senior** secara sabar dengan **panduan ringkas bergambar** menyelesaikan akar kesulitan tanpa menggurui (**Opsi A**).',
                ],
                'distractor_notes' => 'Skor 5: A (dampingi langsung + buat panduan ringkas); Skor 4: C (sarankan bimtek + contoh di waktu luang); Skor 3: B (bantu sesekali); Skor 2: E (suruh baca manual sendiri); Skor 1: D (membiarkan tetap manual).',
                'quick_tip' => 'Pada soal TKP gaptek pegawai senior, opsi terbaik selalu membimbing langsung dengan alat bantu praktis.',
            ],
            'Dalam sebuah grup percakapan internal rekan kerja, seseorang membagikan tautan artikel provokatif yang menyudutkan kelompok agama tertentu dan mengajak anggota grup menolak kebijakan toleransi pemerintah. Sebagai seorang ASN, sikap Anda adalah...' => [
                'core_answer' => 'Menghentikan sebaran, mengklarifikasi objektif secara santun, dan melapor sesuai prosedur menjaga persatuan (Opsi A, skor 5).',
                'step_by_step' => [
                    'Soal menguji keteguhan **Anti Radikalisme** ASN dalam menghadapi konten provokatif **SARA** di grup internal.',
                    'Kombinasi tindakan tepat: **tidak menyebarkan**, memberi **klarifikasi objektif santun**, dan **melaporkan ke atasan/admin** (**Opsi A**).',
                ],
                'distractor_notes' => 'Skor 5: A (stop sebaran + klarifikasi + lapor resmi); Skor 4: B (ingatkan etika di grup); Skor 3: D (diam fokus kerja); Skor 2: C (abaikan lalu keluar grup); Skor 1: E (meneruskan ke grup lain).',
                'quick_tip' => 'Rumus skor 5 Anti Radikalisme: tolak/klarifikasi santun + hentikan penyebaran + laporkan lewat saluran resmi.',
            ],
        ];
    }
}
