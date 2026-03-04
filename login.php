<?php
declare(strict_types=1);

require_once __DIR__ . '/config/lang.php';
require_once __DIR__ . '/lib/auth.php';

if (auth_user_id()) {
  header('Location: /index.php');
  exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'] ?? '';
  $password = $_POST['password'] ?? '';

  if (!auth_login($username, $password)) {
    $error = 'Hibás felhasználónév vagy jelszó.';
  } else {
    header('Location: /index.php');
    exit;
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <?php include __DIR__ . '/views/meta.php'; ?>
  <link rel="stylesheet" href="/assets/app.css">
  
</head>
<body class="min-h-screen max-w-6xl mx-auto px-6 py-3 flex bg-[url(/assets/images/hbground.png)] text-zinc-100 flex items-center justify-center">

  <div class="w-full max-w-md bg-zinc-900/90 border border-zinc-800 rounded-2xl p-8 shadow-2xl">
    <div class="text-center mb-6">
      <img src="/assets/images/headlogo.png" class="mx-auto mb-4" alt="logo">
      <div class="text-zinc-400 text-sm"><?= __('welcome_sub') ?></div>
      <div class="text-zinc-400 text-sm"><?= __('welcomelog') ?></div>
    </div>

    <?php if ($error): ?>
      <div class="mb-4 rounded-xl border border-red-500/40 bg-red-500/10 p-4 text-sm">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="post" class="space-y-4">
      <div>
        <label class="text-sm text-zinc-400"><?= __('username') ?></label>
        <input name="username" required
          class="mt-1 w-full rounded-xl bg-zinc-950/60 border border-zinc-800 px-4 py-3 outline-none focus:border-indigo-500"
        >
      </div>

      <div>
        <label class="text-sm text-zinc-400"><?= __('password') ?></label>
        <input name="password" type="password" required
          class="mt-1 w-full rounded-xl bg-zinc-950/60 border border-zinc-800 px-4 py-3 outline-none focus:border-indigo-500"
        >
      </div>

      <button class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 transition font-semibold">
        <?= __('login') ?>
      </button>
    </form>

    <div class="mt-6 flex items-center justify-between text-sm text-zinc-400">
      <div class="flex gap-3">
        <a href="?lang=en" class="hover:text-indigo-400">EN</a>
        <a href="?lang=de" class="hover:text-indigo-400">DE</a>
        <a href="?lang=hu" class="hover:text-indigo-400">HU</a>
      </div>
      <a href="/register.php" class="hover:text-indigo-400"><?= __('register') ?></a>
    </div>
  </div>

</body>
</html>