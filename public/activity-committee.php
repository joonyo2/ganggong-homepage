<?php
$PAGE_SLUG = 'committee';
$pageDesc  = '지원사업·홍보·학술·협력·수출마케팅·AI — (사)충남강공협회 6개 전문위원회 활동 안내.';
require __DIR__ . '/includes/subpage.php';

// 위원회 — 관리자 콘솔(admin/lists.php?type=committee)에서 관리한다.
$COMMITTEES = items('committee');
$STANDING   = items('standing');
?>

<p class="lead-text">
  협회 사업은 <strong>6개 전문위원회</strong>가 분야를 나누어 담당합니다.
  지원사업 정보 제공, 홍보, 교육과정 발굴, 회원 교류, 판로·수출, AI 활용이 각 위원회의 업무입니다.
  위원회별 위원장과 활동 내역은 아래와 같습니다.
</p>

<div class="comm-list">
  <?php foreach ($COMMITTEES as $c): $m = meta($c); ?>
    <section class="comm-card">
      <header class="comm-head">
        <?php if (!empty($m['ico'])): ?><span class="comm-ico"><?= icon($m['ico'], 26) ?></span><?php endif; ?>
        <div class="comm-titles">
          <h3><?= h($c['title']) ?></h3>
          <?php if ($c['description']): ?><p class="comm-lead"><?= h($c['description']) ?></p><?php endif; ?>
        </div>
        <?php if ($c['subtitle']): ?>
          <span class="comm-head-badge">위원장 <strong><?= h($c['subtitle']) ?></strong></span>
        <?php endif; ?>
      </header>
      <?php if (!empty($m['items'])): ?>
        <ul class="comm-items">
          <?php foreach ($m['items'] as $it): ?><li><?= h($it) ?></li><?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>
  <?php endforeach; ?>
</div>

<!-- 상설위원회 -->
<h3 class="block-title">상설위원회</h3>
<table class="tbl">
  <thead><tr><th>위원회</th><th>위원장</th><th>구성</th></tr></thead>
  <tbody>
    <?php foreach ($STANDING as $s): ?>
      <tr>
        <td><?= h($s['title']) ?></td>
        <td><?= h($s['subtitle'] ?: '—') ?></td>
        <td><?= h($s['description'] ?: '—') ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<div class="page-cta">
  <div class="page-cta-text">
    <h3>전체 조직 구성이 궁금하시다면</h3>
    <p>회장단·사무국·학술위원·전문위원까지 조직도에서 한눈에 확인하세요.</p>
  </div>
  <a href="about-organization.php" class="btn btn-gold">조직도 보기</a>
</div>

<?php require __DIR__ . '/includes/subpage-foot.php'; ?>
