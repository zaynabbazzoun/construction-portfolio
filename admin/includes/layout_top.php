<?php
$sections  = require __DIR__ . '/../config/sections.php';
$pageTitle = $pageTitle ?? 'Admin';
$active    = $active ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex,nofollow">
  <title><?= e($pageTitle) ?> | Admin</title>
  <script>
    try { if (localStorage.getItem('sidebar') === 'closed') document.documentElement.classList.add('sidebar-closed'); } catch (e) {}
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
 <link href="styles/admin.css?v=2" rel="stylesheet">
</head>
<body class="admin-body">
<div class="admin-shell">

  <aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-brand">
      <span class="admin-brand-name">Admin <span>Panel</span></span>
      <button type="button" class="sidebar-close" id="sidebarClose"
              aria-label="Close navigation menu" aria-controls="adminSidebar">
        <i class="bi bi-x-lg" aria-hidden="true"></i>
      </button>
    </div>

    <nav class="admin-nav">
      <a href="index.php" class="<?= $active === 'dashboard' ? 'active' : '' ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
      </a>

      <div class="admin-nav-title">Page sections</div>
      <?php foreach ($sections as $navKey => $s): ?>
        <a href="section.php?s=<?= e($navKey) ?>" class="<?= $active === $navKey ? 'active' : '' ?>">
          <i class="bi bi-<?= e($s['icon']) ?>"></i> <?= e($s['label']) ?>
        </a>
      <?php endforeach; ?>

      <div class="admin-nav-title">Portfolio</div>
      <a href="projects.php" class="<?= $active === 'projects-list' ? 'active' : '' ?>">
        <i class="bi bi-building"></i> Projects
      </a>
      <a href="categories.php" class="<?= $active === 'categories' ? 'active' : '' ?>">
        <i class="bi bi-tags"></i> Categories
      </a>
    </nav>

    <div class="admin-sidebar-foot">
      <a class="btn btn-sm btn-outline-light w-100 mb-2" href="../index.php" target="_blank" rel="noopener">
        <i class="bi bi-box-arrow-up-right"></i> View site
      </a>
      <form method="post" action="logout.php">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-sm btn-orange w-100">
          <i class="bi bi-box-arrow-right"></i> Log out
        </button>
      </form>
    </div>
  </aside>

  <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

  <main class="admin-main">
    <header class="admin-topbar">
      <div class="d-flex align-items-center gap-3">
        <button type="button" class="sidebar-toggle" id="sidebarToggle"
                aria-label="Toggle sidebar" aria-controls="adminSidebar" aria-expanded="true">
          <i class="bi bi-list"></i>
        </button>
        <h1><?= e($pageTitle) ?></h1>
      </div>
      <span class="admin-user text-muted small"><i class="bi bi-person-circle"></i> <?= e($_SESSION['admin_name'] ?? '') ?></span>
    </header>

    <?php foreach (flash_messages() as $m): ?>
      <div class="alert alert-<?= e($m['type']) ?> alert-dismissible fade show" role="alert">
        <?= e($m['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endforeach; ?>