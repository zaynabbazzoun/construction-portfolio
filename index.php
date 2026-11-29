<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/functions.php';

$general = getSection($pdo, 'general');

require __DIR__ . '/includes/header.php';
require __DIR__ . '/sections/hero.php';
require __DIR__ . '/sections/about.php';
require __DIR__ . '/sections/services.php';
require __DIR__ . '/sections/stats.php';
require __DIR__ . '/sections/projects.php';

require __DIR__ . '/includes/footer.php';