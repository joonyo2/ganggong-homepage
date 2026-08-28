<?php
$PAGE_SLUG = 'gallery';
$pageDesc  = '(사)충남강공협회 활동 갤러리 — 교육과정, 정기총회, 회원 행사 현장 사진.';
require __DIR__ . '/includes/subpage.php';

// 사진 목록 — 관리자 콘솔(admin/gallery.php)에서 등록·정렬한다.
$PHOTOS = q('SELECT title, taken_on, image_path, description
               FROM gallery WHERE is_published = 1
              ORDER BY display_order, id');
?>

<p class="lead-text">
  교육과정·정기총회·기업 방문·봉사활동 현장 사진입니다.
</p>

<?php if (!$PHOTOS): ?>
  <div class="note-box">※ 등록된 사진이 없습니다.</div>
<?php else: ?>
  <div class="gallery">
    <?php foreach ($PHOTOS as $p): ?>
      <figure class="gal-item">
        <div class="gal-thumb">
          <img src="<?= h($p['image_path']) ?>" alt="<?= h($p['title']) ?>" loading="lazy">
        </div>
        <figcaption>
          <strong><?= h($p['title']) ?></strong>
          <?php if ($p['taken_on']): ?><span><?= h($p['taken_on']) ?></span><?php endif; ?>
          <?php if ($p['description']): ?><span><?= h($p['description']) ?></span><?php endif; ?>
        </figcaption>
      </figure>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="note-box">
  ※ 활동 사진을 계속 수집·게시하고 있습니다.
  보유하신 협회 행사 사진은 <a href="join-contact.php">문의하기</a> 또는
  사무국 이메일(<?= h($SITE['email']) ?>)로 보내주시면 갤러리에 반영합니다.
</div>

<?php require __DIR__ . '/includes/subpage-foot.php'; ?>
