/**
 * Choix des partitions à télécharger ensemble.
 */
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('zip');
  if (!form) return;
  const max = Number(form.dataset.max);
  const button = form.querySelector('[type="submit"]');
  // « Modifier » et « Supprimer la sélection », pour ceux qui gèrent.
  const actions = [...form.querySelectorAll('[data-selection]')].map((b) => [b, b.value]);
  const partage = form.querySelector('[data-partage]');
  const note = form.querySelector('[data-zip-note]');
  const boxes = [...document.querySelectorAll('input[name="ids[]"][form="zip"]')];
  // « Tout cocher », dans le titre de la première colonne.
  const all = document.createElement('input');
  all.type = 'checkbox';
  all.setAttribute('aria-label', 'Tout cocher');
  document.querySelector('.view-partitions thead th')?.prepend(all);
  all.addEventListener('change', () => {
    boxes.forEach((box) => { box.checked = all.checked; });
    refresh();
  });

  const refresh = () => {
    const chosen = boxes.filter((box) => box.checked).length;
    const n = chosen || boxes.length;
    button.value = chosen ? `Télécharger la sélection (${chosen})` : `Tout télécharger (${boxes.length})`;
    button.disabled = n > max;
    if (partage) {
      partage.value = chosen ? `Créer un lien de partage (${chosen})` : `Créer un lien de partage (${boxes.length})`;
      partage.disabled = n > max;
    }
    actions.forEach(([b, label]) => {
      b.disabled = !chosen || chosen > max;
      b.value = chosen ? `${label} (${chosen})` : label;
    });
    note.textContent = n > max ? `${max} partitions au maximum : choisissez un concert ou un pupitre.` : '';
    all.checked = chosen === boxes.length;
    all.indeterminate = chosen > 0 && chosen < boxes.length;
  };
  // Les boutons qui ouvrent une page (GET) n'emportent pas le jeton du zip dans l'adresse.
  const jeton = form.querySelector('input[name="jeton"]');
  form.addEventListener('submit', (event) => {
    if (jeton && event.submitter?.getAttribute('formmethod') === 'get') {
      jeton.disabled = true;
      setTimeout(() => { jeton.disabled = false; });
    }
  });
  boxes.forEach((box) => box.addEventListener('change', refresh));
  // Le navigateur peut rétablir les cases après un retour en arrière.
  window.addEventListener('pageshow', refresh);
  refresh();
});
