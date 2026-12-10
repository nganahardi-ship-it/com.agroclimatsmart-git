<div class="module-empty-state">
  <span class="module-empty-icon" aria-hidden="true">＋</span>
  <h2><?= esc($emptyTitle) ?></h2>
  <p><?= esc($emptyMessage) ?></p>
  <button class="module-action" type="button" data-create-record="<?= esc($recordType, 'attr') ?>">
    <?= esc($buttonLabel) ?>
  </button>
</div>
