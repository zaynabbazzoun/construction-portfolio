<?php
const ICON_CHOICES = [
    'building', 'buildings', 'house', 'house-door', 'hammer', 'tools', 'wrench',
    'wrench-adjustable', 'rulers', 'signpost-split', 'clipboard-data', 'briefcase',
    'shield-check', 'clock', 'people', 'person-check', 'trophy', 'award', 'bar-chart',
    'graph-up-arrow', 'emoji-smile', 'telephone', 'envelope', 'geo-alt', 'truck',
    'bricks', 'cone-striped', 'lightning-charge', 'droplet', 'gear', 'pencil-square',
    'check-circle', 'star', 'heart', 'globe', 'calendar-check', 'cash-coin', 'tree', 'sun',
];

function render_field(string $name, array $def, string $value, ?string $error = null): void {
    $type = $def['type'] ?? 'text';
    $id   = 'f_' . $name;
    $col  = $type === 'textarea' ? 'col-12' : 'col-md-6';
    $bad  = $error ? ' is-invalid' : '';
    ?>
    <div class="<?= $col ?>">
      <label class="form-label" for="<?= e($id) ?>"><?= e($def['label']) ?></label>

      <?php if ($type === 'textarea'): ?>
        <textarea class="form-control<?= $bad ?>" id="<?= e($id) ?>" name="f[<?= e($name) ?>]"
                  rows="<?= (int) ($def['rows'] ?? 3) ?>"><?= e($value) ?></textarea>

      <?php elseif ($type === 'image'): ?>
        <?php if ($value !== ''): ?>
          <div class="img-preview-wrap"><img class="img-preview" src="../<?= e($value) ?>" alt=""></div>
        <?php endif; ?>
        <input class="form-control<?= $bad ?>" type="file" id="<?= e($id) ?>" name="img_<?= e($name) ?>"
               accept="image/jpeg,image/png,image/webp">

      <?php elseif ($type === 'icon'): ?>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-<?= e($value !== '' ? $value : 'question-circle') ?>"></i></span>
          <input class="form-control<?= $bad ?>" type="text" id="<?= e($id) ?>" name="f[<?= e($name) ?>]"
                 value="<?= e($value) ?>" list="iconList" pattern="[a-z0-9-]+" maxlength="60"
                 placeholder="e.g. building">
        </div>
        <datalist id="iconList">
          <?php foreach (ICON_CHOICES as $icon): ?><option value="<?= e($icon) ?>"><?php endforeach; ?>
        </datalist>
        <div class="form-text">Pick from the list or type any name from
          <a href="https://icons.getbootstrap.com" target="_blank" rel="noopener">icons.getbootstrap.com</a>.</div>

      <?php elseif ($type === 'number'): ?>
        <input class="form-control<?= $bad ?>" type="number" id="<?= e($id) ?>" name="f[<?= e($name) ?>]"
               value="<?= e($value) ?>" min="<?= (int) ($def['min'] ?? 0) ?>" max="<?= (int) ($def['maxv'] ?? 100) ?>">

      <?php else: ?>
        <input class="form-control<?= $bad ?>" type="text" id="<?= e($id) ?>" name="f[<?= e($name) ?>]"
               value="<?= e($value) ?>" maxlength="<?= (int) ($def['max'] ?? 255) ?>"
               <?= !empty($def['required']) ? 'required' : '' ?>>
      <?php endif; ?>

      <?php if ($error): ?><div class="invalid-feedback d-block"><?= e($error) ?></div><?php endif; ?>
      <?php if (!empty($def['help']) && $type !== 'icon'): ?><div class="form-text"><?= e($def['help']) ?></div><?php endif; ?>
    </div>
    <?php
}