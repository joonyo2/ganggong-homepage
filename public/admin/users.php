<?php
require_once __DIR__ . '/../includes/auth.php';
admin_session_start();
$me = require_super();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check()) { flash('보안 토큰이 유효하지 않습니다.', 'err'); header('Location: users.php'); exit; }
  $do = $_POST['do'] ?? '';
  $id = (int)($_POST['id'] ?? 0);

  if ($do === 'create') {
    $username = trim($_POST['username'] ?? '');
    $name     = trim($_POST['name'] ?? '');
    $role     = ($_POST['role'] ?? 'staff') === 'super' ? 'super' : 'staff';
    $pw       = $_POST['password'] ?? '';
    $errs = [];
    if (!preg_match('/^[a-zA-Z0-9_]{4,20}$/', $username)) $errs[] = '아이디는 영문·숫자·밑줄 4~20자로 입력해 주세요.';
    if ($name === '')       $errs[] = '이름을 입력해 주세요.';
    if (mb_strlen($pw) < 8) $errs[] = '비밀번호는 8자 이상이어야 합니다.';

    if ($errs) { foreach ($errs as $e) flash($e, 'err'); }
    elseif (qv('SELECT COUNT(*) FROM admin_users WHERE username = ?', [$username], 0)) {
      flash('이미 존재하는 아이디입니다.', 'err');
    } else {
      ex('INSERT INTO admin_users (username, password_hash, name, role) VALUES (?,?,?,?)',
         [$username, password_hash($pw, PASSWORD_BCRYPT, ['cost' => 12]), $name, $role]);
      admin_log('create', 'admin_users', "$username ($role) 계정 생성");
      flash("관리자 계정 「{$username}」을(를) 만들었습니다.");
    }

  } elseif ($do === 'update') {
    $name = trim($_POST['name'] ?? '');
    $role = ($_POST['role'] ?? 'staff') === 'super' ? 'super' : 'staff';
    // 마지막 최고관리자를 운영진으로 낮추지 못하게 막는다
    $superCount = (int)qv("SELECT COUNT(*) FROM admin_users WHERE role='super' AND is_active=1", [], 0);
    $target = q1('SELECT * FROM admin_users WHERE id = ?', [$id]);
    if ($target && $target['role'] === 'super' && $role !== 'super' && $superCount <= 1) {
      flash('최고관리자가 한 명뿐이라 권한을 낮출 수 없습니다.', 'err');
    } elseif ($name === '') {
      flash('이름을 입력해 주세요.', 'err');
    } else {
      ex('UPDATE admin_users SET name = ?, role = ? WHERE id = ?', [$name, $role, $id]);
      admin_log('update', 'admin_users', "#$id 정보 수정");
      flash('계정 정보를 수정했습니다.');
      if ($id === $me['id']) { $_SESSION['admin']['name'] = $name; $_SESSION['admin']['role'] = $role; }
    }

  } elseif ($do === 'reset_pw') {
    $pw = $_POST['password'] ?? '';
    if (mb_strlen($pw) < 8) { flash('비밀번호는 8자 이상이어야 합니다.', 'err'); }
    else {
      ex('UPDATE admin_users SET password_hash = ? WHERE id = ?',
         [password_hash($pw, PASSWORD_BCRYPT, ['cost' => 12]), $id]);
      admin_log('update', 'admin_users', "#$id 비밀번호 초기화");
      flash('비밀번호를 변경했습니다.');
    }

  } elseif ($do === 'toggle') {
    if ($id === $me['id']) { flash('자기 계정은 비활성화할 수 없습니다.', 'err'); }
    else {
      $superActive = (int)qv("SELECT COUNT(*) FROM admin_users WHERE role='super' AND is_active=1", [], 0);
      $t = q1('SELECT * FROM admin_users WHERE id = ?', [$id]);
      if ($t && $t['role'] === 'super' && $t['is_active'] && $superActive <= 1) {
        flash('활성 최고관리자가 한 명뿐이라 비활성화할 수 없습니다.', 'err');
      } else {
        ex('UPDATE admin_users SET is_active = 1 - is_active WHERE id = ?', [$id]);
        admin_log('update', 'admin_users', "#$id 활성 상태 전환");
      }
    }

  } elseif ($do === 'delete') {
    if ($id === $me['id']) { flash('자기 계정은 삭제할 수 없습니다.', 'err'); }
    else {
      $superCount = (int)qv("SELECT COUNT(*) FROM admin_users WHERE role='super'", [], 0);
      $t = q1('SELECT * FROM admin_users WHERE id = ?', [$id]);
      if ($t && $t['role'] === 'super' && $superCount <= 1) {
        flash('마지막 최고관리자 계정은 삭제할 수 없습니다.', 'err');
      } else {
        ex('DELETE FROM admin_users WHERE id = ?', [$id]);
        admin_log('delete', 'admin_users', ($t['username'] ?? "#$id") . ' 계정 삭제');
        flash('계정을 삭제했습니다.');
      }
    }
  }
  header('Location: users.php'); exit;
}

$edit = null;
if (($_GET['mode'] ?? '') === 'edit' && ($eid = (int)($_GET['id'] ?? 0))) {
  $edit = q1('SELECT * FROM admin_users WHERE id = ?', [$eid]);
}
$rows = q('SELECT * FROM admin_users ORDER BY role, username');

$ADMIN_TITLE = '관리자 계정';
$ADMIN_NAV   = 'users';
require __DIR__ . '/_layout.php';
?>

<div class="card">
  <div class="card-b" style="padding-bottom:6px">
    <p style="font-size:14.5px;color:var(--mute);line-height:1.75">
      <strong style="color:var(--text)">최고관리자</strong> — 모든 기능 + 사이트 설정·계정 관리·삭제 권한<br>
      <strong style="color:var(--text)">운영진</strong> — 가입신청·문의 처리, 공지·갤러리·자료실·페이지 목록 관리 (삭제와 설정은 불가)
    </p>
  </div>
</div>

<div class="card">
  <div class="card-h"><div><h2><?= $edit ? '계정 수정' : '새 관리자 계정 추가' ?></h2>
    <?php if ($edit): ?><div class="sub">아이디 <strong><?= h($edit['username']) ?></strong> 는 변경할 수 없습니다</div><?php endif; ?>
  </div></div>
  <div class="card-b">
    <form method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="do" value="<?= $edit ? 'update' : 'create' ?>">
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
      <div class="form-grid">
        <?php if (!$edit): ?>
          <div class="fld">
            <label for="username">아이디 <span class="req">*</span></label>
            <input type="text" id="username" name="username" required>
            <span class="hint">영문·숫자·밑줄 4~20자</span>
          </div>
        <?php endif; ?>
        <div class="fld">
          <label for="name">이름 <span class="req">*</span></label>
          <input type="text" id="name" name="name" required value="<?= h($edit['name'] ?? '') ?>">
        </div>
        <div class="fld">
          <label for="role">권한</label>
          <select id="role" name="role">
            <option value="staff" <?= ($edit['role'] ?? 'staff') === 'staff' ? 'selected' : '' ?>>운영진</option>
            <option value="super" <?= ($edit['role'] ?? '') === 'super' ? 'selected' : '' ?>>최고관리자</option>
          </select>
        </div>
        <?php if (!$edit): ?>
          <div class="fld">
            <label for="password">비밀번호 <span class="req">*</span></label>
            <input type="password" id="password" name="password" required>
            <span class="hint">8자 이상</span>
          </div>
        <?php endif; ?>
      </div>
      <div class="form-actions">
        <button class="btn btn-pri"><?= $edit ? '수정 저장' : '계정 추가' ?></button>
        <?php if ($edit): ?><a href="users.php" class="btn btn-gho">취소</a><?php endif; ?>
      </div>
    </form>
  </div>
</div>

<?php if ($edit): ?>
  <div class="card">
    <div class="card-h"><div><h2>비밀번호 초기화</h2>
      <div class="sub"><?= h($edit['name']) ?> 님의 비밀번호를 새로 지정합니다</div></div></div>
    <div class="card-b">
      <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="do" value="reset_pw">
        <input type="hidden" name="id" value="<?= (int)$edit['id'] ?>">
        <div class="form-grid">
          <div class="fld">
            <label for="newpw">새 비밀번호 <span class="req">*</span></label>
            <input type="password" id="newpw" name="password" required>
            <span class="hint">8자 이상 · 변경 후 본인에게 직접 전달해 주세요</span>
          </div>
        </div>
        <div class="form-actions"><button class="btn btn-pri">비밀번호 변경</button></div>
      </form>
    </div>
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-h"><div><h2>계정 목록 <span class="mute">(<?= count($rows) ?>명)</span></h2></div></div>
  <div class="card-b flush tbl-scroll">
    <table class="tbl">
      <thead><tr>
        <th>아이디</th><th>이름</th><th class="c">권한</th><th class="c">상태</th>
        <th class="nowrap">최근 로그인</th><th></th>
      </tr></thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td class="strong"><?= h($r['username']) ?>
              <?php if ((int)$r['id'] === $me['id']): ?><span class="mute">(나)</span><?php endif; ?>
            </td>
            <td><?= h($r['name']) ?></td>
            <td class="c"><span class="role role-<?= h($r['role']) ?>"><?= $r['role'] === 'super' ? '최고관리자' : '운영진' ?></span></td>
            <td class="c">
              <button class="bdg <?= $r['is_active'] ? 'bdg-on' : 'bdg-off' ?>" form="tg-<?= (int)$r['id'] ?>"
                      style="border:0;cursor:pointer;font-family:inherit"><?= $r['is_active'] ? '활성' : '비활성' ?></button>
            </td>
            <td class="mute nowrap"><?= $r['last_login_at'] ? date('Y.m.d H:i', strtotime($r['last_login_at'])) : '—' ?></td>
            <td class="r nowrap">
              <a href="users.php?mode=edit&id=<?= (int)$r['id'] ?>" class="btn btn-gho btn-sm">수정</a>
              <?php if ((int)$r['id'] !== $me['id']): ?>
                <button class="btn btn-del btn-sm" form="del-<?= (int)$r['id'] ?>"
                        data-confirm="「<?= h($r['username']) ?>」 계정을 삭제합니다. 되돌릴 수 없습니다. 계속할까요?">삭제</button>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php foreach ($rows as $r): ?>
  <form method="post" id="tg-<?= (int)$r['id'] ?>" hidden>
    <?= csrf_field() ?><input type="hidden" name="do" value="toggle"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
  </form>
  <form method="post" id="del-<?= (int)$r['id'] ?>" hidden>
    <?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
  </form>
<?php endforeach; ?>

<?php require __DIR__ . '/_layout-foot.php'; ?>
