<?php
declare(strict_types=1);

/**
 * SEO, AEO (Answer Engine Optimization), & GEO (Generative Engine Optimization) Helper
 */

function getAppBasePath(): string
{
    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/'));
    $scriptDir = dirname($script);
    if ($scriptDir === '/' || $scriptDir === '.' || $scriptDir === '\\') {
        return '';
    }
    foreach (['/admin', '/api', '/profil', '/air-minum', '/pelanggan', '/tarif'] as $section) {
        if ($scriptDir === $section) {
            return '';
        }
        $pos = strpos($scriptDir, $section . '/');
        if ($pos !== false) {
            return rtrim(substr($scriptDir, 0, $pos), '/');
        }
    }
    return rtrim($scriptDir, '/');
}

function appUrl(string $path = ''): string
{
    if (
        $path === ''
        || str_starts_with($path, 'http://')
        || str_starts_with($path, 'https://')
        || str_starts_with($path, '#')
        || str_starts_with($path, 'mailto:')
        || str_starts_with($path, 'tel:')
    ) {
        return $path === '' ? (getAppBasePath() . '/') : $path;
    }

    return getAppBasePath() . '/' . ltrim($path, '/');
}

function getSiteBaseUrl(): string
{
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https'
        || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_SSL'] ?? '')) === 'on'
        || getenv('VERCEL') === '1';
    $scheme = $isHttps ? 'https' : 'http';
    $host   = $_SERVER['HTTP_X_FORWARDED_HOST'] ?? $_SERVER['HTTP_HOST'] ?? 'www.perumdaairminumtirtasukapura.com';
    return $scheme . '://' . $host . getAppBasePath();
}

function assetVersion(string $relativePath): string
{
    static $hashCache = [];
    $clean = ltrim($relativePath, '/');
    if (isset($hashCache[$clean])) {
        return $hashCache[$clean];
    }
    $full = __DIR__ . '/../' . $clean;
    $hash = is_file($full) ? @md5_file($full) : false;
    $ver = is_string($hash) && $hash !== '' ? substr($hash, 0, 12) : '1';
    return $hashCache[$clean] = appUrl($clean) . '?v=' . $ver;
}

/**
 * Render gambar optimal: sajikan AVIF lebih dulu lalu fallback WebP/JPEG via <picture>.
 */
function renderPicture(string $src, string $alt, array $attrs = []): string
{
    $root = dirname(__DIR__) . DIRECTORY_SEPARATOR;
    $clean = ltrim($src, '/');
    $dot = strrpos($clean, '.');
    $stem = $dot !== false ? substr($clean, 0, $dot) : $clean;
    $avif = $stem . '.avif';
    $webp = $stem . '.webp';

    $isExternal = str_starts_with($src, 'http://') || str_starts_with($src, 'https://');
    $hasAvif = !$isExternal && is_file($root . $avif);
    $hasWebp = !$isExternal && is_file($root . $webp);
    $imgSrc  = $isExternal ? $src : appUrl($hasWebp ? $webp : $clean);

    $attrStr = '';
    foreach ($attrs as $k => $v) {
        if ($v === null || $v === false) {
            continue;
        }
        if ($v === true) {
            $attrStr .= ' ' . htmlspecialchars((string) $k, ENT_QUOTES, 'UTF-8');
        } else {
            $attrStr .= ' ' . htmlspecialchars((string) $k, ENT_QUOTES, 'UTF-8')
                . '="' . htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8') . '"';
        }
    }

    $escAlt = htmlspecialchars($alt, ENT_QUOTES, 'UTF-8');
    $escSrc = htmlspecialchars($imgSrc, ENT_QUOTES, 'UTF-8');
    $imgTag = "<img src=\"{$escSrc}\" alt=\"{$escAlt}\"{$attrStr} />";

    if (!$hasAvif && !$hasWebp) {
        return $imgTag;
    }

    $sources = '';
    if ($hasAvif) {
        $sources .= '<source srcset="' . htmlspecialchars(appUrl($avif), ENT_QUOTES, 'UTF-8') . '" type="image/avif" />';
    }
    if ($hasWebp && $imgSrc !== appUrl($webp)) {
        $sources .= '<source srcset="' . htmlspecialchars(appUrl($webp), ENT_QUOTES, 'UTF-8') . '" type="image/webp" />';
    }
    return "<picture>{$sources}{$imgTag}</picture>";
}

function enableFastHttpResponse(): void
{
    if (headers_sent()) {
        return;
    }
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-Frame-Options: SAMEORIGIN');
    if (
        !ini_get('zlib.output_compression')
        && extension_loaded('zlib')
        && isset($_SERVER['HTTP_ACCEPT_ENCODING'])
        && str_contains((string) $_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip')
        && ob_get_level() === 0
    ) {
        ob_start('ob_gzhandler');
    }
}

function buildCoreEntityGraph(array $officeInfo, string $baseUrl): array
{
    return [
        [
            '@type'        => ['GovernmentOrganization', 'LocalBusiness'],
            '@id'          => $baseUrl . '/#organization',
            'name'         => $officeInfo['name'],
            'legalName'    => 'Perusahaan Umum Daerah Air Minum Tirta Sukapura Kabupaten Tasikmalaya',
            'alternateName' => [
                'PDAM Tirta Sukapura',
                'Perumdam Tirta Sukapura',
                'PDAM Kabupaten Tasikmalaya',
                'PDAM Kota Tasikmalaya',
            ],
            'url'          => $baseUrl . '/',
            'logo'         => [
                '@type'  => 'ImageObject',
                'url'    => $baseUrl . '/assets/images/web/logo-perumda.png',
                'width'  => 640,
                'height' => 96,
            ],
            'image'        => $baseUrl . '/assets/images/web/company-hq.webp',
            'description'  => 'Perusahaan Umum Daerah Air Minum Tirta Sukapura adalah BUMD resmi Pemerintah Kabupaten Tasikmalaya penyedia layanan air minum bersih sejak 1925 dengan kapasitas terpasang 513 L/detik dari 9 sumber air baku melalui 17 cabang pelayanan.',
            'foundingDate' => '1975-06-11',
            'telephone'    => $officeInfo['phone'],
            'email'        => $officeInfo['email'],
            'priceRange'   => 'Tarif Resmi Pemerintah Kab. Tasikmalaya',
            'address'      => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => 'Jl. Jenderal A.H. Nasution Km. 8',
                'addressLocality' => 'Tasikmalaya',
                'addressRegion'   => 'Jawa Barat',
                'postalCode'      => '46181',
                'addressCountry'  => 'ID',
            ],
            'geo' => [
                '@type'     => 'GeoCoordinates',
                'latitude'  => -7.3506,
                'longitude' => 108.2172,
            ],
            'areaServed' => [
                ['@type' => 'AdministrativeArea', 'name' => 'Kabupaten Tasikmalaya'],
                ['@type' => 'AdministrativeArea', 'name' => 'Kota Tasikmalaya'],
            ],
            'knowsAbout' => [
                'Layanan Air Minum Bersih Tasikmalaya',
                'Cek Tagihan Rekening Air PDAM Tasikmalaya',
                'Pendaftaran Sambungan Baru SIMPEL',
                'Tarif Air Minum 2025 Kabupaten Tasikmalaya',
                'Pembayaran Tagihan Air Bank BJB, BNI, Mandiri, BTN, BSI, Pos Indonesia, Tokopedia, Shopee, Alfamart, Indomaret',
            ],
            'openingHoursSpecification' => [
                [
                    '@type'     => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                    'opens'     => '08:00',
                    'closes'    => '16:00',
                ],
            ],
            'contactPoint' => [
                [
                    '@type'             => 'ContactPoint',
                    'telephone'         => $officeInfo['phone'],
                    'contactType'       => 'customer service',
                    'areaServed'        => 'ID',
                    'availableLanguage' => ['Indonesian', 'Sundanese'],
                ],
                [
                    '@type'       => 'ContactPoint',
                    'telephone'   => '+62-265-325065',
                    'contactType' => 'headquarters',
                    'areaServed'  => 'ID',
                ],
            ],
            'sameAs' => [
                'https://www.perumdaairminumtirtasukapura.com/',
                'https://gis.app-tirtasukapura.com/',
                'https://www.instagram.com/perumdatirtasukapura/',
                'https://www.facebook.com/perumdatirtasukapura.tasikmalaya/',
            ],
        ],
        [
            '@type'           => 'WebSite',
            '@id'             => $baseUrl . '/#website',
            'url'             => $baseUrl . '/',
            'name'            => $officeInfo['name'],
            'inLanguage'      => 'id-ID',
            'publisher'       => ['@id' => $baseUrl . '/#organization'],
            'potentialAction' => [
                '@type'       => 'SearchAction',
                'target'      => $baseUrl . '/berita.php?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ],
    ];
}

function buildWebPageSchema(string $title, string $description, string $canonicalUrl, string $baseUrl): array
{
    return [
        '@type'       => 'WebPage',
        '@id'         => $canonicalUrl . '#webpage',
        'url'         => $canonicalUrl,
        'name'        => $title,
        'description' => $description,
        'inLanguage'  => 'id-ID',
        'isPartOf'    => ['@id' => $baseUrl . '/#website'],
        'about'       => ['@id' => $baseUrl . '/#organization'],
        'speakable'   => [
            '@type'       => 'SpeakableSpecification',
            'cssSelector' => ['h1', '.ss-hero__lead', '.inner-hero__lead', '.ss-statement__text', '.summary-box'],
        ],
    ];
}

function buildServiceCatalogSchema(array $officeInfo, string $baseUrl): array
{
    return [
        '@type'       => 'Service',
        '@id'         => $baseUrl . '/#water-service',
        'serviceType' => 'Penyediaan Air Minum Bersih & Layanan Pelanggan Digital',
        'provider'    => ['@id' => $baseUrl . '/#organization'],
        'areaServed'  => [
            ['@type' => 'City', 'name' => 'Tasikmalaya'],
            ['@type' => 'AdministrativeArea', 'name' => 'Kabupaten Tasikmalaya'],
        ],
        'hasOfferCatalog' => [
            '@type'           => 'OfferCatalog',
            'name'            => 'Layanan Pelanggan Perumda Air Minum Tirta Sukapura',
            'itemListElement' => [
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Cek Tagihan Air Online', 'url' => $officeInfo['bill_url']]],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Daftar Sambungan Baru SIMPEL', 'url' => $officeInfo['simpel_url']]],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Pengaduan Kebocoran & Gangguan 24 Jam', 'url' => $officeInfo['complaint_url']]],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Catat Meter Mandiri', 'url' => $officeInfo['meter_url']]],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Simulasi Tarif Air 2025', 'url' => $baseUrl . '/tarif/tarif-air#simulasi']],
            ],
        ],
    ];
}

function buildBreadcrumbSchema(array $items, string $baseUrl): array
{
    $list = [];
    foreach ($items as $idx => $item) {
        $list[] = [
            '@type'    => 'ListItem',
            'position' => $idx + 1,
            'name'     => $item['name'],
            'item'     => $baseUrl . '/' . ltrim($item['url'], '/'),
        ];
    }
    return [
        '@type'           => 'BreadcrumbList',
        'itemListElement' => $list,
    ];
}

function buildFaqSchema(array $faqs): array
{
    $entities = [];
    foreach ($faqs as $faq) {
        $entities[] = [
            '@type'          => 'Question',
            'name'           => $faq['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => $faq['a'],
            ],
        ];
    }
    return [
        '@type'      => 'FAQPage',
        'mainEntity' => $entities,
    ];
}
