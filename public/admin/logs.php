<?php
$ADMIN_TITLE = '활동 기록';
$ADMIN_NAV   = 'logs';
require_once __DIR__ . '/../includes/auth.php';
admin_session_start();
require_super();
require __DIR__ . '/_layout.php';

$page = max(1, (int)($_GET['p'] ?? 1));
$per  = 40;
$total = (int)qv('SELECT COUNT(*) FROM admin_logs', [], 0);
$pages = max(1, (int)ceil($total / $per));
$page  = min($page, $pages);

$rows = q('SELECT l.*, u.username, u.name FROM admin_logs l
           LEFT JOIN admin_users u ON u.id = l.admin_id
           ORDER BY l.id DESC LIMIT ' . $per . ' OFFSET ' . (($page - 1) * $per));

$ACT = ['login'=>'로그인','logout'=>'로그아웃','create'=>'등록','update'=>'수정','delete'=>'삭제','export'=>'내보내기'];
?>

<div class="card">
  <div class="card-h"><div><h2>관리자 활동 기록 <span class="mute">(<?= $total ?>건)</span></h2>
    <div class="sub">누가 언제 무엇을 바꿨는지 확인합니다</div></div></div>
  <div class="card-b flush tbl-scroll">
    <?php if (!$rows): ?>
      <div class="empty"><span class="empty-ico"><?= icon('document', 34) ?></span>기록이 없습니다.</div>
    <?php else: ?>
      <table class="tbl">
        <thead><tr>
          <th class="nowrap" style="width:150px">일시</th><th style="width:140px">관리자</th>
          <th class="c" style="width:90px">동작</th><th style="width:150px">대상</th><th>내용</th>
        </tr></thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td class="mute nowrap"><?= date('Y.m.d H:i:s', strtotime($r['created_at'])) ?></td>
              <td><?= h($r['name'] ?? '—') ?> <span class="mute"><?= $r['username'] ? '(' . h($r['username']) . ')' : '' ?></span></td>
              <td class="c"><span class="bdg bdg-cat"><?= $ACT[$r['action']] ?? h($r['action']) ?></span></td>
              <td class="mute"><?= h($r['target'] ?? '—') ?></td>
              <td><?= h($r['summary'] ?? '') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
  <?php if ($pages > 1): ?>
    <div class="pager">
      <?php for ($i = max(1, $page - 4); $i <= min($pages, $page + 4); $i++): ?>
        <?php if ($i === $page): ?><span class="on"><?= $i ?></span>
        <?php else: ?><a href="logs.php?p=<?= $i ?>"><?= $i ?></a><?php endif; ?>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/_layout-foot.php'; ?>
