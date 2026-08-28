<?php
$PAGE_SLUG = 'guide';
$pageDesc  = '충남강공협회 회원가입 안내 — 가입대상, 회원 혜택, 가입 절차, 회비 안내.';
require __DIR__ . '/includes/subpage.php';

// 혜택 6종 — 협회 제공 원고(회원가입_란)의 문구를 그대로 쓴다
$BENEFITS = [
  ['ico'=>'partners',    'h'=>'기업인 네트워크',  'p'=>'회원기업 간 교류와 소통을 통해 새로운 비즈니스 기회와 협력관계를 만들어갑니다.'],
  ['ico'=>'book',        'h'=>'교육·학습 기회',   'p'=>'경영, 경제, 산업 트렌드, AI 등 기업경영에 필요한 다양한 교육과 정보를 제공합니다.'],
  ['ico'=>'institution', 'h'=>'기업지원 정보',    'p'=>'정부·지자체 및 유관기관의 기업지원사업과 각종 정책·지원 정보를 공유합니다.'],
  ['ico'=>'globe',       'h'=>'판로·수출 지원',   'p'=>'회원기업의 판로 확대와 국내외 시장 진출을 위한 다양한 기회를 발굴합니다.'],
  ['ico'=>'link',        'h'=>'협업과 공동사업',  'p'=>'회원기업 간 협업을 비롯해 대학·기관·기업과의 다양한 공동사업을 추진합니다.'],
  ['ico'=>'giving',      'h'=>'함께하는 기업문화','p'=>'회원 간 친목과 소통을 넘어 지역사회와 함께 성장하는 기업인 문화를 만들어갑니다.'],
];
?>

<div class="join-lead">
  <h3>함께 배우고, 함께 성장하는 기업인 공동체</h3>
  <p>
    기업 간 네트워크를 확대하고, 다양한 교육과 정보교류, 지원사업, 판로·수출, AI 활용 등
    <strong>실질적인 기업 성장의 기회</strong>를 함께 만들어가고 있습니다.
  </p>
  <p><?= h($SITE['name_full']) ?>와 함께할 기업인을 기다립니다.</p>
</div>

<!-- 가입대상 -->
<h3 class="block-title">가입 대상</h3>
<ul class="check-list">
  <li>충남지역 기업인 및 기업 대표</li>
  <li>기업의 성장과 발전을 위해 함께 배우고 교류하고자 하는 기업인</li>
  <li>협회 활동 및 기업 간 협력에 관심이 있는 기업인</li>
</ul>

<!-- 회원 혜택 -->
<h3 class="block-title">회원이 되시면</h3>
<div class="benefit-grid">
  <?php foreach ($BENEFITS as $i => $b): ?>
    <div class="benefit-card">
      <div class="bf-num"><?= sprintf('%02d', $i + 1) ?></div>
      <div class="bf-ico"><?= icon($b['ico'], 28) ?></div>
      <div class="bf-h"><?= h($b['h']) ?></div>
      <p><?= h($b['p']) ?></p>
    </div>
  <?php endforeach; ?>
</div>

<!-- 가입 절차 -->
<h3 class="block-title">가입 절차</h3>
<div class="flow flow-4">
  <div class="flow-step"><div class="fs-num">STEP 1</div><div class="fs-h">신청서 작성·제출</div><p>회원가입 신청서를 작성해 사무국에 제출</p></div>
  <div class="flow-arrow"><?= icon('chevron', 22) ?></div>
  <div class="flow-step"><div class="fs-num">STEP 2</div><div class="fs-h">가입 검토</div><p>협회 내부 검토 절차 진행</p></div>
  <div class="flow-arrow"><?= icon('chevron', 22) ?></div>
  <div class="flow-step"><div class="fs-num">STEP 3</div><div class="fs-h">회원등록·회비납부</div><p>회원 등록 후 입회비·연회비 납부</p></div>
  <div class="flow-arrow"><?= icon('chevron', 22) ?></div>
  <div class="flow-step"><div class="fs-num">STEP 4</div><div class="fs-h">협회활동 참여</div><p>교육·금찬·금방·위원회 활동 참여</p></div>
</div>

<!-- 회비 -->
<h3 class="block-title">회비 안내</h3>
<div class="fee-grid">
  <div class="fee-card">
    <div class="fee-label">입회비</div>
    <div class="fee-amt"><?= won($SITE['fee_entry']) ?><span>원</span></div>
    <div class="fee-sub">최초 1회</div>
  </div>
  <div class="fee-card fee-main">
    <div class="fee-label">연회비</div>
    <div class="fee-amt"><?= won($SITE['fee_annual']) ?><span>원</span></div>
    <div class="fee-sub">연 1회</div>
  </div>
</div>
<table class="tbl">
  <tbody>
    <tr><th>납부 계좌</th><td><strong><?= h($SITE['bank']) ?></strong><br><span class="muted">예금주 : <?= h($SITE['bank_owner']) ?></span></td></tr>
  </tbody>
</table>
<div class="note-box">
  ※ 회비는 협회 운영 및 회원기업의 성장과 교류를 위한 다양한 사업에 활용됩니다.
</div>

<!-- 신청 방법 -->
<h3 class="block-title">신청 방법</h3>
<div class="two-col">
  <div class="col-card">
    <div class="cc-h">① 온라인 신청</div>
    <p class="cc-p">홈페이지에서 바로 작성해 제출하실 수 있습니다. 접수 후 사무국에서 연락드립니다.</p>
    <a href="join-apply.php" class="btn btn-back">온라인 가입신청</a>
  </div>
  <div class="col-card">
    <div class="cc-h">② 서식 제출</div>
    <p class="cc-p">신청서를 내려받아 작성 후 이메일 또는 팩스로 제출해 주세요.</p>
    <a href="assets/files/강공회_회원가입신청서.pdf" class="btn btn-ghost" download>신청서 다운로드 (PDF)</a>
  </div>
</div>

<!-- 문의 -->
<h3 class="block-title">가입 문의</h3>
<table class="tbl">
  <tbody>
    <tr><th>사무국</th><td><?= h($SITE['name_full']) ?> 사무국</td></tr>
    <tr><th>전화</th><td><?= h($SITE['tel']) ?> / <?= h($SITE['mobile']) ?></td></tr>
    <tr><th>이메일</th><td><a href="mailto:<?= h($SITE['email']) ?>"><?= h($SITE['email']) ?></a></td></tr>
    <tr><th>주소</th><td><?= h($SITE['addr']) ?></td></tr>
  </tbody>
</table>

<div class="page-cta">
  <div class="page-cta-text">
    <h3>기업의 성장은 혼자보다 함께할 때 더 커집니다</h3>
    <p>지금 온라인으로 가입 신청하시면 사무국에서 안내드립니다.</p>
  </div>
  <a href="join-apply.php" class="btn btn-gold">온라인 가입신청</a>
</div>

<?php require __DIR__ . '/includes/subpage-foot.php'; ?>
