<?php
$PAGE_SLUG = 'vision';
$pageDesc  = 'VISION 배움과 실천으로 함께 성장하는 강한 기업인 공동체. (사)충남강공협회 설립목적·비전·핵심가치.';
require __DIR__ . '/includes/subpage.php';
?>

<!-- VISION -->
<div class="vm-block vm-vision">
  <div class="vm-label">VISION</div>
  <p class="vm-lead">배움과 실천으로 함께 성장하는 강한 기업인 공동체</p>
</div>

<!-- MISSION -->
<div class="vm-block">
  <div class="vm-label">MISSION</div>
  <p class="vm-text">
    지역 기업인들이 끊임없이 배우고 소통하며 변화와 혁신을 만들어가는
    <strong>지속가능한 기업문화</strong>를 만들어간다.
  </p>
</div>

<!-- CORE VALUES -->
<h3 class="block-title">CORE VALUES</h3>
<p class="block-desc">
  다양한 사람과 기업의 연결을 통해 새로운 가치를 창출하는, 우리가 만드는 기업인 공동체
</p>
<div class="value-grid">
  <div class="value-card">
    <div class="value-en">LEARNING</div>
    <div class="value-ko">배움</div>
    <p>경영·경제·산업 트렌드·AI 등 기업경영에 필요한 교육을 운영합니다.</p>
  </div>
  <div class="value-card">
    <div class="value-en">GROWTH</div>
    <div class="value-ko">성장</div>
    <p>교육에서 얻은 정보를 지원사업 참여·판로 확대로 연결합니다.</p>
  </div>
  <div class="value-card">
    <div class="value-en">TOGETHER</div>
    <div class="value-ko">상생</div>
    <p>회원기업 간 거래와 공동사업, 지역사회 나눔 활동을 함께 진행합니다.</p>
  </div>
  <div class="value-card">
    <div class="value-en">CONVERGENCE</div>
    <div class="value-ko">융합</div>
    <p>대학·연구기관·지자체와 협약을 맺고 업종이 다른 회원기업을 연결합니다.</p>
  </div>
</div>

<!-- SLOGAN -->
<div class="slogan-band">
  <div class="sb-label">SLOGAN</div>
  <div class="sb-text">
    <span class="red">생존</span>의 연대를 넘어 <span class="gold">성장</span>의 꽃을 피우는 동행
  </div>
</div>

<!-- 설립 개요 -->
<h3 class="block-title">설립 개요</h3>
<table class="tbl">
  <tbody>
    <tr><th>법인명</th><td><?= h($SITE['name_full']) ?> (약칭 : <?= h($SITE['name_short']) ?>)</td></tr>
    <tr><th>설립</th><td>2014년 충남·대전·세종 강공회 발대 · 2018년 사단법인 설립</td></tr>
    <tr><th>회장</th><td>이정구 (㈜케이엠에프)</td></tr>
    <tr><th>사무국</th><td><?= h($SITE['addr']) ?></td></tr>
    <tr><th>주요 활동</th><td>기업인 교육사업 · 금찬/금방 네트워크 · 6개 전문위원회 · 나눔 봉사활동</td></tr>
    <tr><th>협력</th><td>선문대학교 앵커(ANCHOR)사업단 · 중소벤처기업진흥공단 충남지역본부 등 유관기관</td></tr>
  </tbody>
</table>

<div class="page-cta">
  <div class="page-cta-text">
    <h3>협회 활동 안내</h3>
    <p>교육사업·금찬·금방·위원회·봉사활동 내용을 확인하실 수 있습니다.</p>
  </div>
  <a href="activity-education.php" class="btn btn-gold">협회활동 보기</a>
</div>

<?php require __DIR__ . '/includes/subpage-foot.php'; ?>
