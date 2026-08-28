<?php
$ADMIN_TITLE = '가입신청 관리';
$ADMIN_NAV   = 'apps';
require __DIR__ . '/_layout.php';

$ST = ['new'=>'신규','reviewing'=>'검토중','approved'=>'승인','rejected'=>'반려'];

// CSV 내보내기
if (($_GET['export'] ?? '') === 'csv') {
  $rows = q('SELECT * FROM applications ORDER BY created_at DESC');
  header('Content-Type: text/csv; charset=UTF-8');
  header('Content-Disposition: attachment; filename="강공회_가입신청_' . date('Ymd') . '.csv"');
  $out = fopen('php://output', 'w');
  fwrite($out, "\xEF\xBB\xBF");   // 엑셀 한글 깨짐 방지 BOM
  fputcsv($out, ['접수일시','상태','가입자명','생년월일','기업(기관)명','대표자명','사업장 주소',
                 '주요 생산품/서비스','설립연도','전화','팩스','휴대전화','이메일','추천인','전달사항','처리메모']);
  foreach ($rows as $r) {
    fputcsv($out, [$r['created_at'], $ST[$r['status']] ?? $r['status'], $r['applicant'], $r['birth'],
      $r['company'], $r['ceo'], $r['address'], $r['product'], $r['founded'], $r['tel'], $r['fax'],
      $r['mobile'], $r['email'], $r['referrer'], $r['memo'], $r['admin_memo']]);
  }
  fclose($out);
  admin_log('export', 'applications', count($rows) . '건 CSV 내려받기');
  exit;
}

// 삭제 (최고관리자만)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['do'] ?? '') === 'delete') {
  if (!csrf_check())  { flash('보안 토큰이 유효하지 않습니다.', 'err'); }
  elseif (!is_super()){ flash('삭제는 최고관리자만 가능합니다.', 'err'); }
  else {
    $id = (int)($_POST['id'] ?? 0);
    ex('DELETE FROM applications WHERE id = ?', [$id]);
    admin_log('delete', 'applications', "#$id 삭제");
    flash('신청 1건을 삭제했습니다.');
  }
  header('Location: applications.php'); exit;
}

// 목록 조회
$status = $_GET['status'] ?? '';
$kw     = trim($_GET['kw'] ?? '');
$page   = max(1, (int)($_GET['p'] ?? 1));
$per    = 20;

$where = []; $args = [];
if (isset($ST[$status])) { $where[] = 'status = ?'; $args[] = $status; }
if ($kw !== '') {
  $where[] = '(applicant LIKE ? OR company LIKE ? OR ceo LIKE ? OR mobile LIKE ? OR email LIKE ?)';
  array_push($args, ...array_fill(0, 5, "%$kw%"));
}
$w = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$total = (int)qv("SELECT COUNT(*) FROM applications $w", $args, 0);
$pages = max(1, (int)ceil($total / $per));
$page  = min($page, $pages);
$rows  = q("SELECT * FROM applications $w ORDER BY created_at DESC LIMIT $per OFFSET " . (($page - 1) * $per), $args);

$counts = [];
foreach (q('SELECT status, COUNT(*) c FROM applications GROUP BY status') as $r) $counts[$r['status']] = (int)$r['c'];

function qs(array $over = []): string {
  return '?' . http_build_query(array_filter(array_merge(
    ['status' => $_GET['status'] ?? '', 'kw' => $_GET['kw'] ?? ''], $over
  ), fn($v) => $v !== '' && $v !== null));
}
?>

<div class="card">
  <div class="card-h">
    <div class="filters">
      <a class="chip <?= $status === '' ? 'on' : '' ?>" href="<?= h(qs(['status'=>''])) ?>">전체 <?= $total && $status==='' ? $total : array_sum($counts) ?></a>
      <?php foreach ($ST as $k => $label): ?>
        <a class="chip <?= $status === $k ? 'on' : '' ?>" href="<?= h(qs(['status'=>$k])) ?>">
          <?= $label ?> <?= $counts[$k] ?? 0 ?>
        </a>
      <?php endforeach; ?>
    </div>
    <div class="btn-row">
      <form class="search" method="get">
        <?php if ($status): ?><input type="hidden" name="status" value="<?= h($status) ?>"><?php endif; ?>
        <input type="text" name="kw" placeholder="신청인·기업명·연락처" value="<?= h($kw) ?>">
        <button class="btn btn-gho btn-sm">검색</button>
      </form>
      <a href="applications.php?export=csv" class="btn btn-gho btn-sm">CSV 내려받기</a>
    </div>
  </div>

  <div class="card-b flush tbl-scroll">
    <?php if (!$rows): ?>
      <div class="empty"><span class="empty-ico"><?= icon('mail', 34) ?></span>
        <?= $kw || $status ? '조건에 맞는 신청이 없습니다.' : '아직 접수된 가입신청이 없습니다.' ?>
      </div>
    <?php else: ?>
      <table class="tbl">
        <thead><tr>
          <th class="c" style="width:60px">번호</th><th>신청인</th><th>기업(기관)명</th><th>대표자</th>
          <th>연락처</th><th class="c">상태</th><th class="nowrap">접수일시</th><th></th>
        </tr></thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td class="c mute"><?= (int)$r['id'] ?></td>
              <td class="strong"><?= h($r['applicant']) ?></td>
              <td><?= h($r['company']) ?></td>
              <td class="mute"><?= h($r['ceo']) ?></td>
              <td class="mute nowrap"><?= h($r['mobile']) ?></td>
              <td class="c"><span class="bdg bdg-<?= h($r['status']) ?>"><?= $ST[$r['status']] ?? $r['status'] ?></span></td>
              <td class="mute nowrap"><?= date('Y.m.d H:i', strtotime($r['created_at'])) ?></td>
              <td class="r nowrap">
                <a href="application-view.php?id=<?= (int)$r['id'] ?>" class="btn btn-gho btn-sm">보기</a>
              </td>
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
