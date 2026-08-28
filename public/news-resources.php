<?php
$PAGE_SLUG = 'resources';
$pageDesc  = '(사)충남강공협회 자료실 — 회원가입 신청서, 조직도 등 협회 서식 및 자료 다운로드.';
require __DIR__ . '/includes/subpage.php';

// 자료 목록 — 관리자 콘솔(admin/resources.php)에서 등록한다.
$FILES = q('SELECT * FROM resources WHERE is_published = 1 ORDER BY display_order, id');
$ATTACH = [];
foreach (q('SELECT * FROM resource_files ORDER BY resource_id, display_order, id') as $f) {
  $ATTACH[$f['resource_id']][] = $f;
}
?>

<p class="lead-text">
  협회 서식과 안내 자료를 내려받을 수 있습니다.
  작성하신 서식은 사무국 이메일(<?= h($SITE['email']) ?>) 또는 팩스(<?= h($SITE['fax']) ?>)로 제출해 주세요.
</p>

<?php if (!$FILES): ?>
  <div class="note-box">※ 등록된 자료가 없습니다.</div>
<?php else: ?>
  <div class="res-list">
    <?php foreach ($FILES as $f): ?>
      <div class="res-item">
        <div class="res-ico"><?= icon('folder', 28) ?></div>
        <div class="res-body">
          <div class="res-title"><?= h($f['title']) ?></div>
          <?php if ($f['description']): ?><p class="res-desc"><?= h($f['description']) ?></p><?php endif; ?>
          <div class="res-meta">등록일 <?= h(date('Y.m', strtotime($f['created_at']))) ?></div>
        </div>
        <div class="res-actions">
          <?php foreach ($ATTACH[$f['id']] ?? [] as $it): ?>
            <a class="res-dl" href="<?= h($it['file_path']) ?>" download><?= h($it['label']) ?> 다운로드</a>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="note-box">
  ※ 협회 정관 및 회원 회칙은 요청하시면 사무국에서 별도 발송해 드립니다.
  필요하신 자료는 <a href="join-contact.php">문의하기</a>로 요청해 주세요.
</div>

<?php require __DIR__ . '/includes/subpage-foot.php'; ?>
