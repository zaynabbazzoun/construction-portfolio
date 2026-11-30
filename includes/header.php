<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e(field($general, 'site_name', 'Construction Portfolio')) ?></title>
  <meta name="description" content="<?= e(field($general, 'meta_description', 'Trusted construction partner: residential, commercial and infrastructure projects.')) ?>">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="styles/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white sticky-top site-nav">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#home">
      <?php if (field($general, 'logo')): ?>
        <img src="<?= e(field($general, 'logo')) ?>" alt="" height="28" class="me-1">
      <?php endif; ?>
      <?= e(field($general, 'site_name')) ?>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#mainNav" aria-controls="mainNav"
            aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="#home"><?= e(field($general, 'nav_home', 'Home')) ?></a></li>
        <li class="nav-item"><a class="nav-link" href="#about"><?= e(field($general, 'nav_about', 'About')) ?></a></li>
        <li class="nav-item"><a class="nav-link" href="#services"><?= e(field($general, 'nav_services', 'Services')) ?></a></li>
        <li class="nav-item"><a class="nav-link" href="#projects"><?= e(field($general, 'nav_projects', 'Projects')) ?></a></li>
        <li class="nav-item"><a class="nav-link" href="#contact"><?= e(field($general, 'nav_contact', 'Contact')) ?></a></li>
      </ul>
      <div class="d-flex align-items-center gap-3">
        <span class="nav-phone">
          <i class="bi bi-telephone text-orange"></i>
          <?= e(field($general, 'nav_phone')) ?>
        </span>
        <button type="button" class="btn btn-orange btn-sm">
          <?= e(field($general, 'estimate_button_text')) ?>
        </button>
      </div>
    </div>
  </div>
</nav>