</main>
<footer class="site-footer">
  <div class="wrap grid-3">
    <div>
      <div class="brand light"><span class="logo">J</span><span>Jaya<b>Express</b></span></div>
      <p><?= e(SITE_TAGLINE) ?></p>
    </div>
    <div>
      <h4>Menu</h4>
      <?php foreach (NAV as $file => $label): ?><a href="<?= e($file) ?>"><?= e($label) ?></a><?php endforeach; ?>
    </div>
    <div>
      <h4>Kontak</h4>
      <p><?= e(SITE_ADDRESS) ?></p>
      <p><?= e(SITE_PHONE) ?><br><?= e(SITE_EMAIL) ?></p>
    </div>
  </div>
  <div class="wrap copy">© <?= date('Y') ?> <?= e(SITE_NAME) ?> Ekspedisi. Seluruh hak cipta dilindungi.</div>
</footer>
<script src="assets/js/app.js"></script>
<!-- Vercel Web Analytics -->
<script>
  window.va = window.va || function () { (window.vaq = window.vaq || []).push(arguments); };
</script>
<script defer src="https://cdn.vercel-insights.com/v1/script.js"></script>
</body>
</html>
