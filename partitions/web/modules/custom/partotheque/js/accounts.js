/**
 * Musicians page: choice of the accounts to apply an action to.
 */
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('accounts');
  if (!form) return;
  // One button per action, like the bar of the sheet list.
  const buttons = [...form.querySelectorAll('[data-accounts-button]')];
  const note = form.querySelector('[data-accounts-note]');
  const boxes = [...document.querySelectorAll('input[name="ids[]"][form="accounts"]')];
  // « Tout cocher », in the header of the first column.
  const all = document.createElement('input');
  all.type = 'checkbox';
  all.setAttribute('aria-label', 'Tout cocher');
  boxes[0]?.closest('table')?.querySelector('thead th')?.prepend(all);
  const refresh = () => {
    const chosen = boxes.filter((box) => box.checked).length;
    buttons.forEach((button) => {
      button.disabled = !chosen;
      button.textContent = chosen ? `${button.dataset.accountsButton} (${chosen})` : button.dataset.accountsButton;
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
