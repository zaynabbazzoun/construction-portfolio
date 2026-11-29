<?php
$services = getSection($pdo, 'services');
$cards    = getItems($pdo, 'services');
?>
<section id="services" class="section section-light">
  <div class="container">
    <div class="section-head text-center">
      <h2 class="section-title"><?= e(field($services, 'heading')) ?></h2>
      <p class="section-sub"><?= e(field($services, 'subtitle')) ?></p>
    </div>

    <div class="row g-4">

      <div class="col-lg-4">
        <div class="service-feature"
             style="background-image: url('<?= e(field($services, 'image')) ?>');">
          <div class="service-feature-body">
            <h3><?= e(field($services, 'image_caption')) ?></h3>
            <button type="button" class="link-orange">
              <?= e(field($services, 'link_text')) ?> <i class="bi bi-arrow-right"></i>
            </button>
          </div>
        </div>
      </div>

<div class="col-lg-8">
  <div class="services-grid">
    <?php foreach ($cards as $c): ?>
      <div class="feature-card">
        <div class="icon-box"><i class="bi bi-<?= e($c['icon']) ?>"></i></div>
        <div>
          <h3 class="feature-title"><?= e($c['title']) ?></h3>
          <p class="feature-text"><?= e($c['description']) ?></p>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

    </div>
  </div>
</section>