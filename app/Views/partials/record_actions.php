<div class="record-actions">
  <button
    class="record-action-edit"
    type="button"
    data-edit-record
    data-record-id="<?= esc($record['id']) ?>"
    data-record-type="<?= esc($type, 'attr') ?>"
    data-record-payload="<?= esc(json_encode($record['data'], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG), 'attr') ?>"
    data-record-name="<?= esc($record['data']['name'] ?? 'cet élément', 'attr') ?>"
    aria-label="Modifier <?= esc($record['data']['name'] ?? 'cet élément', 'attr') ?>"
    title="Modifier cet élément"
  >
    <svg viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="m11.5 2.5 2 2M2 14l3.2-.7L13 5.5a1.4 1.4 0 0 0-2-2L3.2 11.3 2 14Z"/></svg>
    <span>Modifier</span>
  </button>
  <button
    class="record-action-delete"
    type="button"
    data-delete-record
    data-record-id="<?= esc($record['id']) ?>"
    data-record-type="<?= esc($type, 'attr') ?>"
    data-record-name="<?= esc($record['data']['name'] ?? 'cet élément', 'attr') ?>"
    aria-label="Supprimer <?= esc($record['data']['name'] ?? 'cet élément', 'attr') ?>"
    title="Supprimer cet élément"
  >
    <svg viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M2.5 4.5h11M6 4.5V3h4v1.5m2.5 0-.6 9h-7l-.6-9M6.5 7v4m3-4v4"/></svg>
    <span>Supprimer</span>
  </button>
</div>
