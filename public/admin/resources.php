<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/upload.php';
admin_session_start();
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check()) { flash('보안 토큰이 유효하지 않습니다.', 'err'); header('Location: resources.php'); exit; }
  $do = $_POST['do'] ?? '';

  if ($do === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    foreach (q('SELECT file_path FROM resource_files WHERE resource_id = ?', [$id]) as $f) {
      delete_upload($f['file_path']);
    }
    ex('DELETE FROM resources WHERE id = ?', [$id]);   // resource_files 는 CASCADE
    admin_log('delete', 'resources', "#$id 삭제");
    flash('자료 1건을 삭제했습니다.');

  } elseif ($do === 'delete_file') {
    $fid = (int)($_POST['file_id'] ?? 0);
    $f   = q1('SELECT * FROM resource_files WHERE id = ?', [$fid]);
    if ($f) {
      ex('DELETE FROM resource_files WHERE id = ?', [$fid]);
      delete_upload($f['file_path']);
      admin_log('delete', 'resource_files', "#$fid 파일 삭제");
      flash('첨부파일을 삭제했습니다.');
    }

  } elseif ($do === 'toggle') {
    ex('UPDATE resources SET is_published = 1 - is_published WHERE id = ?', [(int)($_POST['id'] ?? 0)]);

  } elseif ($do === 'order') {
    foreach ($_POST['ord'] ?? [] as $id => $v) {
      ex('UPDATE resources SET display_order = ? WHERE id = ?', [(int)$v, (int)$id]);
    }
    flash('노출 순서를 저장했습니다.');

  } elseif ($do === 'save') {
    $id    = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $desc  = trim($_POST['description'] ?? '');

    if ($title === '') {
      flash('자료 제목을 입력해 주세요.', 'err');
    } else {
      if ($id) {
        ex('UPDATE resources SET title = ?, description = ? WHERE id = ?', [$title, $desc, $id]);
        admin_log('update', 'resources', "#$id $title");
      } else {
        $next = (int)qv('SELECT COALESCE(MAX(display_order),0)+1 FROM resources', [], 1);
        ex('INSERT INTO resources (title, description, display_order) VALUES (?,?,?)', [$title, $desc, $next]);
        $id = last_id();
        admin_log('create', 'resources', $title);
      }

      // 첨부파일 추가 (있을 때만)
      if (!empty($_FILES['file']['name'])) {
        $up = save_upload($_FILES['file'], 'files', 'doc');
        if (isset($up['error'])) {
          flash($up['error'], 'err');
        } else {
          $label = trim($_POST['label'] ?? '');
          if ($label === '') $label = strtoupper(pathinfo($up['path'], PATHINFO_EXTENSION));
          $ord = (int)qv('SELECT COALESCE(MAX(display_order),0)+1 FROM resource_files WHERE resource_id = ?', [$id], 1);
          ex('INSERT INTO resource_files (resource_id, label, file_path, file_size, display_order) VALUES (?,?,?,?,?)',
             [$id, mb_substr($label, 0, 30), $up['path'], $up['size'], $ord]);
        }
      }
      flash('자료를 저장했습니다.');
    }
    header('Location: resources.php'); exit;
  }
  header('Location: resources.php'); exit;
}

$edit = null;
if (($_GET['mode'] ?? '') === 'edit' && ($eid = (int)($_GET['id'] ?? 0))) {
  $edit = q1('SELECT * FROM resources WHERE id = ?', [$eid]);
}

$rows = q('SELECT * FROM resources ORDER BY display_order, id');
$files = [];
foreach (q('SELECT * FROM resource_files ORDER BY resource_id, display_order, id') as $f) {
  $files[$f['resource_id']][] = $f;
}

$ADMIN_TITLE = '자료실';
$ADMIN_NAV   = 'resources';
require __DIR__ . '/_layout.php';
?>

<div class="card">
  <div class="card-h"><div><h2><?= $edit ? '자료 수정' : '자료 등록' ?></h2>
    <div class="sub">홈페이지 정보마당 &gt; 자료실 · PDF·HWP·DOC·XLS·PPT·ZIP, 8MB 이하</div></div></div>
  <div class="card-b">
    <form method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" name="do" value="save">
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
      <div class="form-grid">
        <div class="fld fld-full">
          <label for="title">자료 제목 <span class="req">*</span></label>
          <input type="text" id="title" name="title" required value="<?= h($edit['title'] ?? '') ?>">
        </div>
        <div class="fld fld-full">
          <label for="description">설명</label>
          <textarea id="description" name="description" rows="3"><?= h($edit['description'] ?? '') ?></textarea>
        </div>
        <div class="fld">
          <label for="file">첨부파일 추가</label>
          <input type="file" id="file" name="file">
          <span class="hint">한 자료에 파일을 여러 개 붙일 수 있습니다 (PDF·HWP 병행 등). 저장할 때마다 한 개씩 추가.</span>
        </div>
        <div class="fld">
          <label for="label">버튼 라벨</label>
          <input type="text" id="label" name="label" placeholder="비우면 확장자로 자동 (PDF·HWP)">
        </div>
      </div>
      <div class="form-actions">
        <button class="btn btn-pri"><?= $edit ? '수정 저장' : '등록' ?></button>
        <?php if ($edit): ?><a href="resources.php" class="btn btn-gho">취소</a><?php endif; ?>
      </div>
    </form>
  </div>
</div>

<form method="post">
  <?= csrf_field() ?>
  <input type="hidden" name="do" value="order">
  <div class="card">
    <div class="card-h">
      <div><h2>등록된 자료 <span class="mute">(<?= count($rows) ?>건)</span></h2></div>
      <?php if ($rows): ?><button class="btn btn-gho btn-sm">순서 저장</button><?php endif; ?>
    </div>
    <div class="card-b flush tbl-scroll">
      <?php if (!$rows): ?>
        <div class="empty"><span class="empty-ico"><?= icon('folder', 34) ?></span>등록된 자료가 없습니다.</div>
      <?php else: ?>
        <table class="tbl">
          <thead><tr>
            <th class="c ord">순서</th><th>자료</th><th>첨부파일</th>
            <th class="c" style="width:90px">게시</th><th></th>
          </tr></thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td class="ord"><input type="number" name="ord[<?= (int)$r['id'] ?>]" value="<?= (int)$r['display_order'] ?>"></td>
                <td class="strong"><?= h($r['title']) ?>
                  <?php if ($r['description']): ?><div class="mute"><?= h($r['description']) ?></div><?php endif; ?>
                </td>
                <td>
                  <?php if (empty($files[$r['id']])): ?>
                    <span class="mute">첨부 없음</span>
                  <?php else: foreach ($files[$r['id']] as $f): ?>
                    <div style="display:flex;align-items:center;gap:7px;margin-bottom:4px">
                      <a class="bdg bdg-cat" href="../<?= h($f['file_path']) ?>" target="_blank" rel="noopener"><?= h($f['label']) ?></a>
                      <span class="mute" style="font-size:12.5px"><?= h(human_size((int)$f['file_size'])) ?></span>
                      <button class="btn btn-del btn-sm" form="delf-<?= (int)$f['id'] ?>" style="padding:2px 8px;font-size:12px"
                              data-confirm="첨부파일을 삭제합니다. 계속할까요?">×</button>
                    </div>
                  <?php endforeach; endif; ?>
                </td>
                <td class="c">
                  <button class="bdg <?= $r['is_published'] ? 'bdg-on' : 'bdg-off' ?>" form="tg-<?= (int)$r['id'] ?>"
                          style="border:0;cursor:pointer;font-family:inherit"><?= $r['is_published'] ? '게시중' : '숨김' ?></button>
                </td>
                <td class="r nowrap">
                  <a href="resources.php?mode=edit&id=<?= (int)$r['id'] ?>" class="btn btn-gho btn-sm">수정</a>
                  <button class="btn btn-del btn-sm" form="del-<?= (int)$r['id'] ?>"
                          data-confirm="「<?= h($r['title']) ?>」 자료와 첨부파일을 모두 삭제합니다. 계속할까요?">삭제</button>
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
<?php foreach ($files as $list): foreach ($list as $f): ?>
  <form method="post" id="delf-<?= (int)$f['id'] ?>" hidden>
    <?= csrf_field() ?><input type="hidden" name="do" value="delete_file"><input type="hidden" name="file_id" value="<?= (int)$f['id'] ?>">
  </form>
<?php endforeach; endforeach; ?>

<?php require __DIR__ . '/_layout-foot.php'; ?>
