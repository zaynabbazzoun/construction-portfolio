<?php
require __DIR__ . '/includes/auth.php';
require_admin();

$sections = require __DIR__ . '/config/sections.php';
$general  = getSection($pdo, 'general');

$total   = (int) $pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn();
$visible = (int) $pdo->query('SELECT COUNT(*) FROM projects WHERE is_active = 1')->fetchColumn();
$hidden  = $total - $visible;
$cats    = (int) $pdo->query('SELECT COUNT(*) FROM project_categories')->fetchColumn();

$fieldCounts = $pdo->query('SELECT section, COUNT(*) FROM section_content GROUP BY section')->fetchAll(PDO::FETCH_KEY_PAIR);
$itemCounts  = $pdo->query('SELECT section, COUNT(*) FROM section_items GROUP BY section')->fetchAll(PDO::FETCH_KEY_PAIR);

function plural(int $n, string $word): string {
    return $n . ' ' . $word . ($n === 1 ? '' : 's');
}

$pageTitle = 'Dashboard';
$active    = 'dashboard';
$hideTitle = true;
require __DIR__ . '/includes/layout_top.php';
?>

<div class="dash">

  <header class="dash-hero">
    <div>
      <p class="eyebrow-line"><?= e(field($general, 'site_name', 'Portfolio')) ?> / Back office</p>
      <h2 class="dash-title">Dashboard</h2>
    </div>
    <a class="dash-link" href="../index.php" target="_blank" rel="noopener">View website ↗</a>
  </header>

  <div class="dash-section-label"><span>01 / The overview</span><h3>The essentials</h3></div>

  <div class="bento">
    <article class="bento-card bento-main">
      <div class="bento-label"><span>Total projects</span><span class="bento-mono">C/P</span></div>
      <div class="bento-num"><?= $total ?></div>
      <p class="bento-note">Projects currently managed in your portfolio.</p>
    </article>

    <article class="bento-card bento-tint bento-wide">
      <div class="bento-label"><span>Website-visible projects</span><span>01</span></div>
      <div class="bento-num"><?= $visible ?></div>
      <p class="bento-note">Active projects shown on the website.</p>
    </article>

    <article class="bento-card">
      <div class="bento-label"><span>Categories</span><span>02</span></div>
      <div class="bento-num"><?= $cats ?></div>
      <p class="bento-note">Ways your projects are organised.</p>
    </article>

    <article class="bento-card">
      <div class="bento-label"><span>Hidden projects</span><span>03</span></div>
      <div class="bento-num"><?= $hidden ?></div>
      <p class="bento-note">Projects switched off manually.</p>
    </article>
  </div>

  <div class="dash-section-label"><span>02 / The sections</span><h3>Jump to what needs editing</h3></div>

  <div class="jump">
    <?php $n = 0; foreach ($sections as $key => $s): $n++; ?>
      <a class="jump-tile" href="section.php?s=<?= e($key) ?>">
        <span class="jump-no"><?= str_pad((string) $n, 2, '0', STR_PAD_LEFT) ?></span>
        <div>
          <strong><?= e($s['label']) ?></strong>
          <small>
            <?= plural((int) ($fieldCounts[$key] ?? 0), 'field') ?>
            <?php if ($s['items']): ?> · <?= plural((int) ($itemCounts[$key] ?? 0), 'item') ?><?php endif; ?>
          </small>
        </div>
        <i class="bi bi-arrow-right jump-arrow"></i>
      </a>
    <?php endforeach; ?>
  </div>

  <div class="dash-section-label"><span>03 / The portfolio</span><h3>Projects and categories</h3></div>

  <div class="jump">
    <a class="jump-tile" href="projects.php">
      <span class="jump-no">01</span>
      <div><strong>Projects</strong><small><?= plural($total, 'project') ?></small></div>
      <i class="bi bi-arrow-right jump-arrow"></i>
    </a>
    <a class="jump-tile" href="categories.php">
      <span class="jump-no">02</span>
      <div><strong>Categories</strong><small><?= plural($cats, 'category') ?>.</small></div>
      <i class="bi bi-arrow-right jump-arrow"></i>
    </a>
  </div>

</div>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>