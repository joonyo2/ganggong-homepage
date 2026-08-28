<?php
// 관리자 인증 — 세션 기반. 권한 2단계: super(최고관리자) / staff(운영진)
require_once __DIR__ . '/db.php';

const LOGIN_MAX_FAIL   = 5;    // 이 횟수 넘게 실패하면
const LOGIN_LOCK_MIN   = 15;   // 이 시간(분) 동안 차단
const SESSION_IDLE_MIN = 120;  // 무활동 이 시간(분) 지나면 자동 로그아웃

function admin_session_start(): void {
  if (session_status() === PHP_SESSION_ACTIVE) return;
  session_name('GGADMIN');
  session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']),
  ]);
  session_start();
}

function client_ip(): string {
  return substr($_SERVER['REMOTE_ADDR'] ?? '', 0, 45);
}

// ── 로그인 시도 제한 ───────────────────────────────────────────────────
function login_locked(string $username): bool {
  $n = (int)qv(
    'SELECT COUNT(*) FROM login_attempts
      WHERE success = 0 AND attempted_at > (NOW() - INTERVAL ? MINUTE)
        AND (username = ? OR ip = ?)',
    [LOGIN_LOCK_MIN, $username, client_ip()], 0
  );
  return $n >= LOGIN_MAX_FAIL;
}

function record_attempt(string $username, bool $success): void {
  ex('INSERT INTO login_attempts (username, ip, success) VALUES (?,?,?)',
     [substr($username, 0, 50), client_ip(), $success ? 1 : 0]);
  if ($success) {
    // 성공하면 그 사용자·IP의 실패 기록을 비운다
    ex('DELETE FROM login_attempts WHERE success = 0 AND (username = ? OR ip = ?)',
       [$username, client_ip()]);
  }
}

// ── 로그인 / 로그아웃 ──────────────────────────────────────────────────
/** 성공 시 null, 실패 시 사용자에게 보여줄 오류 메시지 반환 */
function admin_login(string $username, string $password): ?string {
  admin_session_start();

  if (!db_ok()) return 'DB에 연결할 수 없습니다. 설정을 확인해 주세요.';
  if (login_locked($username)) {
    return '로그인 시도가 너무 많습니다. ' . LOGIN_LOCK_MIN . '분 후 다시 시도해 주세요.';
  }

  $u = q1('SELECT * FROM admin_users WHERE username = ? LIMIT 1', [$username]);
  // 계정이 없어도 해시 검증을 한 번 돌려 «있는 계정/없는 계정»의 응답 시간 차이를 줄인다
  $hash = $u['password_hash'] ?? '$2y$12$0000000000000000000000000000000000000000000000000000';
  $ok   = password_verify($password, $hash);

  if (!$u || !$ok || !$u['is_active']) {
    record_attempt($username, false);
    if ($u && $ok && !$u['is_active']) return '비활성화된 계정입니다. 최고관리자에게 문의하세요.';
    return '아이디 또는 비밀번호가 올바르지 않습니다.';
  }

  // 해시 강도가 낮으면 이번 로그인에 맞춰 재해시
  if (password_needs_rehash($u['password_hash'], PASSWORD_BCRYPT, ['cost' => 12])) {
    ex('UPDATE admin_users SET password_hash = ? WHERE id = ?',
       [password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]), $u['id']]);
  }

  session_regenerate_id(true);
  $_SESSION['admin'] = [
    'id'   => (int)$u['id'],
    'username' => $u['username'],
    'name' => $u['name'],
    'role' => $u['role'],
  ];
  $_SESSION['last_seen'] = time();

  ex('UPDATE admin_users SET last_login_at = NOW() WHERE id = ?', [$u['id']]);
  record_attempt($username, true);
  admin_log('login', 'admin_users', $u['username'] . ' 로그인');
  return null;
}

function admin_logout(): void {
  admin_session_start();
  $_SESSION = [];
  if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
  }
  session_destroy();
}

// ── 현재 사용자 ────────────────────────────────────────────────────────
function admin_user(): ?array {
  admin_session_start();
  if (empty($_SESSION['admin'])) return null;

  // 무활동 타임아웃
  if (time() - ($_SESSION['last_seen'] ?? 0) > SESSION_IDLE_MIN * 60) {
    admin_logout();
    return null;
  }
  $_SESSION['last_seen'] = time();
  return $_SESSION['admin'];
}

function is_super(): bool {
  $u = admin_user();
  return $u && $u['role'] === 'super';
}

/** 로그인 필수. 아니면 로그인 화면으로. */
function require_admin(): array {
  $u = admin_user();
  if (!$u) {
    $back = urlencode($_SERVER['REQUEST_URI'] ?? 'index.php');
    header('Location: login.php?next=' . $back);
    exit;
  }
  return $u;
}

/** 최고관리자 전용 화면 보호 */
function require_super(): array {
  $u = require_admin();
  if ($u['role'] !== 'super') {
    http_response_code(403);
    admin_deny('이 기능은 최고관리자만 사용할 수 있습니다.');
  }
  return $u;
}

/** 권한 없음 안내 후 종료 */
function admin_deny(string $msg): void {
  $m = htmlspecialchars($msg, ENT_QUOTES, 'UTF-8');
  echo '<!doctype html><html lang="ko"><head><meta charset="utf-8">'
     . '<meta name="viewport" content="width=device-width,initial-scale=1">'
     . '<title>접근 권한 없음</title>'
     . '<style>body{font-family:system-ui,-apple-system,sans-serif;display:flex;align-items:center;'
     . 'justify-content:center;min-height:100vh;margin:0;background:#f5f7fa;color:#1C2430}'
     . '.b{background:#fff;border:1px solid #E2E7EE;border-radius:12px;padding:44px 40px;text-align:center;max-width:420px}'
     . 'h1{font-size:20px;margin:0 0 10px}p{color:#5A6678;margin:0 0 22px;font-size:15px}'
     . 'a{display:inline-block;background:#0B4DA2;color:#fff;text-decoration:none;padding:10px 22px;border-radius:7px;font-weight:700}</style>'
     . '</head><body><div class="b"><h1>접근 권한이 없습니다</h1><p>' . $m . '</p>'
     . '<a href="index.php">관리자 홈으로</a></div></body></html>';
  exit;
}

// ── CSRF ───────────────────────────────────────────────────────────────
function csrf_token(): string {
  admin_session_start();
  if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
  return $_SESSION['csrf'];
}

function csrf_field(): string {
  return '<input type="hidden" name="csrf" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES) . '">';
}

function csrf_check(): bool {
  admin_session_start();
  return hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '');
}

// ── 활동 로그 ──────────────────────────────────────────────────────────
function admin_log(string $action, ?string $target = null, ?string $summary = null): void {
  $u = $_SESSION['admin'] ?? null;
  ex('INSERT INTO admin_logs (admin_id, action, target, summary, ip) VALUES (?,?,?,?,?)',
     [$u['id'] ?? null, $action, $target, $summary, client_ip()]);
}

// ── 플래시 메시지 ──────────────────────────────────────────────────────
function flash(string $msg, string $type = 'ok'): void {
  admin_session_start();
  $_SESSION['flash'][] = ['type' => $type, 'msg' => $msg];
}

function flash_pull(): array {
  admin_session_start();
  $f = $_SESSION['flash'] ?? [];
  unset($_SESSION['flash']);
  return $f;
}
