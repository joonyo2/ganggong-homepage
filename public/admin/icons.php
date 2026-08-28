<?php
$ADMIN_TITLE = '아이콘 목록';
$ADMIN_NAV   = 'lists';
require __DIR__ . '/_layout.php';
?>
<div class="card">
  <div class="card-h"><div>
    <h2>사용할 수 있는 아이콘 <span class="mute">(<?= count(icon_names()) - 1 ?>종)</span></h2>
    <div class="sub">「페이지 목록 관리 → 위원회」의 아이콘 선택에서 쓰는 이름입니다</div>
  </div></div>
  <div class="card-b">
    <div class="icon-grid">
      <?php foreach (icon_names() as $n): if ($n === 'dot') continue; ?>
        <div class="icon-cell">
          <?= icon($n, 30) ?>
          <span><?= h($n) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php require __DIR__ . '/_layout-foot.php'; ?>
