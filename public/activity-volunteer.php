<?php
$PAGE_SLUG = 'volunteer';
$pageDesc  = '지역사회와 함께하는 나눔 — (사)충남강공협회 봉사활동. 독거노인 후원물품 전달, 소아암 환아 후원 등.';
require __DIR__ . '/includes/subpage.php';

// 봉사활동 — 관리자 콘솔(admin/lists.php?type=volunteer)에서 관리한다.
$VOL = items('volunteer');
?>

<p class="lead-text">
  회원기업이 공동으로 참여하는 <strong>사회공헌 활동</strong>입니다.
  독거노인 후원물품 전달과 소아암 환아 후원을 중심으로 진행하며,
  충남 지역 사회복지기관·지자체와 연계해 대상을 정합니다.
</p>

<!-- 활동 방향 -->
<h3 class="block-title">활동 구분</h3>
<div class="feat-grid feat-grid-3">
  <div class="feat-card">
    <div class="feat-ico"><?= icon('giving', 30) ?></div>
    <div class="feat-h">취약계층 후원</div>
    <p>독거노인 가구에 생필품을, 소아암 환아에게 치료비를 전달합니다.</p>
  </div>
  <div class="feat-card">
    <div class="feat-ico"><?= icon('village', 30) ?></div>
    <div class="feat-h">지역사회 공헌</div>
    <p>충남 지역 사회복지기관·지자체와 연계해 대상과 시기를 정합니다.</p>
  </div>
  <div class="feat-card">
    <div class="feat-ico"><?= icon('people', 30) ?></div>
    <div class="feat-h">회원 공동 참여</div>
    <p>회원기업이 공동으로 모금해 협회 명의로 전달합니다.</p>
  </div>
</div>

<!-- 활동 기록 -->
<h3 class="block-title">활동 기록</h3>
<table class="tbl">
  <thead><tr><th style="width:120px">연도</th><th>활동</th><th>내용</th></tr></thead>
  <tbody>
    <?php foreach ($VOL as $v): ?>
      <tr>
        <td><strong><?= h($v['group_key'] ?: '—') ?></strong></td>
        <td><?= h($v['title']) ?></td>
        <td class="muted"><?= h($v['description'] ?: '—') ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<div class="note-box">
  ※ 봉사활동 세부 내용과 사진은 협회 사무국 확인 후 계속 보완됩니다.
  함께 참여하고 싶은 회원사는 <a href="join-contact.php">문의하기</a>로 연락 주세요.
</div>

<?php require __DIR__ . '/includes/subpage-foot.php'; ?>
