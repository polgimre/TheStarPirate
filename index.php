<?php
declare(strict_types=1);

require_once __DIR__ . '/config/lang.php';
require_once __DIR__ . '/lib/auth.php';
require_login();

// később: character DB-s verzió
require_once __DIR__ . '/lib/character.php';
$ch = character_get();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include('./views/meta.php'); ?>
  <link rel="stylesheet" href="/assets/app.css">
  <link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
</head>
<body class="min-h-screen bg-[url(/assets/images/hbground.png)] text-zinc-100">

<div class="max-w-6xl mx-auto px-6 py-6">

    <!-- HEADER -->
    <div class="text-center">
        <?php include('./views/top.php'); ?>
    </div>
    <div class="max-w-6xl mx-auto px-6 py-3 flex flex-wrap gap-4 text-sm">
      <div class="px-3 py-1 rounded-full bg-zinc-800">❤️ HP: <?= (int)$ch['hp'] ?>/<?= (int)$ch['hp_max'] ?></div>
      <div class="px-3 py-1 rounded-full bg-zinc-800">⛽ Fuel: <?= (int)$ch['fuel'] ?>/<?= (int)$ch['fuel_max'] ?></div>
      <div class="px-3 py-1 rounded-full bg-zinc-800">💰 Credit: <?= (int)$ch['credits'] ?></div>
      <div class="px-3 py-1 rounded-full bg-zinc-800">⭐ XP: <?= (int)$ch['xp'] ?></div>
        <button onclick="openInventory()"
            class="bg-sky-950 hover:bg-sky-700 px-4 py-2 rounded-xl transition">
            <?= __(key: 'inventory') ?>
        </button>
    </div>
    <!-- KÁRTYÁK -->
    <div class="grid md:grid-cols-3 gap-8 mx-auto max-w-4xl">

        <!-- PORTYA KÁRTYA -->
        <a href="/missions/raid.php"
           class="group bg-zinc-900 rounded-2xl overflow-hidden shadow-xl hover:shadow-indigo-500/20 transition duration-300">
            <div class="h-64 bg-gradient-to-br from-indigo-700 to-indigo-900 flex items-center justify-center">
                <img src="/assets/images/icon_raid.png" alt="Raid icon" class="h-full w-full object-cover"> 
            </div>
            <div class="p-6">
                <h2 class="text-2xl font-semibold mb-2 group-hover:text-indigo-400 transition">
                    <?= __( key: 'nav_portya') ?> 
                </h2>
            </div>
        </a>

        <!-- HELY FŐ KÜLDETÉSNEK -->
        <a href="/missions/mission.php"
           class="group bg-zinc-900 rounded-2xl overflow-hidden shadow-xl hover:shadow-indigo-500/20 transition duration-300">
            <div class="h-64 bg-gradient-to-br from-indigo-700 to-indigo-900 flex items-center justify-center">
                <img src="/assets/images/icon_mission.png" alt="Mission icon" class="h-full w-full object-cover"> 
            </div>
            <div class="text-2xl font-semibold mb-2 group-hover:text-indigo-400 transition p-6">
                <?= __(key: 'nav_story') ?>
            </div>
        </a>
        <!-- HELY GAZDASÁGNAK -->
        <a href="/missions/economy.php"
           class="group bg-zinc-900 rounded-2xl overflow-hidden shadow-xl hover:shadow-indigo-500/20 transition duration-300">
             <div class="h-72 bg-gradient-to-br from-indigo-700 to-indigo-900 flex items-center justify-center">
                 <img src="/assets/images/icon_economy.png" alt="Economy icon" class="h-full w-full object-cover"> 
             </div>
             <div class="text-2xl font-semibold mb-2 group-hover:text-indigo-400 transition p-6">
                <?= __(key: 'nav_economy') ?>
            </div>
        </a>
    </div>

</div>
<!-- INVENTORY MODAL -->
<div id="inventoryModal"
     class="fixed inset-0 bg-black/70 backdrop-blur-sm hidden items-center justify-center z-50 transition-opacity duration-300">

    <div class="bg-zinc-900 w-full max-w-3xl rounded-2xl p-8 relative">

        <!-- Close -->
        <button onclick="closeInventory()"
            class="absolute top-4 right-4 text-zinc-400 hover:text-white">
            ✕
        </button>

        <?php include __DIR__ . '/views/inventory_panel.php'; ?>

    </div>
</div>
<script>
function openInventory() {
    document.getElementById('inventoryModal').classList.remove('hidden');
    document.getElementById('inventoryModal').classList.add('flex');
}

function closeInventory() {
    document.getElementById('inventoryModal').classList.remove('flex');
    document.getElementById('inventoryModal').classList.add('hidden');
}
</script>
</body>
</html>
