<?php
require __DIR__ . '/includes/auth.php';
require_admin();
require __DIR__ . '/includes/form.php';

$config = require __DIR__ . '/config/fields.php';
$key    = (string) ($_GET['s'] ?? '');
if (!isset($config[$key]) || !$config[$key]['items']) {
    http_response_code(404);
    exit('Section not found.');
}

$sec  = $config[$key];
$meta = $sec['items'];
$cols = $meta['columns'];
$id   = (int) ($_GET['id'] ?? 0);

$item = null;
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM section_items WHERE id = ? AND section = ?');
    $stmt->execute([$id, $key]);
    $item = $stmt->fetch();
    if (!$item) {
        http_response_code(404);
        exit('Item not found.');
    }
}

$values = [];
foreach ($cols as $c => $def) {
    $values[$c] = (string) ($item[$c] ?? '');
}
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    foreach ($cols as $c => $def) {
        $v = trim((string) ($_POST['f'][$c] ?? ''));
        $values[$c] = $v;

        if (!empty($def['required']) && $v === '') {
            $errors[$c] = 'This field is required.';
        } elseif ($def['type'] === 'icon' && $v !== '' && !preg_match('/^[a-z0-9-]+$/', $v)) {
            $errors[$c] = 'Use lowercase letters, numbers and hyphens only.';
        } else {
            $max = $def['max'] ?? ($def['type'] === 'icon' ? 60 : 255);
            if (mb_strlen($v) > $max) {
                $errors[$c] = "Maximum $max characters.";
            }
        }
    }

    if (!$errors) {
        $names = array_keys($cols);   // column names come from our config, never from the visitor

        if ($item) {
            $set  = implode(', ', array_map(fn($n) => "`$n` = ?", $names));
            $sql  = "UPDATE section_items SET $set WHERE id = ? AND section = ?";
            $args = array_merge(array_values($values), [$id, $key]);
            $pdo->prepare($sql)->execute($args);
            flash('success', 'Saved.');
        } else {
            $next = $pdo->prepare('SELECT COALESCE(MAX(sort_order), 0) + 1 FROM section_items WHERE section = ?');
            $next->execute([$key]);
            $order = (int) $next->fetchColumn();

            $list = implode(', ', array_map(fn($n) => "`$n`", $names));
            $qs   = implode(', ', array_fill(0, count($names), '?'));
            $sql  = "INSERT INTO section_items (section, sort_order, $list) VALUES (?, ?, $qs)";
            $pdo->prepare($sql)->execute(array_merge([$key, $order], array_values($values)));
            flash('success', 'Added.');
        }
        redirect('section.php?s=' . urlencode($key) . '#items');
    }
    flash('danger', 'Please fix the highlighted fields.');
}

$pageTitle = ($item ? 'Edit ' : 'Add ') . strtolower($meta['singular']);
$active    = $key;
require __DIR__ . '/includes/layout_top.php';
?>

<p class="section-intro">
  <a href="section.php?s=<?= e($key) ?>#items">← Back to <?= e($sec['title']) ?></a>
</p>

<form method="post" class="admin-card">
  <?= csrf_field() ?>
  <div class="row g-3">
    <?php foreach ($cols as $c => $def): ?>
      <?php render_field($c, $def, $values[$c], $errors[$c] ?? null); ?>
    <?php endforeach; ?>
  </div>

  <div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-orange"><i class="bi bi-check2"></i> Save</button>
    <a class="btn btn-light" href="section.php?s=<?= e($key) ?>#items">Cancel</a>
  </div>
</form>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>