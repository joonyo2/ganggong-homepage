<?php
// 서브페이지 공통 골격 (상단) — 페이지 배너 + 브레드크럼 + 좌측 LNB
//
// 사용법: 각 페이지 파일에서
//   1) $PAGE_SLUG 를 정하고 includes/subpage.php 를 require
//   2) 본문 마크업 작성
//   3) 마지막에 includes/subpage-foot.php 를 require

require_once __DIR__ . '/nav.php';

$__m = find_menu($MENU, $PAGE_SLUG ?? '');
if (!$__m) { header('Location: index.php'); exit; }

$activeTop = $__m['top'];
$pageTitle = $__m['name'] . ' | ' . $__m['topName'] . ' | ' . $SITE['name_short'];
$pageDesc  = $pageDesc ?? ($__m['topName'] . ' — ' . $__m['name'] . ' | ' . $SITE['name_full']);

require __DIR__ . '/header.php';
?>

<!-- 페이지 배너 -->
<section class="page-hero page-hero-<?= h($activeTop) ?>">
  <div class="container">
    <div class="ph-kicker"><?= h($__m['topName']) ?></div>
    <h1><?= h($__m['name']) ?></h1>
    <p class="ph-desc"><?= h($__m['topDesc']) ?></p>
  </div>
</section>

<!-- 브레드크럼 -->
<nav class="crumb" aria-label="현재 위치">
  <div class="container crumb-inner">
    <a href="index.php" class="crumb-home">홈</a>
    <span class="crumb-sep">›</span>
    <span><?= h($__m['topName']) ?></span>
    <span class="crumb-sep">›</span>
    <strong><?= h($__m['name']) ?></strong>
  </div>
</nav>

<div class="container sub-wrap">

  <!-- 좌측 LNB -->
  <aside class="lnb" aria-label="<?= h($__m['topName']) ?> 하위 메뉴">
    <div class="lnb-head"><?= h($__m['topName']) ?></div>
    <ul class="lnb-list">
      <?php foreach ($MENU[$activeTop]['sub'] as $slug => $item): ?>
        <li>
          <a href="<?= h($item['url']) ?>"<?= $slug === $PAGE_SLUG ? ' class="on" aria-current="page"' : '' ?>>
            <?= h($item['name']) ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
    <div class="lnb-contact">
      <div class="lnb-contact-h">사무국 문의</div>
      <div class="lnb-tel"><?= h($SITE['tel']) ?></div>
      <div class="lnb-sub">평일 09:00 ~ 18:00</div>
      <a href="join-contact.php" class="lnb-btn">문의하기</a>
    </div>
  </aside>

  <!-- 본문 -->
  <div class="sub-body">
    <h2 class="sub-title"><?= h($__m['name']) ?></h2>
