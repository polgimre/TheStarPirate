<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

require_once __DIR__ . '/../config/db.php';

function auth_user_id(): ?int {
  return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
}

function require_login(): void {
  if (!auth_user_id()) {
    header('Location: /login.php');
    exit;
  }
}

function auth_login(string $username, string $password): bool {
  global $pdo;

  $st = $pdo->prepare("SELECT id, pass_hash FROM users WHERE username = ? LIMIT 1");
  $st->execute([$username]);
  $u = $st->fetch();

  if (!$u || !password_verify($password, $u['pass_hash'])) {
    return false;
  }

  $_SESSION['user_id'] = (int)$u['id'];
  return true;
}

function auth_register(string $username, ?string $email, string $password): array {
  global $pdo;

  $username = trim($username);
  $email = $email ? trim($email) : null;

  if ($username === '' || strlen($username) < 3) {
    return ['ok'=>false, 'error'=>'Username min. 3 characters.'];
  }
  if (strlen($password) < 6) {
    return ['ok'=>false, 'error'=>'Password min. 6 characters.'];
  }

  $passHash = password_hash($password, PASSWORD_DEFAULT);

  try {
    $pdo->beginTransaction();

    $st = $pdo->prepare("INSERT INTO users (username, email, pass_hash) VALUES (?, ?, ?)");
    $st->execute([$username, $email, $passHash]);

    $userId = (int)$pdo->lastInsertId();

    // alap stats
    $pdo->prepare("INSERT INTO user_stats (user_id) VALUES (?)")->execute([$userId]);

    $pdo->commit();

    $_SESSION['user_id'] = $userId;
    return ['ok'=>true];

  } catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();

    // duplikált név/email
    return ['ok'=>false, 'error'=>' Username or email already exists.'];
  }
}

function auth_logout(): void {
  $_SESSION = [];
  if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
  }
  session_destroy();
}