<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsSkdQuestionBatch;
use Illuminate\Database\Seeder;

class BatchSoalSkd2Seeder extends Seeder
{
    use SeedsSkdQuestionBatch;

    /**
     * Tambahkan 30 soal HOTS baru (8 TWK, 10 TIU, 12 TKP) ke paket Tryout Gratis aktif.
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
            // 8 SOAL TWK HOTS — Bobot tepat 5 (benar) dan 0 (salah)
            // =====================================================================
            [
                'category' => 'TWK',
                'sub_category' => 'Nasionalisme',
                'question_text' => 'Dalam proyek strategis pembangunan bendungan di daerah pedalaman, masyarakat adat setempat sempat khawatir situs budaya leluhur mereka terganggu. Pemerintah daerah bersama kementerian teknis mengundang tetua adat untuk memetakan ulang zona aman situs sekaligus mengintegrasikan kearifan lokal pengelolaan air. Sikap tersebut mencerminkan prinsip nasionalisme berupa...',
                'legal_reference' => 'Pasal 18B ayat (2) UUD NRI Tahun 1945 & Sila Ketiga Pancasila',
                'explanation_text' => 'Langkah 1: Proyek pembangunan nasional tetap berjalan sambil menghormati hak tradisional masyarakat adat. Langkah 2: Musyawarah dengan tetua adat mencegah konflik horizontal dan menumbuhkan rasa memiliki terhadap negara. Langkah 3: Hal ini mencerminkan nasionalisme inklusif yang mengutamakan musyawarah, penghormatan hak masyarakat adat, dan persatuan bangsa dalam pembangunan berkelanjutan (Opsi B).',
                'options' => [
                    ['label' => 'A', 'text' => 'Ekspansi proyek pemerintah secara sepihak tanpa mempertimbangkan kondisi sosial budaya lokal.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Nasionalisme inklusif yang mengutamakan musyawarah, penghormatan hak masyarakat adat, dan persatuan bangsa dalam pembangunan berkelanjutan.', 'weight' => 5],
                    ['label' => 'C', 'text' => 'Primordialisme daerah yang menempatkan kepentingan adat di atas kepentingan seluruh rakyat Indonesia.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Sentralisasi koersif demi mempercepat target fisik proyek dengan mengabaikan aspirasi warga.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Penolakan terhadap seluruh program infrastruktur modern di wilayah pedalaman.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Integritas',
                'question_text' => 'Seorang kepala subbagian umum menggunakan kendaraan dinas operasional berpelat merah beserta kartu bahan bakar kantor untuk perjalanan wisata keluarga ke luar provinsi selama masa cuti bersama. Perbuatan tersebut merupakan pelanggaran nilai integritas ASN, khususnya dalam aspek...',
                'legal_reference' => 'Pasal 5 PP Nomor 94 Tahun 2021 tentang Disiplin PNS & UU Nomor 20 Tahun 2023 tentang ASN',
                'explanation_text' => 'Langkah 1: Kendaraan dinas dan anggaran BBM kantor merupakan barang milik negara yang peruntukannya terbatas untuk pelaksanaan tugas kedinasan. Langkah 2: Memakainya untuk wisata pribadi selama cuti bersama adalah penyalahgunaan fasilitas negara. Langkah 3: Tindakan tersebut melanggar prinsip kejujuran dan akuntabilitas dalam memisahkan kewenangan jabatan dari kepentingan pribadi atau keluarga (Opsi D).',
                'options' => [
                    ['label' => 'A', 'text' => 'Loyalitas kepada keluarga inti di luar jam dinas operasional.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Efisiensi pemeliharaan aset agar mesin kendaraan tetap terpakai selama libur panjang.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Hak prerogatif pejabat struktural atas seluruh sarana yang melekat pada unit kerjanya.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Kejujuran dan akuntabilitas dalam memisahkan fasilitas negara serta kewenangan jabatan dari kepentingan pribadi atau keluarga.', 'weight' => 5],
                    ['label' => 'E', 'text' => 'Diskresi administratif pegawai selama masa cuti bersama nasional.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Bela Negara',
                'question_text' => 'Menghadapi potensi krisis pangan akibat perubahan iklim global, para penyuluh pertanian ASN bersama gabungan kelompok tani mengembangkan varietas benih lokal tahan kekeringan dan membangun lumbung pangan desa berbasis koperasi. Upaya tersebut merupakan wujud bela negara karena...',
                'legal_reference' => 'Pasal 6 ayat (2) huruf d UU Nomor 23 Tahun 2019 tentang PSDN & Konsepsi Ketahanan Pangan Nasional',
                'explanation_text' => 'Langkah 1: Krisis pangan adalah ancaman nonmiliter terhadap stabilitas sosial dan ekonomi nasional. Langkah 2: Sesuai UU No. 23 Tahun 2019, bela negara dilaksanakan pula melalui pengabdian sesuai profesi. Langkah 3: Upaya penyuluh pertanian memperkuat ketahanan pangan dan kemandirian ekonomi desa merupakan implementasi bela negara sesuai profesi (Opsi A).',
                'options' => [
                    ['label' => 'A', 'text' => 'Memperkuat ketahanan ekonomi dan pangan nasional melalui pengabdian sesuai profesi untuk menjaga stabilitas negara dari ancaman nonmiliter.', 'weight' => 5],
                    ['label' => 'B', 'text' => 'Menggantikan tugas operasional militer dalam pengamanan perbatasan wilayah darat negara.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Melarang seluruh impor bahan pangan meskipun terjadi kekurangan stok nasional.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Memusatkan monopoli distribusi beras hanya melalui koperasi desa tertentu.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Mengalihkan fungsi pertahanan negara dari TNI kepada kelompok tani daerah.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Bela Negara',
                'question_text' => 'Seorang polisi kehutanan secara konsisten melakukan patroli pencegahan pembalakan liar di kawasan hutan lindung sekaligus mengedukasi masyarakat penyangga tentang bahaya pembukaan lahan dengan cara membakar. Kontribusi tersebut mencerminkan kesadaran bela negara dalam menghadapi ancaman nir-militer berupa...',
                'legal_reference' => 'Pasal 27 ayat (3) & Pasal 28H ayat (1) UUD NRI Tahun 1945 serta UU Nomor 23 Tahun 2019',
                'explanation_text' => 'Langkah 1: Identifikasi objek perlindungan, yaitu hutan lindung dan pencegahan kebakaran hutan. Langkah 2: Pembalakan liar dan kebakaran lahan menimbulkan kerusakan ekologis, kabut asap, dan bencana banjir/longsor yang mengancam keselamatan warga. Langkah 3: Oleh karena itu, ancaman nir-militer yang dihadapi adalah kerusakan ekologis dan bencana lingkungan (Opsi E).',
                'options' => [
                    ['label' => 'A', 'text' => 'Agresi militer bersenjata dari negara tetangga di perbatasan darat.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Intervensi kebudayaan asing melalui platform hiburan digital.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Sengketa garis batas wilayah teritorial laut dengan negara lain.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Pelanggaran hak kekayaan intelektual pada sektor industri kreatif.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Kerusakan ekologis dan bencana lingkungan yang mengancam keselamatan warga negara serta keberlanjutan sumber daya alam nasional.', 'weight' => 5],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Empat Konsensus Kebangsaan',
                'question_text' => 'Kebijakan penyesuaian subsidi energi agar lebih tepat sasaran—dengan mengalihkan sebagian dana untuk bantuan langsung produktif bagi nelayan kecil, petani prasejahtera, dan pelaku usaha mikro—mencerminkan pengamalan nilai Pancasila yang menekankan pada...',
                'legal_reference' => 'Sila Kelima Pancasila & Pasal 34 ayat (1)–(2) UUD NRI Tahun 1945',
                'explanation_text' => 'Langkah 1: Subsidi yang tidak tepat sasaran cenderung dinikmati kelompok mampu, sehingga memperlebar kesenjangan. Langkah 2: Pengalihan ke bantuan produktif bagi kelompok rentan dan pelaku usaha kecil bertujuan mewujudkan pemerataan kesejahteraan. Langkah 3: Hal ini sesuai dengan Sila Kelima Pancasila tentang keadilan sosial bagi seluruh rakyat Indonesia (Opsi C).',
                'options' => [
                    ['label' => 'A', 'text' => 'Liberalisme pasar bebas sepenuhnya tanpa campur tangan negara dalam perlindungan sosial.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Egalitarianisme kaku yang membagi bantuan sama rata tanpa mempertimbangkan tingkat kesejahteraan warga.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Keadilan sosial bagi seluruh rakyat Indonesia melalui pemerataan akses ekonomi yang berpihak pada kelompok rentan.', 'weight' => 5],
                    ['label' => 'D', 'text' => 'Sentralisasi penuh seluruh hasil produksi nelayan dan petani oleh pemerintah pusat.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Eksklusivisme pembangunan ekonomi yang hanya difokuskan pada kawasan industri perkotaan.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Empat Konsensus Kebangsaan',
                'question_text' => 'Sesuai Pasal 18 ayat (5) UUD NRI Tahun 1945, pemerintah daerah menjalankan otonomi seluas-luasnya dalam kerangka NKRI, kecuali urusan pemerintahan yang oleh undang-undang ditentukan sebagai urusan Pemerintah Pusat. Manakah kelompok urusan pemerintahan absolut yang tetap menjadi kewenangan mutlak Pemerintah Pusat?',
                'legal_reference' => 'Pasal 18 ayat (5) UUD NRI Tahun 1945 & Pasal 10 ayat (1) UU Nomor 23 Tahun 2014 tentang Pemerintahan Daerah',
                'explanation_text' => 'Langkah 1: Rujuk Pasal 10 ayat (1) UU No. 23 Tahun 2014 sebagai penjabaran Pasal 18 ayat (5) UUD 1945. Langkah 2: Terdapat 6 urusan pemerintahan absolut milik Pemerintah Pusat. Langkah 3: Keenam urusan tersebut adalah politik luar negeri, pertahanan, keamanan, yustisi, moneter dan fiskal nasional, serta agama (Opsi B).',
                'options' => [
                    ['label' => 'A', 'text' => 'Pendidikan dasar, kesehatan masyarakat, dan tata ruang wilayah kabupaten.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Politik luar negeri, pertahanan, keamanan, yustisi, moneter dan fiskal nasional, serta agama.', 'weight' => 5],
                    ['label' => 'C', 'text' => 'Pariwisata daerah, perizinan usaha mikro, dan pengelolaan pasar tradisional.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Pengelolaan persampahan, irigasi lokal, dan transportasi antarkecamatan.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Kebudayaan daerah, kearsipan provinsi, dan penempatan tenaga kerja lokal.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Empat Konsensus Kebangsaan',
                'question_text' => 'Ungkapan "Bhinneka Tunggal Ika Tan Hana Dharma Mangrwa" dalam Kitab Sutasoma karya Mpu Tantular awalnya mengajarkan kerukunan antarumat beragama pada masa Majapahit. Dalam konteks kehidupan bernegara masa kini, prinsip Bhinneka Tunggal Ika menuntut warga negara untuk...',
                'legal_reference' => 'Pasal 36A UUD NRI Tahun 1945 & PP Nomor 66 Tahun 1951 tentang Lambang Negara',
                'explanation_text' => 'Langkah 1: Bhinneka Tunggal Ika berarti berbeda-beda tetapi tetap satu jua. Langkah 2: Semboyan ini tidak meniadakan keberagaman suku, bahasa, budaya, maupun agama, melainkan menyatukannya dalam ikatan kebangsaan. Langkah 3: Oleh karena itu, warga negara wajib mengakui kemajemukan sebagai kekayaan bersama tanpa mengorbankan kesetiaan pada persatuan nasional (Opsi D).',
                'options' => [
                    ['label' => 'A', 'text' => 'Menyeragamkan seluruh adat istiadat dan bahasa daerah menjadi satu budaya tunggal nasional.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Memisahkan wilayah permukiman masyarakat berdasarkan kesamaan latar belakang etnis dan keyakinan.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Menganggap hanya tradisi kelompok mayoritas yang layak diakomodasi dalam kebijakan publik.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Mengakui kemajemukan identitas suku, agama, ras, dan budaya sebagai kekayaan bersama tanpa mengorbankan kesetiaan pada persatuan nasional.', 'weight' => 5],
                    ['label' => 'E', 'text' => 'Menempatkan kepentingan golongan atau daerah asal di atas kepentingan konstitusi negara.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TWK',
                'sub_category' => 'Bahasa Indonesia',
                'question_text' => 'Bacalah paragraf berikut dengan saksama: "Penerapan sistem tanda tangan elektronik tersertifikasi di lingkungan kementerian memangkas waktu pengesahan surat dinas dari rata-rata tiga hari menjadi kurang dari dua jam. Selain menjamin keaslian identitas penanda tangan melalui enkripsi kriptografi, dokumen elektronik juga menghilangkan risiko pemalsuan tanda tangan basah. Meski investasi infrastruktur awalnya relatif besar, efisiensi biaya cetak dan pengiriman kertas dalam jangka panjang terbukti jauh lebih hemat." Ide pokok paragraf tersebut adalah...',
                'legal_reference' => 'Kaidah Paragraf Deduktif & Penalaran Ide Pokok Bahasa Indonesia (EYD V)',
                'explanation_text' => 'Langkah 1: Tentukan letak kalimat utama paragraf. Kalimat pertama langsung menyampaikan gagasan umum tentang dampak positif penerapan tanda tangan elektronik tersertifikasi, sedangkan kalimat kedua dan ketiga merupakan rincian penjelas (keamanan kriptografi dan efisiensi biaya). Langkah 2: Dengan demikian, ide pokok paragraf deduktif ini adalah manfaat efisiensi dan keamanan penerapan tanda tangan elektronik tersertifikasi di lingkungan kementerian (Opsi A).',
                'options' => [
                    ['label' => 'A', 'text' => 'Manfaat efisiensi dan keamanan penerapan tanda tangan elektronik tersertifikasi di lingkungan kementerian.', 'weight' => 5],
                    ['label' => 'B', 'text' => 'Tingginya beban biaya cetak dan pengiriman kertas di instansi pemerintah pusat.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Prosedur teknis pembuatan kunci enkripsi kriptografi bagi operator persuratan.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Maraknya kasus pemalsuan tanda tangan basah pada lembaga perbankan swasta.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Penghapusan seluruh jabatan pegawai bagian administrasi persuratan kementerian.', 'weight' => 0],
                ],
            ],

            // =====================================================================
            // 10 SOAL TIU HOTS — Bobot tepat 5 (benar) dan 0 (salah)
            // =====================================================================
            [
                'category' => 'TIU',
                'sub_category' => 'Verbal - Silogisme',
                'question_text' => 'Jika tingkat kepatuhan pajak meningkat, maka penerimaan kas negara bertambah. Jika penerimaan kas negara bertambah, maka anggaran pembangunan infrastruktur daerah dapat diperluas. Faktanya, anggaran pembangunan infrastruktur daerah tidak dapat diperluas. Simpulan yang paling tepat adalah...',
                'legal_reference' => 'Silogisme Hipotesis & Modus Tollens: (P -> Q, Q -> R, ~R) => ~P',
                'explanation_text' => 'Langkah 1: Hubungkan kedua implikasi dengan silogisme hipotesis: Jika kepatuhan pajak meningkat (P), maka anggaran pembangunan infrastruktur daerah dapat diperluas (R). Langkah 2: Fakta menyatakan ~R (anggaran tidak dapat diperluas). Langkah 3: Dengan Modus Tollens, disimpulkan ~P, yaitu tingkat kepatuhan pajak tidak meningkat (Opsi C).',
                'options' => [
                    ['label' => 'A', 'text' => 'Penerimaan kas negara tetap bertambah meskipun anggaran daerah tidak diperluas.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Tingkat kepatuhan pajak meningkat, tetapi anggaran belum sempat disalurkan.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Tingkat kepatuhan pajak tidak meningkat.', 'weight' => 5],
                    ['label' => 'D', 'text' => 'Jika anggaran infrastruktur tidak diperluas, maka kepatuhan pajak meningkat.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Penerimaan kas negara bertambah untuk sektor selain infrastruktur.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Verbal - Silogisme',
                'question_text' => 'Semua arsiparis madya menguasai sistem kearsipan elektronik. Sebagian pegawai Sekretariat Daerah adalah arsiparis madya. Tidak ada arsiparis madya yang berstatus tenaga kontrak harian. Simpulan yang paling sah adalah...',
                'legal_reference' => 'Logika Deduktif Kuantor Universal dan Partikular',
                'explanation_text' => 'Langkah 1: Premis partikular menyatakan ada pegawai Sekretariat Daerah yang merupakan arsiparis madya. Langkah 2: Karena seluruh arsiparis madya menguasai sistem kearsipan elektronik dan tidak ada satu pun yang berstatus tenaga kontrak harian, sifat tersebut otomatis melekat pada kelompok pegawai yang menjadi arsiparis madya. Langkah 3: Simpulan yang sah adalah sebagian pegawai Sekretariat Daerah menguasai sistem kearsipan elektronik dan bukan berstatus tenaga kontrak harian (Opsi E).',
                'options' => [
                    ['label' => 'A', 'text' => 'Semua pegawai Sekretariat Daerah menguasai sistem kearsipan elektronik.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Semua arsiparis madya bertugas di Sekretariat Daerah.', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Sebagian tenaga kontrak harian di Sekretariat Daerah adalah arsiparis madya.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Tidak ada pegawai Sekretariat Daerah yang menguasai sistem kearsipan elektronik.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Sebagian pegawai Sekretariat Daerah menguasai sistem kearsipan elektronik dan bukan berstatus tenaga kontrak harian.', 'weight' => 5],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Verbal - Penalaran Analitis',
                'question_text' => 'Enam kepala bidang (A, B, C, D, E, dan F) duduk mengelilingi meja bundar pada kursi bernomor 1 sampai 6 berurutan searah jarum jam dengan ketentuan: (1) A duduk di kursi nomor 1 berhadapan langsung dengan D di kursi nomor 4; (2) C duduk bersebelahan dengan D, dan F duduk berhadapan langsung dengan C; (3) B duduk berhadapan langsung dengan E, dan B tidak bersebelahan dengan D; (4) Jika bergerak searah jarum jam dari A menuju D (1 -> 2 -> 3 -> 4), urutan kursi melewati B terlebih dahulu sebelum C. Siapakah yang duduk berhadapan langsung dengan B sekaligus bersebelahan dengan F?',
                'legal_reference' => 'Penalaran Analitis Posisi Melingkar (Circular Arrangement)',
                'explanation_text' => 'Langkah 1: Kursi 1 = A, kursi 4 = D. Langkah 2: Dari syarat (2) dan (4), C bersebelahan dengan D dan berada di jalur searah jarum jam 1 -> 2 -> 3 -> 4 bersama B yang dilewati sebelum C, sehingga B = kursi 2 dan C = kursi 3. Langkah 3: Karena F berhadapan dengan C (kursi 3), maka F = kursi 6. Langkah 4: Karena E berhadapan dengan B (kursi 2), maka E = kursi 5. Cek syarat (3): B (2) tidak bersebelahan dengan D (4) terpenuhi. Susunan lengkap: 1-A, 2-B, 3-C, 4-D, 5-E, 6-F. Yang duduk berhadapan dengan B (2) dan bersebelahan dengan F (6) adalah E di kursi 5 (Opsi D).',
                'options' => [
                    ['label' => 'A', 'text' => 'A', 'weight' => 0],
                    ['label' => 'B', 'text' => 'C', 'weight' => 0],
                    ['label' => 'C', 'text' => 'D', 'weight' => 0],
                    ['label' => 'D', 'text' => 'E', 'weight' => 5],
                    ['label' => 'E', 'text' => 'F', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Verbal - Penalaran Analitis',
                'question_text' => 'Sebuah instansi akan membentuk tim audit beranggotakan tepat 4 orang dari 3 auditor senior (Adi, Budi, Cici) dan 3 auditor junior (Dani, Eka, Fani) dengan aturan: (1) Tim wajib terdiri atas tepat 2 auditor senior dan 2 auditor junior; (2) Jika Adi terpilih, maka Dani tidak boleh dipilih; (3) Budi dan Cici tidak boleh dipilih secara bersamaan. Berdasarkan aturan tersebut, manakah pernyataan yang PASTI BENAR?',
                'legal_reference' => 'Penalaran Analitis Seleksi Kombinasi Bersyarat',
                'explanation_text' => 'Langkah 1: Karena dibutuhkan 2 auditor senior dari {Adi, Budi, Cici} sementara Budi dan Cici tidak dapat dipilih bersamaan (syarat 3), maka Adi PASTI terpilih (bersama salah satu dari Budi atau Cici). Langkah 2: Karena Adi pasti terpilih, syarat (2) memaksa Dani TIDAK terpilih. Langkah 3: Karena dibutuhkan 2 auditor junior dari {Dani, Eka, Fani} dan Dani tidak terpilih, maka Eka dan Fani PASTI keduanya terpilih. Langkah 4: Dengan demikian, Adi, Eka, dan Fani pasti terpilih ke dalam tim audit (Opsi B).',
                'options' => [
                    ['label' => 'A', 'text' => 'Budi dan Dani dapat terpilih bersama dalam satu tim.', 'weight' => 0],
                    ['label' => 'B', 'text' => 'Adi, Eka, dan Fani pasti terpilih ke dalam tim audit.', 'weight' => 5],
                    ['label' => 'C', 'text' => 'Cici dan Eka tidak mungkin berada dalam tim yang sama.', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Dani pasti terpilih apabila Budi tidak terpilih.', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Adi tidak wajib dipilih jika Eka dan Fani bergabung.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Numerik - Berhitung Cepat',
                'question_text' => 'Hitunglah hasil operasi bilangan berikut: (5/8) x 128 + 37,5% x 80 - (3/4) x 36 = ...',
                'legal_reference' => 'Konversi Pecahan Istimewa (37,5% = 3/8) & Operasi Hitung Campuran',
                'explanation_text' => 'Langkah 1: Hitung suku pertama: (5/8) x 128 = 5 x 16 = 80. Langkah 2: Ubah 37,5% menjadi pecahan 3/8, sehingga (3/8) x 80 = 3 x 10 = 30. Langkah 3: Hitung suku ketiga: (3/4) x 36 = 3 x 9 = 27. Langkah 4: Jumlahkan dan kurangkan: 80 + 30 - 27 = 110 - 27 = 83 (Opsi C).',
                'options' => [
                    ['label' => 'A', 'text' => '79', 'weight' => 0],
                    ['label' => 'B', 'text' => '81', 'weight' => 0],
                    ['label' => 'C', 'text' => '83', 'weight' => 5],
                    ['label' => 'D', 'text' => '85', 'weight' => 0],
                    ['label' => 'E', 'text' => '87', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Numerik - Berhitung Cepat',
                'question_text' => 'Nilai dari 2 1/4 x 16 + 0,625 x 48 - 18 : 0,75 adalah...',
                'legal_reference' => 'Operasi Pecahan Campuran, Desimal Istimewa (0,625 = 5/8; 0,75 = 3/4), dan Pembagian Pecahan',
                'explanation_text' => 'Langkah 1: 2 1/4 = 9/4, sehingga (9/4) x 16 = 9 x 4 = 36. Langkah 2: 0,625 = 5/8, sehingga (5/8) x 48 = 5 x 6 = 30. Langkah 3: 18 : 0,75 = 18 : (3/4) = 18 x (4/3) = 6 x 4 = 24. Langkah 4: Hitung hasil akhir: 36 + 30 - 24 = 66 - 24 = 42 (Opsi C).',
                'options' => [
                    ['label' => 'A', 'text' => '38', 'weight' => 0],
                    ['label' => 'B', 'text' => '40', 'weight' => 0],
                    ['label' => 'C', 'text' => '42', 'weight' => 5],
                    ['label' => 'D', 'text' => '44', 'weight' => 0],
                    ['label' => 'E', 'text' => '48', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Numerik - Deret Angka',
                'question_text' => 'Tentukan angka yang tepat untuk melengkapi deret berikut: 2, 5, 12, 27, 58, 121, ...',
                'legal_reference' => 'Pola Rekursif Bertingkat: U(n+1) = 2 x U(n) + n',
                'explanation_text' => 'Langkah 1: Amati rasio perkalian mendekati 2 dari suku ke suku: 2 x 2 + 1 = 5; 5 x 2 + 2 = 12; 12 x 2 + 3 = 27; 27 x 2 + 4 = 58; 58 x 2 + 5 = 121. Langkah 2: Penambah selalu naik +1 setiap langkah (+1, +2, +3, +4, +5), sehingga langkah berikutnya adalah x 2 + 6. Langkah 3: 121 x 2 + 6 = 242 + 6 = 248 (Opsi D).',
                'options' => [
                    ['label' => 'A', 'text' => '242', 'weight' => 0],
                    ['label' => 'B', 'text' => '246', 'weight' => 0],
                    ['label' => 'C', 'text' => '247', 'weight' => 0],
                    ['label' => 'D', 'text' => '248', 'weight' => 5],
                    ['label' => 'E', 'text' => '250', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Numerik - Perbandingan Kuantitatif',
                'question_text' => 'Sebuah tangki air dapat diisi penuh oleh keran A saja dalam 6 jam, sedangkan keran B saja dapat mengisinya penuh dalam 4 jam. Jika kedua keran dibuka bersamaan dari kondisi tangki kosong, P adalah waktu (dalam menit) yang dibutuhkan hingga tangki penuh dan Q = 150 menit. Hubungan yang tepat antara P dan Q adalah...',
                'legal_reference' => 'Laju Kerja Gabungan: 1/t_total = 1/t_A + 1/t_B',
                'explanation_text' => 'Langkah 1: Hitung laju pengisian gabungan per jam: 1/6 + 1/4 = (2 + 3)/12 = 5/12 tangki per jam. Langkah 2: Waktu untuk mengisi 1 tangki penuh = 12/5 jam = 2,4 jam. Langkah 3: Konversi ke menit: P = 2,4 x 60 menit = 144 menit. Langkah 4: Bandingkan P = 144 menit dengan Q = 150 menit, maka P < Q (Opsi B).',
                'options' => [
                    ['label' => 'A', 'text' => 'P > Q', 'weight' => 0],
                    ['label' => 'B', 'text' => 'P < Q', 'weight' => 5],
                    ['label' => 'C', 'text' => 'P = Q', 'weight' => 0],
                    ['label' => 'D', 'text' => 'P + Q = 300 menit', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Informasi yang diberikan tidak cukup untuk menentukan hubungan P dan Q.', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Numerik - Soal Cerita',
                'question_text' => 'Seorang pedagang membeli 40 kg beras dengan harga total Rp480.000. Sebanyak 30 kg beras dijual dengan harga Rp14.000 per kg, sedangkan sisa 10 kg dijual dengan harga Rp10.800 per kg. Berapakah persentase keuntungan atau kerugian pedagang tersebut?',
                'legal_reference' => 'Aritmetika Sosial: %Untung = ((Harga Jual - Harga Beli) / Harga Beli) x 100%',
                'explanation_text' => 'Langkah 1: Harga beli total = Rp480.000. Langkah 2: Pendapatan penjualan pertama = 30 x Rp14.000 = Rp420.000. Langkah 3: Pendapatan penjualan kedua = 10 x Rp10.800 = Rp108.000. Langkah 4: Total harga jual = Rp420.000 + Rp108.000 = Rp528.000. Langkah 5: Keuntungan = Rp528.000 - Rp480.000 = Rp48.000, sehingga persentase untung = (48.000 / 480.000) x 100% = 10% (Opsi A).',
                'options' => [
                    ['label' => 'A', 'text' => 'Untung 10%', 'weight' => 5],
                    ['label' => 'B', 'text' => 'Untung 12%', 'weight' => 0],
                    ['label' => 'C', 'text' => 'Untung 8%', 'weight' => 0],
                    ['label' => 'D', 'text' => 'Rugi 10%', 'weight' => 0],
                    ['label' => 'E', 'text' => 'Impas (tidak untung maupun rugi)', 'weight' => 0],
                ],
            ],
            [
                'category' => 'TIU',
                'sub_category' => 'Numerik - Soal Cerita',
                'question_text' => 'Lima tahun yang lalu, perbandingan usia Andi dan Budi adalah 3 : 4. Jika jumlah usia mereka berdua saat ini adalah 45 tahun, berapakah usia Budi pada 3 tahun yang akan datang?',
                'legal_reference' => 'Perbandingan Senilai Usia pada Titik Waktu Berbeda',
                'explanation_text' => 'Langkah 1: Jumlah usia saat ini (A + B) = 45 tahun. Langkah 2: Lima tahun lalu, usia keduanya masing-masing berkurang 5 tahun, sehingga jumlah usia mereka 5 tahun lalu = 45 - (2 x 5) = 35 tahun. Langkah 3: Total perbandingan 5 tahun lalu = 3 + 4 = 7 bagian, maka 1 bagian = 35 / 7 = 5 tahun. Langkah 4: Usia Budi 5 tahun lalu = 4 x 5 = 20 tahun, sehingga usia Budi saat ini = 20 + 5 = 25 tahun. Langkah 5: Usia Budi 3 tahun yang akan datang = 25 + 3 = 28 tahun (Opsi D).',
                'options' => [
                    ['label' => 'A', 'text' => '23 tahun', 'weight' => 0],
                    ['label' => 'B', 'text' => '25 tahun', 'weight' => 0],
                    ['label' => 'C', 'text' => '27 tahun', 'weight' => 0],
                    ['label' => 'D', 'text' => '28 tahun', 'weight' => 5],
                    ['label' => 'E', 'text' => '30 tahun', 'weight' => 0],
                ],
            ],

            // =====================================================================
            // 12 SOAL TKP HOTS — Bobot berjenjang unik 5, 4, 3, 2, 1
            // =====================================================================
            [
                'category' => 'TKP',
                'sub_category' => 'Pelayanan Publik',
                'question_text' => 'Seorang warga tunarungu datang ke meja informasi layanan kependudukan untuk mengurus pembaruan kartu keluarga, namun belum tersedia juru bahasa isyarat di ruangan tersebut pada hari itu. Sebagai petugas layanan, tindakan Anda adalah...',
                'legal_reference' => 'Indikator TKP Pelayanan Publik: Aksesibilitas Inklusif Layanan bagi Penyandang Disabilitas',
                'explanation_text' => 'Pelayanan publik inklusif menuntut kreativitas komunikasi tanpa diskriminasi: berkomunikasi secara ramah menggunakan media tulis/aplikasi teks yang jelas dan mendampingi alurnya hingga tuntas (bobot 5 di B). Meminta bantuan rekan yang lebih paham isyarat di bobot 4 (D), memberi brosur alur tertulis di bobot 3 (A), meminta membawa pendamping dulu di bobot 2 (E), dan menunda layanan hingga hari lain di bobot 1 (C).',
                'options' => [
                    ['label' => 'A', 'text' => 'Memberikan brosur alur layanan tertulis kepadanya agar dapat membaca sendiri tahapan pengurusan dokumen.', 'weight' => 3],
                    ['label' => 'B', 'text' => 'Menyambut dengan ramah, berkomunikasi menggunakan media tulis atau aplikasi teks yang mudah dibaca, serta memandu proses layanannya hingga selesai.', 'weight' => 5],
                    ['label' => 'C', 'text' => 'Meminta warga tersebut pulang terlebih dahulu dan kembali pada hari saat juru bahasa isyarat bertugas.', 'weight' => 1],
                    ['label' => 'D', 'text' => 'Mencarikan rekan kerja lain di gedung tersebut yang pernah mengikuti pelatihan bahasa isyarat dasar untuk membantu berkomunikasi.', 'weight' => 4],
                    ['label' => 'E', 'text' => 'Menyarankannya agar datang didampingi anggota keluarga supaya komunikasi dengan petugas lebih mudah.', 'weight' => 2],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Pelayanan Publik',
                'question_text' => 'Anda menerima pengaduan daring dari masyarakat yang mengeluhkan lambatnya penerbitan surat keterangan di unit Anda karena formulir unggahan pada situs web sulit dipahami oleh pengguna awam. Sikap Anda yang paling tepat adalah...',
                'legal_reference' => 'Indikator TKP Pelayanan Publik: Perbaikan Berkelanjutan dan Responsif terhadap Masukan Publik',
                'explanation_text' => 'Respon pelayanan publik terbaik adalah menanggapi keluhan dengan ramah, membantu penyelesaian permohonan pengadu, sekaligus menyampaikan masukan tersebut ke tim pengelola sistem untuk penyempurnaan panduan formulir (bobot 5 di C). Membantu pengadu mengisi formulir secara langsung di bobot 4 (A), menjawab dengan tautan panduan lama di bobot 3 (E), menjelaskan bahwa format sudah standar pusat di bobot 2 (D), dan mengabaikan keluhan di bobot 1 (B).',
                'options' => [
                    ['label' => 'A', 'text' => 'Membalas pesan pengaduan tersebut dengan memandu pengisian formulir langkah demi langkah hingga berkasnya berhasil terkirim.', 'weight' => 4],
                    ['label' => 'B', 'text' => 'Mengabaikan keluhan tersebut karena mayoritas pengguna lain tidak menyampaikan keberatan serupa.', 'weight' => 1],
                    ['label' => 'C', 'text' => 'Menanggapi keluhan dengan ramah, membantu pengadu menyelesaikan pengajuan berkasnya, serta meneruskan evaluasi perbaikan tampilan formulir ke tim pengelola situs web.', 'weight' => 5],
                    ['label' => 'D', 'text' => 'Menjelaskan bahwa format formulir daring tersebut sudah ditetapkan dari sistem pusat dan tidak dapat diubah.', 'weight' => 2],
                    ['label' => 'E', 'text' => 'Mengirimkan tautan buku panduan PDF standar layanan kepada pengadu untuk dipelajari ulang.', 'weight' => 3],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Jejaring Kerja',
                'question_text' => 'Dalam sebuah tim gabungan antardivisi, salah satu divisi menunda membagikan data mentah yang Anda butuhkan untuk analisis karena khawatir terjadi kesalahpahaman interpretasi angka. Tindakan Anda untuk menjaga sinergi kerja sama adalah...',
                'legal_reference' => 'Indikator TKP Jejaring Kerja: Membangun Kepercayaan dan Keterbukaan Kolaborasi Lintas Divisi',
                'explanation_text' => 'Membangun kepercayaan dengan mengajak diskusi klarifikasi, menyepakati batas penggunaan data, dan mengonfirmasi hasil interpretasi bersama sebelum publikasi adalah solusi kolaboratif tertinggi (bobot 5 di E). Meminta atasan menerbitkan nota dinas permintaan data di bobot 4 (B), mengirim surat permintaan resmi di bobot 3 (D), memakai data perkiraan tahun lalu di bobot 2 (A), dan menghentikan bagian analisis mereka di bobot 1 (C).',
                'options' => [
                    ['label' => 'A', 'text' => 'Menggunakan data perkiraan tahun sebelumnya sebagai pengganti sementara agar analisis Anda tidak tertunda.', 'weight' => 2],
                    ['label' => 'B', 'text' => 'Meminta atasan langsung Anda berkomunikasi dengan pimpinan divisi terkait agar data segera diserahkan.', 'weight' => 4],
                    ['label' => 'C', 'text' => 'Menyampaikan dalam rapat besar bahwa divisi tersebut tidak kooperatif dan menghambat kerja tim.', 'weight' => 1],
                    ['label' => 'D', 'text' => 'Mengirimkan surat permohonan data resmi dengan mencantumkan jadwal tenggat laporan tim.', 'weight' => 3],
                    ['label' => 'E', 'text' => 'Mengajak perwakilan divisi tersebut berdiskusi untuk menyepakati tujuan analisis dan melibatkan mereka memverifikasi interpretasi angka sebelum laporan difinalkan.', 'weight' => 5],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Jejaring Kerja',
                'question_text' => 'Ketika tim Anda berhasil meraih penghargaan inovasi pelayanan terbaik tingkat nasional, beberapa staf pendukung dari bagian teknologi informasi merasa kontribusi teknis mereka kurang disebut dalam sambutan pimpinan. Sebagai ketua tim pelaksana, sikap Anda adalah...',
                'legal_reference' => 'Indikator TKP Jejaring Kerja: Apresiasi Kontribusi Tim dan Penguatan Solidaritas Kerja',
                'explanation_text' => 'Pemimpin tim yang berjejaring kuat segera mengakui dan mengapresiasi peran seluruh pihak secara terbuka serta mengusulkan pencantuman kontribusi mereka dalam dokumentasi resmi penghargaan (bobot 5 di A). Menemui tim IT secara pribadi untuk berterima kasih di bobot 4 (C), memberi bingkisan kecil sebagai ucapan terima kasih di bobot 3 (E), menjelaskan bahwa sambutan dibatasi waktu di bobot 2 (B), dan menganggap penghargaan murni milik tim inti di bobot 1 (D).',
                'options' => [
                    ['label' => 'A', 'text' => 'Mengakui serta mengapresiasi peran krusial tim IT secara terbuka di forum internal, serta memastikan nama mereka tercatat dalam laporan kontributor resmi inovasi.', 'weight' => 5],
                    ['label' => 'B', 'text' => 'Menjelaskan bahwa waktu sambutan di panggung sangat terbatas sehingga tidak semua unit bisa disebutkan satu per satu.', 'weight' => 2],
                    ['label' => 'C', 'text' => 'Mendatangi ruangan tim IT secara langsung untuk menyampaikan ucapan terima kasih atas dukungan teknis mereka.', 'weight' => 4],
                    ['label' => 'D', 'text' => 'Menganggap wajar karena penghargaan tersebut memang diajukan atas nama tim pelayanan inti.', 'weight' => 1],
                    ['label' => 'E', 'text' => 'Mengajak tim IT makan bersama sebagai ungkapan terima kasih tanpa mengubah catatan kontribusi formal.', 'weight' => 3],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Sosial Budaya',
                'question_text' => 'Anda ditugaskan selama enam bulan di daerah terpencil yang masyarakatnya memegang teguh tradisi musyawarah adat sebelum menerima program pemerintah baru. Padahal, jadwal pelaksanaan program dari pusat sudah sangat mepet. Sikap Anda...',
                'legal_reference' => 'Indikator TKP Sosial Budaya: Penghormatan Kearifan Lokal dan Komunikasi Antarbudaya',
                'explanation_text' => 'Menghormati adat setempat dengan segera berkoordinasi bersama tokoh adat untuk menjelaskan manfaat program secara santun sehingga musyawarah adat mendukung pelaksanaan tepat waktu menunjukkan kecerdasan sosial budaya (bobot 5 di D). Menghadiri pertemuan warga sambil menyesuaikan jadwal seperlunya di bobot 4 (B), meminta kepala desa mempercepat izin tanpa musyawarah di bobot 3 (A), menjalankan program langsung tanpa menemui tokoh adat di bobot 2 (C), dan menganggap tradisi lokal menghambat kinerja di bobot 1 (E).',
                'options' => [
                    ['label' => 'A', 'text' => 'Meminta kepala desa mengeluarkan surat persetujuan administratif segera agar program dapat berjalan tanpa menunggu musyawarah adat.', 'weight' => 3],
                    ['label' => 'B', 'text' => 'Menghadiri pertemuan warga yang dijadwalkan desa dan menyesuaikan tahapan awal program sambil tetap melaporkan perkembangan ke pusat.', 'weight' => 4],
                    ['label' => 'C', 'text' => 'Langsung memulai pelaksanaan teknis program sesuai tenggat pusat tanpa melibatkan tokoh adat.', 'weight' => 2],
                    ['label' => 'D', 'text' => 'Segera menjalin silaturahmi dengan tokoh adat setempat untuk menyampaikan manfaat program secara santun agar musyawarah adat dapat berlangsung cepat dan mendukung program.', 'weight' => 5],
                    ['label' => 'E', 'text' => 'Mengeluhkan kebiasaan masyarakat adat tersebut kepada rekan kerja karena dianggap menghambat target birokrasi.', 'weight' => 1],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Sosial Budaya',
                'question_text' => 'Salah satu rekan kerja satu tim sedang menjalankan ibadah puasa wajib menjelang hari raya besarnya, sementara tim harus menyelenggarakan rapat evaluasi maraton seharian penuh dengan konsumsi makan siang disediakan di ruang rapat. Sikap Anda yang paling tepat adalah...',
                'legal_reference' => 'Indikator TKP Sosial Budaya: Empati, Toleransi Antarumat Beragama, dan Kebersamaan Tim',
                'explanation_text' => 'Menunjukkan toleransi dengan mengatur jeda istirahat menghormati waktu ibadahnya serta menyiapkan konsumsi yang dapat dibawa pulang/disimpan untuk berbuka adalah sikap empati tertinggi (bobot 5 di B). Meminta izin kepada rekan tersebut sebelum jam makan siang dimulai di bobot 4 (D), menyediakan ruangan terpisah saat makan siang berlangsung di bobot 3 (A), tidak memikirkan konsumsi khusus baginya di bobot 2 (C), dan memintanya tetap ikut makan agar tidak tertinggal diskusi di bobot 1 (E).',
                'options' => [
                    ['label' => 'A', 'text' => 'Menyarankan rekan lain menyantap makan siang di ruang kantin terpisah dari ruang rapat.', 'weight' => 3],
                    ['label' => 'B', 'text' => 'Mengatur jeda istirahat rapat dengan menghormati waktu ibadahnya dan menyiapkan paket konsumsi yang dikemas rapi agar dapat dibawanya pulang untuk berbuka.', 'weight' => 5],
                    ['label' => 'C', 'text' => 'Tetap membagikan makan siang seperti biasa di ruang rapat tanpa menyesuaikan jadwal atau kemasan konsumsi.', 'weight' => 2],
                    ['label' => 'D', 'text' => 'Menanyakan kenyamanannya dan meminta izin secara sopan sebelum anggota tim lain menikmati makan siang saat jeda rapat.', 'weight' => 4],
                    ['label' => 'E', 'text' => 'Menyarankannya membatalkan puasa sementara demi menjaga stamina selama rapat evaluasi seharian.', 'weight' => 1],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Teknologi Informasi dan Komunikasi',
                'question_text' => 'Anda menerima surel (email) yang mengatasnamakan bagian kepegawaian pusat berisi tautan pembaruan kata sandi akun kepegawaian dengan tenggat waktu 2 jam, padahal alamat pengirimnya menggunakan domain asing mencurigakan. Tindakan Anda yang paling tepat adalah...',
                'legal_reference' => 'Indikator TKP TIK: Kewaspadaan Phishing dan Keamanan Siber Aparatur',
                'explanation_text' => 'Kewaspadaan siber yang optimal adalah tidak mengeklik tautan, memverifikasi keaslian informasi melalui kanal resmi kepegawaian, serta melaporkan indikasi phishing kepada tim IT agar rekan lain terlindungi (bobot 5 di C). Mengonfirmasi ke bagian kepegawaian dan menghapus email di bobot 4 (A), mengabaikan dan langsung memblokir pengirim di bobot 3 (E), menanyakan di grup kantor sambil meneruskan tangkapan layar tanpa peringatan di bobot 2 (D), dan mengeklik tautan untuk mengecek isinya di bobot 1 (B).',
                'options' => [
                    ['label' => 'A', 'text' => 'Mengonfirmasi kebenaran informasi tersebut melalui saluran resmi kepegawaian dan menghapus email mencurigakan itu tanpa membuka tautannya.', 'weight' => 4],
                    ['label' => 'B', 'text' => 'Mengeklik tautan tersebut lalu memasukkan data akun sementara untuk memastikan apakah situsnya asli atau palsu.', 'weight' => 1],
                    ['label' => 'C', 'text' => 'Tidak mengeklik tautan tersebut, melakukan verifikasi ke saluran resmi kepegawaian, serta meneruskan laporan indikasi phishing ke tim keamanan TI agar seluruh pegawai diingatkan.', 'weight' => 5],
                    ['label' => 'D', 'text' => 'Meneruskan email tersebut beserta tautannya ke grup rekan kerja untuk menanyakan apakah mereka juga menerimanya.', 'weight' => 2],
                    ['label' => 'E', 'text' => 'Mengabaikan email tersebut dan langsung menandainya sebagai spam di kotak masuk pribadi.', 'weight' => 3],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Teknologi Informasi dan Komunikasi',
                'question_text' => 'Instansi Anda berencana mengintegrasikan aplikasi pengaduan warga ke sistem dashboard pimpinan berbasis cloud agar tindak lanjut laporan lebih cepat dipantau. Sebagai staf pelaksana yang terlibat, kontribusi terbaik Anda adalah...',
                'legal_reference' => 'Indikator TKP TIK: Transformasi Digital SPBE (Perpres No. 95 Tahun 2018)',
                'explanation_text' => 'Kontribusi tertinggi dalam transformasi digital adalah aktif mempelajari alur sistem baru, menguji kelancaran integrasi data dari sisi operasional, serta memberi masukan konstruktif atas kendala teknis yang ditemukan (bobot 5 di A). Mengikuti sosialisasi aplikasi dan menjalankan sesuai petunjuk di bobot 4 (C), membantu menginput ulang laporan lama ke sistem baru setelah diminta di bobot 3 (E), menunggu sistem benar-benar stabil baru beralih di bobot 2 (D), dan menolak perubahan alur karena merepotkan di bobot 1 (B).',
                'options' => [
                    ['label' => 'A', 'text' => 'Aktif mempelajari alur sistem baru, ikut menguji coba keakuratan sinkronisasi data dari sisi layanan operasional, serta memberikan masukan penyempurnaan kepada tim pengembang.', 'weight' => 5],
                    ['label' => 'B', 'text' => 'Menolak penggunaan dashboard cloud tersebut karena pencatatan manual dianggap sudah cukup memadai.', 'weight' => 1],
                    ['label' => 'C', 'text' => 'Mengikuti sosialisasi penggunaan aplikasi dengan baik dan mulai mengoperasikannya sesuai buku panduan.', 'weight' => 4],
                    ['label' => 'D', 'text' => 'Tetap menggunakan pencatatan lama dan baru beralih setelah seluruh unit lain membuktikan sistem itu bebas kendala.', 'weight' => 2],
                    ['label' => 'E', 'text' => 'Membantu memindahkan data laporan lama ke sistem baru apabila mendapat surat penugasan khusus dari pimpinan.', 'weight' => 3],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Profesionalisme',
                'question_text' => 'Dalam sebuah tim kerja, Anda melihat rekan satu bidang sering datang terlambat dan menunda penyelesaian bagian pekerjaannya sehingga membebani anggota lain menjelang tenggat waktu. Sikap profesional Anda adalah...',
                'legal_reference' => 'Indikator TKP Profesionalisme: Kedisiplinan, Tanggung Jawab Tim, dan Komunikasi Asertif',
                'explanation_text' => 'Komunikasi asertif empat mata untuk memahami kendalanya, mengingatkan dampak keterlambatan terhadap target tim, dan menyepakati komitmen jadwal penyelesaian bersama adalah pendekatan paling profesional (bobot 5 di D). Mengingatkan pembagian tenggat waktu bersama dalam rapat evaluasi tim di bobot 4 (B), mengambil alih pekerjaannya diam-diam agar target tim aman di bobot 3 (A), melaporkan langsung ke atasan tanpa menegurnya lebih dulu di bobot 2 (E), dan membiarkannya sambil mengeluh di belakang di bobot 1 (C).',
                'options' => [
                    ['label' => 'A', 'text' => 'Diam-diam mengerjakan bagian tugasnya yang tertunda agar target tim tidak terkena sanksi.', 'weight' => 3],
                    ['label' => 'B', 'text' => 'Mengingatkan komitmen jadwal penyelesaian bersama secara terbuka dalam rapat koordinasi tim.', 'weight' => 4],
                    ['label' => 'C', 'text' => 'Membiarkannya saja dan membicarakan ketidakdisiplinannya kepada rekan kerja di luar tim.', 'weight' => 1],
                    ['label' => 'D', 'text' => 'Mengajaknya berbicara empat mata secara asertif dan santun untuk menanyakan kendalanya, menjelaskan dampak bagi tim, serta menyepakati jadwal progres yang jelas.', 'weight' => 5],
                    ['label' => 'E', 'text' => 'Langsung melaporkan keterlambatannya kepada atasan tanpa berkomunikasi dengannya terlebih dahulu.', 'weight' => 2],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Profesionalisme',
                'question_text' => 'Anda ditunjuk mengikuti pelatihan peningkatan kompetensi selama 3 hari di luar kota, namun pada saat bersamaan terdapat berkas perizinan rutin yang biasanya Anda verifikasi. Langkah profesional yang Anda lakukan sebelum berangkat adalah...',
                'legal_reference' => 'Indikator TKP Profesionalisme: Kontinuitas Layanan dan Manajemen Serah Terima Tugas',
                'explanation_text' => 'Profesionalisme menuntut jaminan keberlangsungan layanan: menyelesaikan berkas mendesak sebelum berangkat, melakukan serah terima tugas dan catatan progres kepada rekan pengganti atas persetujuan atasan, serta tetap responsif jika ada klarifikasi darurat (bobot 5 di E). Menyerahkan berkas kepada rekan kerja dengan catatan singkat sebelum berangkat di bobot 4 (C), mengajukan izin menunda pelatihan agar berkas selesai di bobot 3 (B), memberitahukan atasan bahwa berkas akan dilanjutkan sepulang pelatihan di bobot 2 (A), dan langsung berangkat tanpa pemberitahuan di bobot 1 (D).',
                'options' => [
                    ['label' => 'A', 'text' => 'Menginformasikan kepada atasan bahwa berkas yang masuk selama 3 hari akan ditangani setelah Anda kembali dari pelatihan.', 'weight' => 2],
                    ['label' => 'B', 'text' => 'Meminta pembatalan keikutsertaan pelatihan agar dapat menuntaskan seluruh berkas rutin di kantor.', 'weight' => 3],
                    ['label' => 'C', 'text' => 'Menyerahkan berkas yang ada kepada rekan satu ruangan disertai catatan singkat sebelum berangkat.', 'weight' => 4],
                    ['label' => 'D', 'text' => 'Langsung berangkat mengikuti pelatihan karena hal tersebut merupakan penugasan resmi pimpinan.', 'weight' => 1],
                    ['label' => 'E', 'text' => 'Menyelesaikan berkas mendesak terlebih dahulu, melakukan serah terima terperinci kepada rekan pengganti atas persetujuan atasan, dan tetap bersedia dihubungi untuk klarifikasi penting.', 'weight' => 5],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Anti Radikalisme',
                'question_text' => 'Seorang tetangga di kompleks tempat tinggal Anda mengajak Anda menghadiri kajian tertutup yang materi awalnya menanamkan kebencian terhadap aparatur negara dan menolak keabsahan hukum nasional. Sebagai seorang ASN, sikap Anda adalah...',
                'legal_reference' => 'Indikator TKP Anti Radikalisme: Keteguhan Ideologi Pancasila dan Kewaspadaan Dini Lingkungan',
                'explanation_text' => 'ASN wajib tegas menolak ajakan kelompok intoleran/anti-NKRI secara santun namun prinsipil, tidak terlibat, serta melaporkan indikasi penyebaran paham radikal kepada pihak berwenang atau ketua lingkungan/instansi sesuai mekanisme kewaspadaan dini (bobot 5 di B). Menolak tegas ajakan tersebut dan mengingatkan bahaya intoleransi di bobot 4 (A), menolak hadir dengan alasan kesibukan kerja di bobot 3 (D), menghindar tanpa tanggapan jelas di bobot 2 (C), dan ikut hadir karena sungkan kepada tetangga di bobot 1 (E).',
                'options' => [
                    ['label' => 'A', 'text' => 'Menolak ajakan tersebut secara tegas dan menyampaikan bahwa sebagai ASN Anda berpegang teguh pada Pancasila serta hukum nasional.', 'weight' => 4],
                    ['label' => 'B', 'text' => 'Menolak ajakan tersebut secara tegas dan santun, tidak terlibat dalam aktivitasnya, serta melaporkan indikasi penyebaran paham anti-negara itu melalui saluran kewaspadaan dini terkait.', 'weight' => 5],
                    ['label' => 'C', 'text' => 'Menghindar tanpa memberikan jawaban tegas agar tidak merusak hubungan bertetangga.', 'weight' => 2],
                    ['label' => 'D', 'text' => 'Menolak hadir dengan alasan sedang banyak pekerjaan lembur dari kantor.', 'weight' => 3],
                    ['label' => 'E', 'text' => 'Ikut menghadiri kajian tersebut beberapa kali karena merasa sungkan menolak ajakan tetangga dekat.', 'weight' => 1],
                ],
            ],
            [
                'category' => 'TKP',
                'sub_category' => 'Anti Radikalisme',
                'question_text' => 'Dalam rapat penyusunan modul orientasi pegawai baru, salah satu anggota tim mengusulkan penambahan kutipan artikel dari situs anonim yang memuat sentimen negatif terhadap kelompok minoritas tertentu. Sikap Anda adalah...',
                'legal_reference' => 'Indikator TKP Anti Radikalisme: Pencegahan Konten Intoleran dalam Materi Pembinaan ASN',
                'explanation_text' => 'Menolak secara objektif pencantuman materi dari sumber tak kredibel yang mengandung sentimen SARA, menjelaskan risikonya terhadap persatuan dan kode etik ASN, serta mengusulkan referensi resmi kebangsaan sebagai pengganti adalah sikap terbaik (bobot 5 di C). Mengusulkan penghapusan kutipan tersebut karena sumbernya tidak jelas di bobot 4 (A), meminta peninjauan ulang oleh pimpinan sebelum dicetak di bobot 3 (E), diam saja karena menghargai usulan rekan di bobot 2 (D), dan menyetujuinya demi memperkaya sudut pandang di bobot 1 (B).',
                'options' => [
                    ['label' => 'A', 'text' => 'Mengusulkan penghapusan kutipan tersebut karena berasal dari situs anonim yang tidak dapat dipertanggungjawabkan kredibilitasnya.', 'weight' => 4],
                    ['label' => 'B', 'text' => 'Menyetujui pencantuman kutipan tersebut dengan alasan untuk memperkaya sudut pandang diskusi peserta orientasi.', 'weight' => 1],
                    ['label' => 'C', 'text' => 'Menolak secara objektif pencantuman kutipan bermuatan sentimen SARA tersebut, menjelaskan ketidaksesuaiannya dengan nilai kebangsaan ASN, dan merekomendasikan sumber resmi yang inklusif.', 'weight' => 5],
                    ['label' => 'D', 'text' => 'Berdiam diri saja karena tidak ingin memicu perbedaan pendapat dengan anggota tim pengusul.', 'weight' => 2],
                    ['label' => 'E', 'text' => 'Membiarkannya masuk ke draf sementara dan menyerahkan sepenuhnya proses penyaringan akhir kepada pimpinan.', 'weight' => 3],
                ],
            ],
        ];
    }
}
