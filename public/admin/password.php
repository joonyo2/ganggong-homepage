<?php
require_once __DIR__ . '/../includes/auth.php';
admin_session_start();
$me = require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check()) { flash('보안 토큰이 유효하지 않습니다.', 'err'); }
  else {
    $cur = $_POST['current'] ?? '';
    $new = $_POST['new'] ?? '';
    $new2 = $_POST['new2'] ?? '';
    $row = q1('SELECT password_hash FROM admin_users WHERE id = ?', [$me['id']]);

    if (!$row || !password_verify($cur, $row['password_hash'])) {
      flash('현재 비밀번호가 올바르지 않습니다.', 'err');
    } elseif (mb_strlen($new) < 8) {
      flash('새 비밀번호는 8자 이상이어야 합니다.', 'err');
    } elseif ($new !== $new2) {
      flash('새 비밀번호 확인이 일치하지 않습니다.', 'err');
    } elseif ($new === $cur) {
      flash('현재 비밀번호와 다른 비밀번호를 사용해 주세요.', 'err');
    } else {
      ex('UPDATE admin_users SET password_hash = ? WHERE id = ?',
         [password_hash($new, PASSWORD_BCRYPT, ['cost' => 12]), $me['id']]);
      admin_log('update', 'admin_users', '본인 비밀번호 변경');
      flash('비밀번호를 변경했습니다.');
      header('Location: index.php'); exit;
    }
  }
  header('Location: password.php'); exit;
}

$ADMIN_TITLE = '비밀번호 변경';
$ADMIN_NAV   = '';
require __DIR__ . '/_layout.php';
?>

<div class="card" style="max-width:520px">
  <div class="card-h"><div><h2>비밀번호 변경</h2>
    <div class="sub"><?= h($me['name']) ?> 님의 로그인 비밀번호를 바꿉니다</div></div></div>
  <div class="card-b">
    <form method="post">
      <?= csrf_field() ?>
      <div class="fld" style="margin-bottom:14px">
        <label for="current">현재 비밀번호 <span class="req">*</span></label>
        <input type="password" id="current" name="current" autocomplete="current-password" required>
      </div>
      <div class="fld" style="margin-bottom:14px">
        <label for="new">새 비밀번호 <span class="req">*</span></label>
        <input type="password" id="new" name="new" autocomplete="new-password" required>
        <span class="hint">8자 이상</span>
      </div>
      <div class="fld">
        <label for="new2">새 비밀번호 확인 <span class="req">*</span></label>
        <input type="password" id="new2" name="new2" autocomplete="new-password" required>
      </div>
      <div class="form-actions">
        <button class="btn btn-pri">변경</button>
        <a href="index.php" class="btn btn-gho">취소</a>
      </div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/_layout-foot.php'; ?>
