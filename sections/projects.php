<?php
$projText   = getSection($pdo, 'projects');
$categories = getCategories($pdo);
$perPage    = max(1, (int) field($projText, 'per_page', '6'));

$totalProjects = countProjects($pdo);
$allProjects   = $totalProjects > 0 ? getProjects($pdo, 0, $totalProjects, 0) : [];

$projectViews = [
    ['key' => 'all', 'items' => $allProjects],
];
foreach ($categories as $category) {
    $id = (int) $category['id'];
    $projectViews[] = [
        'key' => 'cat-' . $id,
        'items' => array_values(array_filter(
            $allProjects,
            static fn($project) => (int) $project['category_id'] === $id
        )),
    ];
}
?>

<style>
<?php foreach ($projectViews as $view): ?>
#projects:has(#project-filter-<?= $view['key'] ?>:checked) .project-view-<?= $view['key'] ?> { visibility: visible; opacity: 1; transform: none; pointer-events: auto; }
<?php for ($pageNumber = 1, $maxPage = max(1, (int) ceil(count($view['items']) / $perPage)); $pageNumber <= $maxPage; $pageNumber++): ?>
#projects:has(#project-filter-<?= $view['key'] ?>:checked):has(#project-page-<?= $view['key'] ?>-<?= $pageNumber ?>:checked) .project-page-<?= $view['key'] ?>-<?= $pageNumber ?> { visibility: visible; opacity: 1; transform: none; pointer-events: auto; }
#projects:has(#project-filter-<?= $view['key'] ?>:checked):has(#project-page-<?= $view['key'] ?>-<?= $pageNumber ?>:checked) .project-page-<?= $view['key'] ?>-<?= $pageNumber ?> .project-card-column { animation: projectCardFilterIn .42s cubic-bezier(.22, .75, .26, 1) both; animation-delay: calc(var(--card-order, 0) * 65ms); }
#projects:has(#project-page-<?= $view['key'] ?>-<?= $pageNumber ?>:checked) .project-pager-state-<?= $view['key'] ?>-<?= $pageNumber ?> { display: flex; }
<?php endfor; ?>
<?php endforeach; ?>
</style>

<section id="projects" class="section">
  <div class="container">
    <div class="section-head text-center">
      <h2 class="section-title"><?= e(field($projText, 'heading', 'Our Projects')) ?></h2>
      <p class="section-sub"><?= e(field($projText, 'subtitle')) ?></p>
    </div>

    <!-- Native HTML radio controls: instant CSS-only category filtering. -->
    <div class="project-tabs" role="group" aria-label="Filter projects by category">
      <input class="project-filter-radio" type="radio" name="project-filter"
             id="project-filter-all" checked>
      <label class="tab-pill" for="project-filter-all">
        <?= e(field($projText, 'all_tab_label', 'All Projects')) ?>
      </label>

      <?php foreach ($categories as $cat): ?>
        <input class="project-filter-radio" type="radio" name="project-filter"
               id="project-filter-cat-<?= (int) $cat['id'] ?>">
        <label class="tab-pill" for="project-filter-cat-<?= (int) $cat['id'] ?>">
          <?= e($cat['name']) ?>
        </label>
      <?php endforeach; ?>
    </div>

    <div class="project-views">
      <?php foreach ($projectViews as $view): ?>
        <?php
        $key   = $view['key'];
        $pages = array_chunk($view['items'], $perPage);
        ?>
        <div class="project-view project-view-<?= $key ?>">
          <?php if (!$pages): ?>
            <p class="project-empty">No projects in this category yet.</p>
          <?php else: ?>
            <!-- A radio per page lets CSS paginate without changing the URL. -->
            <div class="project-page-inputs">
              <?php foreach ($pages as $index => $_): ?>
                <input class="project-page-radio" type="radio"
                       name="project-pages-<?= $key ?>"
                       id="project-page-<?= $key ?>-<?= $index + 1 ?>"
                       <?= $index === 0 ? 'checked' : '' ?>>
              <?php endforeach; ?>
            </div>

            <div class="project-pages">
              <?php foreach ($pages as $index => $pageProjects): ?>
                <div class="project-page project-page-<?= $key ?>-<?= $index + 1 ?>">
                  <div class="row g-4">
                    <?php foreach ($pageProjects as $i => $p): ?>
                      <div class="col-md-6 col-lg-4 project-card-column" style="--card-order: <?= (int) $i ?>;">
                        <article class="project-card">
                          <div class="project-bg" style="background-image: url('<?= e($p['image']) ?>');"></div>
                          <div class="project-body">
                            <span class="project-badge"><?= e($p['category']) ?></span>
                            <h3 class="project-title"><?= e($p['title']) ?></h3>
                            <p class="project-text"><?= e($p['description']) ?></p>
                          </div>
                          <div class="project-actions">
                            <button type="button" class="round-btn"
                                    data-bs-toggle="modal"
                                    data-bs-target="#imageModal<?= (int) $p['id'] ?>"
                                    aria-label="View fullscreen">
                              <i class="bi bi-arrows-fullscreen"></i>
                            </button>
                            <button type="button" class="round-btn" aria-label="Project details">
                              <i class="bi bi-arrow-right"></i>
                            </button>
                          </div>
                        </article>
                      </div>
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

            <?php if (count($pages) > 1): ?>
              <nav class="project-pager" aria-label="Project pages">
                <?php foreach ($pages as $index => $_): ?>
                  <?php $current = $index + 1; $lastPage = count($pages); ?>
                  <div class="project-pager-state project-pager-state-<?= $key ?>-<?= $current ?>">
                    <?php if ($current > 1): ?>
                      <label for="project-page-<?= $key ?>-<?= $current - 1 ?>" class="page-btn"
                             aria-label="Previous page"><i class="bi bi-chevron-left"></i></label>
                    <?php else: ?>
                      <span class="page-btn disabled" aria-hidden="true"><i class="bi bi-chevron-left"></i></span>
                    <?php endif; ?>

                    <?php foreach ($pages as $pageIndex => $_): ?>
                      <label for="project-page-<?= $key ?>-<?= $pageIndex + 1 ?>"
                             class="page-btn <?= $pageIndex === $index ? 'active' : '' ?>">
                        <?= $pageIndex + 1 ?>
                      </label>
                    <?php endforeach; ?>

                    <?php if ($current < $lastPage): ?>
                      <label for="project-page-<?= $key ?>-<?= $current + 1 ?>" class="page-btn"
                             aria-label="Next page"><i class="bi bi-chevron-right"></i></label>
                    <?php else: ?>
                      <span class="page-btn disabled" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                    <?php endif; ?>
                  </div>
                <?php endforeach; ?>
              </nav>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php foreach ($allProjects as $p): ?>
  <div class="modal fade image-modal" id="imageModal<?= (int) $p['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
      <div class="modal-content">
        <button type="button" class="btn-close modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <img class="modal-photo" src="<?= e($p['image']) ?>" alt="<?= e($p['title']) ?>" loading="lazy">
        <div class="modal-caption"><span><?= e($p['title']) ?></span></div>
      </div>
    </div>
  </div>
<?php endforeach; ?>
