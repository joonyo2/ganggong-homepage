<?php
$PAGE_SLUG = 'location';
$pageDesc  = '(사)충남강공협회 사무국 오시는 길 — 충남 아산시 탕정면 선문로 221번길 70, 글로컬산학협력관 119호.';
require __DIR__ . '/includes/subpage.php';
?>

<div class="map-box">
  <iframe
    src="https://maps.google.com/maps?q=%EC%84%A0%EB%AC%B8%EB%8C%80%ED%95%99%EA%B5%90%20%EA%B8%80%EB%A1%9C%EC%BB%AC%EC%82%B0%ED%95%99%ED%98%91%EB%A0%A5%EA%B4%80&output=embed&hl=ko"
    title="(사)충남강공협회 사무국 위치 지도"
    loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>

<h3 class="block-title">사무국 안내</h3>
<table class="tbl">
  <tbody>
    <tr><th>주소</th><td><?= h($SITE['addr']) ?><br><span class="muted">선문대학교 아산캠퍼스 내</span></td></tr>
    <tr><th>전화</th><td><?= h($SITE['tel']) ?></td></tr>
    <tr><th>팩스</th><td><?= h($SITE['fax']) ?></td></tr>
    <tr><th>휴대전화</th><td><?= h($SITE['mobile']) ?> (사무총장)</td></tr>
    <tr><th>이메일</th><td><a href="mailto:<?= h($SITE['email']) ?>"><?= h($SITE['email']) ?></a></td></tr>
    <tr><th>운영시간</th><td><?= h($SITE['office_hours']) ?></td></tr>
  </tbody>
</table>

<h3 class="block-title">교통편</h3>
<div class="way-grid">
  <div class="way-card">
    <div class="way-ico"><?= icon('train', 28) ?></div>
    <div class="way-h">KTX · 수도권전철</div>
    <p>
      KTX 천안아산역 / 수도권전철 1호선 아산역 하차 후 택시 약 10분.
      선문대학교 아산캠퍼스 방면.
    </p>
  </div>
  <div class="way-card">
    <div class="way-ico"><?= icon('bus', 28) ?></div>
    <div class="way-h">버스</div>
    <p>
      천안·아산 시내버스 선문대학교 정류장 하차,
      캠퍼스 내 글로컬산학협력관까지 도보 이동.
    </p>
  </div>
  <div class="way-card">
    <div class="way-ico"><?= icon('car', 28) ?></div>
    <div class="way-h">자가용</div>
    <p>
      내비게이션에 <strong>「선문대학교 글로컬산학협력관」</strong> 검색.
      캠퍼스 내 방문객 주차장 이용 가능.
    </p>
  </div>
</div>

<div class="page-cta">
  <div class="page-cta-text">
    <h3>방문 전 사무국으로 연락 주시기 바랍니다</h3>
    <p>협회 사무국 <?= h($SITE['tel']) ?> · <?= h($SITE['email']) ?></p>
  </div>
  <a href="join-contact.php" class="btn btn-gold">문의하기</a>
</div>

<?php require __DIR__ . '/includes/subpage-foot.php'; ?>
