<?php
require_once __DIR__ . '/../includes/auth.php';
admin_session_start();
require_admin();

// 어떤 목록을 어떤 이름·필드로 편집할지. 여기 한 줄 추가하면 관리 화면이 생긴다.
$TYPES = [
  'history' => [
    'name' => '연혁', 'page' => '협회소개 › 연혁', 'ico' => 'clock',
    'group' => '연도', 'group_ph' => '2026',
    'title' => '내용', 'title_ph' => '(사)충남강공협회로 명칭 변경',
    'sub' => null, 'desc' => '비고', 'meta' => false,
  ],
  'officer' => [
    'name' => '임원', 'page' => '협회소개 › 조직도', 'ico' => 'user',
    'group' => '구분', 'group_ph' => '회장 / 부회장 / 감사 / 고문 / 사무국',
    'title' => '성명', 'title_ph' => '홍길동',
    'sub' => '직위', 'desc' => '소속·연락처', 'meta' => false,
  ],
  'director' => [
    'name' => '등기이사', 'page' => '협회소개 › 조직도', 'ico' => 'document',
    'group' => null, 'title' => '성명', 'title_ph' => '홍길동',
    'sub' => null, 'desc' => null, 'meta' => false,
  ],
  'committee' => [
    'name' => '위원회', 'page' => '협회활동 › 위원회', 'ico' => 'compass',
    'group' => null, 'title' => '위원회명', 'title_ph' => 'AI위원회',
    'sub' => '위원장', 'desc' => '한 줄 소개', 'meta' => true,
    'meta_hint' => '활동 내역을 한 줄에 하나씩 적어주세요.',
  ],
  'standing' => [
    'name' => '상설위원회', 'page' => '협회활동 › 위원회', 'ico' => 'scales',
    'group' => null, 'title' => '위원회명', 'title_ph' => '상벌위원회',
    'sub' => '위원장', 'desc' => '구성', 'meta' => false,
  ],
  'scholar' => [
    'name' => '학술위원', 'page' => '협회소개 › 조직도', 'ico' => 'academic',
    'group' => null, 'title' => '성명', 'title_ph' => '홍길동',
    'sub' => '전공', 'desc' => null, 'meta' => false,
  ],
  'expert' => [
    'name' => '전문위원', 'page' => '협회소개 › 조직도', 'ico' => 'scales',
    'group' => '구분', 'group_ph' => '내부 / 외부',
    'title' => '성명', 'title_ph' => '홍길동',
    'sub' => '자격', 'desc' => null, 'meta' => false,
  ],
  'partner' => [
    'name' => '협력기관', 'page' => '메인 › 함께하는 협력기관', 'ico' => 'partners',
    'group' => null, 'title' => '기관명', 'title_ph' => '충청남도',
    'sub' => null, 'desc' => null, 'meta' => false,
  ],
  'volunteer' => [
    'name' => '봉사활동', 'page' => '협회활동 › 봉사활동', 'ico' => 'giving',
    'group' => '연도', 'group_ph' => '2025',
    'title' => '활동명', 'title_ph' => '독거노인 후원물품 전달',
    'sub' => null, 'desc' => '내용', 'meta' => false,
  ],
];

$type = $_GET['type'] ?? array_key_first($TYPES);
if (!isset($TYPES[$type])) $type = array_key_first($TYPES);
$T = $TYPES[$type];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check()) { flash('보안 토큰이 유효하지 않습니다.', 'err'); header("Location: lists.php?type=$type"); exit; }
  $do = $_POST['do'] ?? '';

  if ($do === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    ex('DELETE FROM list_items WHERE id = ? AND list_type = ?', [$id, $type]);
    admin_log('delete', "list_items/$type", "#$id 삭제");
    flash('항목을 삭제했습니다.');

  } elseif ($do === 'toggle') {
    ex('UPDATE list_items SET is_active = 1 - is_active WHERE id = ? AND list_type = ?',
       [(int)($_POST['id'] ?? 0), $type]);

  } elseif ($do === 'order') {
    foreach ($_POST['ord'] ?? [] as $id => $v) {
      ex('UPDATE list_items SET display_order = ? WHERE id = ? AND list_type = ?', [(int)$v, (int)$id, $type]);
    }
    flash('노출 순서를 저장했습니다.');

  } elseif ($do === 'save') {
    $id    = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    if ($title === '') {
      flash($T['title'] . '을(를) 입력해 주세요.', 'err');
    } else {
      $group = $T['group'] ? trim($_POST['group_key'] ?? '') : null;
      $sub   = $T['sub']   ? trim($_POST['subtitle'] ?? '')  : null;
      $desc  = $T['desc']  ? trim($_POST['description'] ?? '') : null;

      $metaJson = null;
      if ($T['meta']) {
        $lines = array_values(array_filter(array_map('trim', explode("\n", $_POST['meta_items'] ?? ''))));
        $metaJson = json_encode(
          ['ico' => trim($_POST['meta_ico'] ?? ''), 'items' => $lines],
          JSON_UNESCAPED_UNICODE
        );
      }

      if ($id) {
        ex('UPDATE list_items SET group_key=?, title=?, subtitle=?, description=?, metadata=COALESCE(?, metadata)
             WHERE id=? AND list_type=?',
           [$group, $title, $sub, $desc, $metaJson, $id, $type]);
        admin_log('update', "list_items/$type", "#$id $title");
      } else {
        $next = (int)qv('SELECT COALESCE(MAX(display_order),0)+1 FROM list_items WHERE list_type = ?', [$type], 1);
        ex('INSERT INTO list_items (list_type, group_key, display_order, title, subtitle, description, metadata)
            VALUES (?,?,?,?,?,?,?)',
           [$type, $group, $next, $title, $sub, $desc, $metaJson]);
        admin_log('create', "list_items/$type", $title);
      }
      flash('저장했습니다.');
    }
  }
  header("Location: lists.php?type=$type"); exit;
}

$edit = null;
if (($_GET['mode'] ?? '') === 'edit' && ($eid = (int)($_GET['id'] ?? 0))) {
  $edit = q1('SELECT * FROM list_items WHERE id = ? AND list_type = ?', [$eid, $type]);
}
$editMeta = $edit ? meta($edit) : [];

$rows = q('SELECT * FROM list_items WHERE list_type = ? ORDER BY display_order, id', [$type]);

$ADMIN_TITLE = '페이지 목록 관리';
$ADMIN_NAV   = 'lists';
require __DIR__ . '/_layout.php';
?>

<div class="card">
  <div class="card-b">
    <div class="filters">
      <?php foreach ($TYPES as $k => $t): ?>
        <a class="chip <?= $type === $k ? 'on' : '' ?>" href="lists.php?type=<?= $k ?>">
          <?= icon($t['ico'], 16) ?><?= h($t['name']) ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-h"><div>
    <h2><?= $edit ? h($T['name']) . ' 수정' : h($T['name']) . ' 추가' ?></h2>
    <div class="sub">홈페이지 <?= h($T['page']) ?> 에 표시됩니다</div>
  </div></div>
  <div class="card-b">
    <form method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="do" value="save">
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
      <div class="form-grid">
        <?php if ($T['group']): ?>
          <div class="fld">
            <label for="group_key"><?= h($T['group']) ?></label>
            <input type="text" id="group_key" name="group_key" placeholder="<?= h($T['group_ph'] ?? '') ?>"
                   value="<?= h($edit['group_key'] ?? '') ?>">
          </div>
        <?php endif; ?>
        <div class="fld <?= $T['group'] ? '' : 'fld-full' ?>">
          <label for="title"><?= h($T['title']) ?> <span class="req">*</span></label>
          <input type="text" id="title" name="title" required placeholder="<?= h($T['title_ph'] ?? '') ?>"
                 value="<?= h($edit['title'] ?? '') ?>">
        </div>
        <?php if ($T['sub']): ?>
          <div class="fld">
            <label for="subtitle"><?= h($T['sub']) ?></label>
            <input type="text" id="subtitle" name="subtitle" value="<?= h($edit['subtitle'] ?? '') ?>">
          </div>
        <?php endif; ?>
        <?php if ($T['desc']): ?>
          <div class="fld fld-full">
            <label for="description"><?= h($T['desc']) ?></label>
            <input type="text" id="description" name="description" value="<?= h($edit['description'] ?? '') ?>">
          </div>
        <?php endif; ?>
        <?php if ($T['meta']): ?>
          <div class="fld">
            <label for="meta_ico">아이콘</label>
            <select id="meta_ico" name="meta_ico">
              <option value="">— 없음 —</option>
              <?php foreach (icon_names() as $ic): if ($ic === 'dot') continue; ?>
                <option value="<?= h($ic) ?>" <?= ($editMeta['ico'] ?? '') === $ic ? 'selected' : '' ?>><?= h($ic) ?></option>
              <?php endforeach; ?>
            </select>
            <span class="hint">
              고른 아이콘:
              <span class="ico-pick"><?= icon($editMeta['ico'] ?? 'dot', 22) ?></span>
              — 전체 모양은 <a href="icons.php" target="_blank" rel="noopener">아이콘 목록</a>에서 볼 수 있습니다.
            </span>
          </div>
          <div class="fld fld-full">
            <label for="meta_items">활동 내역</label>
            <textarea id="meta_items" name="meta_items" rows="5"
                      placeholder="한 줄에 하나씩"><?= h(implode("\n", $editMeta['items'] ?? [])) ?></textarea>
            <span class="hint"><?= h($T['meta_hint'] ?? '') ?></span>
          </div>
        <?php endif; ?>
      </div>
      <div class="form-actions">
        <button class="btn btn-pri"><?= $edit ? '수정 저장' : '추가' ?></button>
        <?php if ($edit): ?><a href="lists.php?type=<?= $type ?>" class="btn btn-gho">취소</a><?php endif; ?>
      </div>
    </form>
  </div>
</div>

<form method="post">
  <?= csrf_field() ?>
  <input type="hidden" name="do" value="order">
  <div class="card">
    <div class="card-h">
      <div><h2><?= h($T['name']) ?> 목록 <span class="mute">(<?= count($rows) ?>건)</span></h2>
        <div class="sub">순서 숫자가 작을수록 앞에 나옵니다</div></div>
      <?php if ($rows): ?><button class="btn btn-gho btn-sm">순서 저장</button><?php endif; ?>
    </div>
    <div class="card-b flush tbl-scroll">
      <?php if (!$rows): ?>
        <div class="empty"><span class="empty-ico"><?= icon($T['ico'], 34) ?></span>등록된 <?= h($T['name']) ?> 항목이 없습니다.</div>
      <?php else: ?>
        <table class="tbl">
          <thead><tr>
            <th class="c ord">순서</th>
            <?php if ($T['group']): ?><th style="width:110px"><?= h($T['group']) ?></th><?php endif; ?>
            <th><?= h($T['title']) ?></th>
            <?php if ($T['sub']): ?><th><?= h($T['sub']) ?></th><?php endif; ?>
            <?php if ($T['desc']): ?><th><?= h($T['desc']) ?></th><?php endif; ?>
            <th class="c" style="width:80px">표시</th><th></th>
          </tr></thead>
          <tbody>
            <?php foreach ($rows as $r): $m = meta($r); ?>
              <tr>
                <td class="ord"><input type="number" name="ord[<?= (int)$r['id'] ?>]" value="<?= (int)$r['display_order'] ?>"></td>
                <?php if ($T['group']): ?><td class="mute"><?= h($r['group_key'] ?: '—') ?></td><?php endif; ?>
                <td class="strong">
                  <?php if (!empty($m['ico'])): ?><span class="ico-pick"><?= icon($m['ico'], 18) ?></span><?php endif; ?>
                  <?= h($r['title']) ?>
                  <?php if (!empty($m['items'])): ?>
                    <div class="mute" style="font-size:13px"><?= count($m['items']) ?>개 활동내역</div>
                  <?php endif; ?>
                </td>
                <?php if ($T['sub']): ?><td class="mute"><?= h($r['subtitle'] ?: '—') ?></td><?php endif; ?>
                <?php if ($T['desc']): ?><td class="mute"><?= h($r['description'] ?: '—') ?></td><?php endif; ?>
                <td class="c">
                  <button class="bdg <?= $r['is_active'] ? 'bdg-on' : 'bdg-off' ?>" form="tg-<?= (int)$r['id'] ?>"
                          style="border:0;cursor:pointer;font-family:inherit"><?= $r['is_active'] ? '표시' : '숨김' ?></button>
                </td>
                <td class="r nowrap">
                  <a href="lists.php?type=<?= $type ?>&mode=edit&id=<?= (int)$r['id'] ?>" class="btn btn-gho btn-sm">수정</a>
                  <button class="btn btn-del btn-sm" form="del-<?= (int)$r['id'] ?>"
                          data-confirm="「<?= h($r['title']) ?>」 항목을 삭제합니다. 계속할까요?">삭제</button>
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
