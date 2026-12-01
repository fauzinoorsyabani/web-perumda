<?php
declare(strict_types=1);

/**
 * Loader sederhana file .env di root proyek (tanpa butuh Composer)
 */
function loadDotEnv(): void
{
    static $loaded = false;
    if ($loaded) {
        return;
    }
    $loaded = true;

    $envPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
    if (!is_readable($envPath)) {
        return;
    }

    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (!is_array($lines)) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $val] = explode('=', $line, 2);
        $key = trim($key);
        $val = trim($val, " \t\n\r\0\x0B\"'");
        if ($key !== '' && getenv($key) === false) {
            putenv("{$key}={$val}");
            $_ENV[$key] = $val;
        }
    }
}

/**
 * Inisialisasi SQLite database lokal jika MySQL tidak aktif
 */
function initSqliteDb(string $sqlitePath): ?PDO
{
    try {
        $dir = dirname($sqlitePath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $isNew = !file_exists($sqlitePath) || filesize($sqlitePath) === 0;
        $pdo = new PDO('sqlite:' . $sqlitePath, null, null, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT            => 3,
        ]);
        $pdo->exec('PRAGMA foreign_keys = ON;');

        if ($isNew) {
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS users (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    name TEXT NOT NULL,
                    email TEXT UNIQUE NOT NULL,
                    password_hash TEXT NOT NULL,
                    role TEXT NOT NULL DEFAULT 'editor',
                    is_active INTEGER NOT NULL DEFAULT 1,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
                );
                CREATE TABLE IF NOT EXISTS news_categories (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    name TEXT NOT NULL,
                    slug TEXT UNIQUE NOT NULL,
                    sort_order INTEGER DEFAULT 0
                );
                CREATE TABLE IF NOT EXISTS news (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    category_id INTEGER NOT NULL,
                    author_id INTEGER NOT NULL,
                    slug TEXT UNIQUE NOT NULL,
                    title TEXT NOT NULL,
                    excerpt TEXT NOT NULL,
                    key_points_json TEXT,
                    sections_json TEXT NOT NULL,
                    image_url TEXT NOT NULL,
                    fallback_image TEXT NOT NULL DEFAULT 'assets/images/hero-water.jpg',
                    source_url TEXT,
                    read_time TEXT DEFAULT '2 menit baca',
                    status TEXT DEFAULT 'published',
                    published_at DATE NOT NULL,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
                );
                CREATE TABLE IF NOT EXISTS branches (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    name TEXT NOT NULL,
                    area TEXT NOT NULL,
                    address TEXT NOT NULL,
                    phone TEXT NOT NULL,
                    is_active INTEGER DEFAULT 1,
                    sort_order INTEGER DEFAULT 0
                );
                CREATE TABLE IF NOT EXISTS water_sources (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    name TEXT NOT NULL,
                    source_type TEXT NOT NULL,
                    built_year INTEGER NOT NULL,
                    capacity_lps INTEGER NOT NULL,
                    sort_order INTEGER DEFAULT 0
                );
                CREATE TABLE IF NOT EXISTS coverage_stats (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    stat_year INTEGER UNIQUE NOT NULL,
                    kab_pct REAL NOT NULL,
                    kota_pct REAL NOT NULL,
                    total_pct REAL NOT NULL
                );
                CREATE TABLE IF NOT EXISTS contact_messages (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    branch_id INTEGER NULL,
                    customer_name TEXT NOT NULL,
                    customer_no TEXT NULL,
                    topic TEXT NOT NULL,
                    area TEXT NOT NULL,
                    message TEXT NOT NULL,
                    status TEXT DEFAULT 'baru',
                    ip_address TEXT NULL,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
                );
            ");

            // Seed initial superadmin (ambil dari .env agar tidak menyimpan password default statis di repo Git)
            $initEmail = trim((string) (getenv('ADMIN_INIT_EMAIL') ?: 'admin.humas@tirtasukapura.local'));
            $initPass  = trim((string) (getenv('ADMIN_INIT_PASSWORD') ?: ''));
            if ($initPass === '') {
                $initPass = bin2hex(random_bytes(16));
            }
            $stmt = $pdo->prepare("INSERT OR IGNORE INTO users (name, email, password_hash, role, is_active) VALUES (?, ?, ?, ?, 1)");
            $stmt->execute([
                'Admin Humas Tirta Sukapura',
                $initEmail,
                password_hash($initPass, PASSWORD_BCRYPT),
                'superadmin'
            ]);

            // Seed data dari config/data.php jika ada
            $dataPath = dirname(__DIR__) . '/config/data.php';
            if (file_exists($dataPath)) {
                require_once $dataPath;
                
                $defaultCats = ['Perbaikan', 'Info Gangguan', 'Panduan', 'Kinerja', 'Pengumuman'];
                $catMap = [];
                $stmtCat = $pdo->prepare("INSERT OR IGNORE INTO news_categories (name, slug, sort_order) VALUES (?, ?, ?)");
                foreach ($defaultCats as $order => $catName) {
                    $catSlug = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($catName)), '-');
                    $stmtCat->execute([$catName, $catSlug, $order + 1]);
                }
                $catRows = $pdo->query("SELECT id, name FROM news_categories")->fetchAll();
                foreach ($catRows as $cr) {
                    $catMap[$cr['name']] = (int) $cr['id'];
                }

                if (!empty($branches)) {
                    $stmtBranch = $pdo->prepare("INSERT INTO branches (name, area, address, phone, is_active, sort_order) VALUES (?, ?, ?, ?, 1, ?)");
                    foreach ($branches as $idx => $b) {
                        $stmtBranch->execute([$b['name'], $b['area'], $b['address'], $b['phone'], $idx + 1]);
                    }
                }
                if (!empty($waterSources)) {
                    $stmtSource = $pdo->prepare("INSERT INTO water_sources (name, source_type, built_year, capacity_lps, sort_order) VALUES (?, ?, ?, ?, ?)");
                    foreach ($waterSources as $idx => $s) {
                        $stmtSource->execute([$s['name'], $s['type'], (int) $s['year'], (int) $s['capacity'], $idx + 1]);
                    }
                }
                if (!empty($coverageStats)) {
                    $stmtCov = $pdo->prepare("INSERT OR IGNORE INTO coverage_stats (stat_year, kab_pct, kota_pct, total_pct) VALUES (?, ?, ?, ?)");
                    foreach ($coverageStats as $c) {
                        $kab = (float) str_replace(['%', ','], ['', '.'], $c['kab']);
                        $kota = (float) str_replace(['%', ','], ['', '.'], $c['kota']);
                        $tot = (float) str_replace(['%', ','], ['', '.'], $c['total']);
                        $stmtCov->execute([(int) $c['year'], $kab, $kota, $tot]);
                    }
                }
                if (!empty($newsItems)) {
                    $stmtNews = $pdo->prepare("INSERT OR IGNORE INTO news (category_id, author_id, slug, title, excerpt, key_points_json, sections_json, image_url, fallback_image, source_url, read_time, status, published_at) VALUES (?, 1, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'published', ?)");
                    foreach ($newsItems as $n) {
                        $catId = $catMap[$n['category']] ?? 1;
                        $stmtNews->execute([
                            $catId,
                            $n['slug'],
                            $n['title'],
                            $n['excerpt'],
                            json_encode($n['key_points'] ?? [], JSON_UNESCAPED_UNICODE),
                            json_encode($n['sections'] ?? [], JSON_UNESCAPED_UNICODE),
                            $n['image'] ?? 'assets/images/hero-water.jpg',
                            $n['fallback_img'] ?? 'assets/images/hero-water.jpg',
                            $n['source_url'] ?? '',
                            $n['read_time'] ?? '2 menit baca',
                            $n['published_iso'] ?? date('Y-m-d'),
                        ]);
                    }
                }
            }
        }
        return $pdo;
    } catch (Throwable $e) {
        return null;
    }
}

/**
 * Koneksi Database PDO (MySQL Utama dengan fallback SQLite otomatis)
 */
function getDb(): ?PDO
{
    static $pdo = false;

    if ($pdo !== false) {
        return $pdo;
    }

    loadDotEnv();

    $isVercel   = getenv('VERCEL') === '1' || !empty($_SERVER['VERCEL']);
    $rawDriver  = getenv('DB_DRIVER');
    $rawHost    = getenv('DB_HOST');
    $driver     = strtolower($rawDriver ?: (($isVercel && ($rawHost === false || $rawHost === '')) ? 'sqlite' : 'mysql'));

    if ($driver !== 'sqlite') {
        $host = $rawHost ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '3306';
        $name = getenv('DB_NAME') ?: 'perumda_tirtasukapura';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASS') !== false ? (string) getenv('DB_PASS') : '';

        // Hindari latensi 2 detik dari Windows TCP SYN retry saat MySQL lokal belum aktif
        $canAttemptMysql = true;
        if ($host === '127.0.0.1' || $host === 'localhost') {
            $probe = @stream_socket_client("tcp://127.0.0.1:{$port}", $errno, $errstr, 0.12);
            if ($probe === false) {
                $canAttemptMysql = false;
            } else {
                fclose($probe);
            }
        }

        if ($canAttemptMysql) {
            $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
            try {
                $pdo = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                    PDO::ATTR_TIMEOUT            => 2,
                ]);
                return $pdo;
            } catch (Throwable $e) {
                // MySQL tidak merespons, beralih ke SQLite fallback
                $pdo = null;
            }
        }
    }

    // SQLite Fallback (gunakan /tmp di environment serverless read-only seperti Vercel)
    $sqliteFile = $isVercel
        ? rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'perumda_database.sqlite'
        : dirname(__DIR__) . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'database.sqlite';
    $pdo = initSqliteDb($sqliteFile);

    return $pdo;
}
