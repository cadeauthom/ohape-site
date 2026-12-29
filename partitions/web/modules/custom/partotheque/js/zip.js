/**
 * Choice of sheets to download together.
 */
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('zip');
  if (!form) return;
  const max = Number(form.dataset.max);
  const button = form.querySelector('[type="submit"]');
  // « Modifier » and « Supprimer la sélection », for managers.
  const actions = [...form.querySelectorAll('[data-selection]')].map((b) => [b, b.value]);
  const share = form.querySelector('[data-share]');
  const note = form.querySelector('[data-zip-note]');
  const boxes = [...document.querySelectorAll('input[name="ids[]"][form="zip"]')];
  // « Tout cocher », in the header of the first column.
  const all = document.createElement('input');
  all.type = 'checkbox';
  all.setAttribute('aria-label', 'Tout cocher');
  document.querySelector('.view-sheets thead th')?.prepend(all);
  all.addEventListener('change', () => {
    boxes.forEach((box) => { box.checked = all.checked; });
    refresh();
  });

  const refresh = () => {
    const chosen = boxes.filter((box) => box.checked).length;
    const n = chosen || boxes.length;
    button.value = chosen ? `Télécharger la sélection (${chosen})` : `Tout télécharger (${boxes.length})`;
    button.disabled = n > max;
    if (share) {
      share.value = chosen ? `Créer un lien de partage (${chosen})` : `Créer un lien de partage (${boxes.length})`;
      share.disabled = n > max;
    }
    actions.forEach(([b, label]) => {
      b.disabled = !chosen || chosen > max;
      b.value = chosen ? `${label} (${chosen})` : label;
    });
    note.textContent = n > max ? `${max} partitions au maximum : choisissez un concert ou un pupitre.` : '';
    all.checked = chosen === boxes.length;
    all.indeterminate = chosen > 0 && chosen < boxes.length;
  };
  // Buttons that open a page (GET) do not carry the zip token in the address.
  const token = form.querySelector('input[name="token"]');
  form.addEventListener('submit', (event) => {
    if (token && event.submitter?.getAttribute('formmethod') === 'get') {
      token.disabled = true;
      setTimeout(() => { token.disabled = false; });
    }
  });
  boxes.forEach((box) => box.addEventListener('change', refresh));
  // The browser may restore the boxes after going back.
  window.addEventListener('pageshow', refresh);
  refresh();
});
