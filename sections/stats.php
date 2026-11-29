<?php
$stats = getSection($pdo, 'stats');
$items = getItems($pdo, 'stats');
?>
<section id="stats" class="section">
  <div class="container">
    <div class="row align-items-center g-5">

      <div class="col-lg-5">
        <p class="eyebrow"><?= e(field($stats, 'small_label')) ?></p>
        <h2 class="stats-title"><?= e(field($stats, 'heading')) ?></h2>
        <p class="stats-text"><?= e(field($stats, 'description')) ?></p>
        <button type="button" class="link-orange">
          <?= e(field($stats, 'link_text')) ?> <i class="bi bi-arrow-right"></i>
        </button>
      </div>

      <div class="col-lg-7">
        <div class="stats-grid">
          <?php foreach ($items as $s): ?>
            <div class="stat-card">
              <div class="icon-box"><i class="bi bi-<?= e($s['icon']) ?>"></i></div>
              <div>
                <div class="stat-number"><?= e($s['value']) ?></div>
                <div class="stat-label"><?= e($s['title']) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

    </div>
  </div>
</section>