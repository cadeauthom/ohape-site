/**
 * Page Musiciens : choix des comptes auxquels appliquer une action.
 */
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('comptes');
  if (!form) return;
  const button = form.querySelector('[data-comptes-bouton]');
  const note = form.querySelector('[data-comptes-note]');
  const boxes = [...document.querySelectorAll('input[name="ids[]"][form="comptes"]')];
  // « Tout cocher », dans le titre de la première colonne.
  const all = document.createElement('input');
  all.type = 'checkbox';
  all.setAttribute('aria-label', 'Tout cocher');
  boxes[0]?.closest('table')?.querySelector('thead th')?.prepend(all);
  const refresh = () => {
    const chosen = boxes.filter((box) => box.checked).length;
    button.disabled = !chosen;
    button.value = chosen ? `Appliquer (${chosen})` : 'Appliquer';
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
