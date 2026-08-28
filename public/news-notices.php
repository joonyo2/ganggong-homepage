<?php
$PAGE_SLUG = 'notices';
$pageDesc  = '(사)충남강공협회 공지사항 — 정기총회, 교육과정 모집, 업무협약 등 협회 소식.';
require __DIR__ . '/includes/subpage.php';

// 공지 목록 — 관리자 콘솔(admin/notices.php)에서 등록·수정한다.
$NOTICES = q('SELECT category, title, published_at AS date, is_pinned
                FROM notices WHERE is_published = 1
               ORDER BY is_pinned DESC, published_at DESC, id DESC');

$CAT_CLASS = ['공지'=>'c-notice','협약'=>'c-mou','모집'=>'c-open','수상'=>'c-award','행사'=>'c-event','봉사'=>'c-vol'];
$total = count($NOTICES);
?>

<div class="board-top">
  <span class="board-count">전체 <strong><?= $total ?></strong>건</span>
</div>

<table class="board">
  <thead>
    <tr>
      <th style="width:70px">번호</th>
      <th style="width:90px">구분</th>
      <th>제목</th>
      <th style="width:120px">등록일</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($NOTICES as $i => $n): ?>
      <tr>
        <td class="b-no"><?= $total - $i ?></td>
        <td><span class="b-cat <?= $CAT_CLASS[$n['category']] ?? '' ?>"><?= h($n['category']) ?></span></td>
        <td class="b-title">
          <?php if (!empty($n['is_pinned'])): ?><span class="b-cat bdg-pin" style="background:var(--gold);color:#fff;margin-right:6px">고정</span><?php endif; ?>
          <?= h($n['title']) ?>
        </td>
        <td class="b-date"><?= h(str_replace('-', '.', $n['date'])) ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php if (!$NOTICES): ?>
  <div class="note-box">
    ※ 등록된 공지가 없습니다. 문의 사항은 협회 사무국(<?= h($SITE['tel']) ?>)으로 연락 주시기 바랍니다.
  </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/subpage-foot.php'; ?>
