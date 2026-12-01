<?php
declare(strict_types=1);

/**
 * Konten Multi-Section (Sections 2, 3, 4) untuk seluruh 22 Sub-Halaman Dedikasi.
 * Menjamin setiap halaman navbar terpisah kaya penjelasan, gambar relevan, FAQ spesifik, dan tautan aksi,
 * tanpa menambah beban query database (0 DB latency tambahan).
 */

$subpageExtras = [
    // =========================================================================
    // GRUP PROFIL (8 Halaman)
    // =========================================================================
    'profil/sejarah-singkat' => [
        's2' => [
            'eyebrow' => 'Fondasi Infrastruktur & Kelembagaan',
            'title'   => 'Dari Reservoir Gunung Singa ke Proyek Enam Kota (Six Cities Project)',
            'lead'    => 'Kebutuhan air minum yang terus tumbuh mendorong transformasi dari skala ratusan sambungan menjadi layanan regional antar-kecamatan.',
            'body'    => [
                'Cikal bakal layanan di Tasikmalaya pada 1925 bertumpu pada Mata Air Cibunigeulis (±20 L/detik) yang ditampung di Reservoir Gunung Singa berkapasitas 400 m³ bagi 80 pelanggan perdana. Lima dekade kemudian, Pemerintah Kabupaten DT II Tasikmalaya mengesahkan berdirinya PDAM melalui Perda No. 7 Tahun 1975 tanggal 11 Juni 1975.',
                'Memasuki 1976–1982, studi terhadap Mata Air Cipondok di Kecamatan Leuwisari melahirkan pembangunan prasarana utama lewat program bantuan Pemerintah Pusat (Six Cities Water Supply Project) dengan potensi 500 L/detik. Ketangguhan tim teknis juga teruji saat letusan Gunung Galunggung 1982 merusak 3.000 meter jalur transmisi—sehingga rehabilitasi 2.341 meter pipa Cipondok–Kampung Peuteuy Jaya dituntaskan pada 1984.',
            ],
            'image'   => 'assets/images/web/banner-reservoir.webp',
            'alt'     => 'Menara reservoir distribusi Perumda Air Minum Tirta Sukapura Tasikmalaya',
            'caption' => 'Infrastruktur reservoir modern menopang pemerataan suplai regional di Kabupaten dan Kota Tasikmalaya.',
            'rows'    => [
                ['label' => 'Kapasitas Reservoir Pertama (1925)', 'val' => '±400 m³ (Gunung Singa)'],
                ['label' => 'Hari Jadi Pendirian PDAM', 'val' => '11 Juni 1975 (Perda No. 7/1975)'],
                ['label' => 'Rehabilitasi Jalur Pascabencana (1984)', 'val' => '2.341 meter transmisi Cipondok'],
                ['label' => 'Sambungan Langganan (Januari 2022)', 'val' => '46.063 sambungan aktif'],
            ],
        ],
        's3' => [
            'title'    => 'Tiga babak evolusi Perumda Air Minum Tirta Sukapura',
            'subtitle' => 'Perkembangan kelembagaan, teknik perpipaan, dan digitalisasi layanan dari masa ke masa.',
            'cards'    => [
                ['tag' => 'Babak I · 1925–1975', 'title' => 'Perintisan & Pendirian PDAM', 'desc' => 'Pelayanan awal berpusat di wilayah kota dari Cibunigeulis, lalu disahkan menjadi PDAM Tasikmalaya berdasarkan Perda Tingkat II Nomor 7 Tahun 1975.'],
                ['tag' => 'Babak II · 1976–2002', 'title' => 'Ekspansi Cipondok & Perda 24/2002', 'desc' => 'Pengembangan Cipondok melalui Six Cities Project, rehabilitasi jalur pipa pasca Galunggung 1984, hingga perubahan nama menjadi PDAM Tirta Sukapura.'],
                ['tag' => 'Babak III · 2021–Kini', 'title' => 'Perumda & Ekosistem SIMPADU', 'desc' => 'Transformasi badan hukum menjadi Perumda sejak September 2021 dengan 17 cabang/unit, portal daftar SIMPEL, cek tagihan, dan peta jaringan GIS.'],
            ],
        ],
        's4' => [
            'qa_title'    => 'Fakta sejarah & dasar hukum perusahaan',
            'qa_subtitle' => 'Rangkuman regulasi dan tonggak sejarah penting Perumda Air Minum Tirta Sukapura.',
            'qa' => [
                ['q' => 'Kapan nama PDAM Tasikmalaya resmi berubah menjadi PDAM Tirta Sukapura?', 'a' => 'Melalui Peraturan Daerah Kabupaten Tasikmalaya Nomor 24 Tahun 2002 tanggal 28 November 2002 tentang perubahan kedua Perda No. 7 Tahun 1975 Pasal 4.'],
                ['q' => 'Mengapa perubahan badan hukum menjadi PERUMDA pada September 2021 penting?', 'a' => 'Penyesuaian menjadi Perusahaan Umum Daerah memperkuat tata kelola BUMD modern, kemandirian investasi jaringan, dan perluasan kanal layanan digital bagi 46.063+ pelanggan.'],
            ],
            'actions' => [
                ['label' => 'Pedoman Layanan', 'title' => 'Lihat Visi & Misi Perusahaan', 'href' => 'profil/visi-dan-misi'],
                ['label' => 'Infrastruktur Air', 'title' => 'Profil 9 Sumber Air 513 L/dtk', 'href' => 'air-minum/sumber-air-baku'],
                ['label' => 'Layanan Digital', 'title' => 'Daftar Sambungan Baru SIMPEL', 'href' => 'pelanggan/prosedur-sambungan-baru'],
            ],
        ],
    ],

    'profil/visi-dan-misi' => [
        's2' => [
            'eyebrow' => 'Standar Layanan K3 (Kualitas, Kuantitas, Kontinuitas)',
            'title'   => 'Menjaga mutu air minum teruji laboratorium di seluruh jaringan',
            'lead'    => 'Misi perusahaan tidak berhenti pada penyaluran air, melainkan memastikan setiap liter aman dan memenuhi parameter kesehatan.',
            'body'    => [
                'Melalui Bagian Produksi & Distribusi serta pengawasan mutu rutin, kualitas air baku dari 7 mata air pegunungan maupun 2 IPA Sungai Ciwulan dan Cilangla dipantau kekeruhan, pH, serta sisa khlornya secara berkala sebelum mengalir ke rumah warga.',
                'Upaya pemeliharaan instalasi pengolahan air (IPA), unit CO2 removal, serta jadwal pengurasan bak reservoir dilakukan secara berkala di luar jam puncak pemakaian guna menekan endapan mineral alami.',
            ],
            'image'   => 'assets/images/web/uji-kualitas-air.webp',
            'alt'     => 'Analis laboratorium menguji sampel kekeruhan dan pH air minum bersih',
            'caption' => 'Pengujian parameter fisika dan kimia memastikan air distribusi tetap jernih dan aman dikonsumsi.',
            'rows'    => [
                ['label' => 'Kualitas (Mutu Air)', 'val' => 'Pemantauan laboratorium & pengurasan reservoir berkala'],
                ['label' => 'Kuantitas (Debit)', 'val' => '513 L/detik kapasitas terpasang dari 9 sumber aktif'],
                ['label' => 'Kontinuitas (Aliran)', 'val' => 'Penyeimbangan tekanan di 17 cabang dan unit pelayanan'],
            ],
        ],
        's3' => [
            'title'    => 'Konservasi alam dan transformasi pelayanan publik',
            'subtitle' => 'Keseimbangan antara pelestarian mata air hulu dan kemudahan administrasi digital di hilir.',
            'cards'    => [
                ['tag' => 'Pelestarian Hulu', 'title' => 'Menjaga Daerah Tangkapan Air', 'desc' => 'Kolaborasi bersama pemerintah daerah dan warga menjaga sabuk hijau di sekitar Mata Air Cipondok, Leuwirupit, dan lima sumber pegunungan lainnya.'],
                ['tag' => 'Pemerataan Akses', 'title' => 'Perluasan Wilayah Belum Terlayani', 'desc' => 'Optimalisasi jaringan pada sistem berdebit memadai di Kabupaten dan Kota Tasikmalaya dengan studi teknis DED yang terarah.'],
                ['tag' => 'Digitalisasi', 'title' => 'Integrasi SIMPADU & GIS', 'desc' => 'Pengaduan kebocoran pipa, pendaftaran pasang baru SIMPEL, serta pencatatan meter mandiri terhubung dalam satu ekosistem daring.'],
            ],
        ],
        's4' => [
            'qa_title'    => 'Penjabaran visi & implementasi harian',
            'qa_subtitle' => 'Bagaimana visi dan empat misi diterjemahkan ke dalam pelayanan kepada pelanggan.',
            'qa' => [
                ['q' => 'Apa makna perusahaan daerah air minum yang "unggul dan mandiri"?', 'a' => 'Unggul berarti mampu memenuhi standar kualitas dan kecepatan penanganan gangguan teknis; mandiri berarti sehat secara keuangan operasional tanpa mengurangi fokus pelayanan publik.'],
                ['q' => 'Bagaimana warga dapat berpartisipasi menjaga misi kontinuitas aliran?', 'a' => 'Dengan segera melaporkan pipa bocor di jalan lewat tiket Pengaduan Online 24 jam atau Call Center +62 821-2910-2345 dan membayar rekening tepat waktu sebelum tanggal 15.'],
            ],
            'actions' => [
                ['label' => 'Rencana Kerja', 'title' => '10 Program Kerja Strategis', 'href' => 'profil/program-kerja'],
                ['label' => 'Kualitas & Sumber', 'title' => 'Eksplorasi Sumber Air Baku', 'href' => 'air-minum/sumber-air-baku'],
                ['label' => 'Laporkan Gangguan', 'title' => 'Hubungi Call Center & Cabang', 'href' => 'kontak.php'],
            ],
        ],
    ],

    'profil/direktur' => [
        's2' => [
            'eyebrow' => 'Koordinasi Operasional Lintas Divisi',
            'title'   => 'Memimpin 7 bagian pusat, SPI, serta 17 cabang dan unit pelayanan',
            'lead'    => 'Direktur bertanggung jawab menerjemahkan kebijakan Kuasa Pemilik Modal menjadi layanan nyata harian di lapangan.',
            'body'    => [
                'Di bawah komando Direktur H. Bekti Alamsyah, ST, pengelolaan perusahaan dibagi ke dalam Bagian Umum & SDM, Keuangan, Hubungan Pelanggan, Perencanaan & Evaluasi, Produksi & Distribusi, Pengendalian Kehilangan Air, serta Unit IT dan Kolam Renang.',
                'Setiap persoalan teknis darurat—mulai dari kebocoran pipa distribusi utama 300 mm hingga pengurasan reservoir—dikoordinasikan langsung bersama tim cabang terkait agar aliran air ke pelanggan segera normal kembali.',
            ],
            'image'   => 'assets/images/web/company-hq.webp',
            'alt'     => 'Kantor Pusat Perumda Air Minum Tirta Sukapura Jl. Jend. A.H. Nasution Km. 8',
            'caption' => 'Kantor Pusat di Jl. Jend. A.H. Nasution Km. 8 menjadi pusat koordinasi Direksi dan seluruh kepala bagian.',
            'rows'    => [
                ['label' => 'Kendali Teknis Harian', 'val' => 'Bagian Produksi, Distribusi & Kehilangan Air'],
                ['label' => 'Pelayanan Masyarakat', 'val' => 'Bagian Hubungan Pelanggan & 17 Kepala Cabang/Unit'],
                ['label' => 'Pengawasan Internal', 'val' => 'Satuan Pengawas Intern (SPI) melapor langsung ke Direktur'],
            ],
        ],
        's3' => [
            'title'    => 'Prioritas kerja pimpinan direksi',
            'subtitle' => 'Empat pilar keputusan manajerial untuk menjaga keandalan perusahaan air minum daerah.',
            'cards'    => [
                ['tag' => 'Teknis & NRW', 'title' => 'Pengendalian Kehilangan Air', 'desc' => 'Evaluasi ketat pemakaian dan kehilangan air dari sisi produksi hingga pipa dinas guna menyelamatkan debit distribusi.'],
                ['tag' => 'SDM & Pelayanan', 'title' => 'Penguatan Kapasitas Pegawai', 'desc' => 'Pelatihan kompetensi teknis lapangan, petugas baca meter, dan peningkatan respons ramah di seluruh loket cabang.'],
                ['tag' => 'Inovasi Usaha', 'title' => 'Diversifikasi & Efisiensi', 'desc' => 'Optimalisasi efektivitas penagihan rekening bulanan, efisiensi biaya operasional, dan perintisan usaha AMDK.'],
            ],
        ],
        's4' => [
            'qa_title'    => 'Tata kelola pimpinan & aspirasi pelanggan',
            'qa_subtitle' => 'Mekanisme penyampaian masukan dan koordinasi resmi kepada manajemen perusahaan.',
            'qa' => [
                ['q' => 'Ke mana pelanggan menyampaikan pengaduan layanan atau masukan ke manajemen?', 'a' => 'Seluruh laporan tercatat melalui sistem tiket online di Hubungi Kami, pengaduan 24 jam +62 821-2910-2345, maupun surat resmi ke Kantor Pusat Jl. Jend. A.H. Nasution Km. 8.'],
                ['q' => 'Bagaimana Direksi menjaga transparansi dengan Kepala Daerah dan Pengawas?', 'a' => 'Melalui penyampaian Rencana Kerja dan Anggaran (RKAP) serta laporan evaluasi kinerja keuangan dan teknis secara berkala kepada Dewan Pengawas dan KPM.'],
            ],
            'actions' => [
                ['label' => 'Pengawasan', 'title' => 'Profil Dewan Pengawas & KPM', 'href' => 'profil/dewan-pengawas'],
                ['label' => 'Struktur', 'title' => 'Bagan Struktur Organisasi', 'href' => 'profil/struktur-organisasi'],
                ['label' => 'Sampaikan Aspirasi', 'title' => 'Kirim Pesan Resmi Pelanggan', 'href' => 'kontak.php'],
            ],
        ],
    ],

    'profil/dewan-pengawas' => [
        's2' => [
            'eyebrow' => 'Fungsi Pengawasan & Tata Kelola BUMD',
            'title'   => 'Menjaga keseimbangan misi pelayanan publik dan kesehatan keuangan',
            'lead'    => 'Keberadaan Dewan Pengawas bersama Kuasa Pemilik Modal menjamin arah bisnis perusahaan tetap akuntabel.',
            'body'    => [
                'Dalam struktur BUMD milik Pemerintah Kabupaten Tasikmalaya, Bupati H. Cecep Nurul Yakin, S.Pd., M.AP dan Wakil Bupati H. Asep Sopari Al Ayubi, S.P., M.I.P. menjalankan peran Kuasa Pemilik Modal (KPM) yang menetapkan kebijakan makro perusahaan.',
                'Dewan Pengawas Dr. H. Rubi Azhara, S.STP., M.Si melakukan penelaahan langsung terhadap kinerja direksi, kepatuhan regulasi, efektivitas investasi jaringan pipa, serta memberi masukan strategis untuk peningkatan layanan masyarakat.',
            ],
            'image'   => 'assets/images/web/company-hq.webp',
            'alt'     => 'Gedung Kantor Pusat Perumda Air Minum Tirta Sukapura Kabupaten Tasikmalaya',
            'caption' => 'Pengawasan reguler mencakup evaluasi kinerja teknik, administrasi kepegawaian, dan realisasi anggaran tahunan.',
            'rows'    => [
                ['label' => 'Pemegang Mandat Tertinggi', 'val' => 'KPM (Pemerintah Kabupaten Tasikmalaya)'],
                ['label' => 'Dewan Pengawas', 'val' => 'Dr. H. Rubi Azhara, S.STP., M.Si'],
                ['label' => 'Instrumen Audit Internal', 'val' => 'Sinergi berkala dengan Satuan Pengawas Intern (SPI)'],
            ],
        ],
        's3' => [
            'title'    => 'Ruang lingkup pengawasan perusahaan',
            'subtitle' => 'Tiga aspek utama yang dipantau sepanjang tahun buku perusahaan daerah.',
            'cards'    => [
                ['tag' => 'Perencanaan', 'title' => 'Penelaahan RKAP & RBA', 'desc' => 'Memastikan rencana anggaran biaya operasional, belanja modal pipa, dan proyeksi sambungan baru disusun realistis dan tepat sasaran.'],
                ['tag' => 'Kepatuhan', 'title' => 'Tata Kelola & Regulasi Daerah', 'desc' => 'Mengawal pelaksanaan sesuai Peraturan Daerah Tasikmalaya, ketentuan tarif resmi 2025, serta standar pengadaan barang/jasa.'],
                ['tag' => 'Evaluasi Kinerja', 'title' => 'Rekomendasi Perbaikan Layanan', 'desc' => 'Memberikan saran perbaikan kepada Direksi apabila ditemukan tren kenaikan kehilangan air atau keluhan pelanggan di suatu wilayah.'],
            ],
        ],
        's4' => [
            'qa_title'    => 'Peran KPM dan Dewan Pengawas',
            'qa_subtitle' => 'Penjelasan ringkas bagi masyarakat tentang struktur pengawasan di Perumda Tirta Sukapura.',
            'qa' => [
                ['q' => 'Apa perbedaan peran KPM dengan Dewan Pengawas?', 'a' => 'KPM adalah Kepala Daerah sebagai wakil pemilik modal (Pemerintah Kabupaten Tasikmalaya) yang mengambil keputusan strategis tertinggi, sedangkan Dewan Pengawas menjalankan pengawasan operasional dan memberi nasihat harian/berkala kepada Direksi.'],
                ['q' => 'Bagaimana pengawasan terhadap pelaporan keuangan dijalankan?', 'a' => 'Laporan keuangan diperiksa terlebih dahulu oleh SPI, ditinjau oleh Dewan Pengawas, lalu diaudit oleh auditor eksternal independen sebelum dilaporkan ke KPM.'],
            ],
            'actions' => [
                ['label' => 'Pimpinan Eksekutif', 'title' => 'Lihat Profil Direktur', 'href' => 'profil/direktur'],
                ['label' => 'Transparansi', 'title' => 'Ikhtisar Laporan Keuangan', 'href' => 'air-minum/laporan-keuangan'],
                ['label' => 'SDM Pusat & Cabang', 'title' => 'Direktori Kepegawaian & SPI', 'href' => 'profil/kepegawaian'],
            ],
        ],
    ],

    'profil/struktur-organisasi' => [
        's2' => [
            'eyebrow' => 'Pembagian Fungsi Kantor Pusat',
            'title'   => 'Enam bagian inti dan Satuan Pengawas Intern (SPI)',
            'lead'    => 'Setiap lini memiliki pembagian tanggung jawab yang tegas agar urusan teknik lapangan maupun keuangan berjalan beriringan.',
            'body'    => [
                'Kantor Pusat mengelola fungsi strategis yang menopang seluruh wilayah pelayanan: mulai dari administrasi SDM, pengelolaan kas dan akuntansi, hubungan informasi pelanggan, perencanaan teknis DED, hingga pemeliharaan produksi serta penanggulangan kebocoran.',
                'Satuan Pengawas Intern (SPI) dan Unit Pengelolaan TI beroperasi lintas bagian untuk menjamin integritas data pelanggan dan pengendalian internal perusahaan tetap terjaga.',
            ],
            'image'   => 'assets/images/web/official/tim-lapangan.webp',
            'alt'     => 'Tim teknis lapangan Perumda Tirta Sukapura di jalur pipa distribusi',
            'caption' => 'Koordinasi cepat antara Bagian Produksi/Distribusi, Pengendalian Kehilangan Air, dan tim cabang di lapangan.',
            'rows'    => [
                ['label' => 'Bagian Umum, SDM & Keuangan', 'val' => 'Pengelolaan pegawai, perlengkapan, anggaran, akuntansi, kas'],
                ['label' => 'Bagian Hubungan Pelanggan & Perencanaan', 'val' => 'Promosi, data pelanggan, survei DED, evaluasi & pelaporan'],
                ['label' => 'Bagian Produksi, Distribusi & NRW', 'val' => 'Operasi mata air/IPA, transmisi, dan penanggulangan kebocoran'],
            ],
        ],
        's3' => [
            'title'    => 'Jaringan layanan terdesentralisasi',
            'subtitle' => 'Tiga belas cabang dan empat unit hadir langsung di kecamatan untuk memangkas waktu layanan.',
            'cards'    => [
                ['tag' => 'Kota Tasikmalaya', 'title' => '6 Cabang Perkotaan', 'desc' => 'Cabang Tasikmalaya Barat, Timur, Kawalu, Cibeureum, Indihiang, dan Tamansari melayani kawasan permukiman dan niaga padat di wilayah kota.'],
                ['tag' => 'Kabupaten Tasikmalaya', 'title' => '7 Cabang & 4 Unit Wilayah', 'desc' => 'Mencakup Singaparna, Ciawi, Manonjaya, Bantarkalong, Mangunreja, Cisayong, Sariwangi, serta Unit Sukaraja, Salawu, Rajapolah, dan Pagerageung.'],
                ['tag' => 'Eskalasi Cepat', 'title' => 'Koordinasi Cabang–Pusat', 'desc' => 'Permintaan sambungan baru, balik nama, dan perbaikan pipa dinas ditangani langsung di cabang terdekat tanpa warga harus ke Kantor Pusat.'],
            ],
        ],
        's4' => [
            'qa_title'    => 'Alur koordinasi dan pelayanan publik',
            'qa_subtitle' => 'Panduan ringkas unit kerja yang menangani kebutuhan spesifik Anda.',
            'qa' => [
                ['q' => 'Jika butuh balik nama atau survei pasang baru, bagian mana yang melayani?', 'a' => 'Anda cukup datang ke Bagian Info & Pelanggan di kantor cabang sesuai kecamatan alamat rumah, atau mengajukan langsung lewat SIMPEL online.'],
                ['q' => 'Bagaimana penanganan jika terjadi kebocoran pipa besar antarkecamatan?', 'a' => 'Cabang wilayah langsung berkoordinasi dengan Bagian Produksi & Distribusi serta Pengendalian Kehilangan Air di Kantor Pusat agar tekanan dapat segera diatur.'],
            ],
            'actions' => [
                ['label' => 'Daftar Pejabat', 'title' => 'Lihat Direktori Kepegawaian', 'href' => 'profil/kepegawaian'],
                ['label' => 'Daftar Lokasi', 'title' => 'Alamat & Telepon 17 Cabang', 'href' => 'kontak.php#cabang'],
                ['label' => 'Program Strategis', 'title' => 'Lihat 10 Program Kerja', 'href' => 'profil/program-kerja'],
            ],
        ],
    ],

    'profil/kepegawaian' => [
        's2' => [
            'eyebrow' => 'Sumber Daya Manusia & Budaya Kerja',
            'title'   => 'Pelayanan profesional di kantor pusat hingga pelosok unit pelayanan',
            'lead'    => 'Keberhasilan distribusi air 24 jam bertumpu pada kedisiplinan petugas administrasi, operator instalasi, pembaca meter, dan tim teknik.',
            'body'    => [
                'Setiap cabang dilengkapi struktur fungsional lengkap—Kepala Cabang beserta sub-bidang Administrasi & Keuangan, Informasi & Pelayanan Pelanggan, serta Teknik—sehingga urusan loket, pengecekan rekening, hingga penanganan pipa bocor berjalan dalam satu koordinasi.',
                'Perusahaan secara rutin menjalankan program pelatihan keterampilan kerja bagi pegawai teknik maupun pelayanan pelanggan agar standar kerja selaras dengan perkembangan teknologi SIMPADU dan peralatan pemetaan jaringan.',
            ],
            'image'   => 'assets/images/web/loket-pelayanan.webp',
            'alt'     => 'Petugas pelayanan pelanggan Perumda Air Minum Tirta Sukapura melayani warga di loket',
            'caption' => 'Pelayanan ramah di loket cabang serta keandalan tim lapangan menopang kepuasan pelanggan.',
            'rows'    => [
                ['label' => 'Struktur Kantor Pusat', 'val' => 'SPI, 6 Bagian Struktural, Unit TI & Unit Kolam Renang'],
                ['label' => 'Jaringan Cabang Penuh', 'val' => '13 Kantor Cabang di Kota dan Kabupaten Tasikmalaya'],
                ['label' => 'Unit Layanan Kecamatan', 'val' => '4 Unit Aktif (Sukaraja, Salawu, Rajapolah, Pagerageung)'],
            ],
        ],
        's3' => [
            'title'    => 'Tiga fungsi utama pegawai di setiap wilayah kerja',
            'subtitle' => 'Pembagian tugas di cabang dan unit pelayanan agar pelayanan pelanggan tetap sigap.',
            'cards'    => [
                ['tag' => 'Administrasi & Keuangan', 'title' => 'Validasi Rekening & Arsip', 'desc' => 'Mengelola penagihan rekening air, pembukuan cabang, verifikasi biaya sambungan baru, dan kelancaran kas pelayanan.'],
                ['tag' => 'Informasi & Pelanggan', 'title' => 'Loket & Edukasi Layanan', 'desc' => 'Menerima pendaftaran pasang baru, pengajuan balik nama, bukaan kembali, serta memproses keluhan maupun konfirmasi pemakaian.'],
                ['tag' => 'Teknik & Lapangan', 'title' => 'Pemasangan & Pemulihan Pipa', 'desc' => 'Melaksanakan survei lokasi sambungan baru, pemasangan meter air, deteksi kebocoran pipa dinas, dan perbaikan jaringan distribusi.'],
            ],
        ],
        's4' => [
            'qa_title'    => 'Informasi layanan kepegawaian & cabang',
            'qa_subtitle' => 'Cara menghubungi kepala cabang atau unit terdekat sesuai domisili Anda.',
            'qa' => [
                ['q' => 'Kapan loket pelayanan cabang di buka untuk keperluan tatap muka?', 'a' => 'Jam kerja resmi loket berlangsung hari Senin sampai Jum’at pukul 08.00 hingga 16.00 WIB, sedangkan layanan pengaduan gangguan via telepon aktif 24 jam.'],
                ['q' => 'Apakah seluruh wilayah Tasikmalaya sudah terhubung dengan cabang terdekat?', 'a' => 'Ya, 13 cabang dan 4 unit kecamatan sudah menjangkau wilayah Kota dan Kabupaten Tasikmalaya dengan koordinasi terintegrasi melalui jaringan Kantor Pusat.'],
            ],
            'actions' => [
                ['label' => 'Pencarian Wilayah', 'title' => 'Lihat Alamat & Nomor 17 Cabang', 'href' => 'kontak.php#cabang'],
                ['label' => 'Bagan Perusahaan', 'title' => 'Buka Struktur Organisasi', 'href' => 'profil/struktur-organisasi'],
                ['label' => 'Kegiatan Pegawai', 'title' => 'Lihat Galeri Dokumentasi', 'href' => 'galeri.php'],
            ],
        ],
    ],

    'profil/program-kerja' => [
        's2' => [
            'eyebrow' => 'Pilar Teknis: Penurunan NRW & Pemeliharaan IPA',
            'title'   => 'Optimalisasi instalasi pengolahan air, CO2 removal, dan penekanan kebocoran',
            'lead'    => 'Mengamankan debit produksi agar air yang diolah di sumber benar-benar sampai ke keran pelanggan tanpa terbuang di jalan.',
            'body'    => [
                'Fokus utama program teknik adalah mengevaluasi dan memonitor unit produksi, transmisi, serta pemakaian di pelanggan untuk menekan angka Non-Revenue Water (NRW) atau kehilangan air akibat kebocoran fisik maupun akurasi meter.',
                'Pemeliharaan rutin unit Instalasi Pengolahan Air (IPA), sistem CO2 removal, penyempurnaan pipa transmisi/distribusi, serta pengawasan uji laboratorium terus dikerjakan bersamaan dengan pencarian potensi sumber air baku baru.',
            ],
            'image'   => 'assets/images/web/uji-kualitas-air.webp',
            'alt'     => 'Pemeriksaan rutin parameter kualitas air pada program pengendalian mutu produksi',
            'caption' => 'Evaluasi kualitas dan pemeliharaan instalasi berjalan seiring pengamanan air baku.',
            'rows'    => [
                ['label' => 'Pengendalian NRW', 'val' => 'Audit meter air, zona distribusi, dan pembenahan pipa dinas'],
                ['label' => 'Pemeliharaan Instalasi', 'val' => 'Perawatan berkala IPA & CO2 removal untuk menjaga K3'],
                ['label' => 'Ekspansi Jaringan', 'val' => 'Penyusunan DED & pra-desain bantuan jaringan baru (APBN)'],
            ],
        ],
        's3' => [
            'title'    => 'Tiga kelompok prioritas program kerja',
            'subtitle' => 'Sepuluh agenda strategis dikelompokkan dalam penguatan teknis, pengembangan bisnis daerah, dan tata kelola.',
            'cards'    => [
                ['tag' => 'Pilar 1 · Pelayanan & Teknis', 'title' => 'Keandalan Aliran & NRW', 'desc' => 'Meliputi pengendalian kehilangan air, perawatan IPA & CO2 removal, pembenahan jaringan distribusi, serta pengamanan kualitas air baku.'],
                ['tag' => 'Pilar 2 · Pengembangan Bisnis', 'title' => 'AMDK & Fasilitas Kolam Renang', 'desc' => 'Perluasan cakupan di wilayah berdebit cukup, perintisan Air Minum Dalam Kemasan (AMDK), serta pembenahan dan pengelolaan kolam renang.'],
                ['tag' => 'Pilar 3 · Tata Kelola & SDM', 'title' => 'Digitalisasi, Efisiensi & SDM', 'desc' => 'Peningkatan kesejahteraan & pelatihan pegawai, efisiensi biaya operasional, optimalisasi penagihan rekening, dan pemanfaatan sistem informasi.'],
            ],
        ],
        's4' => [
            'qa_title'    => 'Target pelaksanaan program kerja',
            'qa_subtitle' => 'Penjelasan sumber pendanaan dan dampak langsung program kerja bagi masyarakat.',
            'qa' => [
                ['q' => 'Dari mana pendanaan perluasan jaringan pipa dan perbaikan infrastruktur dilakukan?', 'a' => 'Pendanaan dikombinasikan antara anggaran internal perusahaan daerah dan usulan program bantuan Pemerintah Pusat (APBN) menggunakan dokumen perencanaan teknis (DED).'],
                ['q' => 'Apa manfaat pemanfaatan sistem informasi dalam program kerja nomor 10?', 'a' => 'Pelanggan kini dapat mengakses pendaftaran online SIMPEL, cek tagihan rekening bulanan, lapor gangguan tiket 24 jam, catat meter mandiri, hingga pemantauan GIS.'],
            ],
            'actions' => [
                ['label' => 'Kinerja Wilayah', 'title' => 'Tren Cakupan Pelayanan 2019–2023', 'href' => 'air-minum/cakupan-pelayanan'],
                ['label' => 'Kapasitas Sumber', 'title' => 'Rincian Debit 513 L/detik', 'href' => 'air-minum/kapasitas-produksi'],
                ['label' => 'Sistem Online', 'title' => 'Buka Portal Layanan Pelanggan', 'href' => 'layanan.php'],
            ],
        ],
    ],

    'profil/filosofi-logo' => [
        's2' => [
            'eyebrow' => 'Semboyan Pengabdian Resmi Perusahaan',
            'title'   => '"Selama air mengalir, terus berupaya melayani masyarakat"',
            'lead'    => 'Garis tengah berwarna abu-abu dengan tulisan Tirta Sukapura menyimbolkan pipa penghubung yang mengikat amanah seluruh insan perusahaan.',
            'body'    => [
                'Semboyan lengkap yang tertuang dalam filosofi lambang menegaskan prinsip kerja perusahaan: "Selama air mengalir, Perumda Air Minum Tirta Sukapura Tasikmalaya dengan dilandasi kejujuran, disiplin, dan profesionalisme terus berupaya melayani masyarakat serta meningkatkan kualitas sumber daya manusia sesuai misi yang diemban."',
                'Perpaduan warna biru tua (sumber mata air baku), biru muda (air resapan tanah & olahan), serta putih bergaris biru (air bersih layak konsumsi) mencerminkan siklus utuh pelayanan dari hulu ke hilir.',
            ],
            'image'   => 'assets/images/web/spring-source.webp',
            'alt'     => 'Sumber mata air pegunungan jernih sebagai inspirasi elemen biru tua dan biru muda logo',
            'caption' => 'Visualisasi gradasi biru pada lambang terinspirasi dari kemurnian mata air hingga air bersih olahan.',
            'rows'    => [
                ['label' => 'Lingkaran Abu-Abu Muda', 'val' => 'Kepercayaan masyarakat Tasikmalaya terhadap perusahaan'],
                ['label' => 'Lingkaran Putus Abu-Abu Tua', 'val' => 'Jalur pipa dinamis yang terus menjangkau pelosok daerah'],
                ['label' => 'Nilai Inti Semboyan', 'val' => 'Kejujuran, Disiplin, dan Profesionalisme'],
            ],
        ],
        's3' => [
            'title'    => 'Tiga nilai karakter yang tercermin dari lambang',
            'subtitle' => 'Makna psikologis warna dan bentuk geometris lingkaran dalam identitas visual Tirta Sukapura.',
            'cards'    => [
                ['tag' => 'Kepercayaan', 'title' => 'Lingkaran Luar Utuh', 'desc' => 'Menunjukkan tanggung jawab penuh terhadap keandalan pasokan air bersih yang menjadi kebutuhan pokok warga setiap hari.'],
                ['tag' => 'Dinamika Layanan', 'title' => 'Garis Pipa Putus-Putus', 'desc' => 'Melambangkan ekspansi jaringan perpipaan yang terus bergerak dinamis menjangkau wilayah perkotaan dan pedesaan.'],
                ['tag' => 'Kemurnian Air', 'title' => 'Tiga Lapisan Warna Air', 'desc' => 'Biru tua, biru muda, dan putih menggambarkan proses terstandar mulai dari sumber alamiah hingga air layak minum di rumah warga.'],
            ],
        ],
        's4' => [
            'qa_title'    => 'Panduan identitas visual resmi',
            'qa_subtitle' => 'Penggunaan lambang dan identitas Perumda Air Minum Tirta Sukapura.',
            'qa' => [
                ['q' => 'Kapan nama Tirta Sukapura mulai menjadi bagian identitas lambang?', 'a' => 'Nama Tirta Sukapura resmi disahkan pada November 2002 (Perda No. 24 Tahun 2002), kemudian diperbarui label kelembagaannya menjadi PERUMDA Air Minum Tirta Sukapura sejak September 2021.'],
                ['q' => 'Mengapa website ini mempertahankan palet biru laut dan biru cyan pada tampilannya?', 'a' => 'Sebagai kesinambungan visual langsung dari unsur warna biru tua (#1d4c9e) dan biru muda/cyan (#00afe1) pada lambang resmi perusahaan.'],
            ],
            'actions' => [
                ['label' => 'Asal Usul Nama', 'title' => 'Baca Sejarah Sejak 1925', 'href' => 'profil/sejarah-singkat'],
                ['label' => 'Visi & Tujuan', 'title' => 'Baca Visi dan Misi', 'href' => 'profil/visi-dan-misi'],
                ['label' => 'Kontak Resmi', 'title' => 'Hubungi Humas / Kantor Pusat', 'href' => 'kontak.php'],
            ],
        ],
    ],

    // =========================================================================
    // GRUP AIR MINUM (5 Halaman)
    // =========================================================================
    'air-minum/sumber-air-baku' => [
        's2' => [
            'eyebrow' => 'Pengolahan & Pengawasan Kualitas Air',
            'title'   => 'Dari mata air pegunungan hingga Instalasi Pengolahan Air (IPA) terstandar',
            'lead'    => 'Air baku sungai maupun mata air melewati tahapan pemeriksaan mutu terukur sebelum masuk jaringan distribusi pelanggan.',
            'body'    => [
                'Tujuh mata air pegunungan di Kabupaten Tasikmalaya—seperti Mata Air Cipondok, Leuwirupit, Cibunigeulis, Sangiang/Cianeut, Cipanyusupan, Cisitu/Cibatur, dan Cisalada—memiliki kejernihan alami tinggi dengan total debit 473 L/detik.',
                'Sementara air permukaan dari Sungai Ciwulan (±20 L/dtk di IPA Sukaraja) dan Sungai Cilangla (±20 L/dtk di IPA Bantarkalong/Karangnunggal) diproses melalui unit pengolahan lengkap dan pemantauan mutu laboratorium agar tetap jernih di segala musim.',
            ],
            'image'   => 'assets/images/web/uji-kualitas-air.webp',
            'alt'     => 'Petugas laboratorium menguji kejernihan dan keasaman air minum Perumda Tirta Sukapura',
            'caption' => 'Pengukuran kekeruhan dan pH secara berkala memastikan standar kesehatan air minum terjaga.',
            'rows'    => [
                ['label' => 'Komposisi Mata Air Pegunungan', 'val' => '7 Sumber (473 L/dtk · 92,2% kapasitas)'],
                ['label' => 'Komposisi Air Permukaan IPA', 'val' => '2 Sungai Ciwulan & Cilangla (40 L/dtk · 7,8%)'],
                ['label' => 'Perawatan Bak Penampungan', 'val' => 'Jadwal pengurasan reservoir & jaringan berkala'],
            ],
        ],
        's3' => [
            'title'    => 'Pelestarian kawasan hulu & keandalan pasokan',
            'subtitle' => 'Keberlanjutan sumber air baku dijaga melalui konservasi alam dan pengamanan instalasi intake.',
            'cards'    => [
                ['tag' => 'Mata Air Cipondok', 'title' => 'Tulang Punggung Regional 367 L/dtk', 'desc' => 'Sumber terbesar sejak program Six Cities yang memasok kebutuhan air minum utama di kawasan Kota dan Kabupaten Tasikmalaya.'],
                ['tag' => 'Konservasi Hulu', 'title' => 'Perlindungan Daerah Resapan', 'desc' => 'Menjaga tutupan vegetasi dan kebersihan zona tangkapan air agar debit alami mata air tidak menyusut saat musim kemarau.'],
                ['tag' => 'IPA Sukaraja & Bantarkalong', 'title' => 'Solusi Wilayah Selatan & Timur', 'desc' => 'Memastikan kecamatan di sekitar aliran Sungai Ciwulan dan Cilangla tetap memperoleh akses air olahan perpipaan bersih.'],
            ],
        ],
        's4' => [
            'qa_title'    => 'Informasi penting seputar air baku & mutu air',
            'qa_subtitle' => 'Panduan praktis bagi pelanggan saat terjadi perubahan musim atau pekerjaan pemeliharaan.',
            'qa' => [
                ['q' => 'Mengapa air terkadang tampak sedikit keruh sesaat setelah perbaikan pipa atau hujan lebat?', 'a' => 'Saat perbaikan jaringan atau lonjakan kekeruhan air baku sungai, endapan mineral dapat terdorong sesaat. Petugas melakukan flushing (penggelontoran) di titik ujung pipa untuk menjernihkan aliran kembali.'],
                ['q' => 'Bagaimana melihat detail kapasitas masing-masing dari 9 sumber air?', 'a' => 'Anda dapat membuka halaman Kapasitas Produksi untuk melihat rincian debit dalam L/detik dan tahun pembangunan tiap sumber air.'],
            ],
            'actions' => [
                ['label' => 'Data Debit', 'title' => 'Tabel Kapasitas 513 L/detik', 'href' => 'air-minum/kapasitas-produksi'],
                ['label' => 'Peta Distribusi', 'title' => 'Sistem Distribusi 17 Cabang', 'href' => 'air-minum/sistem-distribusi'],
                ['label' => 'Lapor Air Keruh', 'title' => 'Kirim Tiket Pengaduan 24 Jam', 'href' => 'http://app-tirtasukapura.com/pengaduan/ticketOnline'],
            ],
        ],
    ],

    'air-minum/kapasitas-produksi' => [
        's2' => [
            'eyebrow' => 'Analisis Porsi & Infrastruktur Sumber',
            'title'   => 'Cipondok (367 L/dtk) & Leuwirupit (50 L/dtk) menopang 81% pasokan utama',
            'lead'    => 'Struktur kapasitas produksi dibangun bertahap sejak 1975 hingga penambahan sumber mata air Leuwirupit pada 2008.',
            'body'    => [
                'Sumber Mata Air Cipondok yang dibangun sejak 1978 tetap menjadi penyuplai terbesar (71,5% dari total kapasitas 513 L/dtk), disusul Mata Air Leuwirupit tahun 2008 sebesar 50 L/dtk yang memperkuat cadangan pasokan.',
                'Keberadaan sumber pendukung lain seperti Cibunigeulis (18 L/dtk), Sangiang (15 L/dtk), Cipanyusupan (10 L/dtk), Cisitu/Cibatur (8 L/dtk), Cisalada (5 L/dtk), serta dua unit IPA sungai (40 L/dtk) membentuk jejaring pasokan multi-sumber yang saling menopang.',
            ],
            'image'   => 'assets/images/web/konservasi-mata-air.webp',
            'alt'     => 'Kawasan konservasi sumber mata air pegunungan Kabupaten Tasikmalaya',
            'caption' => 'Menjaga kelestarian daerah tangkapan mata air menjaga kestabilan debit terpasang sepanjang tahun.',
            'rows'    => [
                ['label' => 'Sumber Tertua (Terdaftar)', 'val' => 'Mata Air Cibunigeulis (1975 · 18 L/dtk)'],
                ['label' => 'Kapasitas Terbesar', 'val' => 'Mata Air Cipondok (1978 · 367 L/dtk)'],
                ['label' => 'Penambahan Sumber Mutakhir', 'val' => 'Mata Air Leuwirupit (2008 · 50 L/dtk)'],
            ],
        ],
        's3' => [
            'title'    => 'Tahapan pengembangan kapasitas dari dekade ke dekade',
            'subtitle' => 'Bagaimana kapasitas produksi bertambah mengikuti pertumbuhan pelanggan Tasikmalaya.',
            'cards'    => [
                ['tag' => 'Era 1975–1982', 'title' => 'Cibunigeulis, Cipondok & Ciwulan', 'desc' => 'Pengembangan awal PDAM mengombinasikan Cibunigeulis, Cisitu/Cibatur, mega-proyek Cipondok (367 L/dtk), dan IPA Sungai Ciwulan.'],
                ['tag' => 'Era 1989–1990', 'title' => 'Penguatan Sumber Kecamatan', 'desc' => 'Penambahan Mata Air Cipanyusupan, Cisalada, Sangiang, dan IPA Sungai Cilangla untuk menjangkau wilayah selatan dan barat.'],
                ['tag' => 'Era 2008–Kini', 'title' => 'Leuwirupit & Optimalisasi Debit', 'desc' => 'Penambahan 50 L/dtk dari Mata Air Leuwirupit diiringi program pengendalian kebocoran pipa demi memaksimalkan volume air terjual.'],
            ],
        ],
        's4' => [
            'qa_title'    => 'Penjelasan teknis kapasitas produksi',
            'qa_subtitle' => 'Pertanyaan umum mengenai debit terpasang dan pemanfaatannya di pelanggan.',
            'qa' => [
                ['q' => 'Berapa kebutuhan air rata-rata yang dapat dipenuhi oleh kapasitas 513 L/detik?', 'a' => 'Dengan total debit 513 L/dtk (setara ±44 juta liter per hari pada kapasitas penuh), produksi air menopang puluhan ribu sambungan rumah tangga, fasilitas umum, dan sektor usaha di 17 cabang/unit.'],
                ['q' => 'Apakah pelanggan bisa menyarankan sumber air atau pengajuan jaringan wilayah baru?', 'a' => 'Ya, permohonan perluasan kolektif dapat disampaikan melalui kantor cabang atau formulir Hubungi Kami untuk dikaji kelayakan teknis dan debitnya oleh Bagian Perencanaan.'],
            ],
            'actions' => [
                ['label' => 'Profil Sumber', 'title' => 'Lihat Jenis & Lokasi Sumber Air', 'href' => 'air-minum/sumber-air-baku'],
                ['label' => 'Jaringan Cabang', 'title' => 'Lihat Sistem Distribusi Regional', 'href' => 'air-minum/sistem-distribusi'],
                ['label' => 'Rasio Layanan', 'title' => 'Lihat Cakupan Pelayanan 2019–2023', 'href' => 'air-minum/cakupan-pelayanan'],
            ],
        ],
    ],

    'air-minum/sistem-distribusi' => [
        's2' => [
            'eyebrow' => 'Teknologi Jaringan & Pemulihan Cepat',
            'title'   => 'Pemasangan pipa HDD modern dan tim siaga perbaikan kebocoran 24 jam',
            'lead'    => 'Menyalurkan air dari bak reservoir ke rumah warga menuntut ketahanan pipa transmisi dan respons cepat saat gangguan.',
            'body'    => [
                'Dalam proyek perluasan jalur utama di perkotaan—seperti ruas Jl. SL Tobing – Jl. Paseh—tim teknik menerapkan metode Horizontal Directional Drilling (HDD) serta pekerjaan penyambungan malam hari guna meminimalkan galian terbuka dan dampak lalu lintas.',
                'Ketika terjadi kejadian tak terduga seperti longsor yang menggeser pipa transmisi 300 mm, regu teknik antar-cabang langsung diterjunkan memperbaiki sambungan pipa agar pasokan ke wilayah terdampak cepat pulih.',
            ],
            'image'   => 'assets/images/web/official/galeri-pipa-hdd.webp',
            'alt'     => 'Pekerjaan pemasangan jaringan pipa metode HDD oleh Perumda Tirta Sukapura',
            'caption' => 'Pengembangan jalur pipa distribusi mengutamakan keandalan sambungan dan minim gangguan aktivitas warga.',
            'rows'    => [
                ['label' => 'Zona Regional Cipondok', 'val' => '9 Cabang/Unit (Kota & Sebagian Kabupaten)'],
                ['label' => 'Zona Sumber & IPA Lokal', 'val' => '8 Cabang/Unit sesuai potensi wilayah setempat'],
                ['label' => 'Pemetaan Spasial Jaringan', 'val' => 'Terintegrasi dengan aplikasi GIS Tirta Sukapura'],
            ],
        ],
        's3' => [
            'title'    => 'Cara menjaga aliran air optimal di rumah pelanggan',
            'subtitle' => 'Kombinasi manajemen tekanan dari reservoir dan instalasi pipa rumah yang tepat.',
            'cards'    => [
                ['tag' => 'Reservoir & Gravitasi', 'title' => 'Pengaliran Terukur dari Sumber', 'desc' => 'Wilayah regional mengandalkan beda ketinggian reservoir untuk menyalurkan air stabil ke jalur distribusi perkotaan dan pinggiran.'],
                ['tag' => 'Pemasangan Tandon', 'title' => 'Tangki Cadangan Rumah Tangga', 'desc' => 'Sangat dianjurkan menggunakan penampungan bawah/atas berpelampung otomatis sebagai cadangan saat pemeliharaan jaringan terencana.'],
                ['tag' => 'Larangan Hisap Langsung', 'title' => 'Hindari Pompa Langsung ke Pipa PDAM', 'desc' => 'Memasang pompa hisap langsung pada pipa meter dapat merusak akurasi meter dan mengganggu tekanan air pelanggan tetangga.'],
            ],
        ],
        's4' => [
            'qa_title'    => 'Pertanyaan seputar sistem distribusi & tekanan air',
            'qa_subtitle' => 'Panduan cepat apabila aliran di rumah melemah atau sedang ada perbaikan pipa.',
            'qa' => [
                ['q' => 'Di mana pelanggan bisa memantau pengumuman gangguan pengaliran air?', 'a' => 'Informasi jadwal pengurasan reservoir atau gangguan longsor pipa diterbitkan seketika di halaman Berita & Info Gangguan website ini serta lewat Call Center +62 821-2910-2345.'],
                ['q' => 'Apa kegunaan peta jaringan GIS Tirta Sukapura?', 'a' => 'Peta GIS memetakan rute pipa induk, lokasi pelanggan, hingga titik potensi perbaikan guna mempercepat survei sambungan baru maupun analisis kebocoran.'],
            ],
            'actions' => [
                ['label' => 'Info Gangguan', 'title' => 'Baca Kabar Perbaikan Terbaru', 'href' => 'berita.php'],
                ['label' => 'Lapor Gangguan', 'title' => 'Buat Tiket Pengaduan Online', 'href' => 'http://app-tirtasukapura.com/pengaduan/ticketOnline'],
                ['label' => 'Lacak Tiket', 'title' => 'Cek Progres Penanganan Tiket', 'href' => 'http://app-tirtasukapura.com/pengaduan/ticketTrack'],
            ],
        ],
    ],

    'air-minum/cakupan-pelayanan' => [
        's2' => [
            'eyebrow' => 'Analisis Pertumbuhan Layanan Regional',
            'title'   => 'Kenaikan signifikan pada 2023 didorong perluasan jaringan Kabupaten & Kota',
            'lead'    => 'Cakupan layanan gabungan tumbuh dari 7,54% (2022) menjadi 9,49% (2023) melalui penambahan sambungan baru.',
            'body'    => [
                'Pada wilayah Kabupaten Tasikmalaya yang luas secara geografis, persentase cakupan meningkat positif dari 2,53% pada 2022 menjadi 3,41% di tahun 2023 berkat aktivasi jaringan distribusi dan penambahan sambungan rumah tangga.',
                'Di wilayah Kota Tasikmalaya yang kepadatan jaringannya lebih tinggi, cakupan terjaga pada angka 13,42% seiring fokus pembenahan tekanan aliran dan penurunan angka kehilangan air di jalur perkotaan.',
            ],
            'image'   => 'assets/images/web/loket-pelayanan.webp',
            'alt'     => 'Petugas loket pelayanan membantu warga mendaftar sambungan air minum bersih',
            'caption' => 'Kemudahan pendaftaran sambungan baru lewat SIMPEL dan loket cabang mempercepat pertumbuhan cakupan pelanggan.',
            'rows'    => [
                ['label' => 'Cakupan Kab. Tasikmalaya (2023)', 'val' => '3,41% (naik +0,88% dari 2022)'],
                ['label' => 'Cakupan Kota Tasikmalaya (2023)', 'val' => '13,42% (naik dari 13,27%)'],
                ['label' => 'Total Gabungan (2023)', 'val' => '9,49% penduduk wilayah layanan'],
            ],
        ],
        's3' => [
            'title'    => 'Strategi perluasan cakupan pelayanan ke depan',
            'subtitle' => 'Tiga langkah utama untuk memperluas akses air minum perpipaan yang aman bagi warga.',
            'cards'    => [
                ['tag' => 'Digital Onboarding', 'title' => 'Daftar Mudah via SIMPEL', 'desc' => 'Calon pelanggan cukup mengirimkan titik koordinat rumah dan KTP online tanpa perlu bolak-balik ke kantor cabang.'],
                ['tag' => 'Optimalisasi Jaringan', 'title' => 'Mengisi Kawasan Berdebit Cukup', 'desc' => 'Memprioritaskan perluasan pipa tersier di perumahan dan desa yang berada di koridor jaringan berdebit memadai.'],
                ['tag' => 'Sinergi Infrastruktur', 'title' => 'Penyusunan DED & Dukungan Daerah', 'desc' => 'Mengusulkan bantuan pembangunan sarana air bersih ke pemerintah pusat/daerah untuk menjangkau kecamatan baru.'],
            ],
        ],
        's4' => [
            'qa_title'    => 'Pengecekan ketersediaan jaringan pipa di lokasi Anda',
            'qa_subtitle' => 'Langkah praktis sebelum mengajukan sambungan baru di rumah atau tempat usaha.',
            'qa' => [
                ['q' => 'Bagaimana memastikan rumah saya sudah terjangkau pipa distribusi Perumda Tirta Sukapura?', 'a' => 'Anda dapat mengecek peta GIS jaringan, mendaftar via SIMPEL agar petugas menyurvei titik rumah Anda, atau menanyakan langsung ke loket cabang kecamatan setempat.'],
                ['q' => 'Apakah kawasan perumahan baru dapat mengajukan pemasangan kolektif?', 'a' => 'Bisa. Pengembang maupun kelompok warga dapat berkoordinasi dengan Cabang setempat atau Bagian Perencanaan Kantor Pusat untuk survei kolektif dan estimasi RAB.'],
            ],
            'actions' => [
                ['label' => 'Pasang Baru', 'title' => 'Pelajari Prosedur Sambungan Baru', 'href' => 'pelanggan/prosedur-sambungan-baru'],
                ['label' => 'Estimasi Biaya', 'title' => 'Lihat Tarif Pemasangan Baru', 'href' => 'tarif/tarif-pemasangan-baru'],
                ['label' => 'Daftar Online', 'title' => 'Ajukan Langsung di Portal SIMPEL', 'href' => 'https://simpel.app-tirtasukapura.com/panel/public-page/pendaftaran'],
            ],
        ],
    ],

    'air-minum/laporan-keuangan' => [
        's2' => [
            'eyebrow' => 'Struktur Biaya & Investasi Keberlanjutan',
            'title'   => 'Membiayai operasional 24 jam, perawatan pipa, dan perluasan layanan publik',
            'lead'    => 'Pendapatan dari rekening bulanan pelanggan diputar kembali untuk menjaga mutu air dan pembaruan prasarana.',
            'body'    => [
                'Sebagai BUMD penyedia layanan vital masyarakat, Perumda Air Minum Tirta Sukapura mengutamakan efektivitas penagihan rekening bulanan dan efisiensi biaya listrik, bahan kimia pengolahan air (di IPA), serta pemeliharaan pompa/pipa transmisi.',
                'Melalui program kerja efisiensi biaya dan pengurangan kehilangan air (NRW), perusahaan berupaya memperkuat kesehatan keuangan agar mampu membangun kapasitas baru dan merintis unit usaha AMDK secara mandiri.',
            ],
            'image'   => 'assets/images/web/uji-kualitas-air.webp',
            'alt'     => 'Pemeliharaan operasional pengolahan air dan laboratorium berstandar mutu',
            'caption' => 'Alokasi anggaran operasional difokuskan pada pemeliharaan instalasi pengolahan, pengendalian mutu, dan jaringan pipa.',
            'rows'    => [
                ['label' => 'Sumber Pendapatan Utama', 'val' => 'Rekening air bulanan & biaya pemasangan baru resmi'],
                ['label' => 'Pos Belanja Prioritas', 'val' => 'Perawatan IPA, kimia pengolahan, rehabilitasi pipa & SDM'],
                ['label' => 'Mekanisme Pengawasan', 'val' => 'Audit SPI Internal, Dewan Pengawas & Akuntan Independen'],
            ],
        ],
        's3' => [
            'title'    => 'Tiga pilar akuntabilitas pengelolaan dana publik',
            'subtitle' => 'Prinsip keuangan yang diterapkan manajemen sesuai tata kelola BUMD air minum.',
            'cards'    => [
                ['tag' => 'Transparansi Tarif', 'title' => 'Tarif & Biaya Resmi Terpublikasi', 'desc' => 'Seluruh tarif pemakaian per m³ dan rincian biaya sambungan baru diumumkan terbuka melalui portal resmi perusahaan.'],
                ['tag' => 'Disiplin Penagihan', 'title' => 'Integrasi 19 Mitra Pembayaran', 'desc' => 'Kerja sama perbankan dan ritel memastikan seluruh pembayaran rekening pelanggan tercatat real-time ke kas perusahaan.'],
                ['tag' => 'Efisiensi Operasional', 'title' => 'Penekanan Kebocoran Teknis & Non-Teknis', 'desc' => 'Menekan NRW berarti menghemat biaya produksi dan menambah pendapatan sah tanpa menaikkan beban bagi pelanggan tertib.'],
            ],
        ],
        's4' => [
            'qa_title'    => 'Permintaan informasi keuangan & PPID',
            'qa_subtitle' => 'Prosedur resmi bagi pemangku kepentingan atau masyarakat yang membutuhkan konfirmasi dokumen.',
            'qa' => [
                ['q' => 'Apakah pembayaran di 19 mitra bayar resmi langsung masuk ke sistem keuangan perusahaan?', 'a' => 'Ya, seluruh kanal bank (BJB, BNI, Mandiri, BTN, BSI), Pos Indonesia, ritel modern, dan e-commerce resmi terhubung otomatis dengan sistem billing SIMPADU.'],
                ['q' => 'Bagaimana cara mengajukan permohonan informasi publik terkait dokumen keuangan tahunan?', 'a' => 'Pemohon dapat menyampaikan surat atau pertanyaan resmi melalui halaman Kontak Kantor Pusat ditujukan kepada Bagian Keuangan / Hubungan Pelanggan.'],
            ],
            'actions' => [
                ['label' => 'Struktur Tarif', 'title' => 'Lihat Daftar Tarif Air 2025', 'href' => 'tarif/tarif-air'],
                ['label' => 'Kanal Pembayaran', 'title' => 'Lihat 19 Mitra Pembayaran Resmi', 'href' => 'tarif/mitra-pembayaran'],
                ['label' => 'Kontak Resmi', 'title' => 'Hubungi Bagian Keuangan / PPID', 'href' => 'kontak.php'],
            ],
        ],
    ],

    // =========================================================================
    // GRUP PELANGGAN / PROSEDUR (5 Halaman)
    // =========================================================================
    'pelanggan/prosedur-sambungan-baru' => [
        's2' => [
            'eyebrow' => 'Persiapan Berkas & Survei Lokasi',
            'title'   => 'Dokumen yang perlu disiapkan dan mekanisme terbitnya RAB resmi',
            'lead'    => 'Proses pemasangan sambungan baru dirancang transparan tanpa perantara agar calon pelanggan mengetahui biaya riil di awal.',
            'body'    => [
                'Setelah mendaftar lewat portal SIMPEL atau datang langsung ke loket cabang setempat, petugas teknik akan meninjau lokasi bangunan guna mengukur jarak rumah ke pipa distribusi terdekat dan memastikan kelayakan tekanan aliran.',
                'Dari hasil survei tersebut cabang menerbitkan dokumen Rincian Anggaran Biaya (RAB) resmi. Pemasangan meter air dan pipa dinas dilaksanakan segera setelah calon pelanggan melakukan pelunasan di kasir cabang atau bank yang ditunjuk.',
            ],
            'image'   => 'assets/images/web/loket-pelayanan.webp',
            'alt'     => 'Petugas loket pelayanan memverifikasi pendaftaran sambungan baru pelanggan',
            'caption' => 'Verifikasi dokumen dan konsultasi RAB dapat dibantu petugas loket di seluruh 17 cabang dan unit.',
            'rows'    => [
                ['label' => 'Identitas Pemohon', 'val' => 'Fotokopi KTP dan Kartu Keluarga (KK) aktif'],
                ['label' => 'Data Lokasi Pasang', 'val' => 'Alamat lengkap, patokan lokasi, & kontak WhatsApp aktif'],
                ['label' => 'Acuan Penetapan Biaya', 'val' => 'Dokumen RAB resmi hasil survei jarak pipa cabang'],
            ],
        ],
        's3' => [
            'title'    => 'Keuntungan mendaftar sambungan baru lewat portal SIMPEL',
            'subtitle' => 'Sistem Pendaftaran Online membuat pengajuan pasang meter baru lebih cepat dipantau.',
            'cards'    => [
                ['tag' => 'Akses 24 Jam', 'title' => 'Tanpa Harus Mengantre Awal', 'desc' => 'Pengajuan data pemohon dapat dikirim kapan saja dari ponsel melalui situs SIMPEL sebelum jadwal survei petugas.'],
                ['tag' => 'Transparan', 'title' => 'Acuan Resmi Klasifikasi & Biaya', 'desc' => 'Penetapan golongan tarif disesuaikan fungsi bangunan (rumah tangga/niaga/sosial) dan tarif resmi Sambar.'],
                ['tag' => 'Terpantau Cabang', 'title' => 'Teruskan Otomatis ke Wilayah Kerja', 'desc' => 'Data pendaftar diteruskan ke tim teknik cabang terdekat sesuai kecamatan lokasi rumah yang didaftarkan.'],
            ],
        ],
        's4' => [
            'qa_title'    => 'Tanya jawab pemasangan sambungan baru (Sambar)',
            'qa_subtitle' => 'Jawaban atas kendala yang kerap ditanyakan calon pelanggan.',
            'qa' => [
                ['q' => 'Berapa biaya pemasangan sambungan baru PDAM Tirta Sukapura?', 'a' => 'Besaran standar mengikuti ketentuan Tarif Pemasangan Baru (Sambar) resmi, ditambah komponen penyesuaian di RAB hanya apabila lokasi rumah jauh melampaui panjang pipa dinas standar.'],
                ['q' => 'Bagaimana jika di sekitar rumah belum ada pipa induk Perumda?', 'a' => 'Tim teknik akan menginformasikan hasil survei jaringan di lapangan dan mencatat permohonan perluasan bersama warga sekitar untuk pertimbangan pengembangan wilayah.'],
            ],
            'actions' => [
                ['label' => 'Daftar Online', 'title' => 'Buka Formulir SIMPEL Sekarang', 'href' => 'https://simpel.app-tirtasukapura.com/panel/public-page/pendaftaran'],
                ['label' => 'Rincian Biaya', 'title' => 'Lihat Tarif Pemasangan Baru', 'href' => 'tarif/tarif-pemasangan-baru'],
                ['label' => 'Cari Cabang', 'title' => 'Alamat 17 Kantor Cabang & Unit', 'href' => 'kontak.php#cabang'],
            ],
        ],
    ],

    'pelanggan/prosedur-bukaan-kembali' => [
        's2' => [
            'eyebrow' => 'Syarat Pengaktifan Ulang Sambungan',
            'title'   => 'Memastikan kondisi meter aman dan seluruh administrasi tunggakan terselesaikan',
            'lead'    => 'Pelanggan yang meterannya ditutup sementara atau diputus tetap dapat mengajukan penyambungan aktif kembali lewat cabang.',
            'body'    => [
                'Proses bukaan kembali dimulai dengan pengecekan status rekening menggunakan nomor sambungan pelanggan di loket Hubungan Pelanggan cabang wilayah setempat.',
                'Setelah pelunasan tunggakan rekening air beserta biaya administrasi pembukaan kembali sesuai ketentuan perusahaan diselesaikan, petugas teknik akan memeriksa kondisi fisik pipa dinas dan membuka segel/memasang ulang meter air.',
            ],
            'image'   => 'assets/images/web/official/tim-lapangan.webp',
            'alt'     => 'Petugas teknis lapangan menangani penyambungan dan pengecekan jaringan pipa',
            'caption' => 'Setelah proses administrasi lunas, petugas teknik cabang menindaklanjuti pemasangan atau pembukaan aliran di lokasi.',
            'rows'    => [
                ['label' => 'Nomor Pelanggan', 'val' => 'Cantumkan nomor sambungan / rekening air lama'],
                ['label' => 'Identitas Sah', 'val' => 'Fotokopi KTP pemilik atau pemohon berkuasa'],
                ['label' => 'Pemeriksaan Teknis', 'val' => 'Pengecekan kelayakan meter & pipa dinas sebelum dialiri'],
            ],
        ],
        's3' => [
            'title'    => 'Perbedaan status tutup sementara vs putus permanen',
            'subtitle' => 'Menentukan apakah sambungan Anda diproses lewat bukaan kembali atau daftar baru.',
            'cards'    => [
                ['tag' => 'Tutup Sementara', 'title' => 'Aktif Cepat Pasca Pelunasan', 'desc' => 'Jika meter masih berada dalam masa tenggang tutup sementara, aliran segera dibuka kembali oleh petugas cabang setelah administrasi lunas.'],
                ['tag' => 'Tutup Karena Tunggakan', 'title' => 'Selesaikan Tunggakan + Biaya Buka', 'desc' => 'Pelunasan di kasir cabang disertai surat permohonan pengaktifan ulang menghentikan risiko pencabutan permanen.'],
                ['tag' => 'Cabut Permanen Lama', 'title' => 'Mengikuti Skema Sambungan Baru', 'desc' => 'Sambungan yang telah melewati batas waktu pencabutan permanen diarahkan mendaftar ulang sebagai pemasangan baru.'],
            ],
        ],
        's4' => [
            'qa_title'    => 'Pertanyaan umum bukaan kembali sambungan',
            'qa_subtitle' => 'Hal yang sering ditanyakan sebelum datang ke loket cabang.',
            'qa' => [
                ['q' => 'Apakah tunggakan rekening air bisa dicek dulu sebelum datang ke cabang?', 'a' => 'Bisa. Anda dapat menanyakan rincian tunggakan lewat Call Center +62 821-2910-2345 atau mengecek nomor sambungan di loket Informasi Cabang wilayah Anda.'],
                ['q' => 'Bagaimana jika rumah sudah dibeli dari pemilik lama dan posisinya terputus?', 'a' => 'Anda dapat mengurus pelunasan bukaan kembali sekaligus mengajukan Prosedur Balik Nama agar rekening berikutnya tercatat atas nama Anda.'],
            ],
            'actions' => [
                ['label' => 'Ganti Kepemilikan', 'title' => 'Lihat Prosedur Balik Nama', 'href' => 'pelanggan/prosedur-balik-nama'],
                ['label' => 'Cek Rekening', 'title' => 'Buka Portal Cek Tagihan Air', 'href' => 'http://asindotama.com/layanantirtasukapura/'],
                ['label' => 'Lokasi Loket', 'title' => 'Cari Kantor Cabang Terdekat', 'href' => 'kontak.php#cabang'],
            ],
        ],
    ],

    'pelanggan/prosedur-penutupan-sambungan' => [
        's2' => [
            'eyebrow' => 'Perlindungan Pelanggan Saat Rumah Kosong',
            'title'   => 'Hentikan tagihan berjalan secara resmi melalui permohonan ke cabang',
            'lead'    => 'Mengajukan penutupan resmi jauh lebih aman daripada sekadar membiarkan meter tidak terpakai tanpa pemberitahuan.',
            'body'    => [
                'Banyak pelanggan yang pindah domisili atau meninggalkan bangunan dalam waktu lama tidak mengajukan tutup sementara, sehingga biaya administrasi dan beban minimum tetap terakumulasi setiap bulan.',
                'Dengan mengajukan permohonan penutupan di loket cabang dan melunasi tagihan hingga bulan berjalan, petugas akan mencatat angka stand meter akhir serta menutup aliran secara resmi sesuai berita acara.',
            ],
            'image'   => 'assets/images/web/loket-pelayanan.webp',
            'alt'     => 'Layanan pengajuan administrasi tutup sementara dan berhenti berlangganan di loket cabang',
            'caption' => 'Pengajuan tertulis di loket cabang melindungi pelanggan dari akumulasi tagihan saat bangunan tidak dihuni.',
            'rows'    => [
                ['label' => 'Status Tagihan', 'val' => 'Wajib lunas hingga periode bulan berjalan'],
                ['label' => 'Dokumen Dibawa', 'val' => 'KTP pemohon & bukti pelunasan rekening terakhir'],
                ['label' => 'Bukti Lapangan', 'val' => 'Berita acara catat angka meter terakhir oleh petugas'],
            ],
        ],
        's3' => [
            'title'    => 'Pilihan jenis penutupan yang tersedia',
            'subtitle' => 'Pilih penutupan sesuai rencana pemanfaatan bangunan Anda ke depan.',
            'cards'    => [
                ['tag' => 'Opsi 1 · Sementara', 'title' => 'Tutup Sementara', 'desc' => 'Cocok bagi rumah yang kosong sementara waktu (renovasi besar atau tugas luar kota) dan ingin diaktifkan kembali nanti.'],
                ['tag' => 'Opsi 2 · Tetap', 'title' => 'Penutupan Permanen', 'desc' => 'Berhenti berlangganan sepenuhnya—meter air ditarik kembali oleh petugas teknik setelah seluruh kewajiban administrasi lunas.'],
                ['tag' => 'Dokumentasi Resmi', 'title' => 'Simpan Berita Acara', 'desc' => 'Simpan lembar salinan penutupan dari cabang sebagai bukti sah bahwa pemakaian telah dihentikan pada angka meter tercatat.'],
            ],
        ],
        's4' => [
            'qa_title'    => 'Pertanyaan umum penutupan sambungan',
            'qa_subtitle' => 'Hal penting agar proses penghentian sementara atau tetap berjalan lancar.',
            'qa' => [
                ['q' => 'Apakah cukup meminta petugas lapangan menutup tanpa ke kantor cabang?', 'a' => 'Tidak. Penutupan resmi wajib didaftarkan di loket cabang agar tercatat secara sistem pada billing SIMPADU sehingga penagihan bulanan berhenti.'],
                ['q' => 'Jika nanti rumah ditempati lagi, bagaimana mengaktifkannya kembali?', 'a' => 'Anda cukup mengikuti Prosedur Bukaan Kembali dengan membawa bukti pelanggan lama dan KTP ke loket cabang setempat.'],
            ],
            'actions' => [
                ['label' => 'Aktivasi Ulang', 'title' => 'Lihat Prosedur Bukaan Kembali', 'href' => 'pelanggan/prosedur-bukaan-kembali'],
                ['label' => 'Kantor Wilayah', 'title' => 'Temukan Cabang Sesuai Kecamatan', 'href' => 'kontak.php#cabang'],
                ['label' => 'Konsultasi CS', 'title' => 'Tanya Call Center Resmi', 'href' => 'kontak.php'],
            ],
        ],
    ],

    'pelanggan/prosedur-pembayaran-rekening-air' => [
        's2' => [
            'eyebrow' => 'Jatuh Tempo Resmi Setiap Tanggal 15',
            'title'   => 'Bayar mulai awal bulan lewat 19 bank, ritel modern, atau aplikasi ponsel',
            'lead'    => 'Ketahui jadwal pembayaran resmi agar terhindar dari denda keterlambatan dan pemutusan aliran sementara.',
            'body'    => [
                'Sesuai ketetapan Perumda Air Minum Tirta Sukapura mulai Juli 2023, batas akhir pembayaran rekening air minum setiap bulannya jatuh pada tanggal 15. Pelanggan dapat mulai mengecek tagihan pada minggu pertama setiap bulan.',
                'Untuk keakuratan tagihan apabila pagar rumah kerap terkunci saat petugas catat meter datang, pelanggan sangat dianjurkan mengirimkan foto angka stand meter secara mandiri lewat portal Catat Meter Mandiri.',
            ],
            'image'   => 'assets/images/web/service-field-split.webp',
            'alt'     => 'Pengecekan layanan air bersih dan pencatatan pemakaian pelanggan',
            'caption' => 'Pembacaan meter akurat menjaga nominal rekening bulanan sesuai pemakaian kubikasi air di rumah.',
            'rows'    => [
                ['label' => 'Batas Akhir Pembayaran', 'val' => 'Tanggal 15 Setiap Bulan (mulai Juli 2023)'],
                ['label' => 'Cek Tagihan Mandiri', 'val' => 'Portal Cek Tagihan / aplikasi bank & ritel'],
                ['label' => 'Alternatif Jika Rumah Terkunci', 'val' => 'Gunakan layanan Catat Meter Mandiri setiap bulan'],
            ],
        ],
        's3' => [
            'title'    => 'Tiga kebiasaan tertib untuk menghindari lonjakan tagihan',
            'subtitle' => 'Tips praktis memeriksa rekening air agar tidak terkejut saat membayar setiap bulan.',
            'cards'    => [
                ['tag' => 'Cek Statistik m³', 'title' => 'Pantau Grafik Pemakaian', 'desc' => 'Bila kubikasi melonjak tajam tanpa tambahan penghuni, segera cek keran bocor atau pipa tanam bocor di balik tembok.'],
                ['tag' => 'Catat Meter Mandiri', 'title' => 'Kirim Foto Angka Stand', 'desc' => 'Mencegah tagihan dihitung berdasarkan rata-rata estimasi ketika petugas tidak dapat membaca langsung posisi meter Anda.'],
                ['tag' => 'Bayar Sebelum Tgl 15', 'title' => 'Gunakan Pengingat Kalender', 'desc' => 'Melunasi di minggu 1–2 lewat mobile banking DIGI, wondr, Livin’, BYOND, atau gerai ritel membuat transaksi bebas antre.'],
            ],
        ],
        's4' => [
            'qa_title'    => 'Pertanyaan umum pembayaran rekening air',
            'qa_subtitle' => 'Panduan cepat bila menemukan selisih angka tagihan atau gagal transaksi.',
            'qa' => [
                ['q' => 'Apa yang harus dilakukan jika tagihan bulan ini dirasa terlalu tinggi?', 'a' => 'Cocokkan angka stand meter pada struk bulan lalu dengan angka fisik pada meter air di rumah. Jika ada kebocoran dalam rumah atau kesalahan catat, segera lapor ke loket Hubungan Pelanggan cabang atau kirim foto ke Catat Meter Mandiri.'],
                ['q' => 'Di mana daftar lengkap seluruh bank dan dompet digital yang bekerja sama?', 'a' => 'Daftar lengkap seluruh 19 bank, mobile banking, ritel (Alfamart, Indomaret, Pos), serta e-commerce tersedia di halaman Mitra Pembayaran.'],
            ],
            'actions' => [
                ['label' => 'Cek Rekening', 'title' => 'Buka Portal Cek Tagihan Air', 'href' => 'http://asindotama.com/layanantirtasukapura/'],
                ['label' => '19 Kanal Bayar', 'title' => 'Lihat Semua Mitra Pembayaran', 'href' => 'tarif/mitra-pembayaran'],
                ['label' => 'Kirim Stand Meter', 'title' => 'Catat Meter Mandiri Online', 'href' => 'http://asindotama.com/pdamtasik/cater/Catermandiri'],
            ],
        ],
    ],

    'pelanggan/prosedur-balik-nama' => [
        's2' => [
            'eyebrow' => 'Kelengkapan Dokumen Legalitas Pelanggan',
            'title'   => 'Memastikan hak administrasi sambungan sesuai pemilik atau ahli waris sah',
            'lead'    => 'Pembaruan nama pemegang rekening air penting dilakukan secepatnya setelah serah terima properti atau peralihan hak.',
            'body'    => [
                'Sering kali sambungan air di rumah yang telah dibeli dari pemilik sebelumnya masih memakai nama lama. Dengan mengurus Balik Nama di kantor cabang, seluruh bukti pembayaran, pengajuan pengaduan, maupun perubahan status sambungan akan tercatat resmi atas nama pemilik aktif.',
                'Syarat pengajuan cukup melampirkan identitas pemilik baru serta salinan dokumen dasar peralihan kepemilikan (akta jual beli/SHM, surat hibah, atau surat keterangan waris), dengan memastikan rekening air bulan berjalan dalam kondisi lunas.',
            ],
            'image'   => 'assets/images/web/loket-pelayanan.webp',
            'alt'     => 'Petugas pelayanan melayani pemrosesan balik nama pelanggan di cabang Perumda',
            'caption' => 'Pembaruan data kepemilikan di SIMPADU diproses langsung oleh bagian Hubungan Pelanggan cabang setempat.',
            'rows'    => [
                ['label' => 'Identitas Pemohon Baru', 'val' => 'Fotokopi e-KTP pemilik atau penerima kuasa'],
                ['label' => 'Bukti Peralihan Hak', 'val' => 'Akta Jual Beli (AJB), Sertifikat, Hibah, atau Surat Waris'],
                ['label' => 'Syarat Rekening', 'val' => 'Tagihan air berjalan bebas tunggakan / lunas'],
            ],
        ],
        's3' => [
            'title'    => 'Manfaat segera mengurus balik nama pelanggan',
            'subtitle' => 'Tiga alasan penting menyinkronkan data rekening PDAM dengan kepemilikan rumah saat ini.',
            'cards'    => [
                ['tag' => 'Legalitas Data', 'title' => 'Struk Resmi Atas Nama Sendiri', 'desc' => 'Bukti pembayaran tagihan bulanan bisa langsung menjadi arsip legal pendukung domisili atau keperluan administrasi pemilik rumah.'],
                ['tag' => 'Kemudahan Klaim', 'title' => 'Lancar Urus Tutup atau Pindah Meter', 'desc' => 'Permohonan penggeseran posisi meter, bukaan kembali, hingga penutupan sambungan tidak terhambat syarat KTP pemilik lama.'],
                ['tag' => 'Klasifikasi Tepat', 'title' => 'Penyesuaian Peruntukan Bangunan', 'desc' => 'Bila rumah beralih menjadi usaha atau sebaliknya, golongan klasifikasi tarif ikut disesuaikan secara resmi dan adil.'],
            ],
        ],
        's4' => [
            'qa_title'    => 'Tanya jawab prosedur balik nama',
            'qa_subtitle' => 'Ketentuan yang kerap ditanyakan saat membeli rumah bekas atau warisan.',
            'qa' => [
                ['q' => 'Apakah balik nama mengubah nomor sambungan pelanggan saya?', 'a' => 'Tidak. Nomor sambungan (rekening) tetap sama untuk pembayaran bulanan, hanya nama pemegang hak serta kontak pada data SIMPADU yang diperbarui.'],
                ['q' => 'Bisakah mengurus balik nama di Kantor Pusat jika tidak sempat ke cabang?', 'a' => 'Disarankan langsung ke kantor cabang wilayah kecamatan lokasi rumah berada agar validasi data lokasi dan arsip pelanggan berlangsung paling cepat.'],
            ],
            'actions' => [
                ['label' => 'Lokasi Cabang', 'title' => 'Temukan Alamat 17 Cabang', 'href' => 'kontak.php#cabang'],
                ['label' => 'Klasifikasi Golongan', 'title' => 'Cek Klasifikasi Pelanggan', 'href' => 'tarif/klasifikasi-pelanggan'],
                ['label' => 'Prosedur Lain', 'title' => 'Lihat Semua Layanan Pelanggan', 'href' => 'layanan.php'],
            ],
        ],
    ],

    // =========================================================================
    // GRUP TARIF (4 Halaman)
    // =========================================================================
    'tarif/klasifikasi-pelanggan' => [
        's2' => [
            'eyebrow' => 'Prinsip Keadilan Sosial & Subsidi Silang',
            'title'   => 'Penetapan golongan pelanggan mengacu fungsi bangunan dan peruntukan air',
            'lead'    => 'Tarif disusun berjenjang agar rumah ibadah dan warga berdaya kecil terlindungi oleh tarif terjangkau.',
            'body'    => [
                'Dalam klasifikasi Perumda Air Minum Tirta Sukapura, pelanggan kelompok Sosial Umum dan Sosial Khusus (seperti masjid, panti asuhan, dan fasilitas sosial nirlaba) mendapatkan tarif dasar paling ringan.',
                'Golongan Rumah Tangga dibagi menjadi beberapa tingkatan sesuai ukuran bangunan serta lingkungan hunian, sementara golongan Niaga dan Industri menyokong skema subsidi silang bagi keberlanjutan penyediaan air bersih daerah.',
            ],
            'image'   => 'assets/images/web/loket-pelayanan.webp',
            'alt'     => 'Penjelasan penetapan klasifikasi golongan pelanggan di loket resmi',
            'caption' => 'Penetapan golongan ditentukan secara objektif saat survei lapangan sesuai ketentuan klasifikasi resmi.',
            'rows'    => [
                ['label' => 'Kelompok Sosial', 'val' => 'Kran umum, rumah ibadah, pondok pesantren & yayasan sosial'],
                ['label' => 'Kelompok Rumah Tangga', 'val' => 'Golongan RT-1 hingga RT-4 sesuai kategori bangunan'],
                ['label' => 'Kelompok Instansi & Niaga', 'val' => 'Kantor pemerintahan, toko, restoran, hotel & niaga besar'],
            ],
        ],
        's3' => [
            'title'    => 'Bagaimana golongan pelanggan memengaruhi rekening bulanan',
            'subtitle' => 'Tiga aspek utama keterkaitan golongan klasifikasi dengan perhitungan tagihan air.',
            'cards'    => [
                ['tag' => 'Tarif Dasar per m³', 'title' => 'Harga Blok Disesuaikan Golongan', 'desc' => 'Setiap golongan memiliki rincian rupiah per meter kubik yang berbeda pada Blok I (0–10 m³), Blok II (11–20 m³), maupun Blok III (>20 m³).'],
                ['tag' => 'Pemeliharaan & Admin', 'title' => 'Biaya Tetap Terukur', 'desc' => 'Komponen beban administrasi/pemeliharaan meter ditentukan berdasarkan skala pelanggan sesuai ketentuan Tarif 2025.'],
                ['tag' => 'Evaluasi Perubahan Fungsi', 'title' => 'Penyesuaian Jika Fungsi Berubah', 'desc' => 'Apabila hunian berubah menjadi tempat usaha niaga (ruko/kafe/kos komersial), klasifikasi disesuaikan melalui berita acara cabang.'],
            ],
        ],
        's4' => [
            'qa_title'    => 'Pertanyaan umum klasifikasi pelanggan',
            'qa_subtitle' => 'Penjelasan apabila pelanggan merasa golongan di struk belum sesuai.',
            'qa' => [
                ['q' => 'Bagaimana mengetahui masuk golongan mana nomor sambungan saya?', 'a' => 'Kode golongan tercantum pada struk pembayaran resmi atau tampilan rincian rekening di portal Cek Tagihan Air.'],
                ['q' => 'Bisakah mengajukan peninjauan ulang klasifikasi golongan jika usaha sudah tutup?', 'a' => 'Bisa. Pemilik dapat melapor ke bagian Hubungan Pelanggan cabang setempat dengan membawa foto kondisi bangunan agar petugas melakukan survei verifikasi ulang.'],
            ],
            'actions' => [
                ['label' => 'Daftar Harga 2025', 'title' => 'Lihat Tabel Tarif Air & Simulasi', 'href' => 'tarif/tarif-air'],
                ['label' => 'Pasang Baru', 'title' => 'Cek Biaya Pemasangan Baru', 'href' => 'tarif/tarif-pemasangan-baru'],
                ['label' => 'Ajukan Peninjauan', 'title' => 'Hubungi Kantor Cabang Terdekat', 'href' => 'kontak.php#cabang'],
            ],
        ],
    ],

    'tarif/tarif-air' => [
        's3' => [
            'title'    => 'Memahami tarif blok progresif dan cara berhemat air',
            'subtitle' => 'Semakin terkendali pemakaian bulanan (di bawah 20 m³), semakin hemat biaya rata-rata per liter Anda.',
            'cards'    => [
                ['tag' => 'Blok I · 0–10 m³', 'title' => 'Lapisan Hemat Kebutuhan Dasar', 'desc' => 'Pemakaian 10 meter kubik pertama (=10.000 liter) dikenai tarif dasar paling rendah guna menjamin kebutuhan pokok keluarga.'],
                ['tag' => 'Blok II · 11–20 m³', 'title' => 'Pemakaian Menengah Wajar', 'desc' => 'Selisih pemakaian di atas 10 m³ hingga 20 m³ memakai tarif blok kedua yang masih sangat terjangkau untuk rumah tangga 3–5 jiwa.'],
                ['tag' => 'Blok III · >20 m³', 'title' => 'Tarif Progresif Konservasi Air', 'desc' => 'Konsumsi melebihi 20 m³ dikenai tarif progresif lebih tinggi sebagai pendorong hemat air dan deteksi dini pipa bocor.'],
            ],
        ],
        's4' => [
            'qa_title'    => 'Panduan cek keakuratan tagihan & tarif 2025',
            'qa_subtitle' => 'Pastikan hasil simulasi sesuai pemakaian nyata di meter air rumah Anda.',
            'qa' => [
                ['q' => 'Apakah angka pada simulator di halaman ini sudah mengikat sebagai tagihan resmi?', 'a' => 'Simulator merupakan alat bantu perkiraan cepat berdasar ilustrasi blok pemakaian. Nominal tagihan resmi beserta rincian meter dicetak oleh sistem billing SIMPADU dan dapat dicek di portal Cek Tagihan.'],
                ['q' => 'Kapan batas waktu pembayaran rekening agar terhindar dari denda?', 'a' => 'Batas akhir pembayaran setiap bulan jatuh pada tanggal 15 melalui 19 bank mitra, aplikasi mobile banking, ritel modern, maupun e-commerce resmi.'],
            ],
            'actions' => [
                ['label' => 'Portal Tagihan', 'title' => 'Buka Cek Tagihan Air Resmi', 'href' => 'http://asindotama.com/layanantirtasukapura/'],
                ['label' => 'Catat Mandiri', 'title' => 'Kirim Angka Stand Meter Bulanan', 'href' => 'http://asindotama.com/pdamtasik/cater/Catermandiri'],
                ['label' => 'Kanal Bayar', 'title' => 'Pilih 19 Mitra Pembayaran', 'href' => 'tarif/mitra-pembayaran'],
            ],
        ],
    ],

    'tarif/tarif-pemasangan-baru' => [
        's2' => [
            'eyebrow' => 'Transparansi Survei & Penetapan RAB',
            'title'   => 'Perhitungan biaya penyambungan disesuaikan jarak riil ke jaringan pipa induk',
            'lead'    => 'Seluruh proses penetapan harga berpedoman pada daftar resmi Biaya Sambar dengan bukti Rincian Anggaran Biaya (RAB).',
            'body'    => [
                'Dalam tarif pemasangan standar, komponen mencakup meter air terkalibrasi, aksesori sambungan dinas, pendaftaran administrasi, dan biaya pemasangan oleh tim teknik berpengalaman.',
                'Apabila posisi rumah memerlukan perpanjangan pipa melewati panjang standar dinas atau penyeberangan jalan, perhitungannya dicantumkan secara rinci pada lembar RAB resmi sebelum pemohon melakukan pembayaran.',
            ],
            'image'   => 'assets/images/web/official/galeri-pipa-hdd.webp',
            'alt'     => 'Pekerjaan pemasangan jaringan pipa distribusi oleh tim teknik Perumda',
            'caption' => 'Pemasangan pipa dinas dan meter air hanya dikerjakan oleh petugas resmi pasca terbitnya bukti bayar RAB.',
            'rows'    => [
                ['label' => 'Pendaftaran Online SIMPEL', 'val' => 'Tanpa biaya pendaftaran awal'],
                ['label' => 'Komponen Paket Standar', 'val' => 'Meter air, pipa dinas standar, fitting & upah pasang'],
                ['label' => 'Loket Pembayaran Sah', 'val' => 'Kasir cabang / bank mitra resmi sesuai tagihan RAB'],
            ],
        ],
        's3' => [
            'title'    => 'Hal yang perlu diperhatikan saat pengajuan pasang baru',
            'subtitle' => 'Pastikan seluruh proses administrasi dan biaya berlangsung transparan melalui saluran resmi.',
            'cards'    => [
                ['tag' => 'Bebas Pungutan Liar', 'title' => 'Bayar Hanya Sesuai RAB Resmi', 'desc' => 'Jangan melakukan pembayaran tanpa tanda terima/kuitansi resmi Perumda Tirta Sukapura atau kanal bayar yang tertera di RAB.'],
                ['tag' => 'Penempatan Meter', 'title' => 'Posisi Meter Mudah Terbaca', 'desc' => 'Letakkan kotak meter pada area depan rumah yang aman dan mudah dijangkau petugas pembaca meter maupun inspeksi rutin.'],
                ['tag' => 'Lama Pemasangan', 'title' => 'Dijadwalkan Pasca Pelunasan', 'desc' => 'Setelah pelunasan RAB selesai, tim teknik cabang menjadwalkan instalasi lapangan dan aktivasi nomor sambungan baru Anda.'],
            ],
        ],
        's4' => [
            'qa_title'    => 'Pertanyaan umum biaya pemasangan baru (Sambar)',
            'qa_subtitle' => 'Informasi seputar estimasi biaya tambahan maupun klasifikasi tarif awal.',
            'qa' => [
                ['q' => 'Apakah ada perbedaan biaya pasang baru antara rumah tangga dengan toko/niaga?', 'a' => 'Daftar biaya standar beserta kategori pipa dan golongan tercantum jelas pada tabel Tarif Pemasangan Baru di atas; klik gambar untuk memperbesar rinciannya.'],
                ['q' => 'Apakah setelah meter terpasang langsung muncul tagihan di bulan yang sama?', 'a' => 'Penagihan rekening mulai berjalan sesuai jadwal siklus baca meter pada bulan berikutnya setelah sambungan dinyatakan aktif mengalir.'],
            ],
            'actions' => [
                ['label' => 'Daftar Sekarang', 'title' => 'Ajukan Sambungan Baru via SIMPEL', 'href' => 'https://simpel.app-tirtasukapura.com/panel/public-page/pendaftaran'],
                ['label' => 'Tahapan Lengkap', 'title' => 'Baca Prosedur Sambungan Baru', 'href' => 'pelanggan/prosedur-sambungan-baru'],
                ['label' => 'Konsultasi Cabang', 'title' => 'Hubungi Kantor Cabang Wilayah', 'href' => 'kontak.php#cabang'],
            ],
        ],
    ],

    'tarif/mitra-pembayaran' => [
        's2' => [
            'eyebrow' => 'Jaringan Perbankan & Aplikasi Mobile',
            'title'   => 'Lunasi langsung dari ponsel lewat DIGI, wondr, Livin’, balé BTN, maupun BYOND BSI',
            'lead'    => 'Seluruh bank mitra mendukung pembayaran otomatis tanpa perlu antre di loket kantor cabang.',
            'body'    => [
                'Cukup masuk ke menu Pembayaran / PDAM pada aplikasi mobile banking bank mitra Anda, pilih penyedia layanan Perumda Air Minum Tirta Sukapura (PDAM Kab. Tasikmalaya), lalu masukkan nomor sambungan pelanggan.',
                'Sistem akan menampilkan nama pemegang rekening dan total tagihan bulan berjalan secara real-time untuk Anda konfirmasi.',
            ],
            'image'   => 'assets/images/web/loket-pelayanan.webp',
            'alt'     => 'Kemudahan pembayaran tagihan air melalui jaringan bank, ritel, dan loket pelayanan',
            'caption' => 'Selain lewat aplikasi perbankan, warga tetap dilayani di loket resmi, Kantor Pos, Alfamart, dan Indomaret.',
            'rows'    => [
                ['label' => 'Bank Pembangunan Daerah & Syariah', 'val' => 'Bank BJB, Bank BJB Syariah & aplikasi DIGI'],
                ['label' => 'Bank BUMN & Syariah Nasional', 'val' => 'BNI (wondr), Mandiri (Livin’), BTN (balé), BSI (BYOND)'],
                ['label' => 'Waktu Pemrosesan Tagihan', 'val' => 'Real-time otomatis lunas di sistem SIMPADU'],
            ],
        ],
        's3' => [
            'title'    => 'Langkah aman bertransaksi di loket ritel & e-commerce',
            'subtitle' => 'Alternatif transaksi tunai maupun dompet digital yang tersebar hingga tingkat kecamatan.',
            'cards'    => [
                ['tag' => 'Alfamart, Indomaret & Pos', 'title' => 'Loket Fisik Hingga Pelosok', 'desc' => 'Sebutkan pembayaran PDAM Tirta Sukapura Kab. Tasikmalaya dan tunjukkan nomor sambungan kepada kasir gerai atau loket Kantor Pos/POSPAY.'],
                ['tag' => 'Tokopedia, Shopee & Bukalapak', 'title' => 'Menu Tagihan Air Online', 'desc' => 'Tersedia pada menu Tagihan / PDAM lengkap dengan riwayat bukti transaksi yang tersimpan di akun belanja Anda.'],
                ['tag' => 'Dompet Digital', 'title' => 'LinkAja & QRIS Perbankan', 'desc' => 'Mendukung pelunasan cepat menggunakan saldo dompet elektronik maupun QRIS resmi dari aplikasi pembayaran pilihan.'],
            ],
        ],
        's4' => [
            'qa_title'    => 'Ketentuan batas waktu & bukti pelunasan resmi',
            'qa_subtitle' => 'Panduan agar pembayaran bulanan berjalan lancar dan tercatat valid.',
            'qa' => [
                ['q' => 'Kapan paling lambat tagihan bulanan dibayar di mitra pembayaran?', 'a' => 'Batas akhir pembayaran ditetapkan setiap tanggal 15 setiap bulannya (berlaku sejak Juli 2023). Bayarlah sebelum tanggal 15 untuk menghindari denda keterlambatan.'],
                ['q' => 'Bagaimana jika saldo terpotong namun struk di aplikasi mitra belum terbit?', 'a' => 'Cek kembali status pelunasan pada portal Cek Tagihan Air setelah beberapa menit atau hubungi Call Center +62 821-2910-2345 dengan menyertakan nomor referensi transaksi.'],
            ],
            'actions' => [
                ['label' => 'Verifikasi Tagihan', 'title' => 'Buka Portal Cek Tagihan Air', 'href' => 'http://asindotama.com/layanantirtasukapura/'],
                ['label' => 'Tata Cara Bayar', 'title' => 'Lihat Prosedur Pembayaran Rekening', 'href' => 'pelanggan/prosedur-pembayaran-rekening-air'],
                ['label' => 'Hitung Tagihan', 'title' => 'Simulasi Tarif Air 2025', 'href' => 'tarif/tarif-air#simulasi'],
            ],
        ],
    ],
];
