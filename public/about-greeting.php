<?php
$PAGE_SLUG = 'greeting';
$pageDesc  = '배움이 실천으로, 실천이 성과로 이어지는 협회를 만들어가겠습니다. (사)충남강공협회 회장 이정구 인사말.';
require __DIR__ . '/includes/subpage.php';
?>

<div class="greeting">
  <blockquote class="greeting-slogan">
    “<span class="red">생존</span>의 연대를 넘어 <span class="gold">성장</span>의 꽃을 피우는 동행”
  </blockquote>

  <div class="greeting-body">
    <figure class="greeting-photo">
      <img src="assets/img/chairman.jpg" alt="(사)충남강공협회 회장 이정구">
      <figcaption>
        <strong>이정구</strong>
        <span>제 회장 · ㈜케이엠에프</span>
      </figcaption>
    </figure>

    <div class="greeting-text">
      <p>
        (사)충남 강하게공부하는기업인협회는 끊임없는 배움과 실천을 통해 기업인의 역량을 높이고,
        변화하는 시대에 능동적으로 대응하는 <strong>기업인 공동체</strong>입니다.
      </p>
      <p>
        급변하는 경영환경 속에서 회원 간 교류와 경험을 나누는 장을 마련하고,
        새로운 기술과 산업의 흐름을 공유하며 기업의 경쟁력을 높여가겠습니다.
      </p>
      <p>
        또한 지역 대학 및 유관기관과의 협력을 통해 <strong>산·학·관의 연결</strong>을 강화하고,
        기업에 실질적인 도움이 되는 기회를 만들어가겠습니다.
      </p>
      <p>
        나아가 지역사회와 함께하는 나눔과 사회공헌을 통해
        충남의 건강한 기업문화 조성에도 힘쓰겠습니다.
      </p>
      <p class="greeting-closing">
        배움이 실천으로, 실천이 성과로 이어지는 협회를 만들어가겠습니다.<br>
        감사합니다.
      </p>
      <p class="greeting-sign">
        사단법인 충남 강하게공부하는기업인협회 회장 <strong>이 정 구</strong>
      </p>
    </div>
  </div>
</div>

<div class="page-cta">
  <div class="page-cta-text">
    <h3>강하게 공부하는 기업인, 함께하시겠습니까?</h3>
    <p>충남 지역 기업인 네트워크에 합류하여 교육·협력·성장의 기회를 누리세요.</p>
  </div>
  <a href="join-guide.php" class="btn btn-gold">회원가입 안내</a>
</div>

<?php require __DIR__ . '/includes/subpage-foot.php'; ?>
