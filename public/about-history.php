<?php
$PAGE_SLUG = 'history';
$pageDesc  = '2014년 발대식부터 현재까지 — (사)충남강공협회 주요 연혁.';
require __DIR__ . '/includes/subpage.php';

// 연혁 — 관리자 콘솔(admin/lists.php?type=history)에서 연도별로 관리한다.
$HISTORY = items_grouped('history');
?>

<p class="lead-text">
  2014년 충남·대전·세종 강공회 발대식으로 시작해 2018년 사단법인을 설립했습니다.
  이후 지자체·유관기관·대학과 업무협약을 이어왔고, 2025년 충청남도지사 표창을 받았습니다.
</p>

<?php if (!$HISTORY): ?>
  <div class="note-box">※ 등록된 연혁이 없습니다.</div>
<?php else: ?>
  <div class="history">
    <?php foreach ($HISTORY as $year => $list): ?>
      <div class="hist-row">
        <div class="hist-year"><?= h($year) ?></div>
        <ul class="hist-items">
          <?php foreach ($list as $it): ?>
            <li><?= h($it['title']) ?>
              <?php if (!empty($it['description'])): ?>
                <span class="muted">— <?= h($it['description']) ?></span>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="note-box">
  ※ 세부 연혁은 협회 사무국 확인 후 계속 보완됩니다. 누락·정정 사항은
  <a href="join-contact.php">문의하기</a>로 알려주시기 바랍니다.
</div>

<?php require __DIR__ . '/includes/subpage-foot.php'; ?>
