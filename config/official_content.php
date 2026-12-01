<?php
declare(strict_types=1);

/**
 * Konten Resmi Lengkap Perumda Air Minum Tirta Sukapura
 * Diekstrak langsung (reverse-engineered) dari situs resmi perumdaairminumtirtasukapura.com
 */

$navMenus = [
    ['id' => 'beranda', 'label' => 'Beranda', 'href' => 'index.php', 'children' => []],
    ['id' => 'berita', 'label' => 'Berita', 'href' => 'berita.php', 'children' => []],
    [
        'id'       => 'profil',
        'label'    => 'Profil',
        'href'     => 'profil.php',
        'children' => [
            ['slug' => 'sejarah-singkat',     'label' => 'Sejarah Singkat',     'desc' => 'Perjalanan sejak 1925',         'href' => 'profil/sejarah-singkat'],
            ['slug' => 'visi-dan-misi',       'label' => 'Visi dan Misi',       'desc' => 'Arah dan tujuan layanan',       'href' => 'profil/visi-dan-misi'],
            ['slug' => 'direktur',            'label' => 'Direktur',            'desc' => 'Profil pimpinan direksi',       'href' => 'profil/direktur'],
            ['slug' => 'dewan-pengawas',      'label' => 'Dewan Pengawas',      'desc' => 'Pengawasan tata kelola',        'href' => 'profil/dewan-pengawas'],
            ['slug' => 'struktur-organisasi', 'label' => 'Struktur Organisasi', 'desc' => 'Bagan organisasi perusahaan',   'href' => 'profil/struktur-organisasi'],
            ['slug' => 'kepegawaian',         'label' => 'Kepegawaian',         'desc' => 'Kantor pusat & 17 cabang/unit', 'href' => 'profil/kepegawaian'],
            ['slug' => 'program-kerja',       'label' => 'Program Kerja',       'desc' => '10 prioritas strategis',        'href' => 'profil/program-kerja'],
            ['slug' => 'filosofi-logo',       'label' => 'Filosofi Logo',       'desc' => 'Makna 6 unsur lambang',         'href' => 'profil/filosofi-logo'],
        ],
    ],
    [
        'id'       => 'air-minum',
        'label'    => 'Air Minum',
        'href'     => 'air-minum.php',
        'children' => [
            ['slug' => 'sumber-air-baku',     'label' => 'Sumber Air Baku',     'desc' => '7 mata air & 2 IPA sungai',     'href' => 'air-minum/sumber-air-baku'],
            ['slug' => 'kapasitas-produksi',  'label' => 'Kapasitas Produksi',  'desc' => 'Total debit 513 L/detik',       'href' => 'air-minum/kapasitas-produksi'],
            ['slug' => 'sistem-distribusi',   'label' => 'Sistem Distribusi',   'desc' => 'Regional Cipondok & 17 cabang', 'href' => 'air-minum/sistem-distribusi'],
            ['slug' => 'cakupan-pelayanan',   'label' => 'Cakupan Pelayanan',   'desc' => 'Kabupaten & Kota Tasikmalaya',  'href' => 'air-minum/cakupan-pelayanan'],
            ['slug' => 'laporan-keuangan',    'label' => 'Laporan Keuangan',    'desc' => 'Transparansi & akuntabilitas',  'href' => 'air-minum/laporan-keuangan'],
        ],
    ],
    [
        'id'       => 'layanan',
        'label'    => 'Pelanggan',
        'href'     => 'layanan.php',
        'children' => [
            ['slug' => 'prosedur-sambungan-baru',        'label' => 'Prosedur Sambungan Baru',        'desc' => 'Daftar online SIMPEL & pasang meter', 'href' => 'pelanggan/prosedur-sambungan-baru'],
            ['slug' => 'prosedur-bukaan-kembali',        'label' => 'Prosedur Bukaan Kembali',        'desc' => 'Aktivasi ulang sambungan',            'href' => 'pelanggan/prosedur-bukaan-kembali'],
            ['slug' => 'prosedur-penutupan-sambungan',   'label' => 'Prosedur Penutupan Sambungan',   'desc' => 'Penutupan sementara atau tetap',      'href' => 'pelanggan/prosedur-penutupan-sambungan'],
            ['slug' => 'prosedur-pembayaran-rekening-air','label' => 'Prosedur Pembayaran Rekening Air','desc' => 'Tata cara pelunasan tagihan',         'href' => 'pelanggan/prosedur-pembayaran-rekening-air'],
            ['slug' => 'prosedur-balik-nama',            'label' => 'Prosedur Balik Nama',            'desc' => 'Perubahan data kepemilikan',          'href' => 'pelanggan/prosedur-balik-nama'],
        ],
    ],
    [
        'id'       => 'tarif',
        'label'    => 'Tarif',
        'href'     => 'tarif.php',
        'children' => [
            ['slug' => 'klasifikasi-pelanggan', 'label' => 'Klasifikasi Pelanggan', 'desc' => 'Golongan sosial hingga niaga',   'href' => 'tarif/klasifikasi-pelanggan'],
            ['slug' => 'tarif-air',             'label' => 'Tarif Air',             'desc' => 'Daftar resmi tarif air 2025',    'href' => 'tarif/tarif-air'],
            ['slug' => 'tarif-pemasangan-baru', 'label' => 'Tarif Pemasangan Baru', 'desc' => 'Rincian biaya Sambar & simulasi','href' => 'tarif/tarif-pemasangan-baru'],
            ['slug' => 'mitra-pembayaran',      'label' => 'Mitra Pembayaran',      'desc' => 'Bank, mobile banking & ritel',   'href' => 'tarif/mitra-pembayaran'],
        ],
    ],
    ['id' => 'galeri', 'label' => 'Galeri Foto', 'href' => 'galeri.php', 'children' => []],
    ['id' => 'kontak', 'label' => 'Hubungi Kami', 'href' => 'kontak.php', 'children' => []],
    ['id' => 'cek-tagihan', 'label' => 'Cek Tagihan', 'href' => 'http://asindotama.com/layanantirtasukapura/', 'external' => true, 'children' => []],
];

$paymentPartnersCatalog = [
    ['name' => 'Bank BJB',               'group' => 'Bank & Mobile Banking', 'channel' => 'ATM, Teller & QRIS',     'logo' => 'assets/images/partners/bank-bjb.webp',         'fallback' => 'assets/images/partners/bank-bjb.png'],
    ['name' => 'Bank BJB Syariah',       'group' => 'Bank & Mobile Banking', 'channel' => 'Teller & Mobile Syariah','logo' => 'assets/images/partners/bjb-syariah.webp',      'fallback' => 'assets/images/partners/bjb-syariah.png'],
    ['name' => 'DIGI by Bank BJB',       'group' => 'Bank & Mobile Banking', 'channel' => 'Aplikasi Mobile',        'logo' => 'assets/images/partners/digi-bjb.webp',         'fallback' => 'assets/images/partners/digi-bjb.png'],
    ['name' => 'Bank BNI',               'group' => 'Bank & Mobile Banking', 'channel' => 'ATM, Teller & Internet', 'logo' => 'assets/images/partners/bank-bni.webp',         'fallback' => 'assets/images/partners/bank-bni.png'],
    ['name' => 'wondr by BNI',           'group' => 'Bank & Mobile Banking', 'channel' => 'Aplikasi Mobile',        'logo' => 'assets/images/partners/wondr-bni-app.webp',    'fallback' => 'assets/images/partners/wondr-bni-app.png'],
    ['name' => 'Bank Mandiri',           'group' => 'Bank & Mobile Banking', 'channel' => 'ATM & Multipayment',     'logo' => 'assets/images/partners/bank-mandiri.webp',     'fallback' => 'assets/images/partners/bank-mandiri.png'],
    ['name' => "Livin' by Mandiri",      'group' => 'Bank & Mobile Banking', 'channel' => 'Aplikasi Mobile',        'logo' => 'assets/images/partners/livin-mandiri-app.webp','fallback' => 'assets/images/partners/livin-mandiri-app.png'],
    ['name' => 'Bank BTN',               'group' => 'Bank & Mobile Banking', 'channel' => 'ATM & Loket Cabang',     'logo' => 'assets/images/partners/bank-btn.webp',         'fallback' => 'assets/images/partners/bank-btn.png'],
    ['name' => 'balé / BTN Mobile',      'group' => 'Bank & Mobile Banking', 'channel' => 'Aplikasi Mobile',        'logo' => 'assets/images/partners/btn-mobile.webp',       'fallback' => 'assets/images/partners/btn-mobile.png'],
    ['name' => 'Bank Syariah Indonesia', 'group' => 'Bank & Mobile Banking', 'channel' => 'BSI Net & Teller',       'logo' => 'assets/images/partners/bsi.webp',              'fallback' => 'assets/images/partners/bsi.png'],
    ['name' => 'BYOND by BSI',           'group' => 'Bank & Mobile Banking', 'channel' => 'Aplikasi Mobile',        'logo' => 'assets/images/partners/byond-bsi.webp',        'fallback' => 'assets/images/partners/byond-bsi.png'],
    ['name' => 'Pos Indonesia',          'group' => 'Loket & Ritel',         'channel' => 'Kantor Pos Terdekat',    'logo' => 'assets/images/partners/pos-ind.webp',          'fallback' => 'assets/images/partners/pos-ind.png'],
    ['name' => 'POSPAY',                 'group' => 'Loket & Ritel',         'channel' => 'Aplikasi POSPAY',        'logo' => 'assets/images/partners/pospay.webp',           'fallback' => 'assets/images/partners/pospay.png'],
    ['name' => 'Alfamart',               'group' => 'Loket & Ritel',         'channel' => 'Kasir Gerai 24 Jam',     'logo' => 'assets/images/partners/alfamart.webp',         'fallback' => 'assets/images/partners/alfamart.png'],
    ['name' => 'Indomaret',              'group' => 'Loket & Ritel',         'channel' => 'Kasir & i.Saku',         'logo' => 'assets/images/partners/indomaret.webp',        'fallback' => 'assets/images/partners/indomaret.png'],
    ['name' => 'Tokopedia',              'group' => 'E-Commerce & E-Wallet', 'channel' => 'Menu Tagihan PDAM',      'logo' => 'assets/images/partners/tokopedia.webp',        'fallback' => 'assets/images/partners/tokopedia.png'],
    ['name' => 'Shopee',                 'group' => 'E-Commerce & E-Wallet', 'channel' => 'Pulsa, Tagihan & Tiket', 'logo' => 'assets/images/partners/shopee.webp',           'fallback' => 'assets/images/partners/shopee.png'],
    ['name' => 'Bukalapak',              'group' => 'E-Commerce & E-Wallet', 'channel' => 'Menu PDAM Online',       'logo' => 'assets/images/partners/bukalapak.webp',        'fallback' => 'assets/images/partners/bukalapak.png'],
    ['name' => 'LinkAja',                'group' => 'E-Commerce & E-Wallet', 'channel' => 'Dompet Digital PDAM',    'logo' => 'assets/images/partners/linkaja.webp',          'fallback' => 'assets/images/partners/linkaja.png'],
];

$leadership = [
    ['role' => 'Bupati Kabupaten Tasikmalaya',       'name' => 'H. Cecep Nurul Yakin, S.Pd., M.AP',     'group' => 'KPM / Kepala Daerah'],
    ['role' => 'Wakil Bupati Kabupaten Tasikmalaya', 'name' => 'H. Asep Sopari Al Ayubi, S.P., M.I.P.', 'group' => 'Kepala Daerah'],
    ['role' => 'Dewan Pengawas',                     'name' => 'Dr. H. Rubi Azhara, S.STP., M.Si',      'group' => 'Pengawas'],
    ['role' => 'Direktur',                           'name' => 'H. Bekti Alamsyah, ST',                 'group' => 'Direksi'],
];

$staffCentral = [
    [
        'unit' => 'Satuan Pengawas Intern (SPI)',
        'head' => 'Dani Syam Iskandar, SE',
        'subs' => [
            'Pengawas Bidang Umum: Herti Sugiharti, SE',
            'Pengawas Bidang Teknik: Irwan Fakhrudin, S.E',
        ],
    ],
    [
        'unit' => 'Bagian Umum & SDM',
        'head' => 'Rekso Sandi Yudho, SE',
        'subs' => [
            'Kasubag. Sumber Daya Manusia: Seanter Mustika Budiman, S.P.',
            'Kasubag. TU & Rumah Tangga: Amin Aprianto, A.Md',
            'Kasubag. Perlengkapan: Nining Rosmiati, S.Pd',
        ],
    ],
    [
        'unit' => 'Bagian Keuangan',
        'head' => 'Ari Gunawan, SE',
        'subs' => [
            'Kasubag. Akuntansi: Nining Rosmiati, S.Pd',
            'Kasubag. Anggaran: Andi Ari Pratama, ST',
            'Kasubag. Kas & Perbendaharaan: Cecep Sukandar, SE',
        ],
    ],
    [
        'unit' => 'Bagian Hubungan Pelanggan',
        'head' => 'H. Risman M. Nugroho, SE',
        'subs' => [
            'Kasubag. Promosi & Info Pelanggan: Iri Sofyan Sauri',
            'Kasubag. Pengolahan Data Pelanggan: Gunawan Satileh, S.IP',
        ],
    ],
    [
        'unit' => 'Bagian Perencanaan, Evaluasi & Pelaporan',
        'head' => 'Okeu Permana, ST',
        'subs' => [
            'Kasubag. Perencanaan: Deny Irawan Koswara, S.Sos',
            'Kasubag. Penelitian, Evaluasi & Pelaporan: Asep Yedi Rahmat, S.Kom',
        ],
    ],
    [
        'unit' => 'Bagian Produksi & Distribusi',
        'head' => 'Hendra Suryawan Kusumah, S.E',
        'subs' => [
            'Kasubag. Produksi: Joni Kuswara, S.Sos',
            'Kasubag. Distribusi: Chepy Rakhman',
        ],
    ],
    [
        'unit' => 'Bagian Pengendalian Kehilangan Air',
        'head' => 'Beni Kusmana, S.E',
        'subs' => [
            'Kasubag. Instalasi, Transmisi & Distribusi: Lukman Nurhakim',
            'Kasubag. Pengendalian Kehilangan Air: Jajang Budiawan, SE',
        ],
    ],
    [
        'unit' => 'Unit Pendukung Khusus',
        'head' => 'Kepala Unit',
        'subs' => [
            'Unit Pengelolaan Teknologi Informasi: Ahmad Yudiana, S.Si',
            'Unit Kolam Renang: Deden Insan Subekti',
        ],
    ],
];

$staffBranches = [
    ['unit' => 'Cabang Tasikmalaya Barat', 'head' => 'Dede Darja, ST',               'subs' => ['Adm & Keu: Andi Mulyadi, S.E', 'Info & Pel: Siti Rukiyah, A.Md.', 'Teknik: Cucu Rusla']],
    ['unit' => 'Cabang Tasikmalaya Timur', 'head' => 'Cecep Wendi Setiadi, S.IP',    'subs' => ['Adm & Keu: Ida Nurfarida, S.Kom', "Info & Pel: Ipan Ahmad Ripa'i", 'Teknik: Adih Herdiana, S.Ip']],
    ['unit' => 'Cabang Kawalu',            'head' => 'Zainal Atorid Mahmud, S.Si., M.M', 'subs' => ['Adm & Keu: Susilawati, S.E', 'Info & Pel: Ian Suryana, S.Sos', 'Teknik: Herdis Herdianto, S.Sos']],
    ['unit' => 'Cabang Cibeureum',         'head' => 'Darwin Baas, ST',              'subs' => ['Adm & Keu: Popon Widaningsih, S.Sos', 'Info & Pel: Rian Sobariah, SE', 'Teknik: Ferywan Triyono, SE']],
    ['unit' => 'Cabang Indihiang',         'head' => 'Tresnawaty, S.E',              'subs' => ['Umum: Nina Yumalia Indrawati, S.E', 'Teknik: Dani Ramdani, S.IP']],
    ['unit' => 'Cabang Tamansari',         'head' => 'Wawan Rizwan, S.Sos',          'subs' => ['Umum: Leni Yuliani', 'Teknik: Sandi Susandi']],
    ['unit' => 'Cabang Singaparna',        'head' => 'Didih Mulyana, S.Sos',         'subs' => ['Adm & Keu: Santika Wijana, S.Sos', 'Info & Pel: Jajang Barnas, S.Sos', 'Teknik: Dani Abdul Mannan, S.H']],
    ['unit' => 'Cabang Ciawi',             'head' => 'Iis Risnawati, ST',            'subs' => ['Umum: Dahlia Hasanah, SE', 'Teknik: Rahmat Azis, S.Sos.']],
    ['unit' => 'Cabang Manonjaya',         'head' => 'Nono Supriyono, S.Sos',        'subs' => ['Umum: Iin Mulyani, S.Pd', 'Teknik: Ferywan Triyono, SE']],
    ['unit' => 'Cabang Bantarkalong',      'head' => 'Kemal Masani, S.Sos',          'subs' => ['Umum: Yedi Herdiana, S.Sos', 'Teknik: Indra Permana']],
    ['unit' => 'Cabang Mangunreja',        'head' => 'Edin Rohaedin, S.Sos',         'subs' => ['Umum: Ade Widiawati, S.Sos', 'Teknik: Saeful Anwar, S.P']],
    ['unit' => 'Cabang Cisayong',          'head' => 'R. Gumilar Wirawan, S.Sos',    'subs' => ['Adm & Keu: Irfan Jamaludin, SH', 'Info & Pel: Ria Indriani, M.Si', 'Teknik: Didin Syahidin, ST']],
    ['unit' => 'Cabang Sariwangi',         'head' => 'Irvan Fauzi, S.Sos',           'subs' => ['Umum: Tato Rustianto', 'Teknik: Nurizal, S.Sos']],
    ['unit' => 'Unit Sukaraja',            'head' => 'Bolin Rayawan, S.Kom',         'subs' => ['Wilayah Kec. Sukaraja']],
    ['unit' => 'Unit Salawu',              'head' => 'Andri Susandi, S.Sos',         'subs' => ['Wilayah Kec. Salawu']],
    ['unit' => 'Unit Rajapolah',           'head' => 'Dindin Supriatna, S.IP',       'subs' => ['Wilayah Kec. Rajapolah']],
    ['unit' => 'Unit Pagerageung',         'head' => 'Agi Supriadi',                 'subs' => ['Wilayah Kec. Pagerageung']],
];

$workPrograms = [
    'Meningkatkan kesejahteraan pegawai.',
    'Meningkatkan kemampuan SDM melalui berbagai pelatihan kerja.',
    'Mengendalikan kehilangan air lewat evaluasi dan monitoring unit produksi, distribusi, serta pemakaian air.',
    'Meningkatkan kualitas, kuantitas, dan kontinuitas layanan dengan pemeliharaan IPA dan CO2 removal, penyempurnaan jaringan pipa transmisi/distribusi/dinas, pengamanan air baku, serta pemerataan aliran.',
    'Mengembangkan daerah pelayanan pada sistem berdebit memadai dengan pencarian sumber air baku, optimalisasi jaringan, penyusunan DED, dan pra-desain usulan bantuan.',
    'Perintisan usaha Air Minum Dalam Kemasan (AMDK).',
    'Pembenahan dan pengelolaan fasilitas kolam renang.',
    'Meningkatkan efisiensi biaya operasional perusahaan.',
    'Mengoptimalkan efektivitas penagihan rekening air bulanan.',
    'Mendayagunakan sistem informasi untuk peningkatan pelayanan pelanggan.',
];

$logoPhilosophy = [
    ['num' => '01', 'element' => 'Lingkaran abu-abu muda',          'meaning' => 'Simbol kepercayaan masyarakat terhadap perusahaan.'],
    ['num' => '02', 'element' => 'Lingkaran putus-putus abu-abu tua','meaning' => 'Menggambarkan jalur pipa yang dinamis dan semangat melayani seluruh lapisan masyarakat hingga pelosok daerah.'],
    ['num' => '03', 'element' => 'Putih bergaris sisi biru tua',    'meaning' => 'Melambangkan air bersih yang layak dikonsumsi masyarakat.'],
    ['num' => '04', 'element' => 'Warna biru muda',                 'meaning' => 'Melambangkan air resapan tanah dan air hasil pengolahan.'],
    ['num' => '05', 'element' => 'Warna biru tua',                  'meaning' => 'Melambangkan sumber mata air baku yang diolah menjadi air bersih.'],
    ['num' => '06', 'element' => 'Garis tengah bertuliskan Tirta Sukapura', 'meaning' => 'Pipa penghubung dengan semboyan: "Selama air mengalir, Perumda Air Minum Tirta Sukapura Tasikmalaya dengan landasi kejujuran, disiplin, dan profesionalisme terus berupaya melayani masyarakat."'],
];

$distributionSystems = [
    [
        'title'   => 'Sistem Pelayanan Sumber Mata Air Cipondok (Wilayah Regional)',
        'summary' => 'Melayani 9 cabang dan unit utama di wilayah Kota dan Kabupaten Tasikmalaya dari debit utama 367 L/detik.',
        'areas'   => [
            'Cabang Tasikmalaya Barat',
            'Cabang Tasikmalaya Timur',
            'Cabang Singaparna',
            'Cabang Cibeureum',
            'Cabang Kawalu',
            'Cabang Manonjaya',
            'Unit Sariwangi',
            'Cabang Mangunreja',
            'Cabang Tamansari',
        ],
    ],
    [
        'title'   => 'Sistem Pelayanan Sumber Mata Air & IPA Lainnya',
        'summary' => 'Melayani 8 cabang dan unit sesuai sumber mata air setempat serta IPA Sungai Ciwulan & Cilangla.',
        'areas'   => [
            'Unit Salawu',
            'Unit Sukaraja',
            'Cabang Bantarkalong',
            'Cabang Indihiang',
            'Unit Rajapolah',
            'Unit Pagerageung',
            'Cabang Ciawi',
            'Unit Cisayong',
        ],
    ],
];

$officialProcedures = [
    [
        'id'      => 'prosedur-sambar',
        'title'   => 'Prosedur Sambungan Baru',
        'image'   => 'assets/images/web/official/prosedur-sambar.webp',
        'full'    => 'assets/images/official/prosedur-sambar.jpg',
        'summary' => 'Tahapan pendaftaran pemasangan pipa dan meter air bagi calon pelanggan baru melalui portal SIMPEL atau loket cabang.',
        'cta_url' => 'https://simpel.app-tirtasukapura.com/panel/public-page/pendaftaran',
        'cta'     => 'Daftar Online via SIMPEL',
    ],
    [
        'id'      => 'prosedur-bukaan',
        'title'   => 'Prosedur Bukaan Kembali',
        'image'   => 'assets/images/web/official/prosedur-bukaan.webp',
        'full'    => 'assets/images/official/prosedur-bukaan.jpg',
        'summary' => 'Ketentuan pengaktifan ulang sambungan air yang sebelumnya ditutup sementara atau diputus karena tunggakan.',
        'cta_url' => 'kontak.php#cabang',
        'cta'     => 'Cari Kantor Cabang',
    ],
    [
        'id'      => 'prosedur-penutupan',
        'title'   => 'Prosedur Penutupan Sambungan',
        'image'   => 'assets/images/web/official/prosedur-penutupan.webp',
        'full'    => 'assets/images/official/prosedur-penutupan.jpg',
        'summary' => 'Alur permohonan penutupan sementara atau permanen sambungan air minum atas permintaan pelanggan.',
        'cta_url' => 'kontak.php#cabang',
        'cta'     => 'Hubungi Cabang Terkait',
    ],
    [
        'id'      => 'prosedur-pembayaran',
        'title'   => 'Prosedur Pembayaran Rekening Air',
        'image'   => 'assets/images/web/official/prosedur-pembayaran.webp',
        'full'    => 'assets/images/official/prosedur-pembayaran.jpg',
        'summary' => 'Tata cara pengecekan dan pelunasan rekening air bulanan melalui bank mitra, Kantor Pos, atau loket resmi.',
        'cta_url' => 'http://asindotama.com/layanantirtasukapura/',
        'cta'     => 'Cek Tagihan Sekarang',
    ],
    [
        'id'      => 'prosedur-balik-nama',
        'title'   => 'Prosedur Balik Nama Pelanggan',
        'image'   => 'assets/images/web/official/prosedur-balik-nama.webp',
        'full'    => 'assets/images/official/prosedur-balik-nama.jpg',
        'summary' => 'Persyaratan perubahan nama pemilik sambungan air minum karena jual beli, hibah, atau waris.',
        'cta_url' => 'kontak.php#cabang',
        'cta'     => 'Ajukan di Loket Cabang',
    ],
];

$galleryPhotos = [
    [
        'album'   => 'Pemasangan Pipa HDD',
        'title'   => 'Pemasangan Pipa HDD Jl. SL Tobing - Jl. Paseh (Tahap Awal)',
        'image'   => 'assets/images/web/official/galeri-pipa-hdd.webp',
        'caption' => 'Pekerjaan pemasangan jaringan pipa metode Horizontal Directional Drilling (HDD) di koridor Jl. SL Tobing - Jl. Paseh.',
    ],
    [
        'album'   => 'Pemasangan Pipa HDD',
        'title'   => 'Pengerjaan Jaringan Malam Hari Jl. SL Tobing - Jl. Paseh',
        'image'   => 'assets/images/web/official/galeri-pipa-hdd-2.webp',
        'caption' => 'Pelaksanaan penyambungan jaringan malam hari untuk meminimalkan gangguan lalu lintas dan suplai pelanggan.',
    ],
    [
        'album'   => 'Pemasangan Pipa HDD',
        'title'   => 'Pengawasan Teknis Lapangan Pipa HDD',
        'image'   => 'assets/images/web/official/galeri-pipa-hdd-3.webp',
        'caption' => 'Pengecekan galian dan kelurusan pipa distribusi utama oleh tim teknik Perumda Air Minum Tirta Sukapura.',
    ],
    [
        'album'   => 'Kegiatan Pegawai',
        'title'   => 'Kegiatan Peringatan Kemerdekaan RI PDAM Tirta Sukapura',
        'image'   => 'assets/images/web/official/galeri-agustusan.webp',
        'caption' => 'Kebersamaan pegawai Perumda Air Minum Tirta Sukapura dalam kegiatan peringatan HUT Kemerdekaan RI.',
    ],
    [
        'album'   => 'Kegiatan Pegawai',
        'title'   => 'Dokumentasi Kegiatan Agustusan Pegawai',
        'image'   => 'assets/images/web/official/galeri-agustusan-2.webp',
        'caption' => 'Rangkaian perlombaan dan silaturahmi antar cabang dan unit kerja Perumda Tirta Sukapura.',
    ],
    [
        'album'   => 'Infrastruktur & Air Baku',
        'title'   => 'Instalasi Pengolahan Air Bersih Tasikmalaya',
        'image'   => 'assets/images/web/hero-water.webp',
        'caption' => 'Pengolahan air minum dari sumber air pegunungan untuk kebutuhan warga Kabupaten dan Kota Tasikmalaya.',
    ],
    [
        'album'   => 'Infrastruktur & Air Baku',
        'title'   => 'Sumber Mata Air Pegunungan Tasikmalaya',
        'image'   => 'assets/images/web/spring-source.webp',
        'caption' => 'Potensi 473 L/detik dari tujuh gugus mata air alami di wilayah Kabupaten Tasikmalaya.',
    ],
];
