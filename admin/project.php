<?php
require __DIR__ . '/includes/auth.php';
require_admin();
require __DIR__ . '/includes/upload.php';

$id      = (int) ($_GET['id'] ?? 0);
$project = null;
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM projects WHERE id = ?');
    $stmt->execute([$id]);
    $project = $stmt->fetch();
    if (!$project) {
        http_response_code(404);
        exit('Project not found.');
    }
}

$categories = getCategories($pdo);
$validCats  = array_map('intval', array_column($categories, 'id'));

$values = [
    'title'       => (string) ($project['title'] ?? ''),
    'category_id' => (int) ($project['category_id'] ?? 0),
    'description' => (string) ($project['description'] ?? ''),
    'is_active'   => $project ? (int) $project['is_active'] : 1,
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $values['title']       = trim((string) ($_POST['title'] ?? ''));
    $values['category_id'] = (int) ($_POST['category_id'] ?? 0);
    $values['description'] = trim((string) ($_POST['description'] ?? ''));
    $values['is_active']   = isset($_POST['is_active']) ? 1 : 0;

    if ($values['title'] === '')                         $errors['title'] = 'The title is required.';
    elseif (mb_strlen($values['title']) > 150)           $errors['title'] = 'Maximum 150 characters.';
    if (!in_array($values['category_id'], $validCats, true)) $errors['category_id'] = 'Choose a category.';
    if (mb_strlen($values['description']) > 255)        $errors['description'] = 'Maximum 255 characters.';

    [$path, $imgErr] = save_uploaded_image('image');
    if ($imgErr) {
        $errors['image'] = $imgErr;
    } elseif (!$path && !$project) {
        $errors['image'] = 'Please choose an image.';
    }

    if (!$errors) {
        if ($project) {
            $image = $path ?: $project['image'];
            $pdo->prepare('UPDATE projects SET title = ?, category_id = ?, description = ?, image = ?, is_active = ? WHERE id = ?')
                ->execute([$values['title'], $values['category_id'], $values['description'], $image, $values['is_active'], $id]);
            if ($path) {
                delete_old_upload($project['image']);
            }
            flash('success', 'Project saved.');
        } else {
            $order = (int) $pdo->query('SELECT COALESCE(MAX(sort_order), 0) + 1 FROM projects')->fetchColumn();
            $pdo->prepare('INSERT INTO projects (category_id, title, description, image, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?)')
                ->execute([$values['category_id'], $values['title'], $values['description'], $path, $order, $values['is_active']]);
            flash('success', 'Project added.');
        }
        redirect('projects.php');
    }

    if ($path) {
        delete_old_upload($path);
    }
    flash('danger', 'Please fix the highlighted fields.');
}

$pageTitle = $project ? 'Edit project' : 'Add project';
$active    = 'projects-list';
require __DIR__ . '/includes/layout_top.php';
?>

<p class="section-intro"><a href="projects.php">← Back to projects</a></p>

<form method="post" enctype="multipart/form-data" class="admin-card">
  <?= csrf_field() ?>
  <div class="row g-3">

    <div class="col-md-8">
      <label class="form-label" for="title">Title</label>
      <input class="form-control<?= isset($errors['title']) ? ' is-invalid' : '' ?>" id="title" name="title"
             maxlength="150" required value="<?= e($values['title']) ?>">
      <?php if (isset($errors['title'])): ?><div class="invalid-feedback"><?= e($errors['title']) ?></div><?php endif; ?>
    </div>

    <div class="col-md-4">
      <label class="form-label" for="category_id">Category</label>
      <select class="form-select<?= isset($errors['category_id']) ? ' is-invalid' : '' ?>" id="category_id" name="category_id" required>
        <option value="">Choose…</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int) $c['id'] ?>" <?= $values['category_id'] === (int) $c['id'] ? 'selected' : '' ?>>
            <?= e($c['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <?php if (isset($errors['category_id'])): ?><div class="invalid-feedback"><?= e($errors['category_id']) ?></div><?php endif; ?>
    </div>

    <div class="col-12">
      <label class="form-label" for="description">Short description</label>
      <textarea class="form-control<?= isset($errors['description']) ? ' is-invalid' : '' ?>" id="description"
                name="description" rows="2" maxlength="255"><?= e($values['description']) ?></textarea>
      <?php if (isset($errors['description'])): ?><div class="invalid-feedback"><?= e($errors['description']) ?></div><?php endif; ?>
    </div>

    <div class="col-12">
      <label class="form-label" for="image">Image</label>
      <?php if ($project): ?>
        <div class="img-preview-wrap"><img class="img-preview" src="../<?= e($project['image']) ?>" alt=""></div>
      <?php endif; ?>
      <input class="form-control<?= isset($errors['image']) ? ' is-invalid' : '' ?>" type="file" id="image" name="image"
             accept="image/jpeg,image/png,image/webp" <?= $project ? '' : 'required' ?>>
      <?php if (isset($errors['image'])): ?><div class="invalid-feedback d-block"><?= e($errors['image']) ?></div><?php endif; ?>
      <div class="form-text">JPG, PNG or WebP, up to 5 MB.<?= $project ? ' Leave empty to keep the current image.' : '' ?></div>
    </div>

    <div class="col-12">
      <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active"
               <?= $values['is_active'] ? 'checked' : '' ?>>
        <label class="form-check-label" for="is_active">Show on the website</label>
      </div>
    </div>

  </div>

  <div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-orange"><i class="bi bi-check2"></i> Save</button>
    <a class="btn btn-light" href="projects.php">Cancel</a>
  </div>
</form>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>