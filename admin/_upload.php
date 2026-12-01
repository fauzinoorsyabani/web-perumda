<?php
declare(strict_types=1);

/**
 * Upload Gambar Berita Aman (Anti Web-Shell + Optimasi WebP/AVIF + Dukungan Vercel Blob)
 * - Validasi ukuran (maks 5 MB)
 * - Validasi MIME biner asli via finfo (JPG, PNG, WEBP, AVIF)
 * - Validasi gambar nyata via getimagesize() / imagecreatefromavif()
 * - Resize otomatis maks lebar 1400px + konversi ke .webp (dan .avif di server lokal/VPS)
 * - Jika berjalan di Vercel (read-only), dukung upload permanen ke Vercel Blob (BLOB_READ_WRITE_TOKEN)
 */

function uploadToVercelBlob(string $binaryData, string $fileName, string $contentType, string $token): array
{
    $endpoint = 'https://blob.vercel-storage.com/news/' . rawurlencode($fileName);
    $headers = implode("\r\n", [
        'Authorization: Bearer ' . $token,
        'x-content-type: ' . $contentType,
        'x-api-version: 7',
        'Content-Length: ' . strlen($binaryData),
    ]);

    $ctx = stream_context_create([
        'http' => [
            'method'        => 'PUT',
            'header'        => $headers,
            'content'       => $binaryData,
            'timeout'       => 15,
            'ignore_errors' => true,
        ],
    ]);

    $raw = @file_get_contents($endpoint, false, $ctx);
    if ($raw === false) {
        return ['ok' => false, 'error' => 'Gagal menghubungi Vercel Blob Storage API.'];
    }

    $decoded = json_decode($raw, true);
    if (!is_array($decoded) || empty($decoded['url'])) {
        $msg = is_array($decoded) && !empty($decoded['error']['message'])
            ? (string) $decoded['error']['message']
            : 'Respon Vercel Blob tidak valid.';
        return ['ok' => false, 'error' => $msg];
    }

    return ['ok' => true, 'path' => (string) $decoded['url'], 'storage' => 'vercel-blob'];
}

function createGdImageFromUpload(string $tmpPath, string $mime)
{
    return match ($mime) {
        'image/jpeg' => @imagecreatefromjpeg($tmpPath),
        'image/png'  => @imagecreatefrompng($tmpPath),
        'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($tmpPath) : false,
        'image/avif' => function_exists('imagecreatefromavif') ? @imagecreatefromavif($tmpPath) : false,
        default      => false,
    };
}

function handleNewsImageUpload(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'path' => null];
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Upload gambar gagal (kode error: ' . (int) $file['error'] . ').'];
    }

    $maxBytes = 5 * 1024 * 1024; // 5 MB
    if (($file['size'] ?? 0) <= 0 || ($file['size'] ?? 0) > $maxBytes) {
        return ['ok' => false, 'error' => 'Ukuran gambar harus di bawah 5 MB.'];
    }

    $tmpPath = (string) ($file['tmp_name'] ?? '');
    if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
        return ['ok' => false, 'error' => 'File upload tidak valid.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = strtolower((string) $finfo->file($tmpPath));

    $allowedMap = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/avif' => 'avif',
    ];
    if (!isset($allowedMap[$mime])) {
        return ['ok' => false, 'error' => 'Format ditolak. Hanya gambar JPG, PNG, WEBP, atau AVIF asli yang diizinkan.'];
    }

    $imgInfo = @getimagesize($tmpPath);
    $gdRes = extension_loaded('gd') ? createGdImageFromUpload($tmpPath, $mime) : false;

    if ($imgInfo === false && $gdRes === false) {
        return ['ok' => false, 'error' => 'File tidak terdeteksi sebagai gambar valid.'];
    }

    // Resize proporsional maks lebar 1400px dan konversi ringan jika GD tersedia
    $webpBytes = null;
    $avifTempFile = null;
    $baseStem = 'news_' . date('Ymd') . '_' . bin2hex(random_bytes(8));

    if ($gdRes !== false) {
        $srcW = imagesx($gdRes);
        $srcH = imagesy($gdRes);
        $maxW = 1400;

        if ($srcW > $maxW) {
            $dstW = $maxW;
            $dstH = max(1, (int) round($srcH * ($maxW / $srcW)));
            $scaled = imagecreatetruecolor($dstW, $dstH);
            imagealphablending($scaled, false);
            imagesavealpha($scaled, true);
            imagecopyresampled($scaled, $gdRes, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);
            imagedestroy($gdRes);
            $gdRes = $scaled;
        } else {
            imagepalettetotruecolor($gdRes);
            imagealphablending($gdRes, false);
            imagesavealpha($gdRes, true);
        }

        if (function_exists('imagewebp')) {
            ob_start();
            imagewebp($gdRes, null, 82);
            $webpBytes = ob_get_clean();
        }
        if (function_exists('imageavif')) {
            $tmpAvif = tempnam(sys_get_temp_dir(), 'avif_');
            if ($tmpAvif !== false && @imageavif($gdRes, $tmpAvif, 58)) {
                $avifTempFile = $tmpAvif;
            } elseif ($tmpAvif !== false) {
                @unlink($tmpAvif);
            }
        }
        imagedestroy($gdRes);
    }

    $isVercel = getenv('VERCEL') === '1' || !empty($_SERVER['VERCEL']);
    $blobToken = trim((string) (getenv('BLOB_READ_WRITE_TOKEN') ?: ''));

    // 1. Jika di Vercel + tersedia token Vercel Blob, unggah ke Vercel Blob CDN
    if ($isVercel && $blobToken !== '') {
        $rawBytes = $webpBytes ?: (string) @file_get_contents($tmpPath);
        $uploadMime = $webpBytes ? 'image/webp' : $mime;
        $uploadExt  = $webpBytes ? 'webp' : $allowedMap[$mime];
        if ($avifTempFile && file_exists($avifTempFile)) {
            @unlink($avifTempFile);
        }
        return uploadToVercelBlob($rawBytes, $baseStem . '.' . $uploadExt, $uploadMime, $blobToken);
    }

    // 2. Di Vercel read-only tanpa Blob token, beri instruksi yang jelas
    if ($isVercel) {
        if ($avifTempFile && file_exists($avifTempFile)) {
            @unlink($avifTempFile);
        }
        return [
            'ok'    => false,
            'error' => 'Filesystem Vercel bersifat read-only. Tambahkan env var BLOB_READ_WRITE_TOKEN untuk upload langsung, pilih foto dari Galeri Perumda di bawah, atau tempel URL gambar HTTPS.',
        ];
    }

    // 3. Server Lokal / VPS / cPanel: simpan .webp (utama) + .avif (companion) ke assets/uploads/news/
    $uploadDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'news';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
        if ($avifTempFile && file_exists($avifTempFile)) {
            @unlink($avifTempFile);
        }
        return ['ok' => false, 'error' => 'Folder upload tidak dapat dibuat.'];
    }

    if (is_string($webpBytes) && $webpBytes !== '') {
        $destWebp = $uploadDir . DIRECTORY_SEPARATOR . $baseStem . '.webp';
        if (file_put_contents($destWebp, $webpBytes) === false) {
            if ($avifTempFile && file_exists($avifTempFile)) {
                @unlink($avifTempFile);
            }
            return ['ok' => false, 'error' => 'Gagal menulis file gambar WebP ke server.'];
        }
        if ($avifTempFile && file_exists($avifTempFile)) {
            @rename($avifTempFile, $uploadDir . DIRECTORY_SEPARATOR . $baseStem . '.avif');
        }
        return ['ok' => true, 'path' => 'assets/uploads/news/' . $baseStem . '.webp', 'storage' => 'local'];
    }

    if ($avifTempFile && file_exists($avifTempFile)) {
        @unlink($avifTempFile);
    }

    $ext = $allowedMap[$mime];
    $safeName = $baseStem . '.' . $ext;
    $destPath = $uploadDir . DIRECTORY_SEPARATOR . $safeName;

    if (!move_uploaded_file($tmpPath, $destPath)) {
        return ['ok' => false, 'error' => 'Gagal menyimpan file gambar ke server.'];
    }

    return ['ok' => true, 'path' => 'assets/uploads/news/' . $safeName, 'storage' => 'local'];
}
