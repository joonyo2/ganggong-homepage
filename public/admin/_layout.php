<?php
// 관리자 화면 공통 레이아웃 (상단) — 사이드바 + 헤더
// 사용: $ADMIN_TITLE·$ADMIN_NAV 를 정하고 require, 끝에 _layout-foot.php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/icons.php';  // icon() — 관리자도 같은 아이콘 세트를 쓴다
$me = require_admin();

$ADMIN_TITLE = $ADMIN_TITLE ?? '관리자';
$ADMIN_NAV   = $ADMIN_NAV   ?? '';

// 미처리 건수 뱃지
$badgeApp = (int)qv("SELECT COUNT(*) FROM applications WHERE status = 'new'", [], 0);
$badgeInq = (int)qv("SELECT COUNT(*) FROM inquiries WHERE status = 'new'", [], 0);

$NAV = [
  ['key'=>'dashboard','url'=>'index.php',       'ico'=>'home','name'=>'대시보드',      'badge'=>0,         'super'=>false],
  ['key'=>'apps',     'url'=>'applications.php','ico'=>'signature','name'=>'가입신청 관리', 'badge'=>$badgeApp, 'super'=>false],
  ['key'=>'inq',      'url'=>'inquiries.php',   'ico'=>'mail','name'=>'문의 관리',     'badge'=>$badgeInq, 'super'=>false],
  ['key'=>'notices',  'url'=>'notices.php',     'ico'=>'megaphone','name'=>'공지사항',      'badge'=>0,         'super'=>false],
  ['key'=>'gallery',  'url'=>'gallery.php',     'ico'=>'image','name'=>'갤러리',        'badge'=>0,         'super'=>false],
  ['key'=>'resources','url'=>'resources.php',   'ico'=>'folder','name'=>'자료실',        'badge'=>0,         'super'=>false],
  ['key'=>'lists',    'url'=>'lists.php',       'ico'=>'list','name'=>'페이지 목록 관리','badge'=>0,        'super'=>false],
  ['key'=>'settings', 'url'=>'settings.php',    'ico'=>'gear','name'=>'사이트 설정',   'badge'=>0,         'super'=>true],
  ['key'=>'users',    'url'=>'users.php',       'ico'=>'user','name'=>'관리자 계정',   'badge'=>0,         'super'=>true],
  ['key'=>'logs',     'url'=>'logs.php',        'ico'=>'document','name'=>'활동 기록',     'badge'=>0,         'super'=>true],
];
?><!doctype html>
<html lang="ko">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= h($ADMIN_TITLE) ?> | 강공회 관리자</title>
<meta name="robots" content="noindex,nofollow">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/static/pretendard.min.css">
<link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="wrap">

  <aside class="side">
    <a class="side-brand" href="index.php">
      <span class="sb-mark">강공</span>
      <span class="sb-txt"><strong>강공회 관리자</strong><span>Admin Console</span></span>
    </a>
    <nav class="side-nav">
      <?php foreach ($NAV as $n):
        if ($n['super'] && $me['role'] !== 'super') continue; ?>
        <a href="<?= h($n['url']) ?>" class="<?= $ADMIN_NAV === $n['key'] ? 'on' : '' ?>">
          <span class="sn-ico"><?= icon($n['ico'], 18) ?></span>
          <span class="sn-name"><?= h($n['name']) ?></span>
          <?php if ($n['badge'] > 0): ?><span class="sn-badge"><?= $n['badge'] ?></span><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </nav>
    <div class="side-foot">
      <a href="../index.php" target="_blank" rel="noopener"><?= icon('globe', 16) ?><span>홈페이지 보기</span></a>
    </div>
  </aside>

  <div class="main">
    <header class="top">
      <h1><?= h($ADMIN_TITLE) ?></h1>
      <div class="top-right">
        <span class="who">
          <strong><?= h($me['name']) ?></strong>
          <span class="role role-<?= h($me['role']) ?>"><?= $me['role'] === 'super' ? '최고관리자' : '운영진' ?></span>
        </span>
        <a href="password.php" class="tbtn">비밀번호 변경</a>
        <a href="logout.php" class="tbtn tbtn-out">로그아웃</a>
      </div>
    </header>

    <div class="body">
      <?php foreach (flash_pull() as $f): ?>
        <div class="flash flash-<?= h($f['type']) ?>"><?= h($f['msg']) ?></div>
      <?php endforeach; ?>
