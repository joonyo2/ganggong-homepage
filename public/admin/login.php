<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/icons.php';

// 이미 로그인 상태면 바로 통과
if (admin_user()) { header('Location: index.php'); exit; }

$err  = '';
$next = $_GET['next'] ?? $_POST['next'] ?? 'index.php';
// 오픈 리다이렉트 방지 — 같은 사이트 경로만 허용
if (!preg_match('#^[a-zA-Z0-9_\-./?=&%]+$#', $next) || str_starts_with($next, '//')) {
  $next = 'index.php';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check()) {
    $err = '보안 토큰이 유효하지 않습니다. 다시 시도해 주세요.';
  } else {
    $err = admin_login(trim($_POST['username'] ?? ''), $_POST['password'] ?? '') ?? '';
    if (!$err) { header('Location: ' . $next); exit; }
  }
}

// 계정이 하나도 없으면 최초 설치 안내
$noAccount = db_ok() && (int)qv('SELECT COUNT(*) FROM admin_users', [], 0) === 0;
?><!doctype html>
<html lang="ko">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>관리자 로그인 | 강공회</title>
<meta name="robots" content="noindex,nofollow">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/static/pretendard.min.css">
<link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="login-wrap">
  <div class="login-box">
    <div class="login-brand">
      <div class="m">강공</div>
      <h1>(사)충남강공협회</h1>
      <p>홈페이지 관리자</p>
    </div>

    <?php if ($err): ?><div class="login-err"><?= h($err) ?></div><?php endif; ?>

    <?php if ($noAccount): ?>
      <div class="login-err" style="background:#FFF3E0;border-color:#f0d4a8;color:#8a5200">
        관리자 계정이 아직 없습니다. <a href="../install.php" style="color:#8a5200;text-decoration:underline">설치 페이지</a>에서 먼저 계정을 만들어 주세요.
      </div>
    <?php endif; ?>

    <form method="post" novalidate>
      <?= csrf_field() ?>
      <input type="hidden" name="next" value="<?= h($next) ?>">
      <div class="fld">
        <label for="username">아이디</label>
        <input type="text" id="username" name="username" autocomplete="username" autofocus required
               value="<?= h($_POST['username'] ?? '') ?>">
      </div>
      <div class="fld">
        <label for="password">비밀번호</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required>
      </div>
      <button type="submit" class="btn btn-pri">로그인</button>
    </form>

    <div class="login-foot"><a href="../index.php">← 홈페이지로 돌아가기</a></div>
  </div>
</div>
</body>
</html>
