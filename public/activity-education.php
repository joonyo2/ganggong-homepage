<?php
$PAGE_SLUG = 'education';
$pageDesc  = '충남 비즈니스 혁신 경영자 과정 — 최고경영자·임원·2세 경영인을 위한 기업경영 교육. 선문대학교 앵커사업단 주관.';
require __DIR__ . '/includes/subpage.php';
?>

<p class="lead-text">
  협회의 주된 사업은 <strong>기업인 교육</strong>입니다.
  최고경영자·임원·2세 경영인을 대상으로 봄·가을 각 10회, 매주 금요일 과정을 운영합니다.
  교육 직후에는 <a href="activity-network.php">금찬</a>으로 이어져 강의 내용을 회원 간에 다시 확인합니다.
</p>

<!-- 대표 교육과정 -->
<h3 class="block-title">충남 비즈니스 혁신 경영자 과정</h3>

<div class="prog-hero">
  <div class="prog-hero-text">
    <p>
      최고경영자, 임원, 2세 경영인 등을 대상으로 기업경영에 필요한 정보를 제공하여
      <strong>기업인의 성장과 기업 발전</strong>을 도모하는 협회의 대표 교육 사업입니다.
    </p>
    <p>
      <strong>선문대학교 앵커(ANCHOR)사업단</strong> 주관,
      <strong>중소벤처기업진흥공단(충남지역본부)</strong>과 <strong>강공협회</strong> 후원으로 진행됩니다.
    </p>
  </div>
</div>

<table class="tbl">
  <tbody>
    <tr><th>교육 대상</th><td>최고경영자 · 임원 · 2세 경영인 등 기업 경영진</td></tr>
    <tr><th>운영 기수</th><td>봄 과정(4~6월) / 가을 과정(9~11월) — <strong>각 10회</strong></td></tr>
    <tr><th>운영 일시</th><td>매주 <strong>금요일 11:00 ~ 13:00</strong></td></tr>
    <tr><th>주관</th><td>선문대학교 앵커(ANCHOR)사업단</td></tr>
    <tr><th>후원</th><td>중소벤처기업진흥공단 충남지역본부 · (사)충남강공협회</td></tr>
    <tr><th>연계 활동</th><td>교육 종료 후 <a href="activity-network.php">금찬(금요일 오찬)</a> 네트워크로 이어짐</td></tr>
  </tbody>
</table>

<!-- 진행 흐름 -->
<h3 class="block-title">금요일 하루의 흐름</h3>
<div class="flow">
  <div class="flow-step">
    <div class="fs-num">11:00</div>
    <div class="fs-h">혁신 경영자 과정</div>
    <p>경영·경제·산업 트렌드 강의</p>
  </div>
  <div class="flow-arrow"><?= icon('chevron', 22) ?></div>
  <div class="flow-step">
    <div class="fs-num">13:00</div>
    <div class="fs-h">금찬 (금요일 오찬)</div>
    <p>전문가와 함께하는 점심·정보 교류</p>
  </div>
  <div class="flow-arrow"><?= icon('chevron', 22) ?></div>
  <div class="flow-step">
    <div class="fs-num">수시</div>
    <div class="fs-h">금방 (기업·기관 방문)</div>
    <p>회원사·유관기관 현장 방문</p>
  </div>
</div>

<!-- 교육 성격 -->
<h3 class="block-title">교육 분야</h3>
<div class="feat-grid">
  <div class="feat-card">
    <div class="feat-ico"><?= icon('chart', 30) ?></div>
    <div class="feat-h">경영·경제</div>
    <p>경영 전략·재무·노무 등 기업 운영 실무</p>
  </div>
  <div class="feat-card">
    <div class="feat-ico"><?= icon('factory', 30) ?></div>
    <div class="feat-h">산업 트렌드</div>
    <p>충남 주력산업 동향과 정부·지자체 지원사업 정보</p>
  </div>
  <div class="feat-card">
    <div class="feat-ico"><?= icon('ai', 30) ?></div>
    <div class="feat-h">AI · 디지털</div>
    <p>생성형 AI 업무 활용 실습 (AI위원회 연계)</p>
  </div>
  <div class="feat-card">
    <div class="feat-ico"><?= icon('globe', 30) ?></div>
    <div class="feat-h">판로 · 수출</div>
    <p>국내외 판로 개척과 수출 실무 (수출마케팅위원회 연계)</p>
  </div>
</div>

<div class="note-box">
  ※ 기수별 모집 일정과 강의 커리큘럼은 <a href="news-notices.php">공지사항</a>에 게시됩니다.
  교육 참여 문의는 협회 사무국(<?= h($SITE['tel']) ?>)으로 연락 주시기 바랍니다.
</div>

<div class="page-cta">
  <div class="page-cta-text">
    <h3>교육 참여는 회원기업을 대상으로 합니다</h3>
    <p>가입 대상·절차·회비는 회원가입 안내에서 확인하실 수 있습니다.</p>
  </div>
  <a href="join-guide.php" class="btn btn-gold">회원가입 안내</a>
</div>

<?php require __DIR__ . '/includes/subpage-foot.php'; ?>
