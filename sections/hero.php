<?php
$hero     = getSection($pdo, 'hero');
$counters = getItems($pdo, 'hero');
?>
<section id="home" class="hero"
         style="background-image: url('<?= e(field($hero, 'background_image')) ?>');">
  <div class="hero-overlay"></div>

  <div class="container position-relative">
    <span class="hero-badge">
      <i class="bi bi-building"></i> <?= e(field($hero, 'small_heading')) ?>
    </span>

    <h1 class="hero-title">
      <?= e(field($hero, 'title')) ?>
      <span class="text-orange"><?= e(field($hero, 'title_highlight')) ?></span>
    </h1>

    <p class="hero-text"><?= e(field($hero, 'description')) ?></p>

    <div class="d-flex flex-wrap gap-3">
      <button type="button" class="btn btn-orange">
        <?= e(field($hero, 'button1_text')) ?>
      </button>
      <button type="button" class="btn btn-outline-light">
        <?= e(field($hero, 'button2_text')) ?> <i class="bi bi-arrow-right"></i>
      </button>
    </div>

    <?php if ($counters): ?>
    <div class="hero-counters">
      <div class="row g-0 text-center">
        <?php foreach ($counters as $c): ?>
          <div class="col-6 col-md-3 counter-item">
            <div class="counter-number"><?= e($c['value']) ?></div>
            <div class="counter-label"><?= e($c['title']) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>