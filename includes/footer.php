</main>
<footer class="site-footer">
  <div class="wrap footer-row">
    <div>
      <div class="brand light"><?= e(COMPANY) ?></div>
      <p><?= e(SITE_TAGLINE) ?> · sejak <?= FOUNDED ?></p>
    </div>
    <div>
      <h4>Kantor Pusat</h4>
      <p><?= e(SITE_ADDRESS) ?></p>
    </div>
    <div>
      <h4>Kontak</h4>
      <p><?php foreach (SITE_PHONES as $i => $n): ?><?= $i ? ' · ' : '' ?><a href="<?= e(tel($n)) ?>"><?= e($n) ?></a><?php endforeach; ?><br><a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></p>
    </div>
  </div>
  <div class="wrap copy">© <?= date('Y') ?> <?= e(COMPANY) ?>. All Rights Reserved. www.jaya-express.com</div>
</footer>
<script src="<?= e($base ?? '') ?>assets/js/app.js"></script>
</body>
</html>
