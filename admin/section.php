<?php
require __DIR__ . '/includes/auth.php';
require_admin();
require __DIR__ . '/includes/upload.php';
require __DIR__ . '/includes/form.php';

$config = require __DIR__ . '/config/fields.php';
$key    = (string) ($_GET['s'] ?? '');
if (!isset($config[$key])) {
    http_response_code(404);
    exit('Section not found.');
}

$sec    = $config[$key];
$fields = $sec['fields'];
$items  = $sec['items'];

$current = getSection($pdo, $key);
$values  = $current;
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'save_content') {
        $newValues = [];
        $uploaded  = [];
        $toDelete  = [];

        foreach ($fields as $fk => $def) {
            $type = $def['type'];

            if ($type === 'image') {
                $values[$fk] = $current[$fk] ?? '';
                [$path, $err] = save_uploaded_image('img_' . $fk);
                if ($err) {
                    $errors[$fk] = $err;
                } elseif ($path) {
                    $uploaded[] = $path;
                    if (!empty($current[$fk])) {
                        $toDelete[] = $current[$fk];
                    }
                    $newValues[$fk] = $path;
                    $values[$fk]    = $path;
                }
                continue;
            }

            $v = trim((string) ($_POST['f'][$fk] ?? ''));
            $values[$fk] = $v;

            if ($type === 'number') {
                $min = (int) ($def['min'] ?? 0);
                $max = (int) ($def['maxv'] ?? 100);
                if (!ctype_digit($v) || (int) $v < $min || (int) $v > $max) {
                    $errors[$fk] = "Enter a whole number between $min and $max.";
                }
            } else {
                $max = $def['max'] ?? ($type === 'textarea' ? 1500 : 255);
                if (mb_strlen($v) > $max) {
                    $errors[$fk] = "Maximum $max characters.";
                }
            }
            $newValues[$fk] = $v;
        }

        if (!$errors) {
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO section_content (section, field_key, field_value) VALUES (?, ?, ?)
                     ON DUPLICATE KEY UPDATE field_value = VALUES(field_value)'
                );
                $pdo->beginTransaction();
                foreach ($newValues as $fk => $v) {
                    $stmt->execute([$key, $fk, $v]);
                }
                $pdo->commit();

                foreach ($toDelete as $old) {
                    delete_old_upload($old);
                }
                flash('success', 'Changes saved. They are now live on the website.');
                redirect('section.php?s=' . urlencode($key));
            } catch (Throwable $ex) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                error_log($ex->getMessage());
                $errors['_form'] = 'Could not save. Please try again.';
            }
        }

        if ($errors) {
            foreach ($uploaded as $p) {
                delete_old_upload($p);
            }
            foreach ($fields as $fk => $def) {
                if ($def['type'] === 'image') {
                    $values[$fk] = $current[$fk] ?? '';
                }
            }
            flash('danger', $errors['_form'] ?? 'Please fix the highlighted fields.');
        }
    }

    /* ---------- Cards / counters: show-hide, delete, reorder ---------- */
    elseif ($items && in_array($action, ['toggle', 'delete', 'move'], true)) {
        $id = (int) ($_POST['id'] ?? 0);

        if ($action === 'toggle') {
            $pdo->prepare('UPDATE section_items SET is_active = 1 - is_active WHERE id = ? AND section = ?')
                ->execute([$id, $key]);
            flash('success', 'Visibility updated.');
        }

        if ($action === 'delete') {
            $pdo->prepare('DELETE FROM section_items WHERE id = ? AND section = ?')->execute([$id, $key]);
            flash('success', 'Deleted.');
        }

        if ($action === 'move') {
            $dir  = ($_POST['dir'] ?? '') === 'up' ? 'up' : 'down';
            $stmt = $pdo->prepare('SELECT id FROM section_items WHERE section = ? ORDER BY sort_order, id');
            $stmt->execute([$key]);
            $ids  = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));

            $pos  = array_search($id, $ids, true);
            $swap = $pos === false ? null : ($dir === 'up' ? $pos - 1 : $pos + 1);

            if ($swap !== null && isset($ids[$swap])) {
                [$ids[$pos], $ids[$swap]] = [$ids[$swap], $ids[$pos]];
            }
            $upd = $pdo->prepare('UPDATE section_items SET sort_order = ? WHERE id = ?');
            foreach ($ids as $i => $itemId) {
                $upd->execute([$i + 1, $itemId]);
            }
        }

        redirect('section.php?s=' . urlencode($key) . '#items');
    }
}

$rows = [];
if ($items) {
    $stmt = $pdo->prepare('SELECT * FROM section_items WHERE section = ? ORDER BY sort_order, id');
    $stmt->execute([$key]);
    $rows = $stmt->fetchAll();
}
$cols = $items['columns'] ?? [];

$pageTitle = $sec['title'];
$active    = $key;
require __DIR__ . '/includes/layout_top.php';
?>

<p class="section-intro">
  <?= e($sec['intro']) ?>
  <?php if (!empty($sec['anchor'])): ?>
    <a href="../index.php#<?= e($sec['anchor']) ?>" target="_blank" rel="noopener">View on website ↗</a>
  <?php endif; ?>
</p>

<form method="post" enctype="multipart/form-data" class="admin-card">
  <?= csrf_field() ?>
  <input type="hidden" name="action" value="save_content">

  <div class="admin-card-head">
    <h2>Content</h2>
    <button type="submit" class="btn btn-orange"><i class="bi bi-check2"></i> Save changes</button>
  </div>

  <div class="row g-3">
    <?php foreach ($fields as $fk => $def): ?>
      <?php render_field($fk, $def, (string) ($values[$fk] ?? ''), $errors[$fk] ?? null); ?>
    <?php endforeach; ?>
  </div>
</form>

<?php if ($items): ?>
<section class="admin-card mt-4" id="items">
  <div class="admin-card-head">
    <h2><?= e($items['plural']) ?></h2>
    <a class="btn btn-orange btn-sm" href="item.php?s=<?= e($key) ?>">
      <i class="bi bi-plus-lg"></i> Add <?= e(strtolower($items['singular'])) ?>
    </a>
  </div>

  <?php if (!$rows): ?>
    <p class="text-muted mb-0">Nothing here yet.</p>
  <?php else: ?>
    <p class="small text-muted">Hidden items stay saved but are not shown on the website.</p>
    <div class="table-responsive">
      <table class="table items-table align-middle mb-0">
        <tbody>
        <?php foreach ($rows as $i => $r): ?>
          <?php $detail = ($r['value'] ?? '') !== '' ? $r['value'] : (string) ($r['description'] ?? ''); ?>
          <tr class="<?= $r['is_active'] ? '' : 'is-hidden' ?>">
            <td class="items-order"><?= $i + 1 ?></td>
            <?php if (isset($cols['icon'])): ?>
              <td><span class="icon-chip"><i class="bi bi-<?= e($r['icon'] ?: 'dash') ?>"></i></span></td>
            <?php endif; ?>
            <td>
              <strong><?= e($r['title']) ?></strong>
              <div class="small text-muted"><?= e(mb_strimwidth($detail, 0, 80, '…')) ?></div>
            </td>
            <td>
              <?php if ($r['is_active']): ?><span class="badge text-bg-success">Visible</span>
              <?php else: ?><span class="badge text-bg-secondary">Hidden</span><?php endif; ?>
            </td>
            <td class="text-end text-nowrap">
              <form method="post" class="d-inline">
                <?= csrf_field() ?><input type="hidden" name="action" value="move">
                <input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><input type="hidden" name="dir" value="up">
                <button class="btn btn-sm btn-light" title="Move up" <?= $i === 0 ? 'disabled' : '' ?>><i class="bi bi-arrow-up"></i></button>
              </form>
              <form method="post" class="d-inline">
                <?= csrf_field() ?><input type="hidden" name="action" value="move">
                <input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><input type="hidden" name="dir" value="down">
                <button class="btn btn-sm btn-light" title="Move down" <?= $i === count($rows) - 1 ? 'disabled' : '' ?>><i class="bi bi-arrow-down"></i></button>
              </form>
              <form method="post" class="d-inline">
                <?= csrf_field() ?><input type="hidden" name="action" value="toggle">
                <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                <button class="btn btn-sm btn-light" title="<?= $r['is_active'] ? 'Hide' : 'Show' ?>">
                  <i class="bi bi-eye<?= $r['is_active'] ? '-slash' : '' ?>"></i>
                </button>
              </form>
              <a class="btn btn-sm btn-light" title="Edit" href="item.php?s=<?= e($key) ?>&id=<?= (int) $r['id'] ?>"><i class="bi bi-pencil"></i></a>
              <form method="post" class="d-inline" onsubmit="return confirm('Delete this item? This cannot be undone.');">
                <?= csrf_field() ?><input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>