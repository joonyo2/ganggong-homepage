<?php
require_once __DIR__ . '/../includes/auth.php';
admin_session_start();
require_admin();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$ST = ['new'=>'신규','reviewing'=>'검토중','approved'=>'승인','rejected'=>'반려'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check()) { flash('보안 토큰이 유효하지 않습니다.', 'err'); }
  else {
    $status = $_POST['status'] ?? 'new';
    if (!isset($ST[$status])) $status = 'new';
    $memo = trim($_POST['admin_memo'] ?? '');
    ex('UPDATE applications SET status = ?, admin_memo = ?, handled_by = ?, handled_at = NOW() WHERE id = ?',
       [$status, $memo, $_SESSION['admin']['id'], $id]);
    admin_log('update', 'applications', "#$id 상태 → {$ST[$status]}");
    flash('처리 상태를 저장했습니다.');
  }
  header('Location: application-view.php?id=' . $id); exit;
}

$r = q1('SELECT a.*, u.name AS handler FROM applications a
         LEFT JOIN admin_users u ON u.id = a.handled_by WHERE a.id = ?', [$id]);

$ADMIN_TITLE = '가입신청 상세';
$ADMIN_NAV   = 'apps';
require __DIR__ . '/_layout.php';
?>

<?php if (!$r): ?>
  <div class="card"><div class="empty"><span class="empty-ico"><?= icon('search', 34) ?></span>해당 신청을 찾을 수 없습니다.</div></div>
  <a href="applications.php" class="btn btn-gho">목록으로</a>
<?php else: ?>

<div class="card">
  <div class="card-h">
    <div>
      <h2><?= h($r['company']) ?> — <?= h($r['applicant']) ?></h2>
      <div class="sub">접수 <?= date('Y년 n월 j일 H:i', strtotime($r['created_at'])) ?></div>
    </div>
    <span class="bdg bdg-<?= h($r['status']) ?>"><?= $ST[$r['status']] ?? $r['status'] ?></span>
  </div>
  <div class="card-b flush">
    <dl class="dl">
      <dt>가입자명</dt><dd><?= h($r['applicant']) ?><?= $r['birth'] ? ' <span class="mute">(' . h($r['birth']) . ')</span>' : '' ?></dd>
      <dt>기업(기관)명</dt><dd><?= h($r['company']) ?></dd>
      <dt>대표자명</dt><dd><?= h($r['ceo']) ?></dd>
      <dt>사업장 주소</dt><dd><?= h($r['address']) ?></dd>
      <dt>주요 생산품/서비스</dt><dd><?= $r['product'] ? h($r['product']) : '<span class="mute">—</span>' ?></dd>
      <dt>설립연도</dt><dd><?= $r['founded'] ? h($r['founded']) : '<span class="mute">—</span>' ?></dd>
      <dt>휴대전화</dt><dd><a href="tel:<?= h($r['mobile']) ?>"><?= h($r['mobile']) ?></a></dd>
      <dt>전화 / 팩스</dt><dd><?= h($r['tel'] ?: '—') ?> / <?= h($r['fax'] ?: '—') ?></dd>
      <dt>이메일</dt><dd><a href="mailto:<?= h($r['email']) ?>"><?= h($r['email']) ?></a></dd>
      <dt>추천인</dt><dd><?= $r['referrer'] ? h($r['referrer']) : '<span class="mute">—</span>' ?></dd>
      <dt>전달사항</dt><dd class="pre"><?= $r['memo'] ? h($r['memo']) : '<span class="mute">—</span>' ?></dd>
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
          <label for="admin_memo">처리 메모 <span class="hint" style="display:inline;margin:0">(신청자에게 보이지 않습니다)</span></label>
          <textarea id="admin_memo" name="admin_memo" rows="4"><?= h($r['admin_memo']) ?></textarea>
        </div>
      </div>
      <div class="form-actions">
        <button class="btn btn-pri">저장</button>
        <a href="applications.php" class="btn btn-gho">목록으로</a>
        <a href="mailto:<?= h($r['email']) ?>?subject=<?= rawurlencode('[강공회] 회원가입 신청 안내') ?>" class="btn btn-gho">이메일 답신</a>
        <?php if (is_super()): ?>
          <button class="btn btn-del" form="delform" style="margin-left:auto"
                  data-confirm="이 신청을 완전히 삭제합니다. 되돌릴 수 없습니다. 계속할까요?">삭제</button>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<?php if (is_super()): ?>
  <!-- 삭제는 별도 form (form 중첩은 HTML에서 무효) -->
  <form method="post" action="applications.php" id="delform" hidden>
    <?= csrf_field() ?>
    <input type="hidden" name="do" value="delete">
    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
  </form>
<?php endif; ?>

<?php endif; ?>
<?php require __DIR__ . '/_layout-foot.php'; ?>
