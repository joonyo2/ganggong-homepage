<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/upload.php';
admin_session_start();
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check()) { flash('보안 토큰이 유효하지 않습니다.', 'err'); header('Location: gallery.php'); exit; }
  $do = $_POST['do'] ?? '';

  if ($do === 'delete') {
    $id  = (int)($_POST['id'] ?? 0);
    $row = q1('SELECT image_path FROM gallery WHERE id = ?', [$id]);
    ex('DELETE FROM gallery WHERE id = ?', [$id]);
    // 기본 제공 이미지(assets/)는 지우지 않는다. 업로드분만 정리.
    delete_upload($row['image_path'] ?? null);
    admin_log('delete', 'gallery', "#$id 삭제");
    flash('사진 1건을 삭제했습니다.');

  } elseif ($do === 'toggle') {
    $id = (int)($_POST['id'] ?? 0);
    ex('UPDATE gallery SET is_published = 1 - is_published WHERE id = ?', [$id]);

  } elseif ($do === 'order') {
    foreach ($_POST['ord'] ?? [] as $id => $v) {
      ex('UPDATE gallery SET display_order = ? WHERE id = ?', [(int)$v, (int)$id]);
    }
    admin_log('update', 'gallery', '노출 순서 변경');
    flash('노출 순서를 저장했습니다.');

  } elseif ($do === 'create') {
    $title = trim($_POST['title'] ?? '');
    if ($title === '') {
      flash('제목을 입력해 주세요.', 'err');
    } else {
      $up = save_upload($_FILES['image'] ?? [], 'gallery', 'image');
      if (isset($up['error'])) {
        flash($up['error'], 'err');
      } else {
        $next = (int)qv('SELECT COALESCE(MAX(display_order),0)+1 FROM gallery', [], 1);
        ex('INSERT INTO gallery (title, taken_on, image_path, description, display_order, created_by)
            VALUES (?,?,?,?,?,?)',
           [$title, trim($_POST['taken_on'] ?? ''), $up['path'], trim($_POST['description'] ?? ''),
            $next, $_SESSION['admin']['id']]);
        admin_log('create', 'gallery', $title);
        flash('사진을 등록했습니다.');
      }
    }
  }
  header('Location: gallery.php'); exit;
}

$rows = q('SELECT * FROM gallery ORDER BY display_order, id');

$ADMIN_TITLE = '갤러리';
$ADMIN_NAV   = 'gallery';
require __DIR__ . '/_layout.php';
?>

<div class="card">
  <div class="card-h"><div><h2>사진 등록</h2>
    <div class="sub">홈페이지 정보마당 &gt; 활동 갤러리에 표시됩니다 · JPG·PNG·GIF·WebP, 8MB 이하</div></div></div>
  <div class="card-b">
    <form method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" name="do" value="create">
      <div class="form-grid">
        <div class="fld">
          <label for="title">제목 <span class="req">*</span></label>
          <input type="text" id="title" name="title" required placeholder="예) 2026년 정기총회">
        </div>
        <div class="fld">
          <label for="taken_on">시점 표기</label>
          <input type="text" id="taken_on" name="taken_on" placeholder="예) 2026.03.20">
        </div>
        <div class="fld fld-full">
          <label for="image">사진 파일 <span class="req">*</span></label>
          <input type="file" id="image" name="image" accept="image/*" required>
        </div>
        <div class="fld fld-full">
          <label for="description">설명</label>
          <input type="text" id="description" name="description" placeholder="선택 입력">
        </div>
      </div>
      <div class="form-actions"><button class="btn btn-pri">사진 등록</button></div>
    </form>
  </div>
</div>

<form method="post">
  <?= csrf_field() ?>
  <input type="hidden" name="do" value="order">
  <div class="card">
    <div class="card-h">
      <div><h2>등록된 사진 <span class="mute">(<?= count($rows) ?>건)</span></h2>
        <div class="sub">순서 숫자가 작을수록 앞에 나옵니다</div></div>
      <?php if ($rows): ?><button class="btn btn-gho btn-sm">순서 저장</button><?php endif; ?>
    </div>
    <div class="card-b flush tbl-scroll">
      <?php if (!$rows): ?>
        <div class="empty"><span class="empty-ico"><?= icon('image', 34) ?></span>등록된 사진이 없습니다.</div>
      <?php else: ?>
        <table class="tbl">
          <thead><tr>
            <th class="c ord">순서</th><th style="width:96px">사진</th><th>제목</th>
            <th>시점</th><th class="c" style="width:90px">게시</th><th></th>
          </tr></thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td class="ord"><input type="number" name="ord[<?= (int)$r['id'] ?>]" value="<?= (int)$r['display_order'] ?>"></td>
                <td><img class="thumb" src="../<?= h($r['image_path']) ?>" alt="<?= h($r['title']) ?>"></td>
                <td class="strong"><?= h($r['title']) ?>
                  <?php if ($r['description']): ?><div class="mute"><?= h($r['description']) ?></div><?php endif; ?>
                </td>
                <td class="mute"><?= h($r['taken_on'] ?: '—') ?></td>
                <td class="c">
                  <button class="bdg <?= $r['is_published'] ? 'bdg-on' : 'bdg-off' ?>" form="tg-<?= (int)$r['id'] ?>"
                          style="border:0;cursor:pointer;font-family:inherit" title="클릭하면 게시/숨김이 바뀝니다">
                    <?= $r['is_published'] ? '게시중' : '숨김' ?>
                  </button>
                </td>
                <td class="r">
                  <button class="btn btn-del btn-sm" form="del-<?= (int)$r['id'] ?>"
                          data-confirm="「<?= h($r['title']) ?>」 사진을 삭제합니다. 계속할까요?">삭제</button>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</form>

<?php foreach ($rows as $r): ?>
  <form method="post" id="tg-<?= (int)$r['id'] ?>" hidden>
    <?= csrf_field() ?><input type="hidden" name="do" value="toggle"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
  </form>
  <form method="post" id="del-<?= (int)$r['id'] ?>" hidden>
    <?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
  </form>
<?php endforeach; ?>

<?php require __DIR__ . '/_layout-foot.php'; ?>
