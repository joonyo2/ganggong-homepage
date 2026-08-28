<?php
$ADMIN_TITLE = '대시보드';
$ADMIN_NAV   = 'dashboard';
require __DIR__ . '/_layout.php';

$newApp   = (int)qv("SELECT COUNT(*) FROM applications WHERE status='new'", [], 0);
$allApp   = (int)qv("SELECT COUNT(*) FROM applications", [], 0);
$newInq   = (int)qv("SELECT COUNT(*) FROM inquiries WHERE status='new'", [], 0);
$allInq   = (int)qv("SELECT COUNT(*) FROM inquiries", [], 0);
$notices  = (int)qv("SELECT COUNT(*) FROM notices WHERE is_published=1", [], 0);
$monthApp = (int)qv("SELECT COUNT(*) FROM applications WHERE created_at >= DATE_FORMAT(NOW(),'%Y-%m-01')", [], 0);

$recentApp = q("SELECT id, applicant, company, mobile, status, created_at
                  FROM applications ORDER BY created_at DESC LIMIT 6");
$recentInq = q("SELECT id, name, subject, status, created_at
                  FROM inquiries ORDER BY created_at DESC LIMIT 6");

$ST_APP = ['new'=>'신규','reviewing'=>'검토중','approved'=>'승인','rejected'=>'반려'];
$ST_INQ = ['new'=>'신규','answered'=>'답변완료','closed'=>'종료'];
?>

<div class="stats">
  <a class="stat" href="applications.php?status=new">
    <div class="stat-label">처리 대기 가입신청</div>
    <div class="stat-num <?= $newApp ? 'hot' : '' ?>"><?= $newApp ?></div>
    <div class="stat-sub">전체 <?= $allApp ?>건</div>
  </a>
  <a class="stat" href="inquiries.php?status=new">
    <div class="stat-label">미답변 문의</div>
    <div class="stat-num <?= $newInq ? 'hot' : '' ?>"><?= $newInq ?></div>
    <div class="stat-sub">전체 <?= $allInq ?>건</div>
  </a>
  <a class="stat" href="applications.php">
    <div class="stat-label">이번 달 신청</div>
    <div class="stat-num"><?= $monthApp ?></div>
    <div class="stat-sub"><?= date('Y년 n월') ?></div>
  </a>
  <a class="stat" href="notices.php">
    <div class="stat-label">게시 중인 공지</div>
    <div class="stat-num"><?= $notices ?></div>
    <div class="stat-sub">공지사항</div>
  </a>
</div>

<div class="card">
  <div class="card-h">
    <div><h2>최근 회원가입 신청</h2><div class="sub">홈페이지 온라인 신청서로 접수된 내역</div></div>
    <a href="applications.php" class="btn btn-gho btn-sm">전체 보기</a>
  </div>
  <div class="card-b flush tbl-scroll">
    <?php if (!$recentApp): ?>
      <div class="empty"><span class="empty-ico"><?= icon('mail', 34) ?></span>아직 접수된 가입신청이 없습니다.</div>
    <?php else: ?>
      <table class="tbl">
        <thead><tr><th>신청인</th><th>기업명</th><th>연락처</th><th class="c">상태</th><th class="nowrap">접수일시</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($recentApp as $r): ?>
            <tr>
              <td class="strong"><?= h($r['applicant']) ?></td>
              <td><?= h($r['company']) ?></td>
              <td class="mute"><?= h($r['mobile']) ?></td>
              <td class="c"><span class="bdg bdg-<?= h($r['status']) ?>"><?= $ST_APP[$r['status']] ?? $r['status'] ?></span></td>
              <td class="mute nowrap"><?= date('Y.m.d H:i', strtotime($r['created_at'])) ?></td>
              <td class="r"><a href="application-view.php?id=<?= (int)$r['id'] ?>" class="btn btn-gho btn-sm">보기</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>

<div class="card">
  <div class="card-h">
    <div><h2>최근 문의</h2><div class="sub">홈페이지 문의하기로 접수된 내역</div></div>
    <a href="inquiries.php" class="btn btn-gho btn-sm">전체 보기</a>
  </div>
  <div class="card-b flush tbl-scroll">
    <?php if (!$recentInq): ?>
      <div class="empty"><span class="empty-ico"><?= icon('mail', 34) ?></span>아직 접수된 문의가 없습니다.</div>
    <?php else: ?>
      <table class="tbl">
        <thead><tr><th>성명</th><th>제목</th><th class="c">상태</th><th class="nowrap">접수일시</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($recentInq as $r): ?>
            <tr>
              <td class="strong"><?= h($r['name']) ?></td>
              <td><?= h($r['subject']) ?></td>
              <td class="c"><span class="bdg bdg-<?= h($r['status']) ?>"><?= $ST_INQ[$r['status']] ?? $r['status'] ?></span></td>
              <td class="mute nowrap"><?= date('Y.m.d H:i', strtotime($r['created_at'])) ?></td>
              <td class="r"><a href="inquiry-view.php?id=<?= (int)$r['id'] ?>" class="btn btn-gho btn-sm">보기</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>

<?php require __DIR__ . '/_layout-foot.php'; ?>
