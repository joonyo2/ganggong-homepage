<?php
require_once __DIR__ . '/../includes/auth.php';
admin_session_start();
require_admin();

const NOTICE_CATS = ['공지','협약','모집','수상','행사','봉사'];

$edit = null;
$mode = $_GET['mode'] ?? '';
$id   = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check()) { flash('보안 토큰이 유효하지 않습니다.', 'err'); header('Location: notices.php'); exit; }

  $do = $_POST['do'] ?? '';

  if ($do === 'delete') {
    $did = (int)($_POST['id'] ?? 0);
    ex('DELETE FROM notices WHERE id = ?', [$did]);
    admin_log('delete', 'notices', "#$did 삭제");
    flash('공지 1건을 삭제했습니다.');
    header('Location: notices.php'); exit;
  }

  if ($do === 'toggle') {
    $tid = (int)($_POST['id'] ?? 0);
    ex('UPDATE notices SET is_published = 1 - is_published WHERE id = ?', [$tid]);
    admin_log('update', 'notices', "#$tid 게시 전환");
    header('Location: notices.php'); exit;
  }

  // 등록 / 수정
  $sid      = (int)($_POST['id'] ?? 0);
  $category = in_array($_POST['category'] ?? '', NOTICE_CATS, true) ? $_POST['category'] : '공지';
  $title    = trim($_POST['title'] ?? '');
  $content  = trim($_POST['content'] ?? '');
  $pubDate  = $_POST['published_at'] ?? date('Y-m-d');
  $pinned   = empty($_POST['is_pinned']) ? 0 : 1;
  $pub      = empty($_POST['is_published']) ? 0 : 1;

  if ($title === '') {
    flash('제목을 입력해 주세요.', 'err');
    header('Location: notices.php?mode=edit' . ($sid ? "&id=$sid" : '')); exit;
  }
  if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $pubDate)) $pubDate = date('Y-m-d');

  if ($sid) {
    ex('UPDATE notices SET category=?, title=?, content=?, published_at=?, is_pinned=?, is_published=? WHERE id=?',
       [$category, $title, $content, $pubDate, $pinned, $pub, $sid]);
    admin_log('update', 'notices', "#$sid $title");
    flash('공지를 수정했습니다.');
  } else {
    ex('INSERT INTO notices (category, title, content, published_at, is_pinned, is_published, created_by)
        VALUES (?,?,?,?,?,?,?)',
       [$category, $title, $content, $pubDate, $pinned, $pub, $_SESSION['admin']['id']]);
    admin_log('create', 'notices', $title);
    flash('공지를 등록했습니다.');
  }
  header('Location: notices.php'); exit;
}

if ($mode === 'edit' && $id) {
  $edit = q1('SELECT * FROM notices WHERE id = ?', [$id]);
  if (!$edit) { flash('해당 공지를 찾을 수 없습니다.', 'err'); header('Location: notices.php'); exit; }
}

$rows = q('SELECT n.*, u.name AS author FROM notices n
           LEFT JOIN admin_users u ON u.id = n.created_by
           ORDER BY n.is_pinned DESC, n.published_at DESC, n.id DESC');

$ADMIN_TITLE = '공지사항';
$ADMIN_NAV   = 'notices';
require __DIR__ . '/_layout.php';
?>

<?php if ($mode === 'edit' || $mode === 'new'): ?>

  <div class="card">
    <div class="card-h"><div><h2><?= $edit ? '공지 수정' : '새 공지 등록' ?></h2>
      <div class="sub">홈페이지 정보마당 &gt; 공지사항에 표시됩니다</div></div></div>
    <div class="card-b">
      <form method="post">
        <?= csrf_field() ?>
        <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
        <div class="form-grid">
          <div class="fld">
            <label for="category">구분</label>
            <select id="category" name="category">
              <?php foreach (NOTICE_CATS as $c): ?>
                <option value="<?= $c ?>" <?= ($edit['category'] ?? '공지') === $c ? 'selected' : '' ?>><?= $c ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="fld">
            <label for="published_at">게시일</label>
            <input type="date" id="published_at" name="published_at"
                   value="<?= h($edit['published_at'] ?? date('Y-m-d')) ?>">
          </div>
          <div class="fld fld-full">
            <label for="title">제목 <span class="req">*</span></label>
            <input type="text" id="title" name="title" value="<?= h($edit['title'] ?? '') ?>" required>
          </div>
          <div class="fld fld-full">
            <label for="content">내용</label>
            <textarea id="content" name="content" rows="10"><?= h($edit['content'] ?? '') ?></textarea>
            <span class="hint">줄바꿈은 그대로 표시됩니다. 비워두면 제목만 목록에 노출됩니다.</span>
          </div>
          <div class="fld fld-chk">
            <input type="checkbox" id="is_pinned" name="is_pinned" value="1" <?= !empty($edit['is_pinned']) ? 'checked' : '' ?>>
            <label for="is_pinned">상단 고정</label>
          </div>
          <div class="fld fld-chk">
            <input type="checkbox" id="is_published" name="is_published" value="1" <?= ($edit === null || !empty($edit['is_published'])) ? 'checked' : '' ?>>
            <label for="is_published">홈페이지에 게시</label>
          </div>
        </div>
        <div class="form-actions">
          <button class="btn btn-pri"><?= $edit ? '수정 저장' : '등록' ?></button>
          <a href="notices.php" class="btn btn-gho">취소</a>
        </div>
      </form>
    </div>
  </div>

<?php else: ?>

  <div class="card">
    <div class="card-h">
      <div><h2>공지사항 <span class="mute">(<?= count($rows) ?>건)</span></h2>
        <div class="sub">상단 고정 → 게시일 순으로 홈페이지에 노출됩니다</div></div>
      <a href="notices.php?mode=new" class="btn btn-pri btn-sm">+ 새 공지 등록</a>
    </div>
    <div class="card-b flush tbl-scroll">
      <?php if (!$rows): ?>
        <div class="empty"><span class="empty-ico"><?= icon('megaphone', 34) ?></span>등록된 공지가 없습니다.</div>
      <?php else: ?>
        <table class="tbl">
          <thead><tr>
            <th class="c" style="width:80px">구분</th><th>제목</th><th class="c" style="width:90px">게시</th>
            <th class="nowrap">게시일</th><th>작성자</th><th></th>
          </tr></thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td class="c"><span class="bdg bdg-cat"><?= h($r['category']) ?></span></td>
                <td class="strong">
                  <?php if ($r['is_pinned']): ?><span class="bdg bdg-pin" style="margin-right:6px">고정</span><?php endif; ?>
                  <?= h($r['title']) ?>
                </td>
                <td class="c">
                  <form method="post" style="display:inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="do" value="toggle">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <button class="bdg <?= $r['is_published'] ? 'bdg-on' : 'bdg-off' ?>"
                            style="border:0;cursor:pointer;font-family:inherit"
                            title="클릭하면 게시/숨김이 바뀝니다">
                      <?= $r['is_published'] ? '게시중' : '숨김' ?>
                    </button>
                  </form>
                </td>
                <td class="mute nowrap"><?= h(str_replace('-', '.', $r['published_at'])) ?></td>
                <td class="mute"><?= h($r['author'] ?? '—') ?></td>
                <td class="r nowrap">
                  <a href="notices.php?mode=edit&id=<?= (int)$r['id'] ?>" class="btn btn-gho btn-sm">수정</a>
                  <button class="btn btn-del btn-sm" form="del-<?= (int)$r['id'] ?>"
                          data-confirm="「<?= h($r['title']) ?>」 공지를 삭제합니다. 계속할까요?">삭제</button>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>

  <?php foreach ($rows as $r): ?>
    <form method="post" id="del-<?= (int)$r['id'] ?>" hidden>
      <?= csrf_field() ?>
      <input type="hidden" name="do" value="delete">
      <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
    </form>
  <?php endforeach; ?>

<?php endif; ?>

<?php require __DIR__ . '/_layout-foot.php'; ?>
