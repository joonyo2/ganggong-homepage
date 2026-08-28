<?php
// DB 접근 계층 — PDO 단일 커넥션 + 짧은 헬퍼.
// DB가 없거나 죽어도 공개 페이지는 «정적 기본값»으로 계속 뜬다 (db_ok() 로 판별).

date_default_timezone_set('Asia/Seoul');

/** HTML 이스케이프 — 공개·관리자 양쪽에서 쓴다 */
if (!function_exists('h')) {
  function h(?string $v): string {
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
  }
}

function config(?string $key = null) {
  static $cfg = null;
  if ($cfg === null) {
    $path = dirname(__DIR__) . '/config.php';
    $cfg  = is_file($path) ? require $path : [];
  }
  if ($key === null) return $cfg;
  return $cfg[$key] ?? null;
}

/** 실패해도 예외를 밖으로 던지지 않는다. 실패 시 null. */
function db(): ?PDO {
  static $pdo = null, $tried = false;
  if ($tried) return $pdo;
  $tried = true;

  $c = config('db');
  if (!$c) return null;

  $dsn = "mysql:host={$c['host']};dbname={$c['name']};charset=" . ($c['charset'] ?? 'utf8mb4');
  try {
    $pdo = new PDO($dsn, $c['user'], $c['pass'], [
      PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    $pdo->exec("SET time_zone = '+09:00'");
  } catch (PDOException $e) {
    error_log('[ganggong] DB 연결 실패: ' . $e->getMessage());
    $pdo = null;
  }
  return $pdo;
}

function db_ok(): bool { return db() !== null; }

/** SELECT 여러 행. DB 없으면 빈 배열. */
function q(string $sql, array $params = []): array {
  $pdo = db();
  if (!$pdo) return [];
  try {
    $st = $pdo->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
  } catch (PDOException $e) {
    error_log('[ganggong] 쿼리 실패: ' . $e->getMessage() . ' — ' . $sql);
    return [];
  }
}

/** SELECT 한 행. 없으면 null. */
function q1(string $sql, array $params = []): ?array {
  $rows = q($sql, $params);
  return $rows[0] ?? null;
}

/** SELECT 한 값. */
function qv(string $sql, array $params = [], $default = null) {
  $row = q1($sql, $params);
  return $row ? reset($row) : $default;
}

/** INSERT/UPDATE/DELETE. 성공 시 영향 행 수, 실패 시 false. */
function ex(string $sql, array $params = []) {
  $pdo = db();
  if (!$pdo) return false;
  try {
    $st = $pdo->prepare($sql);
    $st->execute($params);
    return $st->rowCount();
  } catch (PDOException $e) {
    error_log('[ganggong] 실행 실패: ' . $e->getMessage() . ' — ' . $sql);
    return false;
  }
}

function last_id(): int {
  $pdo = db();
  return $pdo ? (int)$pdo->lastInsertId() : 0;
}

// ── 사이트 설정 ────────────────────────────────────────────────────────
/**
 * 설정값 조회. DB가 없으면 nav.php 의 정적 $SITE 값으로 자동 대체된다.
 * 페이지가 «DB 때문에» 깨지지 않게 하는 것이 목적.
 */
function setting(string $key, string $default = ''): string {
  static $cache = null;
  if ($cache === null) {
    $cache = [];
    foreach (q('SELECT setting_key, setting_value FROM site_settings') as $r) {
      $cache[$r['setting_key']] = (string)$r['setting_value'];
    }
  }
  if (isset($cache[$key]) && $cache[$key] !== '') return $cache[$key];
  return $default;
}

/** 관리자 화면용 — 라벨·정렬 포함 전체 설정 */
function settings_all(): array {
  return q('SELECT * FROM site_settings ORDER BY display_order, setting_key');
}

// ── 반복 목록 ──────────────────────────────────────────────────────────
/** list_items 조회. $fallback 은 DB가 비었을 때 그대로 반환. */
function items(string $type, array $fallback = []): array {
  $rows = q(
    'SELECT * FROM list_items WHERE list_type = ? AND is_active = 1 ORDER BY display_order, id',
    [$type]
  );
  return $rows ?: $fallback;
}

/** group_key 로 묶어서 반환 (연혁의 연도 등). 그룹 순서는 첫 항목의 display_order 기준. */
function items_grouped(string $type): array {
  $out = [];
  foreach (items($type) as $r) {
    $out[$r['group_key'] ?? ''][] = $r;
  }
  return $out;
}

/** metadata JSON 디코드 (없으면 빈 배열) */
function meta(array $row): array {
  if (empty($row['metadata'])) return [];
  $d = json_decode($row['metadata'], true);
  return is_array($d) ? $d : [];
}
