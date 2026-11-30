<?php
require __DIR__ . '/includes/auth.php';
require_admin();
require __DIR__ . '/includes/upload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = (string) ($_POST['action'] ?? '');
    $id     = (int) ($_POST['id'] ?? 0);

    if ($action === 'toggle') {
        $pdo->prepare('UPDATE projects SET is_active = 1 - is_active WHERE id = ?')->execute([$id]);
        flash('success', 'Visibility updated.');
    }

    if ($action === 'delete') {
        $stmt = $pdo->prepare('SELECT image FROM projects WHERE id = ?');
        $stmt->execute([$id]);
        $img = $stmt->fetchColumn();
        $pdo->prepare('DELETE FROM projects WHERE id = ?')->execute([$id]);
        delete_old_upload($img ?: null);
        flash('success', 'Project deleted.');
    }

    if ($action === 'move') {
        $dir = ($_POST['dir'] ?? '') === 'up' ? 'up' : 'down';
        $ids = array_map('intval', $pdo->query('SELECT id FROM projects ORDER BY sort_order, id')->fetchAll(PDO::FETCH_COLUMN));
        $pos = array_search($id, $ids, true);
        $swap = $pos === false ? null : ($dir === 'up' ? $pos - 1 : $pos + 1);
        if ($swap !== null && isset($ids[$swap])) {
            [$ids[$pos], $ids[$swap]] = [$ids[$swap], $ids[$pos]];
        }
        $upd = $pdo->prepare('UPDATE projects SET sort_order = ? WHERE id = ?');
        foreach ($ids as $i => $pid) {
            $upd->execute([$i + 1, $pid]);
        }
    }

    redirect('projects.php');
}

$rows = $pdo->query(
    'SELECT p.*, c.name AS category
     FROM projects p JOIN project_categories c ON c.id = p.category_id
     ORDER BY p.sort_order, p.id'
)->fetchAll();

$pageTitle = 'Projects';
$active    = 'projects-list';
require __DIR__ . '/includes/layout_top.php';
?>

<section class="admin-card">
  <div class="admin-card-head">
    <h2><?= count($rows) ?> projects</h2>
    <a class="btn btn-orange btn-sm" href="project.php"><i class="bi bi-plus-lg"></i> Add project</a>
  </div>

  <?php if (!$rows): ?>
    <p class="text-muted mb-0">No projects yet.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table items-table align-middle mb-0">
        <tbody>
        <?php foreach ($rows as $i => $r): ?>
          <tr class="<?= $r['is_active'] ? '' : 'is-hidden' ?>">
            <td class="items-order"><?= $i + 1 ?></td>
            <td><img class="thumb" src="../<?= e($r['image']) ?>" alt=""></td>
            <td>
              <strong><?= e($r['title']) ?></strong>
              <div class="small text-muted"><?= e(mb_strimwidth((string) $r['description'], 0, 70, '…')) ?></div>
            </td>
            <td><span class="badge text-bg-light border"><?= e($r['category']) ?></span></td>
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
              <a class="btn btn-sm btn-light" title="Edit" href="project.php?id=<?= (int) $r['id'] ?>"><i class="bi bi-pencil"></i></a>
              <form method="post" class="d-inline" onsubmit="return confirm('Delete this project? This cannot be undone.');">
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

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>