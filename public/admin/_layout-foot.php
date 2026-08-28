    </div><!-- /.body -->
  </div><!-- /.main -->
</div><!-- /.wrap -->

<script>
  // 삭제 등 되돌릴 수 없는 동작은 한 번 확인
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      if (!confirm(el.getAttribute('data-confirm'))) e.preventDefault();
    });
  });
</script>
</body>
</html>
