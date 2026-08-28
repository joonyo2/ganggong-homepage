<?php
/**
 * 최초 1회 설치 마법사.
 *  1단계 — DB 접속 정보 입력 → 연결 확인 후 config.php 생성
 *  2단계 — 테이블 생성 + 초기 데이터 투입
 *  3단계 — 최고관리자 계정 생성
 *
 * ⚠️ 설치가 끝나면 이 파일을 반드시 서버에서 삭제한다 (마지막 화면에서 안내).
 */
session_start();
date_default_timezone_set('Asia/Seoul');

const ROOT = __DIR__;
$CONFIG_PATH = ROOT . '/config.php';
// sql 폴더 위치는 배포 형태마다 다르다.
// 로컬: 프로젝트/sql   ·   서버: 웹루트 안 sql (.htaccess 로 접근 차단)
$SQL_DIR = null;
foreach ([dirname(ROOT) . '/sql', ROOT . '/sql'] as $cand) {
  if (is_file($cand . '/001_schema.sql')) { $SQL_DIR = $cand; break; }
}

function hh(?string $v): string { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }

function pdo_from(array $c, bool $withDb = true): PDO {
  $dsn = "mysql:host={$c['host']}" . ($withDb ? ";dbname={$c['name']}" : '') . ';charset=utf8mb4';
  return new PDO($dsn, $c['user'], $c['pass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
}

/** 세미콜론 단위 실행 — 주석/문자열 안의 세미콜론을 건드리지 않는다 */
function run_sql(PDO $pdo, string $sql): int {
  $len = strlen($sql);
  $stmt = '';
  $n = 0;
  $inS = $inD = $inLine = $inBlock = false;

  for ($i = 0; $i < $len; $i++) {
    $ch   = $sql[$i];
    $next = $sql[$i + 1] ?? '';

    if ($inLine)  { $stmt .= $ch; if ($ch === "\n") $inLine = false; continue; }
    if ($inBlock) { $stmt .= $ch; if ($ch === '*' && $next === '/') { $stmt .= $next; $i++; $inBlock = false; } continue; }
    if ($inS)     { $stmt .= $ch; if ($ch === '\\') { $stmt .= $next; $i++; } elseif ($ch === "'") $inS = false; continue; }
    if ($inD)     { $stmt .= $ch; if ($ch === '\\') { $stmt .= $next; $i++; } elseif ($ch === '"') $inD = false; continue; }

    if ($ch === '-' && $next === '-') { $inLine  = true; $stmt .= $ch; continue; }
    if ($ch === '/' && $next === '*') { $inBlock = true; $stmt .= $ch; continue; }
    if ($ch === "'") { $inS = true; $stmt .= $ch; continue; }
    if ($ch === '"') { $inD = true; $stmt .= $ch; continue; }

    if ($ch === ';') {
      if (trim($stmt) !== '') { $pdo->exec($stmt); $n++; }
      $stmt = '';
      continue;
    }
    $stmt .= $ch;
  }
  if (trim($stmt) !== '') { $pdo->exec($stmt); $n++; }
  return $n;
}

// ── 이미 설치가 끝났는지 ───────────────────────────────────────────────
$installed = false;
if (is_file($CONFIG_PATH)) {
  try {
    $cfg = require $CONFIG_PATH;
    $pdo = pdo_from($cfg['db']);
    $installed = (int)$pdo->query('SELECT COUNT(*) FROM admin_users')->fetchColumn() > 0;
  } catch (Throwable $e) { /* 설정은 있으나 미완 — 계속 진행 */ }
}

$step   = (int)($_GET['step'] ?? ($installed ? 9 : 1));
$errors = [];
$okMsg  = '';

// ── 1단계: DB 접속 정보 ────────────────────────────────────────────────
if ($step === 1 && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $c = [
    'host' => trim($_POST['host'] ?? 'localhost'),
    'name' => trim($_POST['name'] ?? ''),
    'user' => trim($_POST['user'] ?? ''),
    'pass' => $_POST['pass'] ?? '',
    'charset' => 'utf8mb4',
  ];
  $base = rtrim(trim($_POST['base_url'] ?? ''), '/');

  if ($c['name'] === '' || $c['user'] === '') {
    $errors[] = 'DB 이름과 사용자를 입력해 주세요.';
  } else {
    try {
      pdo_from($c);   // 연결 확인
      $php = "<?php\n// 설치 마법사가 생성함 — " . date('Y-m-d H:i') . "\nreturn "
           . var_export(['db' => $c, 'base_url' => $base, 'debug' => false], true) . ";\n";
      if (@file_put_contents($CONFIG_PATH, $php) === false) {
        $errors[] = 'config.php 를 쓸 수 없습니다. public 폴더에 쓰기 권한이 있는지 확인해 주세요.';
      } else {
        @chmod($CONFIG_PATH, 0600);
        header('Location: install.php?step=2'); exit;
      }
    } catch (PDOException $e) {
      $errors[] = 'DB 연결 실패 — ' . $e->getMessage();
    }
  }
}

// ── 2단계: 테이블 + 초기 데이터 ────────────────────────────────────────
if ($step === 2 && $_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $cfg = require $CONFIG_PATH;
    $pdo = pdo_from($cfg['db']);

    if (!$SQL_DIR) throw new RuntimeException(
      'sql/001_schema.sql 을 찾을 수 없습니다. sql 폴더가 함께 업로드되었는지 확인해 주세요.');
    $schema = @file_get_contents($SQL_DIR . '/001_schema.sql');
    if ($schema === false) throw new RuntimeException('sql/001_schema.sql 을 읽을 수 없습니다.');
    run_sql($pdo, $schema);

    // 초기 데이터는 이미 들어있으면 건너뛴다 (재실행해도 중복되지 않게)
    $seeded = (int)$pdo->query('SELECT COUNT(*) FROM site_settings')->fetchColumn() > 0;
    if (!$seeded && !empty($_POST['seed'])) {
      $seed = @file_get_contents($SQL_DIR . '/002_seed.sql');
      if ($seed !== false) run_sql($pdo, $seed);
    }
    header('Location: install.php?step=3'); exit;
  } catch (Throwable $e) {
    $errors[] = '테이블 생성 실패 — ' . $e->getMessage();
  }
}

// ── 3단계: 최고관리자 계정 ─────────────────────────────────────────────
if ($step === 3 && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $name     = trim($_POST['name'] ?? '');
  $pw       = $_POST['password'] ?? '';
  $pw2      = $_POST['password2'] ?? '';

  if (!preg_match('/^[a-zA-Z0-9_]{4,20}$/', $username)) $errors[] = '아이디는 영문·숫자·밑줄 4~20자로 입력해 주세요.';
  if ($name === '')            $errors[] = '이름을 입력해 주세요.';
  if (mb_strlen($pw) < 8)      $errors[] = '비밀번호는 8자 이상이어야 합니다.';
  if ($pw !== $pw2)            $errors[] = '비밀번호 확인이 일치하지 않습니다.';

  if (!$errors) {
    try {
      $cfg = require $CONFIG_PATH;
      $pdo = pdo_from($cfg['db']);
      $st = $pdo->prepare(
        'INSERT INTO admin_users (username, password_hash, name, role) VALUES (?,?,?,\'super\')'
      );
      $st->execute([$username, password_hash($pw, PASSWORD_BCRYPT, ['cost' => 12]), $name]);
      header('Location: install.php?step=4'); exit;
    } catch (PDOException $e) {
      $errors[] = str_contains($e->getMessage(), 'Duplicate')
        ? '이미 존재하는 아이디입니다.'
        : '계정 생성 실패 — ' . $e->getMessage();
    }
  }
}
?><!doctype html>
<html lang="ko">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>설치 | 강공회 홈페이지</title>
<meta name="robots" content="noindex,nofollow">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/static/pretendard.min.css">
<link rel="stylesheet" href="admin/admin.css">
<style>
  .inst{max-width:560px;margin:44px auto;padding:0 20px}
  .steps{display:flex;gap:8px;margin-bottom:24px}
  .steps div{flex:1;text-align:center;font-size:12.5px;font-weight:700;color:#5A6678;padding:9px 4px;border-radius:7px;background:#fff;border:1px solid #E2E7EE}
  .steps div.on{background:#0B4DA2;border-color:#0B4DA2;color:#fff}
  .steps div.done{background:#EAF7EE;border-color:#bfe3cc;color:#1E7B44}
  .inst h1{font-size:24px;font-weight:800;color:#073876;margin-bottom:6px}
  .inst .lead{color:#5A6678;font-size:14.5px;margin-bottom:22px}
  .warnbox{background:#FFF3E0;border:1px solid #f0d4a8;color:#8a5200;border-radius:9px;padding:14px 18px;font-size:14px;margin-top:18px;line-height:1.7}
  .okbox{background:#EAF7EE;border:1px solid #bfe3cc;color:#166b39;border-radius:9px;padding:14px 18px;font-size:14px;margin-bottom:18px}
  code{background:#eef1f5;padding:2px 7px;border-radius:4px;font-size:13px}
</style>
</head>
<body style="background:#F5F7FA">
<div class="inst">

  <div class="steps">
    <?php foreach ([1=>'DB 연결', 2=>'테이블 생성', 3=>'관리자 계정', 4=>'완료'] as $i => $label): ?>
      <div class="<?= $step === $i ? 'on' : ($step > $i ? 'done' : '') ?>"><?= $i ?>. <?= $label ?></div>
    <?php endforeach; ?>
  </div>

  <div class="card"><div class="card-b">

  <?php if ($errors): ?>
    <div class="flash flash-err" style="margin-bottom:18px">
      <?php foreach ($errors as $e): ?><div><?= hh($e) ?></div><?php endforeach; ?>
    </div>
  <?php endif; ?>

  <?php if ($step === 9): ?>
    <h1>이미 설치되어 있습니다</h1>
    <p class="lead">관리자 계정이 이미 만들어져 있어 설치를 다시 진행하지 않습니다.</p>
    <div class="warnbox">
      보안을 위해 서버에서 <code>install.php</code> 파일을 삭제해 주세요.
    </div>
    <div class="form-actions"><a href="admin/login.php" class="btn btn-pri">관리자 로그인</a></div>

  <?php elseif ($step === 1): ?>
    <h1>1. DB 연결 설정</h1>
    <p class="lead">호스팅에서 발급받은 MySQL(MariaDB) 접속 정보를 입력해 주세요. 입력값은 서버의 <code>config.php</code> 에만 저장됩니다.</p>
    <form method="post">
      <div class="fld"><label for="host">DB 호스트</label>
        <input type="text" id="host" name="host" value="<?= hh($_POST['host'] ?? 'localhost') ?>"></div>
      <div class="fld" style="margin-top:14px"><label for="name">DB 이름 <span class="req">*</span></label>
        <input type="text" id="name" name="name" value="<?= hh($_POST['name'] ?? '') ?>" required>
        <span class="hint">닷홈은 보통 계정 아이디와 같습니다.</span></div>
      <div class="fld" style="margin-top:14px"><label for="user">DB 사용자 <span class="req">*</span></label>
        <input type="text" id="user" name="user" value="<?= hh($_POST['user'] ?? '') ?>" required></div>
      <div class="fld" style="margin-top:14px"><label for="pass">DB 비밀번호</label>
        <input type="password" id="pass" name="pass"></div>
      <div class="fld" style="margin-top:14px"><label for="base_url">사이트 경로</label>
        <input type="text" id="base_url" name="base_url" value="<?= hh($_POST['base_url'] ?? '') ?>" placeholder="/php/ganggong">
        <span class="hint">도메인 바로 아래에 두면 비워둡니다. 하위 폴더면 <code>/php/ganggong</code> 형태로.</span></div>
      <div class="form-actions"><button class="btn btn-pri">연결 확인 후 다음</button></div>
    </form>

  <?php elseif ($step === 2): ?>
    <h1>2. 테이블 생성</h1>
    <p class="lead">DB 연결에 성공했습니다. 이제 홈페이지가 사용할 테이블을 만듭니다.</p>
    <form method="post">
      <div class="fld fld-chk">
        <input type="checkbox" id="seed" name="seed" value="1" checked>
        <label for="seed">초기 데이터도 함께 넣기 (연혁·임원·위원회·공지 등 현재 홈페이지 내용)</label>
      </div>
      <div class="form-actions"><button class="btn btn-pri">테이블 만들기</button></div>
    </form>

  <?php elseif ($step === 3): ?>
    <h1>3. 최고관리자 계정</h1>
    <p class="lead">사이트 전체를 관리할 최고관리자 계정을 만듭니다. 운영진 계정은 로그인 후 추가할 수 있습니다.</p>
    <form method="post">
      <div class="fld"><label for="username">아이디 <span class="req">*</span></label>
        <input type="text" id="username" name="username" value="<?= hh($_POST['username'] ?? '') ?>" required>
        <span class="hint">영문·숫자·밑줄 4~20자</span></div>
      <div class="fld" style="margin-top:14px"><label for="name">이름 <span class="req">*</span></label>
        <input type="text" id="name" name="name" value="<?= hh($_POST['name'] ?? '') ?>" required></div>
      <div class="fld" style="margin-top:14px"><label for="password">비밀번호 <span class="req">*</span></label>
        <input type="password" id="password" name="password" required>
        <span class="hint">8자 이상</span></div>
      <div class="fld" style="margin-top:14px"><label for="password2">비밀번호 확인 <span class="req">*</span></label>
        <input type="password" id="password2" name="password2" required></div>
      <div class="form-actions"><button class="btn btn-pri">계정 만들기</button></div>
    </form>

  <?php elseif ($step === 4): ?>
    <div class="okbox">설치가 완료되었습니다.</div>
    <h1>4. 설치 완료</h1>
    <p class="lead">이제 관리자 콘솔에 로그인해 공지사항·갤러리·자료실·페이지 내용을 직접 관리할 수 있습니다.</p>
    <div class="warnbox">
      <strong><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-3px;margin-right:5px"><path d="M12 4.8 21 19.5H3z"/><path d="M12 10v4"/><circle cx="12" cy="16.8" r=".9" fill="currentColor" stroke="none"/></svg>마지막으로 꼭 해주세요</strong><br>
      보안을 위해 서버에서 <code>install.php</code> 파일을 <strong>삭제</strong>해 주세요.
      이 파일이 남아 있으면 누구나 설치 화면에 접근할 수 있습니다.
    </div>
    <div class="form-actions">
      <a href="admin/login.php" class="btn btn-pri">관리자 로그인</a>
      <a href="index.php" class="btn btn-gho">홈페이지 보기</a>
    </div>
  <?php endif; ?>

  </div></div>
</div>
</body>
</html>
