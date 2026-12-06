<?php

namespace Database\Seeders\Data;

/**
 * Pembahasan terstruktur 4 bagian untuk 15 soal TKP BatchSoalSkdSeeder.
 */
class PembahasanBatch1TkpData
{
    /**
     * @return array<string, array{core_answer: string, step_by_step: list<string>, distractor_notes: string, quick_tip: string}>
     */
    public static function entries(): array
    {
        return [
            'Seorang pemohon layanan perizinan berteriak kesal di depan loket Anda karena sistem antrean daring sempat mengalami gangguan sehingga berkasnya tertunda setengah jam. Di saat yang sama, banyak pemohon lain memperhatikan suasana loket. Sikap paling tepat yang Anda lakukan adalah...' => [
                'core_answer' => 'Menenangkan pemohon secara empatik, menjelaskan jujur, lalu memproses alternatif SOP mendapat skor 5 (Opsi B).',
                'step_by_step' => [
                    'Fokus indikator **Pelayanan Publik**: pengendalian emosi petugas, empati, keterbukaan informasi, dan **solusi langsung**.',
                    'Meminta maaf, menjelaskan kendala **secara transparan**, serta menawarkan **proses alternatif sesuai SOP** meredakan keluhan seketika (**Opsi B**).',
                ],
                'distractor_notes' => 'Skor 5: B (empati + transparan + solusi SOP); Skor 4: D (sabar + arahkan ke meja pengaduan); Skor 3: A (suruh tunggu); Skor 2: E (salahkan pusat); Skor 1: C (suruh pulang).',
                'quick_tip' => 'Hadapi warga marah di TKP dengan tiga kunci berurutan: tenangkan ramah, jelaskan jujur, lalu beri solusi cepat.',
            ],
            'Lima menit menjelang jam tutup loket pelayanan, seorang warga dari daerah pelosok datang tergesa-gesa menyerahkan berkas pengajuan layanan, namun terdapat satu dokumen pendukung yang belum terbawa. Sebagai petugas loket, tindakan Anda adalah...' => [
                'core_answer' => 'Memverifikasi berkas yang ada sambil memandu pelengkapan via kanal daring membantu warga maksimal (Opsi C, skor 5).',
                'step_by_step' => [
                    'Pertimbangkan kondisi warga dari **daerah pelosok** yang sudah menempuh perjalanan jauh mendekati **jam tutup loket**.',
                    'Mengecek berkas terisi, mencatat kekurangan rinci, dan **memandu unggahan daring** menghemat waktu dan biaya warga (**Opsi C**).',
                ],
                'distractor_notes' => 'Skor 5: C (verifikasi + catat + solusi daring); Skor 4: A (periksa lalu info kekurangan); Skor 3: E (prioritas antrean besok); Skor 2: D (suruh kembali besok); Skor 1: B (tutup kaku).',
                'quick_tip' => 'Pada TKP pelayanan jelang tutup, pilih opsi yang tetap memeriksa berkas serta membuka akses kemudahan digital.',
            ],
            'Saat melayani permohonan legalisasi dokumen yang sedang antre panjang, seorang pemohon menyelipkan amplop berisi uang "terima kasih" agar berkasnya didahulukan dari pemohon lain. Tindakan Anda yang paling tepat adalah...' => [
                'core_answer' => 'Menolak amplop santun sambil mengedukasi antrean adil bebas pungli mencerminkan integritas layanan (Opsi D, skor 5).',
                'step_by_step' => [
                    'Tolak tegas **suap/pungli** untuk menjaga keadilan urutan seluruh pengguna layanan.',
                    'Sertakan **penjelasan santun** bahwa layanan berjalan sesuai nomor antrean dan **bebas biaya tambahan** sebelum tetap memprosesnya sesuai SOP (**Opsi D**).',
                ],
                'distractor_notes' => 'Skor 5: D (tolak santun + edukasi + proses sesuai antrean); Skor 4: B (tolak + suruh antre tanpa edukasi); Skor 3: A (kembalikan diam); Skor 2: C (lempar ke rekan); Skor 1: E (terima uang).',
                'quick_tip' => 'Menolak amplop disertai edukasi ramah dan tetap melayani sesuai antrean mengalahkan penolakan yang kaku.',
            ],
            'Dalam rapat koordinasi tim lintas instansi untuk penyaluran bantuan sosial, terjadi perdebatan tajam mengenai metode validasi data penerima sehingga rapat hampir menemui jalan buntu. Sebagai perwakilan instansi yang hadir, sikap Anda adalah...' => [
                'core_answer' => 'Memfasilitasi diskusi berbasis data dan meramu solusi kolaboratif mengatasi kebuntuan rapat (Opsi A, skor 5).',
                'step_by_step' => [
                    'Aspek **Jejaring Kerja** menguji peran penengah ketika dua instansi berbeda pendapat soal **metode validasi**.',
                    'Mengajak **dialog berbasis data** dan **memadukan keunggulan kedua pendekatan** melahirkan konsensus paling objektif (**Opsi A**).',
                ],
                'distractor_notes' => 'Skor 5: A (mediasi berbasis data + kompromi sinergis); Skor 4: C (voting berbasis indikator); Skor 3: E (tunda rapat); Skor 2: B (ego sektoral); Skor 1: D (pasif menyerah).',
                'quick_tip' => 'Bila rapat lintas instansi buntu di TKP, pilih opsi "mediasi berbasis data" bukan voting cepat atau ego unit.',
            ],
            'Seorang pegawai pindahan dari unit lain baru bergabung ke dalam tim proyek Anda dan tampak canggung serta kesulitan mengikuti ritme komunikasi tim. Tindakan terbaik yang Anda lakukan untuk menjaga efektivitas kerja sama tim adalah...' => [
                'core_answer' => 'Menyambut, menjelaskan alur kerja terbuka, dan melibatkan rekan baru dalam tugas langsung memperkuat tim (Opsi E, skor 5).',
                'step_by_step' => [
                    'Kenali hambatan utama rekan baru: belum paham **ritme komunikasi** dan alur pembagian kerja tim.',
                    'Inisiatif menyapa, menjelaskan **alur kerja**, serta memberinya **porsi tugas jelas sesuai keahlian** langsung menumbuhkan sinergi (**Opsi E**).',
                ],
                'distractor_notes' => 'Skor 5: E (sapa + jelaskan alur + libatkan di tugas); Skor 4: B (ajak makan siang/kenalan); Skor 3: D (kirim panduan mandiri); Skor 2: A (tunggu ia bertanya); Skor 1: C (bersikap acuh).',
                'quick_tip' => 'Untuk anggota tim baru, integrasi sosial plus pembagian tugas kerja langsung nilainya lebih tinggi daripada sekadar ramah.',
            ],
            'Mitra eksternal mengalami kesalahpahaman mengenai tenggat pengiriman laporan perkembangan kegiatan sehingga berpotensi menghambat peluncuran program bersama pekan depan. Sikap Anda yang paling tepat adalah...' => [
                'core_answer' => 'Menghubungi PIC mitra untuk menyamakan jadwal, menyusun mitigasi, dan melapor pimpinan mengamankan proyek (Opsi B, skor 5).',
                'step_by_step' => [
                    'Hindari surat menyurat lambat saat tenggat peluncuran tinggal **pekan depan**.',
                    'Komunikasi langsung ke **penanggung jawab mitra**, menyusun **linimasa penyesuaian**, dan **melapor pimpinan** menutup risiko keterlambatan (**Opsi B**).',
                ],
                'distractor_notes' => 'Skor 5: B (kontak langsung + linimasa bersama + lapor mitigasi); Skor 4: D (kirim surat pengingat resmi); Skor 3: A (sesuaikan sepihak); Skor 2: C (tunggu tenggat); Skor 1: E (batalkan sepihak).',
                'quick_tip' => 'Miskomunikasi mitra eksternal diselesaikan lewat kontak langsung PIC mitra plus penyesuaian rencana dan laporan pimpinan.',
            ],
            'Di wilayah penempatan Anda, terjadi perselisihan antarwarga mengenai penggunaan aula serbaguna desa untuk kegiatan keagamaan dan acara adat yang waktunya bertepatan. Sebagai aparatur pemerintah di wilayah tersebut, langkah paling bijak yang Anda ambil adalah...' => [
                'core_answer' => 'Dialog inklusif bersama tokoh masyarakat menghasilkan kesepakatan waktu atau lokasi yang adil (Opsi C, skor 5).',
                'step_by_step' => [
                    'Aspek **Sosial Budaya** menuntut kepekaan meredam **konflik penggunaan fasilitas umum** lintas kegiatan.',
                    'Mempertemukan **tokoh masyarakat** dan **perwakilan kedua pihak** dalam musyawarah adil menjamin kerukunan jangka panjang (**Opsi C**).',
                ],
                'distractor_notes' => 'Skor 5: C (dialog inklusif bersama tokoh); Skor 4: A (dengar terpisah lalu atur giliran); Skor 3: E (serahkan penuh ke desa); Skor 2: D (menangkan mayoritas); Skor 1: B (larang keduanya).',
                'quick_tip' => 'Konflik jadwal sosial/adat diselesaikan dengan forum musyawarah inklusif bersama tokoh setempat, bukan melarang.',
            ],
            'Saat jam istirahat di ruang kerja, seorang rekan melontarkan candaan yang menyinggung stereotip suku tertentu terhadap rekan kerja lain yang berasal dari daerah tersebut. Sikap Anda yang paling tepat adalah...' => [
                'core_answer' => 'Menegur santun di tempat sekaligus menegaskan sikap menghormati keberagaman menjaga etika ASN (Opsi D, skor 5).',
                'step_by_step' => [
                    'Candaan **stereotip suku** merusak harmoni keberagaman dan kenyamanan kerja di instansi.',
                    'Menegur dengan cara **santun namun jelas** untuk menghentikan lelucon SARA menunjukkan ketegasan berbudaya (**Opsi D**).',
                ],
                'distractor_notes' => 'Skor 5: D (tegur santun + edukasi keberagaman); Skor 4: B (ajak bicara empat mata usai istirahat); Skor 3: A (tidak tertawa + alihkan topik); Skor 2: C (diam); Skor 1: E (ikut menimpali).',
                'quick_tip' => 'Jangan menormalisasi candaan SARA: hentikan dengan teguran santun yang menjaga martabat semua pihak.',
            ],
            'Anda mengetahui bahwa seorang rekan kerja terbiasa mengirimkan berkas berisi data kependudukan warga yang sensitif melalui akun surel (email) pribadi dan jaringan Wi-Fi publik agar dapat mengerjakannya di kafe. Tindakan Anda yang paling tepat adalah...' => [
                'core_answer' => 'Mengedukasi risiko kebocoran data, memandu jalur terenkripsi kantor, dan mengusulkan sosialisasi menjaga privasi (Opsi A, skor 5).',
                'step_by_step' => [
                    'Identifikasi pelanggaran **keamanan informasi** dan **UU Pelindungan Data Pribadi** lewat email pribadi dan Wi-Fi publik.',
                    'Gabungkan **edukasi persuasif**, panduan memakai **repositori terenkripsi kantor**, dan usulan **sosialisasi unit** (**Opsi A**).',
                ],
                'distractor_notes' => 'Skor 5: A (edukasi + bantu pindah jalur aman + usul sosialisasi); Skor 4: C (minta hapus segera); Skor 3: E (lapor IT blokir akses); Skor 2: B (ingatkan sekilas); Skor 1: D (meniru).',
                'quick_tip' => 'Soal TKP keamanan data menggabungkan koreksi perilaku individu plus perbaikan kebiasaan aman di tingkat unit.',
            ],
            'Teknologi perangkat lunak analisis data terbaru hadir dan berpotensi mempercepat penyusunan laporan bulanan unit Anda yang selama ini sering mengalami kesalahan hitung manual. Sikap Anda menghadapi pembaruan teknologi tersebut adalah...' => [
                'core_answer' => 'Mempelajari perangkat lunak dengan menjaga privasi data lalu menguji purwarupa untuk tim (Opsi E, skor 5).',
                'step_by_step' => [
                    'Aspek **TIK/Adaptif** menghargai inisiatif belajar mandiri yang teruji dan patuh pada **keamanan data instansi**.',
                    'Membuat **purwarupa terverifikasi** sebelum diusulkan ke **rapat tim** berdampak luas bagi efisiensi unit (**Opsi E**).',
                ],
                'distractor_notes' => 'Skor 5: E (pelajari aman + uji purwarupa + usul ke tim); Skor 4: B (latihan untuk cek pribadi); Skor 3: D (diskusi menunggu instruksi); Skor 2: A (bertahan manual); Skor 1: C (unggah data rahasia ke AI gratis).',
                'quick_tip' => 'Inovasi TI bernilai 5 selalu memadukan kemauan belajar, uji kelayakan, kepatuhan keamanan data, dan berbagi ke tim.',
            ],
            'Atasan menugaskan Anda menyusun bahan paparan mendadak yang harus selesai sore ini, sementara pada hari yang sama Anda juga memiliki tugas rutin prioritas tinggi yang batas waktunya berakhir besok pagi. Tindakan paling profesional yang Anda lakukan adalah...' => [
                'core_answer' => 'Menerima tugas positif, memetakan skala prioritas realistis, dan berkomunikasi ke atasan menjaga mutu (Opsi C, skor 5).',
                'step_by_step' => [
                    'Bandingkan tenggat dua tugas penting: bahan paparan (**sore ini**) vs tugas rutin (**besok pagi**).',
                    'Atur **skala prioritas dan estimasi waktu realistis**, lalu komunikasikan kepada **atasan** agar standar mutu keduanya terjaga (**Opsi C**).',
                ],
                'distractor_notes' => 'Skor 5: C (positif + peta prioritas + koordinasi atasan); Skor 4: A (kerjakan mendadak lalu lembur); Skor 3: D (minta bantuan rekan); Skor 2: B (tergesa-gesa tanpa koordinasi); Skor 1: E (menolak tugas).',
                'quick_tip' => 'Saat dua tenggat prioritas bertabrakan, kunci profesionalisme adalah manajemen prioritas plus komunikasi terbuka ke atasan.',
            ],
            'Anda menyadari adanya kesalahan penulisan angka pagu anggaran pada draf laporan yang baru saja Anda kirimkan ke tim verifikasi keuangan. Sikap paling profesional yang wajib Anda ambil adalah...' => [
                'core_answer' => 'Mengakui jujur ke atasan dan verifikator, mengirim revisi akurat, serta membenahi cek silang (Opsi B, skor 5).',
                'step_by_step' => [
                    'Nilai **Profesionalisme** dan **Akuntabilitas** menuntut keterbukaan segera saat terjadi kekeliruan data anggaran.',
                    'Laporkan jujur, kirim **revisi terverifikasi**, dan perbaiki **prosedur cek silang** agar tidak berulang (**Opsi B**).',
                ],
                'distractor_notes' => 'Skor 5: B (akui jujur + kirim revisi + benahi SOP cek); Skor 4: E (tarik dan ganti draf ke verifikator); Skor 3: A (perbaiki arsip menunggu koreksi); Skor 2: D (salahkan bidang lain); Skor 1: C (biarkan saja).',
                'quick_tip' => 'Kesalahan kerja bernilai 5 bila direspon dengan jujur melapor, cepat merevisi, dan memperbaiki sistem pencegahan.',
            ],
            'Menjelang pemilihan kepala daerah, seorang kenalan mengunggah ajakan mendukung pasangan calon tertentu di media sosial dan menandai (tag) akun pribadi Anda pada unggahan tersebut. Sebagai seorang ASN, tindakan yang paling tepat adalah...' => [
                'core_answer' => 'Menahan diri dari komentar/like, menghapus tag akun, dan menjaga netralitas ASN digital (Opsi D, skor 5).',
                'step_by_step' => [
                    'Ingat kewajiban **Netralitas ASN** sesuai **UU 20/2023**: berlaku aktif termasuk di ruang **media sosial**.',
                    'Menghindari **like/komentar berpihak**, segera **menghapus penandaan akun**, dan menjaga sikap netral mencegah multitafsir publik (**Opsi D**).',
                ],
                'distractor_notes' => 'Skor 5: D (bebas like/komentar + hapus tag + netral aktif); Skor 4: A (abaikan + atur privasi tag); Skor 3: C (debat di komentar); Skor 2: B (beri like menghargai teman); Skor 1: E (bagikan ulang).',
                'quick_tip' => 'Netralitas ASN di media sosial berarti nol like, nol komentar dukung, dan segera lepas tag kampanye.',
            ],
            'Seorang rekan kerja baru secara terbuka sering menolak mengikuti upacara bendera dengan dalih bertentangan dengan paham kelompoknya, serta mulai mengajak rekan lain menjauhi penghormatan terhadap simbol-simbol negara. Sikap Anda yang paling tepat adalah...' => [
                'core_answer' => 'Berdialog persuasif soal komitmen Pancasila serta melapor berjenjang ke pimpinan mencegah radikalisme (Opsi A, skor 5).',
                'step_by_step' => [
                    'Tindakan mengajak menjauhi **simbol negara** merupakan indikasi serius penyebaran paham **radikalisme ASN**.',
                    'Padukan pendekatan **dialog persuasif** mengenai kewajiban Pancasila/UUD 1945 dengan **pelaporan berjenjang ke pimpinan** (**Opsi A**).',
                ],
                'distractor_notes' => 'Skor 5: A (dialog persuasif + lapor berjenjang pimpinan); Skor 4: C (nasihati kewajiban konstitusi); Skor 3: E (lapor presensi tanpa diskusi); Skor 2: B (abaikan dan jauhi); Skor 1: D (memaklumi).',
                'quick_tip' => 'Tangani bibit radikalisme ASN di kantor dengan dua langkah: dialog ideologis santun dan laporan berjenjang resmi.',
            ],
            'Dalam sebuah forum diskusi daring pelatihan dasar CPNS, seorang peserta menyampaikan narasi bahwa ideologi Pancasila tidak lagi relevan dan mengajak peserta lain mendukung penggantian dasar negara. Sebagai sesama peserta, sikap Anda adalah...' => [
                'core_answer' => 'Menyanggah rasional dan konstitusional bahwa Pancasila final lalu melapor ke panitia Latsar (Opsi B, skor 5).',
                'step_by_step' => [
                    'Forum pelatihan CPNS menuntut keteguhan sikap membela **Pancasila sebagai dasar negara final**.',
                    'Berikan **sanggahan rasional santun** agar peserta lain tidak terpengaruh, lalu laporkan kepada **panitia pengampu** (**Opsi B**).',
                ],
                'distractor_notes' => 'Skor 5: B (sanggah konstitusional santun + lapor panitia); Skor 4: D (ingatkan komitmen + minta moderator tertibkan); Skor 3: A (diam lalu lapor); Skor 2: C (keluar forum); Skor 1: E (membenarkan argumen).',
                'quick_tip' => 'Jika ada ajakan mengganti Pancasila di forum resmi, wajib bersuara meluruskan secara santun sekaligus melapor panitia.',
            ],
        ];
    }
}
