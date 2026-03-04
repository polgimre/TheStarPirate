<?php
declare(strict_types=1);

require_once __DIR__ . '/config/lang.php';
require_once __DIR__ . '/lib/character.php';

character_regen_fuel(); // hogy a HUD friss legyen
$ch = character_get();

$matNames = [
  'metal' => 'Fém',
  'alu' => 'Alumínium',
  'titanium' => 'Titán',
  'crystal' => 'Kristály',
  'glass' => 'Üveg',
  'plastic' => 'Műanyag',
];

// gyors “reset” gomb (opcionális, devhez)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_inv'])) {
  // csak az inventoryt nullázzuk, ne mindent
  $ch['mats'] = array_map(fn($v) => 0, $ch['mats']);
  $ch['items'] = [];
  character_set($ch);
  $ch = character_get();
}

$totalMats = array_sum(array_map('intval', $ch['mats']));
?>
<!doctype html>
<html lang="hu">
<head>
  <meta charset="utf-8">
  <title>Inventory</title>
  <link rel="stylesheet" href="/assets/app.css">
</head>

<body class="min-h-screen bg-zinc-950 text-zinc-100">

  <!-- HUD -->
  <div class="bg-zinc-900/80 border-b border-zinc-800 sticky top-0 backdrop-blur">
    <div class="max-w-6xl mx-auto px-6 py-3 flex flex-wrap items-center gap-3 text-sm">
      <div class="px-3 py-1 rounded-full bg-zinc-800">❤️ HP: <?= (int)$ch['hp'] ?>/<?= (int)$ch['hp_max'] ?></div>
      <div class="px-3 py-1 rounded-full bg-zinc-800">⛽ Fuel: <?= (int)$ch['fuel'] ?>/<?= (int)$ch['fuel_max'] ?></div>
      <div class="px-3 py-1 rounded-full bg-zinc-800">💰 Credit: <?= (int)$ch['credits'] ?></div>
      <div class="px-3 py-1 rounded-full bg-zinc-800">⭐ XP: <?= (int)$ch['xp'] ?></div>

      <div class="ml-auto flex gap-2">
        <a href="/index.php" class="px-3 py-1 rounded-full bg-zinc-800 hover:bg-zinc-700 transition">Híd</a>
        <a href="/missions/raid.php" class="px-3 py-1 rounded-full bg-indigo-600 hover:bg-indigo-500 transition">Portya</a>
      </div>
    </div>
  </div>

  <div class="max-w-6xl mx-auto px-6 py-10">
    <div class="flex items-start justify-between gap-6 flex-wrap mb-8">
      <div>
        <h1 class="text-3xl font-bold">Inventory</h1>
        <p class="text-zinc-400 mt-1">
          Anyagok: <span class="text-zinc-200 font-semibold"><?= (int)$totalMats ?></span> összesen
        </p>
      </div>

      <!-- Dev reset (ha nem kell, töröld nyugodtan) -->
      <form method="post">
        <button name="reset_inv" value="1"
          class="px-4 py-2 rounded-xl bg-zinc-800 hover:bg-zinc-700 transition text-sm">
          Reset inventory (dev)
        </button>
      </form>
    </div>

    <div class="grid lg:grid-cols-3 gap-8">

      <!-- Craft materials -->
      <div class="lg:col-span-2 bg-zinc-900 border border-zinc-800 rounded-2xl p-6 shadow-xl">
        <div class="flex items-center justify-between mb-5">
          <h2 class="text-xl font-semibold">Craft materials</h2>
          <span class="text-xs text-zinc-400">Session alap (MVP)</span>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
          <?php foreach ($ch['mats'] as $slug => $qty): ?>
            <?php
              $name = $matNames[$slug] ?? ucfirst($slug);
              $qtyInt = (int)$qty;
            ?>
            <div class="rounded-2xl border border-zinc-800 bg-zinc-950/40 p-4">
              <div class="flex items-center justify-between">
                <div class="font-semibold"><?= htmlspecialchars($name) ?></div>
                <div class="text-zinc-200 font-bold text-lg"><?= $qtyInt ?></div>
              </div>

              <div class="mt-2 h-2 rounded-full bg-zinc-800 overflow-hidden">
                <?php
                  // kis vizuális bar: 0..50 skála
                  $pct = min(100, (int)floor(($qtyInt / 50) * 100));
                ?>
                <div class="h-full bg-indigo-600" style="width: <?= $pct ?>%"></div>
              </div>

              <div class="mt-2 text-xs text-zinc-500">slug: <?= htmlspecialchars($slug) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Items -->
      <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 shadow-xl">
        <h2 class="text-xl font-semibold mb-5">Items</h2>

        <?php if (empty($ch['items'])): ?>
          <div class="rounded-2xl border border-zinc-800 bg-zinc-950/40 p-5 text-zinc-400">
            Még nincs itemed. Portyázz, vagy craftolj majd! 😄
          </div>
        <?php else: ?>
          <div class="space-y-3">
            <?php foreach ($ch['items'] as $it): ?>
              <div class="rounded-2xl border border-zinc-800 bg-zinc-950/40 p-4">
                <div class="font-semibold"><?= htmlspecialchars($it['name'] ?? 'Item') ?></div>
                <div class="text-sm text-zinc-400 mt-1">
                  Qty: <?= (int)($it['qty'] ?? 1) ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <div class="mt-6 text-xs text-zinc-500">
          Következő lépés: crafting + item drop + market.
        </div>
      </div>

    </div>
  </div>

</body>
</html>