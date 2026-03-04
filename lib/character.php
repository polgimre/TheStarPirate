<?php
declare(strict_types=1);

// character.php - ideiglenes karakter tárolás session-ben
// Később ezt lecseréled MySQL-re, a raid.php-hez nem kell majd hozzányúlni.

if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

const DEFAULT_CHARACTER = [
  'hp' => 100,
  'hp_max' => 100,
  'xp' => 0,
  'credits' => 0,

  // fuel = idő/energia
  'fuel' => 200,
  'fuel_max' => 200,
  'fuel_updated_at' => null, // timestamp

  // craft items (anyagok)
  'mats' => [
    'metal' => 0,
    'alu' => 0,
    'titanium' => 0,
    'crystal' => 0,
    'glass' => 0,
    'plastic' => 0,
  ],

  // kész itemek (inventory) - később részletezhető
  // pl. ['id'=>..., 'name'=>..., 'rarity'=>..., 'qty'=>...]
  'items' => [],
];

/**
 * @return array<string,mixed>
 */
function character_get(): array {
  if (!isset($_SESSION['character']) || !is_array($_SESSION['character'])) {
    $_SESSION['character'] = DEFAULT_CHARACTER;
    $_SESSION['character']['fuel_updated_at'] = time();
  }
  return $_SESSION['character'];
}

/**
 * @param array<string,mixed> $ch
 */
function character_set(array $ch): void {
  $_SESSION['character'] = $ch;
}

/**
 * Fuel regeneráció: belépéskor / akciónál hívd.
 * 1 fuel / 6 perc (10/óra) default.
 */
function character_regen_fuel(float $fuelPerMinute = (1/6)): void {
  $ch = character_get();

  $now = time();
  $last = (int)($ch['fuel_updated_at'] ?? $now);
  $diffSeconds = max(0, $now - $last);
  $diffMinutes = $diffSeconds / 60;

  $grant = (int)floor($diffMinutes * $fuelPerMinute);
  if ($grant > 0) {
    $ch['fuel'] = min((int)$ch['fuel_max'], (int)$ch['fuel'] + $grant);
    $ch['fuel_updated_at'] = $now;
    character_set($ch);
  }
}

/**
 * Biztonságos fuel levonás.
 */
function character_spend_fuel(int $amount): bool {
  $ch = character_get();
  if ((int)$ch['fuel'] < $amount) return false;
  $ch['fuel'] = (int)$ch['fuel'] - $amount;
  character_set($ch);
  return true;
}

/**
 * HP sebzés + "halál" kezelés (MVP: reset fullra).
 * @return bool true = meghalt
 */
function character_apply_damage(int $damage): bool {
  $ch = character_get();
  $ch['hp'] = (int)$ch['hp'] - $damage;

  $died = false;
  if ($ch['hp'] <= 0) {
    $died = true;
    $ch['hp'] = (int)$ch['hp_max']; // respawn
  }

  character_set($ch);
  return $died;
}

function character_add_credits(int $amount): void {
  $ch = character_get();
  $ch['credits'] = (int)$ch['credits'] + $amount;
  character_set($ch);
}

function character_add_xp(int $amount): void {
  $ch = character_get();
  $ch['xp'] = (int)$ch['xp'] + $amount;
  character_set($ch);
}

function character_add_mat(string $slug, int $qty): void {
  $ch = character_get();
  if (!isset($ch['mats'][$slug])) $ch['mats'][$slug] = 0;
  $ch['mats'][$slug] = (int)$ch['mats'][$slug] + $qty;
  character_set($ch);
}