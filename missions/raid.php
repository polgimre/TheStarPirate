<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/lang.php';
require_once __DIR__ . '/../lib/character.php';

// mindig regeneljünk “belépéskor”
character_regen_fuel();

$ch = character_get();
$raidFuelCost = 50;

$result = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['raid_start'])) {

  // fuel check + spend
  if (!character_spend_fuel($raidFuelCost)) {
    $error = 'Not enough fuel for the raid.';
  } else {
    // egyszerű RNG (később loot table + scene engine)
    $hpLoss = random_int(5, 25);
    $creditGain = random_int(20, 70);
    $xpGain = random_int(10, 25);

    // craft drop
    $drops = [];
    $pool = ['metal','alu','plastic','glass','titanium','crystal'];

    // 2-4 dobás, ritkább anyag kevesebb eséllyel
    $rolls = random_int(2, 4);
    for ($i=0; $i<$rolls; $i++) {
      $mat = $pool[random_int(0, count($pool)-1)];
      $qty = ($mat === 'titanium' || $mat === 'crystal') ? random_int(1, 2) : random_int(1, 4);

      // ritka anyag esély finomítás
      if (($mat === 'titanium' && random_int(1,100) > 25) || ($mat === 'crystal' && random_int(1,100) > 20)) {
        continue;
      }

      character_add_mat($mat, $qty);
      $drops[$mat] = ($drops[$mat] ?? 0) + $qty;
    }

    $died = character_apply_damage($hpLoss);
    character_add_credits($creditGain);
    character_add_xp($xpGain);

    $result = [
      'died' => $died,
      'hpLoss' => $hpLoss,
      'creditGain' => $creditGain,
      'xpGain' => $xpGain,
      'drops' => $drops,
    ];
  }

  $ch = character_get(); // friss állapot a HUD-hoz
}
?>
<!doctype html>
<html lang="hu">
<head>
  <meta charset="utf-8">
  <title>Portya</title>
  <link rel="stylesheet" href="/assets/app.css">
</head>

<body class="min-h-screen bg-zinc-950 text-zinc-100">

  <!-- HUD -->
  <div class="bg-zinc-900/80 border-b border-zinc-800 sticky top-0 backdrop-blur">
    <div class="max-w-6xl mx-auto px-6 py-3 flex flex-wrap gap-4 text-sm">
      <div class="px-3 py-1 rounded-full bg-zinc-800">❤️ HP: <?= (int)$ch['hp'] ?>/<?= (int)$ch['hp_max'] ?></div>
      <div class="px-3 py-1 rounded-full bg-zinc-800">⛽ Fuel: <?= (int)$ch['fuel'] ?>/<?= (int)$ch['fuel_max'] ?></div>
      <div class="px-3 py-1 rounded-full bg-zinc-800">💰 Credit: <?= (int)$ch['credits'] ?></div>
      <div class="px-3 py-1 rounded-full bg-zinc-800">⭐ XP: <?= (int)$ch['xp'] ?></div>
    </div>
  </div>

  <div class="max-w-3xl mx-auto px-6 py-10">

    <div class="rounded-2xl overflow-hidden shadow-2xl mb-6">
      <img src="/assets/images/bg_raid001.png" class="w-full h-72 object-cover" alt="">
    </div>

    <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 shadow-xl">
      <h1 class="text-2xl font-bold mb-2"><?= __('nav_portya') ?></h1>
      <p class="text-zinc-400 mb-6">
        <?= __(key: 'raid_sub001') ?>
      </p>

      <?php if ($error): ?>
        <div class="mb-4 rounded-xl border border-red-500/40 bg-red-500/10 p-4">
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <?php if ($result): ?>
        <div class="mb-4 rounded-xl border border-indigo-500/40 bg-indigo-500/10 p-4">
          <?php if ($result['died']): ?>
            <p class="font-semibold"><?= __(key: 'died') ?></p>
          <?php else: ?>
            <p class="font-semibold"><?= __(key: 'success') ?></p>
          <?php endif; ?>
          <p class="text-sm text-zinc-300 mt-2">
            -<?= (int)$result['hpLoss'] ?> HP • +<?= (int)$result['creditGain'] ?> Credit • +<?= (int)$result['xpGain'] ?> XP
          </p>

          <div class="mt-3 text-sm">
            <div class="text-zinc-400 mb-1">Craft drop:</div>
            <?php if (empty($result['drops'])): ?>
              <div class="text-zinc-300"><?= __(key: 'nothing') ?></div>
            <?php else: ?>
              <ul class="list-disc list-inside text-zinc-200">
                <?php foreach ($result['drops'] as $slug => $qty): ?>
                  <li><?= htmlspecialchars($slug) ?>: +<?= (int)$qty ?></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </div>
        </div>
      <?php endif; ?>

      <form method="post" class="space-y-3">
        <button
          name="raid_start"
          value="1"
          class="w-full py-3 rounded-xl bg-sky-950 hover:bg-sky-700 transition font-semibold">
          <?= __(key: 'startraid') ?> (-<?= $raidFuelCost ?> fuel)
        </button>

        <a href="/index.php" class="block text-center py-3 rounded-xl bg-sky-950 hover:bg-sky-700 transition">
          <?= __(key: 'backtobridge') ?>
        </a>
      </form>

      <!-- Quick peek mats (debug / ideiglenes) -->
      <details class="mt-6 text-sm text-zinc-400">
        <summary class="cursor-pointer select-none"><?= __(key: 'material') ?></summary>
        <div class="mt-3 grid grid-cols-2 gap-2">
          <?php foreach ($ch['mats'] as $k => $v): ?>
            <div class="bg-zinc-950/40 border border-zinc-800 rounded-xl px-3 py-2">
              <?= htmlspecialchars($k) ?>: <span class="text-zinc-200"><?= (int)$v ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </details>

    </div>
  </div>

</body>
</html>