<?php
declare(strict_types=1);

require_once __DIR__ . '/_auth.php';

enforceAdminAccessGate();

if (currentAdmin()) {
    header('Location: index.php');
    exit;
}

$error = '';
$emailInput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailInput = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $token = (string) ($_POST['csrf_token'] ?? '');
    $clientIp = adminClientIp();
    $pdo = getDb();

    $wait = checkLoginRateLimit($pdo, $clientIp, $emailInput);
    if ($wait > 0) {
        http_response_code(429);
        $error = "Terlalu banyak percobaan gagal dari IP/akun ini. Coba lagi dalam {$wait} detik.";
    } elseif (!verifyCsrf($token)) {
        http_response_code(403);
        $error = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif ($emailInput === '' || $password === '') {
        $error = 'Email dan kata sandi wajib diisi.';
    } elseif (!$pdo) {
        http_response_code(503);
        $error = 'Koneksi database internal tidak aktif.';
    } else {
        $stmt = $pdo->prepare('SELECT id, name, email, password_hash, role, is_active FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $emailInput]);
        $user = $stmt->fetch();

        if ($user && (int) $user['is_active'] === 1 && password_verify($password, (string) $user['password_hash'])) {
            clearLoginAttempts($pdo, $clientIp, $emailInput);
            session_regenerate_id(true);
            $_SESSION['admin_user'] = [
                'id'    => (int) $user['id'],
                'name'  => (string) $user['name'],
                'email' => (string) $user['email'],
                'role'  => (string) $user['role'],
            ];
            $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
            $_SESSION['admin_last_active'] = time();
            $_SESSION['admin_ua_hash'] = hash('sha256', (string) ($_SERVER['HTTP_USER_AGENT'] ?? ''));

            setFlash('success', 'Berhasil masuk sebagai ' . $user['name'] . '.');
            header('Location: index.php');
            exit;
        }

        // Jeda kecil & pencatatan kegagalan persisten lintas-sesi
        usleep(250000);
        $lockedFor = recordFailedLoginAttempt($pdo, $clientIp, $emailInput);
        if ($lockedFor > 0) {
            http_response_code(429);
            $error = 'Terlalu banyak percobaan gagal. Akses dikunci 15 menit.';
        } else {
            http_response_code(401);
            $error = 'Email atau kata sandi tidak cocok.';
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex, nofollow, noarchive" />
  <title>Masuk Panel Admin | Perumda Tirta Sukapura</title>
  <link rel="icon" type="image/x-icon" href="../favicon.ico" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Mukta:wght@400;600;700&display=swap" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-[#fafafa] text-[#252525] antialiased min-h-screen flex items-center justify-center p-4" style="font-family: Mukta, sans-serif;">

<div class="w-full max-w-md bg-white border border-[#1d4c9e]/15 rounded-2xl shadow-lg p-7 sm:p-8">
  <div class="flex items-center gap-3 pb-5 border-b border-slate-200">
    <img src="../assets/images/web/logo-perumda.png" alt="Logo" class="h-8 w-auto object-contain" onerror="this.style.display='none'" />
    <div>
      <h1 class="font-bold text-lg text-[#1d4c9e]">Panel Internal Redaksi</h1>
      <p class="text-xs text-slate-500">Perumda Air Minum Tirta Sukapura</p>
    </div>
  </div>

  <?php if ($error !== ''): ?>
    <div class="mt-5 rounded-xl bg-red-50 border border-red-200 px-3.5 py-2.5 text-sm text-red-800">
      <?= e($error) ?>
    </div>
  <?php endif; ?>

  <form method="post" action="login.php" class="mt-5 space-y-4">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>" />

    <div>
      <label for="email" class="block text-xs font-bold text-[#1d4c9e] mb-1.5">Email Akun Kantor</label>
      <input
        id="email"
        name="email"
        type="email"
        required
        autocomplete="username"
        value="<?= e($emailInput) ?>"
        placeholder="nama@instansi.go.id"
        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#00afe1]"
      />
    </div>

    <div>
      <label for="password" class="block text-xs font-bold text-[#1d4c9e] mb-1.5">Kata Sandi</label>
      <input
        id="password"
        name="password"
        type="password"
        required
        autocomplete="current-password"
        placeholder="Masukkan kata sandi"
        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-[#00afe1]"
      />
    </div>

    <button
      type="submit"
      class="w-full py-2.5 rounded-full bg-[#1d4c9e] hover:bg-[#337ab7] text-white font-bold text-sm transition-colors cursor-pointer"
    >
      Masuk Panel Internal
    </button>
  </form>

  <div class="mt-6 pt-4 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
    <a href="../index.php" class="text-[#1d4c9e] font-semibold hover:underline">&larr; Kembali ke Website</a>
    <span>Akses terbatas pegawai</span>
  </div>
</div>

</body>
</html>
