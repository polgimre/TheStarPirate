<?php
require_once __DIR__ . '/../lib/character.php';
character_regen_fuel();
$ch = character_get();
?>

<div class="space-y-4">

    <h2 class="text-2xl font-bold mb-4">Inventory</h2>

    <div class="grid sm:grid-cols-2 gap-4">
        <?php foreach ($ch['mats'] as $slug => $qty): ?>
            <div class="bg-zinc-800 p-4 rounded-xl">
                <div class="flex justify-between">
                    <span><?= htmlspecialchars($slug) ?></span>
                    <span class="font-semibold"><?= (int)$qty ?></span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>