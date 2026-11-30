<?php
$about    = getSection($pdo, 'about');
$features = getItems($pdo, 'about');
?>
<section id="about" class="section">
  <div class="container">

    <div class="section-head text-center">
      <h2 class="section-title"><?= e(field($about, 'heading')) ?></h2>
      <p class="section-sub"><?= e(field($about, 'subtitle')) ?></p>
    </div>

    <div class="row align-items-center g-5">

      <div class="col-lg-5">
        <div class="about-images">
        <img class="about-img-main" src="<?= e(field($about, 'image_main')) ?>" alt="<?= e(field($about, 'image_main_alt')) ?>">
        <img class="about-img-second" src="<?= e(field($about, 'image_secondary')) ?>" alt="<?= e(field($about, 'image_secondary_alt')) ?>">
          <div class="about-badge">
            <strong><?= e(field($about, 'badge_number')) ?></strong>
            <span><?= e(field($about, 'badge_label')) ?></span>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="row g-3">
          <?php foreach ($features as $f): ?>
            <div class="col-md-6">
              <div class="feature-card">
                <div class="icon-box"><i class="bi bi-<?= e($f['icon']) ?>"></i></div>
                <div>
                  <h3 class="feature-title"><?= e($f['title']) ?></h3>
                  <p class="feature-text"><?= e($f['description']) ?></p>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="d-flex flex-wrap gap-3 mt-4">
          <button type="button" class="btn btn-orange">
            <?= e(field($about, 'button1_text')) ?> <i class="bi bi-arrow-right"></i>
          </button>
          <button type="button" class="btn btn-outline-dark">
            <?= e(field($about, 'button2_text')) ?>
          </button>
        </div>
      </div>

    </div>
  </div>
</section>