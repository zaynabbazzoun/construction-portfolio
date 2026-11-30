<?php
require __DIR__ . '/includes/auth.php';
require_admin();

function swap_categories(PDO $pdo, int $id, string $dir): void {
    $ids = array_map('intval', $pdo->query('SELECT id FROM project_categories ORDER BY sort_order, id')->fetchAll(PDO::FETCH_COLUMN));
    $pos = array_search($id, $ids, true);
    $swap = $pos === false ? null : ($dir === 'up' ? $pos - 1 : $pos + 1);
    if ($swap !== null && isset($ids[$swap])) {
        [$ids[$pos], $ids[$swap]] = [$ids[$swap], $ids[$pos]];
    }
    $upd = $pdo->prepare('UPDATE project_categories SET sort_order = ? WHERE id = ?');
    foreach ($ids as $i => $cid) {
        $upd->execute([$i + 1, $cid]);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = (string) ($_POST['action'] ?? '');
    $id     = (int) ($_POST['id'] ?? 0);
    $name   = trim((string) ($_POST['name'] ?? ''));

    try {
        if ($action === 'add' || $action === 'rename') {
            if ($name === '' || mb_strlen($name) > 50) {
                flash('danger', 'The name is required (maximum 50 characters).');
            } elseif ($action === 'add') {
                $order = (int) $pdo->query('SELECT COALESCE(MAX(sort_order), 0) + 1 FROM project_categories')->fetchColumn();
                $pdo->prepare('INSERT INTO project_categories (name, sort_order) VALUES (?, ?)')->execute([$name, $order]);
                flash('success', 'Category added.');
            } else {
                $pdo->prepare('UPDATE project_categories SET name = ? WHERE id = ?')->execute([$name, $id]);
                flash('success', 'Category renamed.');
            }
        }

        if ($action === 'delete') {
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM projects WHERE category_id = ?');
            $stmt->execute([$id]);
            if ((int) $stmt->fetchColumn() > 0) {
                flash('danger', 'This category still has projects. Move or delete them first.');
            } else {
                $pdo->prepare('DELETE FROM project_categories WHERE id = ?')->execute([$id]);
                flash('success', 'Category deleted.');
            }
        }

        if ($action === 'move') {
            swap_categories($pdo, $id, ($_POST['dir'] ?? '') === 'up' ? 'up' : 'down');
        }
    } catch (PDOException $ex) {
        flash('danger', $ex->getCode() === '23000' ? 'A category with this name already exists.' : 'Something went wrong.');
        error_log($ex->getMessage());
    }

    redirect('categories.php');
}

$rows = $pdo->query(
    'SELECT c.*, COUNT(p.id) AS total
     FROM project_categories c LEFT JOIN projects p ON p.category_id = c.id
     GROUP BY c.id ORDER BY c.sort_order, c.id'
)->fetchAll();

$pageTitle = 'Categories';
$active    = 'categories';
require __DIR__ . '/includes/layout_top.php';
?>

<form method="post" class="admin-card mb-4">
  <?= csrf_field() ?><input type="hidden" name="action" value="add">
  <div class="admin-card-head"><h2>Add a category</h2></div>
  <div class="input-group">
    <input class="form-control" name="name" maxlength="50" placeholder="Category name" required>
    <button class="btn btn-orange" type="submit"><i class="bi bi-plus-lg"></i> Add</button>
  </div>
</form>

<section class="admin-card">
  <div class="admin-card-head"><h2><?= count($rows) ?> categories</h2></div>
  <div class="table-responsive">
    <table class="table items-table align-middle mb-0">
      <tbody>
      <?php foreach ($rows as $i => $r): ?>
        <tr>
          <td class="items-order"><?= $i + 1 ?></td>
          <td style="min-width:220px">
            <form method="post" class="input-group input-group-sm">
              <?= csrf_field() ?><input type="hidden" name="action" value="rename">
              <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
              <input class="form-control" name="name" maxlength="50" value="<?= e($r['name']) ?>" required>
              <button class="btn btn-light" title="Save name"><i class="bi bi-check2"></i></button>
            </form>
          </td>
          <td><span class="badge text-bg-light border"><?= (int) $r['total'] ?> projects</span></td>
          <td class="text-end text-nowrap">
            <form method="post" class="d-inline">
              <?= csrf_field() ?><input type="hidden" name="action" value="move">
              <input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><input type="hidden" name="dir" value="up">
              <button class="btn btn-sm btn-light" <?= $i === 0 ? 'disabled' : '' ?>><i class="bi bi-arrow-up"></i></button>
            </form>
            <form method="post" class="d-inline">
              <?= csrf_field() ?><input type="hidden" name="action" value="move">
              <input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><input type="hidden" name="dir" value="down">
              <button class="btn btn-sm btn-light" <?= $i === count($rows) - 1 ? 'disabled' : '' ?>><i class="bi bi-arrow-down"></i></button>
            </form>
            <form method="post" class="d-inline" onsubmit="return confirm('Delete this category?');">
              <?= csrf_field() ?><input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
              <button class="btn btn-sm btn-outline-danger" <?= $r['total'] > 0 ? 'disabled title="Has projects"' : '' ?>><i class="bi bi-trash"></i></button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>