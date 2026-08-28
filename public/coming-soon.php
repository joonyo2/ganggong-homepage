<?php
// 구 URL 호환 + 미구현 메뉴 안내 페이지.
// 구 링크(coming-soon.php?menu=slug)로 들어온 방문자는 실제 페이지가 있으면 그쪽으로 보낸다.
require_once __DIR__ . '/includes/nav.php';

$slug = isset($_GET['menu']) ? preg_replace('/[^a-z0-9\-]/i', '', $_GET['menu']) : '';
$m    = $slug ? find_menu($MENU, $slug) : null;

if ($m) {
  header('Location: ' . $m['url'], true, 301);
  exit;
}

// 구 슬러그 → 신규 페이지 매핑 (2026-06 버전 메뉴 호환)
$LEGACY = [
  'join'             => 'join-guide.php',
  'inquiry'          => 'join-contact.php',
  'members'          => 'join-guide.php',
  'partners'         => 'index.php#partners',
  'industry-academy' => 'about-vision.php',
  'overseas'         => 'activity-committee.php',
  'achievements'     => 'about-history.php',
  'ceo-academy'      => 'activity-education.php',
  'friday-network'   => 'activity-network.php',
  'volunteer'        => 'activity-volunteer.php',
  'seminar'          => 'activity-education.php',
  'dreamfair'        => 'news-gallery.php',
  'awards'           => 'about-history.php',
  'press'            => 'news-notices.php',
  'faq'              => 'join-contact.php',
];
if (isset($LEGACY[$slug])) {
  header('Location: ' . $LEGACY[$slug], true, 301);
  exit;
}

$pageTitle = '페이지를 찾을 수 없습니다 | ' . $SITE['name_short'];
$pageDesc  = '요청하신 페이지를 찾을 수 없습니다.';
http_response_code(404);
require __DIR__ . '/includes/header.php';
?>

<section class="coming">
  <div class="coming-box">
    <div class="coming-icon"><?= icon('search', 54) ?></div>
    <div class="coming-eyebrow">PAGE NOT FOUND</div>
    <h1>페이지를 찾을 수 없습니다</h1>
    <p>
      요청하신 주소가 변경되었거나 존재하지 않습니다.<br>
      아래 버튼으로 이동해 주세요.
    </p>
    <div class="actions">
      <a href="index.php" class="btn btn-back">홈으로 돌아가기</a>
      <a href="join-contact.php" class="btn btn-ghost">문의하기</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
