<?php
declare(strict_types=1);

require_once __DIR__ . '/_auth.php';
$admin = requireAdmin();
$pdo = getDb();

$error = '';
$isSuper = ($admin['role'] ?? '') === 'superadmin';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $error = 'Token keamanan tidak valid.';
    } else {
        $formAction = (string) ($_POST['form_action'] ?? 'change_password');

        if ($formAction === 'create_editor' && $isSuper) {
            $newName  = trim((string) ($_POST['new_name'] ?? ''));
            $newEmail = strtolower(trim((string) ($_POST['new_email'] ?? '')));
            $newRole  = (string) ($_POST['new_role'] ?? 'editor');
            $edPass   = (string) ($_POST['editor_password'] ?? '');

            if ($newName === '' || !filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
                $error = 'Nama dan format email akun redaksi wajib valid.';
            } elseif (!in_array($newRole, ['editor', 'cs', 'superadmin'], true)) {
                $error = 'Peran akun tidak dikenal.';
            } elseif (strlen($edPass) < 10) {
                $error = 'Kata sandi akun baru minimal 10 karakter.';
            } else {
                try {
                    $ins = $pdo->prepare('INSERT INTO users (name, email, password_hash, role, is_active) VALUES (:n, :e, :h, :r, 1)');
                    $ins->execute([
                        ':n' => $newName,
                        ':e' => $newEmail,
                        ':h' => password_hash($edPass, PASSWORD_BCRYPT),
                        ':r' => $newRole,
                    ]);
                    setFlash('success', "Akun {$newRole} ({$newEmail}) berhasil ditambahkan.");
                    header('Location: akun.php');
                    exit;
                } catch (PDOException $ex) {
                    $error = 'Email sudah terdaftar pada sistem.';
                }
            }
        } elseif ($formAction === 'toggle_user' && $isSuper) {
            $targetId = (int) ($_POST['target_id'] ?? 0);
            if ($targetId > 0 && $targetId !== (int) $admin['id']) {
                $upd = $pdo->prepare('UPDATE users SET is_active = CASE WHEN is_active = 1 THEN 0 ELSE 1 END WHERE id = :id');
                $upd->execute([':id' => $targetId]);
                setFlash('success', 'Status keaktifan akun redaksi diperbarui.');
            }
            header('Location: akun.php');
            exit;
        } else {
            $currentPass = (string) ($_POST['current_password'] ?? '');
            $newPass = (string) ($_POST['new_password'] ?? '');
            $confirmPass = (string) ($_POST['confirm_password'] ?? '');

            if (strlen($newPass) < 10) {
                $error = 'Kata sandi baru minimal 10 karakter.';
            } elseif ($newPass !== $confirmPass) {
                $error = 'Konfirmasi kata sandi baru tidak cocok.';
            } else {
                $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = :id LIMIT 1');
                $stmt->execute([':id' => (int) $admin['id']]);
                $hash = (string) $stmt->fetchColumn();

                if (!password_verify($currentPass, $hash)) {
                    $error = 'Kata sandi saat ini salah.';
                } else {
                    $upd = $pdo->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
                    $upd->execute([
                        ':hash' => password_hash($newPass, PASSWORD_BCRYPT),
                        ':id'   => (int) $admin['id'],
                    ]);
                    session_regenerate_id(true);
                    setFlash('success', 'Kata sandi akun berhasil diperbarui.');
                    header('Location: akun.php');
                    exit;
                }
            }
        }
    }
}

$usersList = [];
if ($pdo && $isSuper) {
    $usersList = $pdo->query('SELECT id, name, email, role, is_active FROM users ORDER BY id ASC')->fetchAll();
}

renderAdminHeader('Pengaturan Akun', 'akun', $admin);
?>

<div class="pb-6 border-b border-[#DCE1E5]">
  <h1 class="font-display text-2xl font-extrabold text-[#102A43]">Keamanan &amp; Akun Redaksi</h1>
  <p class="text-sm text-[#52606D] mt-0.5">Kelola kata sandi pribadi serta akun tim humas/editor yang bertugas menambah berita dan mengunggah foto.</p>
</div>

<?php if ($error !== ''): ?>
  <div class="mt-5 rounded-md bg-red-50 border border-red-200 px-3.5 py-2.5 text-sm text-red-800">
    <?= e($error) ?>
  </div>
<?php endif; ?>

<div class="mt-6 grid lg:grid-cols-12 gap-6 items-start">
  <div class="lg:col-span-5 bg-white border border-[#DCE1E5] rounded-md p-6 space-y-3 text-sm">
    <h2 class="font-display font-bold text-base text-[#102A43] pb-3 border-b border-[#DCE1E5]">Profil Sesi Aktif</h2>
    <div><span class="text-xs text-[#52606D]">Nama:</span><div class="font-bold text-[#102A43]"><?= e((string) $admin['name']) ?></div></div>
    <div><span class="text-xs text-[#52606D]">Email:</span><div class="font-medium text-[#1C242B]"><?= e((string) $admin['email']) ?></div></div>
    <div><span class="text-xs text-[#52606D]">Peran:</span><div class="uppercase text-xs font-bold text-[#005A8D]"><?= e((string) $admin['role']) ?></div></div>
  </div>

  <div class="lg:col-span-7 bg-white border border-[#DCE1E5] rounded-md p-6">
    <h2 class="font-display font-bold text-base text-[#102A43] pb-3 border-b border-[#DCE1E5]">Ganti Kata Sandi Sendiri</h2>

    <form method="post" action="akun.php" class="mt-4 space-y-4 text-sm max-w-md">
      <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>" />
      <input type="hidden" name="form_action" value="change_password" />

      <div>
        <label for="cur-pass" class="block text-xs font-bold text-[#102A43] mb-1">Kata Sandi Saat Ini *</label>
        <input id="cur-pass" name="current_password" type="password" required autocomplete="current-password" class="w-full px-3.5 py-2 rounded-md border border-[#DCE1E5]" />
      </div>

      <div>
        <label for="new-pass" class="block text-xs font-bold text-[#102A43] mb-1">Kata Sandi Baru (minimal 10 karakter) *</label>
        <input id="new-pass" name="new_password" type="password" required minlength="10" autocomplete="new-password" class="w-full px-3.5 py-2 rounded-md border border-[#DCE1E5]" />
      </div>

      <div>
        <label for="cnf-pass" class="block text-xs font-bold text-[#102A43] mb-1">Ulangi Kata Sandi Baru *</label>
        <input id="cnf-pass" name="confirm_password" type="password" required minlength="10" autocomplete="new-password" class="w-full px-3.5 py-2 rounded-md border border-[#DCE1E5]" />
      </div>

      <button type="submit" class="px-5 py-2.5 rounded-md bg-[#005A8D] hover:bg-[#00446B] text-white text-sm font-bold cursor-pointer">
        Simpan Kata Sandi Baru
      </button>
    </form>
  </div>
</div>

<?php if ($isSuper): ?>
  <div class="mt-8 grid lg:grid-cols-12 gap-6 items-start">
    <section class="lg:col-span-5 bg-white border border-[#DCE1E5] rounded-md p-6">
      <h2 class="font-display font-bold text-base text-[#102A43] pb-3 border-b border-[#DCE1E5]">Tambah Akun Editor / Redaksi Berita</h2>
      <form method="post" action="akun.php" class="mt-4 space-y-3.5 text-sm">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>" />
        <input type="hidden" name="form_action" value="create_editor" />

        <div>
          <label for="new-name" class="block text-xs font-bold text-[#102A43] mb-1">Nama Petugas *</label>
          <input id="new-name" name="new_name" type="text" required placeholder="Contoh: Humas Cabang Singaparna" class="w-full px-3 py-2 rounded-md border border-[#DCE1E5]" />
        </div>
        <div>
          <label for="new-email" class="block text-xs font-bold text-[#102A43] mb-1">Email Login *</label>
          <input id="new-email" name="new_email" type="email" required placeholder="humas@tirtasukapura.local" class="w-full px-3 py-2 rounded-md border border-[#DCE1E5]" />
        </div>
        <div>
          <label for="new-role" class="block text-xs font-bold text-[#102A43] mb-1">Peran</label>
          <select id="new-role" name="new_role" class="w-full px-3 py-2 rounded-md border border-[#DCE1E5] bg-white">
            <option value="editor">Editor (Tulis Berita &amp; Upload Gambar)</option>
            <option value="cs">CS (Layanan Pesan Pelanggan)</option>
            <option value="superadmin">Superadmin</option>
          </select>
        </div>
        <div>
          <label for="ed-pass" class="block text-xs font-bold text-[#102A43] mb-1">Kata Sandi Awal (min. 10 karakter) *</label>
          <input id="ed-pass" name="editor_password" type="password" required minlength="10" class="w-full px-3 py-2 rounded-md border border-[#DCE1E5]" />
        </div>

        <button type="submit" class="w-full py-2.5 rounded-md bg-[#102A43] hover:bg-[#0A1D30] text-white text-sm font-bold cursor-pointer">
          Buat Akun Redaksi
        </button>
      </form>
    </section>

    <section class="lg:col-span-7 bg-white border border-[#DCE1E5] rounded-md overflow-x-auto">
      <div class="px-6 py-4 border-b border-[#DCE1E5]">
        <h2 class="font-display font-bold text-base text-[#102A43]">Daftar Akun Panel Admin</h2>
      </div>
      <table class="w-full text-left text-sm border-collapse">
        <thead>
          <tr class="bg-[#F7F7F5] border-b border-[#DCE1E5] text-xs font-bold uppercase text-[#52606D]">
            <th class="py-3 px-4">Petugas</th>
            <th class="py-3 px-4">Peran</th>
            <th class="py-3 px-4">Status</th>
            <th class="py-3 px-4 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#DCE1E5]">
          <?php foreach ($usersList as $u): ?>
            <tr>
              <td class="py-3 px-4">
                <div class="font-bold text-[#102A43]"><?= e((string) $u['name']) ?></div>
                <div class="text-xs text-[#52606D]"><?= e((string) $u['email']) ?></div>
              </td>
              <td class="py-3 px-4 uppercase text-xs font-bold text-[#005A8D]"><?= e((string) $u['role']) ?></td>
              <td class="py-3 px-4">
                <span class="px-2 py-0.5 rounded text-[11px] font-bold <?= (int) $u['is_active'] === 1 ? 'bg-emerald-100 text-[#1E6F5C]' : 'bg-slate-200 text-slate-600' ?>">
                  <?= (int) $u['is_active'] === 1 ? 'Aktif' : 'Nonaktif' ?>
                </span>
              </td>
              <td class="py-3 px-4 text-right">
                <?php if ((int) $u['id'] !== (int) $admin['id']): ?>
                  <form method="post" action="akun.php" class="inline">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>" />
                    <input type="hidden" name="form_action" value="toggle_user" />
                    <input type="hidden" name="target_id" value="<?= (int) $u['id'] ?>" />
                    <button type="submit" class="text-xs font-bold text-[#005A8D] hover:underline cursor-pointer">
                      <?= (int) $u['is_active'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>
                    </button>
                  </form>
                <?php else: ?>
                  <span class="text-xs text-[#52606D]">Akun Anda</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>
  </div>
<?php endif; ?>

<?php renderAdminFooter(); ?>
