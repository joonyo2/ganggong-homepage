<?php
require_once __DIR__ . '/../includes/auth.php';
admin_session_start();
require_admin();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$ST = ['new'=>'신규','answered'=>'답변완료','closed'=>'종료'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check()) { flash('보안 토큰이 유효하지 않습니다.', 'err'); }
  else {
    $status = $_POST['status'] ?? 'new';
    if (!isset($ST[$status])) $status = 'new';
    ex('UPDATE inquiries SET status = ?, admin_memo = ?, handled_by = ?, handled_at = NOW() WHERE id = ?',
       [$status, trim($_POST['admin_memo'] ?? ''), $_SESSION['admin']['id'], $id]);
    admin_log('update', 'inquiries', "#$id 상태 → {$ST[$status]}");
    flash('처리 상태를 저장했습니다.');
  }
  header('Location: inquiry-view.php?id=' . $id); exit;
}

$r = q1('SELECT i.*, u.name AS handler FROM inquiries i
         LEFT JOIN admin_users u ON u.id = i.handled_by WHERE i.id = ?', [$id]);

$ADMIN_TITLE = '문의 상세';
$ADMIN_NAV   = 'inq';
require __DIR__ . '/_layout.php';
?>

<?php if (!$r): ?>
  <div class="card"><div class="empty"><span class="empty-ico"><?= icon('search', 34) ?></span>해당 문의를 찾을 수 없습니다.</div></div>
  <a href="inquiries.php" class="btn btn-gho">목록으로</a>
<?php else: ?>

<div class="card">
  <div class="card-h">
    <div>
      <h2><?= h($r['subject']) ?></h2>
      <div class="sub"><?= h($r['name']) ?><?= $r['company'] ? ' · ' . h($r['company']) : '' ?>
        · 접수 <?= date('Y년 n월 j일 H:i', strtotime($r['created_at'])) ?></div>
    </div>
    <span class="bdg bdg-<?= h($r['status']) ?>"><?= $ST[$r['status']] ?? $r['status'] ?></span>
  </div>
  <div class="card-b flush">
    <dl class="dl">
      <dt>성명</dt><dd><?= h($r['name']) ?></dd>
      <dt>기업(기관)명</dt><dd><?= $r['company'] ? h($r['company']) : '<span class="mute">—</span>' ?></dd>
      <dt>연락처</dt><dd><?= $r['phone'] ? '<a href="tel:' . h($r['phone']) . '">' . h($r['phone']) . '</a>' : '<span class="mute">—</span>' ?></dd>
      <dt>이메일</dt><dd><?= $r['email'] ? '<a href="mailto:' . h($r['email']) . '">' . h($r['email']) . '</a>' : '<span class="mute">—</span>' ?></dd>
      <dt>문의 내용</dt><dd class="pre"><?= h($r['message']) ?></dd>
    </dl>
  </div>
</div>

<div class="card">
  <div class="card-h"><div><h2>사무국 처리</h2>
    <?php if ($r['handled_at']): ?>
      <div class="sub">최근 처리 <?= h($r['handler'] ?? '—') ?> · <?= date('Y.m.d H:i', strtotime($r['handled_at'])) ?></div>
    <?php endif; ?>
  </div></div>
  <div class="card-b">
    <form method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
      <div class="form-grid">
        <div class="fld">
          <label for="status">처리 상태</label>
          <select id="status" name="status">
            <?php foreach ($ST as $k => $label): ?>
              <option value="<?= $k ?>" <?= $r['status'] === $k ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="fld fld-full">
          <label for="admin_memo">처리 메모 <span class="hint" style="display:inline;margin:0">(문의자에게 보이지 않습니다)</span></label>
          <textarea id="admin_memo" name="admin_memo" rows="4"><?= h($r['admin_memo']) ?></textarea>
        </div>
      </div>
      <div class="form-actions">
        <button class="btn btn-pri">저장</button>
        <a href="inquiries.php" class="btn btn-gho">목록으로</a>
        <?php if ($r['email']): ?>
          <a href="mailto:<?= h($r['email']) ?>?subject=<?= rawurlencode('[강공회] ' . ($r['subject'] ?? '') . ' 문의 답변') ?>" class="btn btn-gho">이메일 답신</a>
        <?php endif; ?>
        <?php if (is_super()): ?>
          <button class="btn btn-del" form="delform" style="margin-left:auto"
                  data-confirm="이 문의를 완전히 삭제합니다. 되돌릴 수 없습니다. 계속할까요?">삭제</button>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<?php if (is_super()): ?>
  <form method="post" action="inquiries.php" id="delform" hidden>
    <?= csrf_field() ?>
    <input type="hidden" name="do" value="delete">
    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
  </form>
<?php endif; ?>

<?php endif; ?>
<?php require __DIR__ . '/_layout-foot.php'; ?>
