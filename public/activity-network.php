<?php
$PAGE_SLUG = 'network';
$pageDesc  = '금찬(금요일 오찬)과 금방(금요일 기업·기관방문) — 강공회의 회원 간 네트워크 활동.';
require __DIR__ . '/includes/subpage.php';
?>

<p class="lead-text">
  교육과 별개로 회원 간 교류 활동을 정기적으로 운영합니다.
  <strong>금찬</strong>은 금요일 교육 직후의 오찬 모임이고,
  <strong>금방</strong>은 회원사와 유관기관을 직접 찾아가는 방문 활동입니다.
</p>

<!-- 금찬 -->
<div class="dual-card">
  <div class="dc-badge">01</div>
  <div class="dc-body">
    <h3 class="dc-title">금찬 <span>금요일 오찬</span></h3>
    <p>
      전문 경영인이나 관심 있는 분야의 전문가가 <strong>교육 후 점심식사를 함께하며</strong>,
      기업의 애로사항이나 경영에 필요한 정보를 교류하는 네트워크 활동입니다.
    </p>
    <ul class="dc-list">
      <li>혁신 경영자 과정(11:00~13:00) 종료 직후 이어서 진행</li>
      <li>강의 주제에 대한 질문과 회원사 사례 공유</li>
      <li>기업 애로사항 접수 및 지원사업위원회 연계</li>
    </ul>
  </div>
</div>

<!-- 금방 -->
<div class="dual-card">
  <div class="dc-badge">02</div>
  <div class="dc-body">
    <h3 class="dc-title">금방 <span>금요일 기업&amp;기관방문</span></h3>
    <p>
      회원사 및 유관기관을 <strong>직접 방문</strong>하여 네트워크를 활성화하는 활동입니다.
      현장에서 생산 공정과 기술, 기관의 지원 절차를 직접 확인합니다.
    </p>
    <ul class="dc-list">
      <li><strong>회원사 방문</strong> — 회사 소개 및 기술, 기업경영 노하우를 공유하며 회원사 간 교류 활성화</li>
      <li><strong>유관기관 방문</strong> — 기관 소개 및 주요업무, 지원사업 정보를 공유하며 상호 간 유기적인 협력관계 형성</li>
    </ul>
  </div>
</div>

<!-- 효과 -->
<h3 class="block-title">활동 성과</h3>
<div class="feat-grid feat-grid-3">
  <div class="feat-card">
    <div class="feat-ico"><?= icon('partners', 30) ?></div>
    <div class="feat-h">회원사 간 거래·협업</div>
    <p>회원사의 제품·기술을 확인해 거래처를 발굴하고 공동사업을 추진합니다.</p>
  </div>
  <div class="feat-card">
    <div class="feat-ico"><?= icon('institution', 30) ?></div>
    <div class="feat-h">기관 지원사업 연결</div>
    <p>기관 담당자에게 지원사업 요건과 신청 절차를 직접 확인합니다.</p>
  </div>
  <div class="feat-card">
    <div class="feat-ico"><?= icon('idea', 30) ?></div>
    <div class="feat-h">경영 노하우 축적</div>
    <p>인증·노무·자금 등 같은 사안을 먼저 처리한 회원사의 사례를 공유합니다.</p>
  </div>
</div>

<div class="note-box">
  ※ 금찬·금방 일정은 <a href="news-notices.php">공지사항</a>을 통해 안내되며,
  참여 신청은 협회 사무국(<?= h($SITE['tel']) ?>)으로 하시면 됩니다.
</div>

<?php require __DIR__ . '/includes/subpage-foot.php'; ?>
