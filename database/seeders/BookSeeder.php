<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            //Fiksi
            [
                'Judul'=>'Aroma Karsa',
                'Penulis'=>'Dewi Lestari',
                'Deskripsi'=>'Ceritanya berfokus pada Jati Wesi, seorang pemuda dengan penciuman luar biasa, yang bekerja untuk Raras Prayagung demi menemukan bunga mitos bernama Puspa Karsa. Novel ini mengeksplorasi tema aroma, misteri, obsesi, dan hubungan antarmanusia yang saling terkait.',
                'Kategori'=>'Fiksi',
                'Cover'=> 'covers/AromaKarsaFIKSI.png'],

            [
                'Judul'=>'Bumi Manusia',
                'Penulis'=>'Pramoedya Ananta Toer',
                'Deskripsi'=>'Ceritanya berfokus pada Minke, pemuda pribumi berpendidikan yang jatuh cinta pada Annelies, gadis keturunan Belanda. Ia belajar tentang harga diri dan keberanian dari ibunya, Nyai Ontosoroh. Novel ini mengeksplorasi tema cinta, perjuangan, dan kesadaran terhadap penindasan kolonial.',
                'Kategori'=>'Fiksi',
                'Cover'=>'covers/BumiManusiaFIKSI.png'],

            [
                'Judul'=>'Laut Bercerita',
                'Penulis'=>'Leila S. Chudori',
                'Deskripsi'=>'Novel ini mengisahkan tentang penghilangan paksa aktivis mahasiswa pada masa Orde Baru, dengan latar belakang sejarah kelam Indonesia. Cerita diceritakan melalui dua sudut pandang: tokoh utama, Biru Laut, dan adik perempuannya, Asmara.',
                'Kategori'=>'Fiksi',
                'Cover'=>'covers/LautBerceritaFIKSI.png'],

            [
                'Judul'=>'Negeri 5 Menara',
                'Penulis'=>'Ahmad Fuadi',
                'Deskripsi'=>'Novel ini menceritakan Alif dan lima sahabatnya yang menempuh pendidikan di Pondok Madani. Berasal dari latar belakang berbeda, mereka bersatu dalam persahabatan dan mimpi di bawah menara pesantren. Kisah ini menggambarkan perjuangan, persahabatan, dan nilai pendidikan dalam meraih cita-cita.',
                'Kategori'=>'Fiksi',
                'Cover'=>'covers/Negeri5MenaraFIKSI.png'],

            [
                'Judul'=>'Gadis Kretek',
                'Penulis'=>'Ratih Kumala',
                'Deskripsi'=>' Novel ini mengisahkan tiga bersaudara—Lebas, Karim, dan Tegar—yang mencari Jeng Yah, wanita misterius yang disebut ayah mereka, Soeraja, di ambang kematian. Pencarian itu membuka rahasia keluarga, kisah cinta tragis masa lalu, dan sejarah bisnis kretek Djagad Raya sejak masa penjajahan.',
                'Kategori'=>'Fiksi',
                'Cover'=>'covers/GadisKretekFIKSI.png'],

            [
                'Judul'     => 'Pulang',
                'Penulis'   => 'Leila S. Chudori',
                'Deskripsi' => 'Bercerita tentang petualangan seorang remaja 15 tahun yang memiliki keahlian luar biasa dalam berburu babi hutan. Keahlian ini menarik perhatian Teuku Muda, seorang pria tua yang kemudian membawanya ke kota dan merawatnya seperti anak sendiri.',
                'Kategori'  => 'Fiksi',
                'Cover'     => 'covers/PulangFIKSI.png',],

            [
                'Judul'     => 'The Alchemist',
                'Penulis'   => 'Paulo Coelho',
                'Deskripsi' => 'Novel ini menceritakan perjalanan Santiago, seorang anak gembala dari Spanyol yang mencari harta karun di Mesir. Ia belajar bahwa harta sejati adalah pengalaman serta proses menemukan jati diri, dengan pesan untuk mengejar mimpi dan mengikuti kata hati.',
                'Kategori'  => 'Fiksi',
                'Cover'     => 'covers/SangAlkemisFIKSI.png',],

            [
                'Judul'     => 'Kereta Tidur',
                'Penulis'   => 'Avianti Armand',
                'Deskripsi' => 'Buku ini berisi sepuluh cerita tentang cinta, keluarga, dan eksistensi manusia. Setiap kisah menggambarkan realitas hidup, pergulatan batin, pencarian cinta, dan kenangan yang ingin dipertahankan.',
                'Kategori'  => 'Fiksi',
                'Cover'     => 'covers/KeretaTidurFIKSI.png',],

            [
                'Judul'     => 'Tentang Kamu',
                'Penulis'   => 'Tere Liye',
                'Deskripsi' => 'Novel ini mengikuti perjalanan Zaman Zulkarnaen yang menelusuri masa lalu orangtuanya melalui arsip di London. Ia menemukan kisah cinta dan perjuangan Alea, gadis yatim piatu penuh misteri.',
                'Kategori'  => 'Fiksi',
                'Cover'     => 'covers/TentangKamuFIKSI.png',],

            [
                'Judul'     => 'Tenggelamnya Kapal Van der Wijck',
                'Penulis'   => 'Haji Abdul Malik Karim Amrullah',
                'Deskripsi' => 'Kisah Zainuddin yang jatuh cinta pada Hayati, namun hubungan mereka terhalang adat dan status sosial. Novel ini menyoroti cinta, kehormatan, dan kritik terhadap ketidakadilan adat.',
                'Kategori'  => 'Fiksi',
                'Cover'     => 'covers/TenggelamnyaKapalVanDerWijckFIKSI.png',],

            [
                'Judul'     => 'Funiculi Funicula',
                'Penulis'   => 'Toshikazu Kawaguchi',
                'Deskripsi' => 'Bercerita tentang sebuah kafe yang memungkinkan pengunjung kembali ke masa lalu. Setiap orang datang membawa penyesalan dan berharap memperbaiki sesuatu. Novel ini mengeksplorasi waktu, penyesalan, dan kesempatan kedua.',
                'Kategori'  => 'Fiksi',
                'Cover'     => 'covers/FuniculiFuniculaFIKSI.png',],

            [
                'Judul'     => 'Hello',
                'Penulis'   => 'Tere Liye',
                'Deskripsi' => 'Novel ini mengisahkan Ana, tukang bangunan yang merenovasi rumah tua milik Hesty, lalu menemukan kisah cinta terlarang antara Hesty dan Tigor yang terhalang perbedaan status sosial.',
                'Kategori'  => 'Fiksi',
                'Cover'     => 'covers/HelloFIKSI.png',],

            [
                'Judul'     => 'Laskar Pelangi',
                'Penulis'   => 'Andrea Hirata',
                'Deskripsi' => 'Ceritanya berfokus pada sepuluh anak miskin di Belitong yang berjuang demi pendidikan. Dengan persahabatan dan tekad kuat, mereka menghadapi keterbatasan untuk meraih masa depan lebih baik.',
                'Kategori'  => 'Fiksi',
                'Cover'     => 'covers/LaskarPelangiFIKSI.png',],

            [
                'Judul'     => 'Tempat Paling Liar di Muka Bumi',
                'Penulis'   => 'Theoresia Rumthe & Weslly Johannes',
                'Deskripsi' => 'Kumpulan puisi tentang keindahan alam Timur Indonesia, jatuh cinta, dan keajaiban mencintai yang juga menyimpan bahaya. Gambaran laut asin, pasir putih, dan bunga karang menghadirkan kisah cinta lembut namun bergelora.',
                'Kategori'  => 'Fiksi',
                'Cover'     => 'covers/TempatPalingLiarFIKSI.png',],

            [
                'Judul'     => 'The Song of Achilles',
                'Penulis'   => 'Madeline Miller',
                'Deskripsi' => 'Novel ini menceritakan ulang kisah Iliad dari sudut pandang Patroclus, tentang cintanya pada Achilles. Kisah mereka berkembang dari masa muda hingga tragedi Perang Troya, menyoroti cinta, keberanian, dan takdir.',
                'Kategori'  => 'Fiksi',
                'Cover'     => 'covers/NyanyianAchillesFIKSI.png',
            ],


            //Non-Fiksi
            [
                'Judul'=>'Sapiens: A Brief History of Humankind',
                'Penulis'=>'Yuval Noah Harari',
                'Deskripsi'=>'Sapiens karya Yuval Noah Harari mengisahkan evolusi Homo sapiens dari masa purba hingga modern, menjelaskan bagaimana manusia berkembang dan menguasai dunia melalui revolusi kognitif, pertanian, dan sains.',
                'Kategori'=>'Non-Fiksi',
                'Cover'=>'covers/1.Sapiens A Brief History of Humankind.jpg'],

             [  
                'Judul'=>'The Power of Habit',
                'Penulis'=>'Charles Duhigg',
                'Deskripsi'=>'The Power of Habit karya Charles Duhigg mengungkap bagaimana kebiasaan terbentuk dan dapat diubah melalui pola “habit loop”. Dengan riset dan kisah nyata, buku ini menunjukkan cara membangun kebiasaan positif untuk meningkatkan produktivitas dan kehidupan.',
                'Kategori'=>'Non-Fiksi',
                'Cover'=>'covers/2.The Power of Habit.jpg'],

            [
                'Judul'=>'The Subtle Art of Not Giving a F*ck',
                'Penulis'=>'Mark Manson',
                'Deskripsi'=>'Buku ini mengajarkan cara menjalani hidup dengan lebih tenang dan realistis dengan fokus pada hal-hal yang benar-benar penting. Melalui gaya yang jujur dan humoris, penulis menekankan bahwa kebahagiaan berasal dari menerima keterbatasan, bukan dari berusaha menyenangkan semua orang.',
                'Kategori'=>'Non-Fiksi',
                'Cover'=>'covers/3.The Subtle Art of Not Giving a Fck.jpg'],

            [
                'Judul'=>'Becoming',
                'Penulis'=>'Michelle Obama',
                'Deskripsi'=>'Buku ini merupakan memoar inspiratif tentang perjalanan hidup Michelle Obama, dari masa kecilnya di Chicago hingga menjadi Ibu Negara Amerika Serikat. Ia berbagi kisah tentang keluarga, perjuangan, dan makna menemukan suara serta jati diri di tengah tantangan hidup.',
                'Kategori'=>'Non-Fiksi',
                'Cover'=>'covers/4.Becoming.jpg'],

            [   
                'Judul'=>'Filosofi Teras',
                'Penulis'=>'Henry Manampiring',
                'Deskripsi'=>'Buku ini membahas cara menghadapi kehidupan dengan tenang melalui ajaran filsafat Stoisisme. Henry Manampiring menjelaskan bagaimana kita bisa mengendalikan emosi, menerima hal di luar kendali, dan fokus pada hal yang dapat diubah untuk hidup lebih bahagia dan bijak.',
                'Kategori'=>'Non-Fiksi',
                'Cover'=>'covers/5.Filosofi Teras.avif'],


                [
                    'Judul'=>'The Psychology of Money',
                    'Penulis'=>'Morgan Housel',
                    'Deskripsi'=>'Buku ini menyoroti hubungan antara uang dan perilaku manusia, menunjukkan bahwa keputusan finansial sering dipengaruhi oleh emosi dan pengalaman, bukan logika semata. Dengan kisah dan refleksi menarik, Morgan Housel mengajak pembaca memahami bahwa kunci kebijaksanaan finansial terletak pada cara berpikir, bukan sekadar pengetahuan.',
                    'Kategori'=>'Non-Fiksi',
                    'Cover'=>'covers\6.The Psychology of Money.jpg'
                ],
                
                [
                    'Judul'=>'The Mountain Is You',
                    'Penulis'=>'Brianna Wiest',
                    'Deskripsi'=>'Buku ini mengajak pembaca menghadapi konflik batin dan pola sabotase diri yang menghambat perkembangan. Melalui refleksi dan panduan praktis, pembaca diajak mengubah rasa sakit menjadi kekuatan untuk tumbuh dan mencapai perubahan hidup yang lebih baik.',
                    'Kategori'=>'Non-Fiksi',
                    'Cover'=>'covers\7.The Mountain Is You.jpg'
                ],
                [
                    'Judul'=>'Catatan Juang',
                    'Penulis'=>'Fiersa Besari',
                    'Deskripsi'=>'Buku ini berisi kisah perjalanan seorang tokoh bernama Juang yang mencari makna hidup, cinta, dan perjuangan. Melalui narasi puitis dan reflektif, pembaca diajak merenungkan arti mimpi, kegigihan, serta pentingnya tetap berjuang meski hidup penuh rintangan.',
                    'Kategori'=>'Non-Fiksi',
                    'Cover'=>'covers\8.Catatan Juang.jpg'
                ],
                [
                    'Judul'=>'Deep Work',
                    'Penulis'=>'Cal Newport',
                    'Deskripsi'=>'Buku ini membahas pentingnya kemampuan untuk fokus mendalam tanpa gangguan di era penuh distraksi. Melalui prinsip dan strategi praktis, pembaca diajak melatih konsentrasi agar dapat bekerja lebih produktif, berkualitas, dan mencapai hasil yang bermakna.',
                    'Kategori'=>'Non-Fiksi',
                    'Cover'=>'covers\9.Deep Work.jpg'
                ],
                [
                    'Judul'=>'Man’s Search for Meaning',
                    'Penulis'=>'Viktor E. Frankl',
                    'Deskripsi'=>'Buku ini mengisahkan pengalaman Viktor E. Frankl selama berada di kamp konsentrasi Nazi dan bagaimana ia menemukan makna hidup di tengah penderitaan. Melalui refleksi dan teori logoterapi, buku ini mengajarkan bahwa menemukan tujuan adalah kunci untuk bertahan dan menjalani hidup dengan penuh arti.',
                    'Kategori'=>'Non-Fiksi',
                    'Cover'=>'covers\10.Man’s Search for Meaning.jpg'
                ],
                [
                    'Judul'=>'The Laws of Human Nature',
                    'Penulis'=>'Robert Greene',
                    'Deskripsi'=>'Buku ini mengungkap perilaku dan motif tersembunyi di balik tindakan manusia. Dengan memadukan sejarah, psikologi, dan filsafat, pembaca diajak memahami sifat dasar manusia agar lebih bijak dalam berinteraksi, mengenali diri sendiri, dan memengaruhi orang lain secara positif.',
                    'Kategori'=>'Non-Fiksi',
                    'Cover'=>'covers\11.The Laws of Human Nature.jpg'
                ],
                [
                    'Judul'=>'The 5 AM Club',
                    'Penulis'=>'Robin Sharma',
                    'Deskripsi'=>'Buku ini mengajarkan pentingnya memulai hari lebih awal untuk mencapai kesuksesan dan keseimbangan hidup. Melalui kisah inspiratif, pembaca diajak membangun rutinitas pagi yang produktif demi meningkatkan fokus, kreativitas, dan kesejahteraan diri.',
                    'Kategori'=>'Non-Fiksi',
                    'Cover'=>'covers\12.The 5 AM Club.jpg'
                ],
                [
                    'Judul'=>'Sebuah Usaha Melupakan',
                    'Penulis'=>'Boy Candra',
                    'Deskripsi'=>'Buku ini berisi kumpulan kisah dan refleksi tentang kehilangan, kenangan, dan proses melepaskan. Dengan bahasa yang puitis dan emosional, pembaca diajak memahami bahwa melupakan bukan tentang menghapus masa lalu, tetapi belajar berdamai dan tumbuh darinya.',
                    'Kategori'=>'Non-Fiksi',
                    'Cover'=>'covers/13.Sebuah Usaha Melupakan.jpg'
                ],
                [
                    'Judul'=>'Think Again',
                    'Penulis'=>'Adam Grant',
                    'Deskripsi'=>'Buku ini mengajak pembaca untuk berani meragukan keyakinan sendiri dan berpikir ulang terhadap pandangan yang sudah terbentuk. Melalui riset dan contoh nyata, Adam Grant menunjukkan bahwa kemampuan untuk berubah pikiran adalah kunci berkembang dan mengambil keputusan yang lebih bijak.',
                    'Kategori'=>'Non-Fiksi',
                    'Cover'=>'covers/14.Think Again.jpg'
                ],
                [
                    'Judul'=>'The Happiness Advantage',
                    'Penulis'=>'Shawn Achor',
                    'Deskripsi'=>'Buku ini menjelaskan bahwa kebahagiaan bukan hasil dari kesuksesan, melainkan sumbernya. Shawn Achor membagikan penelitian dan strategi praktis yang menunjukkan bagaimana berpikir positif dapat meningkatkan produktivitas, kinerja, dan kesejahteraan dalam kehidupan sehari-hari.',
                    'Kategori'=>'Non-Fiksi',
                    'Cover'=>'covers/15.The Happiness Advantage.jpg'
                ],

            //Pembelajaran
            [
                'Judul'=>'Pengantar Teknologi Informasi',
                'Penulis'=>'Janner Simarmataandar, dkk.',
                'Deskripsi'=>'Buku ini berisi tentang pesatnya kemajuan teknologi tidak bisa dipungkiri semakin memanjakan manusia, contohnya dalam hal berkomunikasi. Interaksi yang terjadi dengan adanya bantuan teknologi menjadi semakin mudah dan beragam.',
                'Kategori'=>'Pembelajaran',
                'Cover'=>'covers/PengantarTeknologiInformasiPembelajaran.png'],

            [
                'Judul'=>'Pengembangan Media Pembelajaran Berbasis Multimedia Interaktif',
                'Penulis'=>'Hasnul Fikri | Ade Sri Madona',
                'Deskripsi'=>'Buku ini membahas konsep, prinsip, serta langkah-langkah dalam merancang media pembelajaran yang menggabungkan teks, gambar, audio, video, dan animasi secara interaktif.',
                'Kategori'=>'Pembelajaran',
                'Cover'=>'covers/PengembanganMediaPembelajaran.png'],

            [
                'Judul'=>'Atlas Indonesia dan Dunia',
                'Penulis'=>'William J. Seta',
                'Deskripsi'=>'Buku ini menyajikan informasi geografis lengkap tentang Indonesia dan dunia dalam bentuk peta, grafik, serta data pendukung yang mudah dipahami oleh siswa SD, SMP, SMA, dan masyarakat umum. Atlas ini membantu pembaca mengenal letak geografis, kondisi alam, serta potensi wilayah secara visual dan informatif.',
                'Kategori'=>'Pembelajaran',
                'Cover'=>'covers/AtlasIndonesiaDanDuniaPembelajaran.png'],

            [
                'Judul'=>'Judi Itu Candu: Panduan Anti Judi Online',
                'Penulis'=>'Reny Yuliati',
                'Deskripsi'=>'Buku ini membahas fenomena judi online sebagai aktivitas taruhan uang yang dilakukan melalui platform digital, termasuk olahraga, poker, kasino virtual, hingga lotre internet. Dengan pendekatan kritis, mengajak pembaca untuk lebih waspada dan memilih mengalokasikan uang pada hal-hal yang lebih bermanfaat dan pasti.',
                'Kategori'=>'Pembelajaran',
                'Cover'=>'covers/JudiItuCandu.png'],

            [
                'Judul'=>'Komunikasi dan Sosial Media',
                'Penulis'=>'Zaehol Fatah',
                'Deskripsi'=>'Buku ini membahas berbagai fenomena viralitas konten, peran influencer, strategi branding dan pemasaran digital, hingga tantangan etika, privasi, dan penyebaran hoaks di platform daring. Dengan memadukan teori Komunikasi studi kasus nasional dan dan internasional, serta praktik nyata di media sosial.',
                'Kategori'=>'Pembelajaran',
                'Cover'=>'covers/KomunikasidanSosialMedia.png'],
                
            [   
                'Judul' => 'Transformasi PGRI Menuju Indonesia Emas 2045 Pendidikan Bermutu dan Berkarakter',
                'Penulis' => 'Rui Da Costa Camoes',
                'Deskripsi' => 'Buku ini menggambarkan perjalanan reflektif sekaligus prospektif dari sejarah perjuangan PGRI, tantangan pendidikan nasional, transformasi organisasi guru, hingga strategi kolaboratif untuk mewujudkan visi Indonesia Emas 2045.',
                'Kategori' => 'Pembelajaran',
                'Cover' => 'covers/TransformasiPGRI.png'],

            [
                'Judul' => 'Geomekanika Teknik Perminyakan',
                'Penulis' => 'Aris Buntoro',
                'Deskripsi' => 'Buku ini menyajikan pemahaman komprehensif tentang peran penting ilmu geomekanika dalam industri hulu perminyakan. Geomekanika, sebagai cabang ilmu yang mempelajari perilaku mekanik batuan dan fluida dalam reservoir, menjadi kunci dalam mendukung efisiensi dan keamanan operasi eksplorasi serta produksi hidrokarbon.',
                'Kategori' => 'Pembelajaran',
                'Cover' => 'covers/GeomekanikaTeknikPerminyakan.png'
            ],

            [
                'Judul' => 'Manajemen Pemasaran Untuk Pariwisata Berkelanjutan',
                'Penulis' => 'Esti Dwi Rahmawati dan Rahmawati Setiyani',
                'Deskripsi' => 'Buku ini menekankan pentingnya penerapan prinsip keberlanjutan yang terintegrasi dalam setiap aspek pemasaran, mulai dari bauran pemasaran (7P), perilaku konsumen, hingga strategi branding dan digital marketing',
                'Kategori' => 'Pembelajaran',
                'Cover' => 'covers/ManajemenPemasaran.png'
            ],

            [
                'Judul' => 'Psikologi Manajemen dan Komunikasi',
                'Penulis' => 'Sukatin, Sri Lestari',
                'Deskripsi' => 'Buku ini mengulas perpaduan psikologi, manajemen, dan komunikasi. Pelajari konsep dasar, prinsip komunikasi efektif, dinamika tim, manajemen konflik, dan kepemimpinan. Dibahas pula pengaruh teknologi, psikologi motivasi, dan komunikasi dalam perubahan organisasi.',
                'Kategori' => 'Pembelajaran',
                'Cover' => 'covers/PsikologiManajemendanKomunikasi.png'
            ],

            [
                'Judul' => 'Rekayasa Perangkat Lunak - Pendekatan Sistematis untuk Pengembangan Aplikasi',
                'Penulis' => 'Renny Puspita Sari, Ferdy Febriyanto',
                'Deskripsi' => 'Buku ini menyajikan konsep dasar dan praktik rekayasa perangkat lunak secara ringkas dan terstruktur, mulai dari model pengembangan seperti Waterfall, Prototyping, Spiral, RAD, Fountain, hingga Agile. Buku ini juga membahas perancangan arsitektur, design patterns, UI/UX, pemodelan UML, refining relasi kelas, serta implementasi desain.',
                'Kategori' => 'Pembelajaran',
                'Cover' => 'covers/RekayasaPerangkatLunak.png'
            ],

            [
                'Judul' => 'Prakarya & Kewirausahaan SMA/MA Kelas XII (K-Merdeka Revisi)',
                'Penulis' => 'Hafid Z. B. | Ilham H. F.',
                'Deskripsi' => 'Buku Prakarya dan Kewirausahaan untuk SMA/MA ini disusun berdasarkan Kurikulum Merdeka. Buku ini membimbing peserta didik untuk mengeksplorasi, merancang, membuat, dan menilai produk agar mampu menghasilkan karya kreatif, fungsional, dan bernilai ekonomis, serta menumbuhkan jiwa kewirausahaan.',
                'Kategori' => 'Pembelajaran',
                'Cover' => 'covers/PrakaryaKewirausahaaan.png'
            ],

            [
                'Judul' => 'EKONOMI SMA/MA XI (K-MERDEKA REVISI)',
                'Penulis' => 'Alam S. I, Aristanti W.',
                'Deskripsi' => 'Buku Ekonomi untuk SMA/MA (Edisi Revisi) ini disusun sesuai Kurikulum Merdeka untuk membantu peserta didik memahami ilmu ekonomi. Buku ini memuat materi, kegiatan, dan soal yang mendukung tercapainya tujuan pembelajaran serta Profil Pelajar Pancasila.',
                'Kategori' => 'Pembelajaran',
                'Cover' => 'covers/EkonomiKelasSebeas.png'
            ],

            [
                'Judul' => 'Ekspedisi Sungai Nil',
                'Penulis' => 'Agus Mustofa',
                'Deskripsi' => 'Buku ini menceritakan perjalanan Agus Mustofa, mantan wartawan Jawa Pos, selama Ramadan 1431 H dari Abu Simbel di perbatasan Sudan hingga ke muara Sungai Nil di Laut Mediterania sejauh lebih dari 5.000 km. Laporan perjalanannya yang dimuat di koran-koran Grup Jawa Pos selama bulan puasa kemudian dihimpun dalam buku ini.',
                'Kategori' => 'Pembelajaran',
                'Cover' => 'covers/EkspedisiSungaiNil.png'
            ],

            [
                'Judul' => 'Sejarah Dunia Yang Disembunyikan',
                'Penulis' => 'Jonathan Black',
                'Deskripsi' => 'Buku ini menceritakan perjalanan Agus Mustofa, mantan wartawan Jawa Pos, selama Ramadan 1431 H dari Abu Simbel di perbatasan Sudan hingga muara Sungai Nil di Laut Mediterania sejauh lebih dari 5.000 km. Kisah perjalanan yang dimuat di koran-koran Grup Jawa Pos selama bulan puasa ini kemudian dikumpulkan dalam buku ini.',
                'Kategori' => 'Pembelajaran',
                'Cover' => 'covers/SejarahDuniaYangDisembunyikan.png'
            ],

            [
                'Judul' => 'SEJARAH TINGKAT LANJUT SMA/MA XI (K-MERDEKA REVISI)',
                'Penulis' => 'M. Adil | Ika Yanti Sholihah',
                'Deskripsi' => 'Buku Sejarah Tingkat Lanjut untuk SMA/MA ini disusun sesuai Kurikulum Merdeka. Materinya membahas sejarah dunia dengan metode naratif yang runtut dan menarik, membantu peserta didik memiliki perspektif global, menghargai kebhinekaan, dan mengaitkan peristiwa masa lalu dengan masa kini.',
                'Kategori' => 'Pembelajaran',
                'Cover' => 'covers/SejarahTingkatLanjut.png'
            ],

            [
                'Judul' => 'SEJARAH TINGKAT LANJUT SMA/MA XII (K-MERDEKA REVISI)',
                'Penulis' => 'M. Adil | Ika Yanti Sholihah',
                'Deskripsi' => 'Buku Sejarah Tingkat Lanjut untuk SMA/MA ini disusun sesuai Kurikulum Merdeka. Isinya membahas sejarah dunia dengan metode naratif yang rapi dan menarik, membantu peserta didik memiliki perspektif global, menghargai kebhinekaan, dan menganalisis peristiwa masa lalu dalam konteks masa kini.',
                'Kategori' => 'Pembelajaran',
                'Cover' => 'covers/SejarahTingkatLanjutKelasDuaBelas.png'
            ],

            [
                'Judul' => 'SOSIOLOGI SMA/MA XI (K-MERDEKA REVISI)',
                'Penulis' => 'Kun Maryati | Juju Suryawati | Nina R. Suminar',
                'Deskripsi' => 'Buku Sosiologi untuk SMA/MA (Edisi Revisi) ini disusun sesuai Kurikulum Merdeka untuk membantu peserta didik memahami ilmu sosiologi secara mendalam. Buku ini memuat materi esensial, kegiatan, dan soal yang mendukung tercapainya tujuan pembelajaran serta pembentukan Profil Pelajar Pancasila.',
                'Kategori' => 'Pembelajaran',
                'Cover' => 'covers/SosiologiKelasSebelas.png'
            ],

            [
                'Judul' => 'MANDIRI PLUS KIMIA SMA/MA XII (K-MERDEKA REVISI)',
                'Penulis' => 'Soedjono',
                'Deskripsi' => 'Buku Seri Soal MANDIRI (Mengasah Kemampuan Diri) Kimia ini sangat ideal bagi pelengkap dan pendamping buku Kimia SMA/MA. Sebagai buku soal, buku ini didesain khusus agar peserta didik dapat mengasah kompetensi diri secara mandiri. Soal-soal dikemas secara terkelompok sesuai dengan Capaian Pembelajaran yang ditetapkan dalam Kurikulum Merdeka.',
                'Kategori' => 'Pembelajaran',
                'Cover' => 'covers/MandiriPlusKimiaKelasDuaBelas.png'
            ],

            [
                'Judul' => 'INFORMATIKA SMA/MA XI (K-MERDEKA REVISI)',
                'Penulis' => 'Henry Pandia',
                'Deskripsi' => 'Buku Informatika SMA/MA ditujukan bagi peserta didik agar memahami Informatika lebih mendalam melalui materi, kegiatan, dan soal-soal yang membantu mencapai hasil belajar secara menyeluruh sesuai Profil Pelajar Pancasila.',
                'Kategori' => 'Pembelajaran',
                'Cover' => 'covers/InformatikaKelasSebelas.png'
            ],

            [
                'Judul' => 'GEOGRAFI SMA/MA XI (K-MERDEKA REVISI)',
                'Penulis' => 'Yasinto Sindhu Priastomo',
                'Deskripsi' => 'Buku Geografi SMA/MA ini membantu peserta didik mempelajari hubungan sebab-akibat fenomena geosfer di permukaan bumi. Melalui model pembelajaran berbasis kegiatan, buku ini melatih kemampuan peserta didik menghubungkan berbagai fenomena geosfer agar mampu memahami dan menjawab permasalahan di sekitarnya maupun di luar wilayahnya.',
                'Kategori' => 'Pembelajaran',
                'Cover' => 'covers/GeografiKelasSebelas.png'
            ]
        ];

        foreach ($books as $b) {
            Book::create($b);
        }
    }
}
