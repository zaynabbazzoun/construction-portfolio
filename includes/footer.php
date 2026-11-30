<?php
$contact = getSection($pdo, 'contact');
$contactItems = getItems($pdo, 'contact');
$contactIconMap = ['phone' => 'telephone', 'mail' => 'envelope', 'map-pin' => 'geo-alt'];
?>
<footer id="contact" class="site-footer" aria-labelledby="contact-heading">
  <div class="container">
    <div class="row g-4 align-items-start">
      <div class="col-lg-6">
        <p class="site-footer-eyebrow"><?= e(field($contact, 'small_label', 'Contact')) ?></p>
        <h2 id="contact-heading" class="site-footer-title"><?= e(field($contact, 'heading', 'Contact')) ?></h2>
        <p class="site-footer-description"><?= e(field($contact, 'description')) ?></p>
      </div>
      <div class="col-lg-6">
        <div class="site-footer-details">
          <?php foreach ($contactItems as $item): ?>
            <div class="site-footer-detail">
              <span class="site-footer-icon" aria-hidden="true"><i class="bi bi-<?= e($contactIconMap[$item['icon']] ?? $item['icon']) ?>"></i></span>
              <div>
                <span class="site-footer-label"><?= e($item['title']) ?></span>
                <span class="site-footer-value"><?= e($item['value']) ?></span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <div class="site-footer-bottom">
      <span><?= e(field($general, 'site_name', 'Construction Portfolio')) ?></span>
      <span><?= e(field($general, 'footer_text', 'Construction portfolio')) ?></span>
    </div>
  </div>
</footer>

<a href="#home" class="to-top" aria-label="Back to top"><i class="bi bi-arrow-up"></i></a>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>