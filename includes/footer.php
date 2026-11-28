</main>
<footer class="site-footer">
  <div class="wrap grid-3">
    <div>
      <div class="brand light"><?= e(COMPANY) ?></div>
      <p><?= e(SITE_TAGLINE) ?></p>
      <p>Berdiri sejak <?= FOUNDED ?>.</p>
    </div>
    <div>
      <h4>Menu</h4>
      <?php foreach (NAV as $file => $label): ?><a href="<?= e($file) ?>"><?= e($label) ?></a><?php endforeach; ?>
    </div>
    <div>
      <h4>Kontak</h4>
      <p><b>Kantor Pusat</b><br><?= e(SITE_ADDRESS) ?></p>
      <p><?php foreach (SITE_PHONES as $n): ?><a href="<?= e(tel($n)) ?>"><?= e($n) ?></a><?php endforeach; ?></p>
      <p><a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></p>
    </div>
  </div>
  <div class="wrap copy">© <?= date('Y') ?> <?= e(COMPANY) ?>. All Rights Reserved. www.jaya-express.com</div>
</footer>
<script src="assets/js/app.js"></script>
</body>
</html>
