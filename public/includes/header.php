<?php
require_once __DIR__ . '/nav.php';
$pageTitle = $pageTitle ?? '(사)충남강공협회 — 충남 강하게공부하는기업인협회';
$pageDesc  = $pageDesc  ?? '생존의 연대를 넘어 성장의 꽃을 피우는 동행. (사)충남 강하게공부하는기업인협회 공식 홈페이지.';
$activeTop = $activeTop ?? '';
?><!doctype html>
<html lang="ko">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= h($pageTitle) ?></title>
<meta name="description" content="<?= h($pageDesc) ?>">
<link rel="preconnect" href="https://cdn.jsdelivr.net">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/static/pretendard.min.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Top utility bar -->
<div class="topbar">
  <div class="container topbar-inner">
    <span class="topbar-tagline"><?= h($SITE['slogan']) ?></span>
    <ul class="topbar-links">
      <li><a href="join-guide.php">회원가입</a></li>
      <li><a href="join-contact.php">문의하기</a></li>
      <li><a href="about-location.php">오시는 길</a></li>
    </ul>
  </div>
</div>

<!-- Main header -->
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="index.php" aria-label="<?= h($SITE['name_short']) ?> 홈">
      <span class="brand-mark">강공</span>
      <span class="brand-names">
        <span class="ko"><?= h($SITE['name_short']) ?></span>
        <span class="sub">충남 강하게공부하는기업인협회</span>
      </span>
    </a>

    <button class="nav-toggle" aria-label="메뉴 열기" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>

    <nav class="main-nav" aria-label="주 메뉴">
      <ul class="nav-list">
        <?php foreach ($MENU as $topSlug => $top):
          $first = reset($top['sub']); ?>
          <li class="nav-item<?= $activeTop === $topSlug ? ' active' : '' ?>">
            <a href="<?= h($first['url']) ?>" class="nav-link"><?= h($top['name']) ?></a>
            <ul class="dropdown">
              <?php foreach ($top['sub'] as $slug => $item): ?>
                <li><a href="<?= h($item['url']) ?>"><?= h($item['name']) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </div>
</header>
<main>
