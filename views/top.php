<?php
require_once __DIR__ . '/../config/lang.php';
require_once __DIR__ . '/../lib/auth.php';
?>
<div class="flex items-center justify-between gap-3">
  <div class="flex gap-3 text-sm">
    <a href="?lang=en" class="hover:text-indigo-400">EN</a>
    <a href="?lang=de" class="hover:text-indigo-400">DE</a>
    <a href="?lang=hu" class="hover:text-indigo-400">HU</a>
    <a href="/views/privacy.php" class="hover:text-indigo-400">Privacy</a>
  </div>

  <div class="text-sm">
    <a href="/logout.php" class="hover:text-indigo-400">Logout</a>
  </div>
</div>

<div class="mt-4">
  <img src="/assets/images/headlogo.png" alt="The Starpirate logo" class="mx-auto mb-4">
  <p class="text-zinc-300"><?= __('welcome_sub') ?></p>
</div>