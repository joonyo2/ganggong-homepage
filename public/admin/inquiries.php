<?php
$ADMIN_TITLE = '문의 관리';
$ADMIN_NAV   = 'inq';
require __DIR__ . '/_layout.php';

$ST = ['new'=>'신규','answered'=>'답변완료','closed'=>'종료'];

if (($_GET['export'] ?? '') === 'csv') {
  $rows = q('SELECT * FROM inquiries ORDER BY created_at DESC');
  header('Content-Type: text/csv; charset=UTF-8');
  header('Content-Disposition: attachment; filename="강공회_문의_' . date('Ymd') . '.csv"');
  $out = fopen('php://output', 'w');
  fwrite($out, "\xEF\xBB\xBF");
  fputcsv($out, ['접수일시','상태','성명','기업명','연락처','이메일','제목','내용','처리메모']);
  foreach ($rows as $r) {
    fputcsv($out, [$r['created_at'], $ST[$r['status']] ?? $r['status'], $r['name'], $r['company'],
                   $r['phone'], $r['email'], $r['subject'], $r['message'], $r['admin_memo']]);
  }
  fclose($out);
  admin_log('export', 'inquiries', count($rows) . '건 CSV 내려받기');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['do'] ?? '') === 'delete') {
  if (!csrf_check())   { flash('보안 토큰이 유효하지 않습니다.', 'err'); }
  elseif (!is_super()) { flash('삭제는 최고관리자만 가능합니다.', 'err'); }
  else {
    $id = (int)($_POST['id'] ?? 0);
    ex('DELETE FROM inquiries WHERE id = ?', [$id]);
    admin_log('delete', 'inquiries', "#$id 삭제");
    flash('문의 1건을 삭제했습니다.');
  }
  header('Location: inquiries.php'); exit;
}

$status = $_GET['status'] ?? '';
$kw     = trim($_GET['kw'] ?? '');
$page   = max(1, (int)($_GET['p'] ?? 1));
$per    = 20;

$where = []; $args = [];
if (isset($ST[$status])) { $where[] = 'status = ?'; $args[] = $status; }
if ($kw !== '') {
  $where[] = '(name LIKE ? OR company LIKE ? OR subject LIKE ? OR message LIKE ?)';
  array_push($args, ...array_fill(0, 4, "%$kw%"));
}
$w = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$total = (int)qv("SELECT COUNT(*) FROM inquiries $w", $args, 0);
$pages = max(1, (int)ceil($total / $per));
$page  = min($page, $pages);
$rows  = q("SELECT * FROM inquiries $w ORDER BY created_at DESC LIMIT $per OFFSET " . (($page - 1) * $per), $args);

$counts = [];
foreach (q('SELECT status, COUNT(*) c FROM inquiries GROUP BY status') as $r) $counts[$r['status']] = (int)$r['c'];

function qs(array $over = []): string {
  return '?' . http_build_query(array_filter(array_merge(
    ['status' => $_GET['status'] ?? '', 'kw' => $_GET['kw'] ?? ''], $over
  ), fn($v) => $v !== '' && $v !== null));
}
?>

<div class="card">
  <div class="card-h">
    <div class="filters">
      <a class="chip <?= $status === '' ? 'on' : '' ?>" href="<?= h(qs(['status'=>''])) ?>">전체 <?= array_sum($counts) ?></a>
      <?php foreach ($ST as $k => $label): ?>
        <a class="chip <?= $status === $k ? 'on' : '' ?>" href="<?= h(qs(['status'=>$k])) ?>"><?= $label ?> <?= $counts[$k] ?? 0 ?></a>
      <?php endforeach; ?>
    </div>
    <div class="btn-row">
      <form class="search" method="get">
        <?php if ($status): ?><input type="hidden" name="status" value="<?= h($status) ?>"><?php endif; ?>
        <input type="text" name="kw" placeholder="성명·기업명·제목·내용" value="<?= h($kw) ?>">
        <button class="btn btn-gho btn-sm">검색</button>
      </form>
      <a href="inquiries.php?export=csv" class="btn btn-gho btn-sm">CSV 내려받기</a>
    </div>
  </div>

  <div class="card-b flush tbl-scroll">
    <?php if (!$rows): ?>
      <div class="empty"><span class="empty-ico"><?= icon('mail', 34) ?></span>
        <?= $kw || $status ? '조건에 맞는 문의가 없습니다.' : '아직 접수된 문의가 없습니다.' ?>
      </div>
    <?php else: ?>
      <table class="tbl">
        <thead><tr>
          <th class="c" style="width:60px">번호</th><th>성명</th><th>기업명</th><th>제목</th>
          <th class="c">상태</th><th class="nowrap">접수일시</th><th></th>
        </tr></thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td class="c mute"><?= (int)$r['id'] ?></td>
              <td class="strong"><?= h($r['name']) ?></td>
              <td class="mute"><?= h($r['company'] ?: '—') ?></td>
              <td><?= h($r['subject']) ?></td>
              <td class="c"><span class="bdg bdg-<?= h($r['status']) ?>"><?= $ST[$r['status']] ?? $r['status'] ?></span></td>
              <td class="mute nowrap"><?= date('Y.m.d H:i', strtotime($r['created_at'])) ?></td>
              <td class="r"><a href="inquiry-view.php?id=<?= (int)$r['id'] ?>" class="btn btn-gho btn-sm">보기</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

  <?php if ($pages > 1): ?>
    <div class="pager">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <?php if ($i === $page): ?><span class="on"><?= $i ?></span>
        <?php else: ?><a href="<?= h(qs(['p'=>$i])) ?>"><?= $i ?></a><?php endif; ?>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/_layout-foot.php'; ?>
