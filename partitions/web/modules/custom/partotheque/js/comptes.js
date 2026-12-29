/**
 * Page Musiciens : choix des comptes auxquels appliquer une action.
 */
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('comptes');
  if (!form) return;
  // Un bouton par action, comme la barre de la liste des partitions.
  const buttons = [...form.querySelectorAll('[data-comptes-bouton]')];
  const note = form.querySelector('[data-comptes-note]');
  const boxes = [...document.querySelectorAll('input[name="ids[]"][form="comptes"]')];
  // « Tout cocher », dans le titre de la première colonne.
  const all = document.createElement('input');
  all.type = 'checkbox';
  all.setAttribute('aria-label', 'Tout cocher');
  boxes[0]?.closest('table')?.querySelector('thead th')?.prepend(all);
  const refresh = () => {
    const chosen = boxes.filter((box) => box.checked).length;
    buttons.forEach((button) => {
      button.disabled = !chosen;
      button.textContent = chosen ? `${button.dataset.comptesBouton} (${chosen})` : button.dataset.comptesBouton;
    });
    note.textContent = chosen ? '' : 'Cochez des comptes dans la liste.';
    all.checked = chosen > 0 && chosen === boxes.length;
    all.indeterminate = chosen > 0 && chosen < boxes.length;
  };
  all.addEventListener('change', () => {
    boxes.forEach((box) => { box.checked = all.checked; });
    refresh();
  });
  boxes.forEach((box) => box.addEventListener('change', refresh));
  window.addEventListener('pageshow', refresh);
  refresh();
});
