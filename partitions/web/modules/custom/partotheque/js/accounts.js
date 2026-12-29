/**
 * Musicians page: filters and search, choice of the accounts to apply an
 * action to.
 */
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('accounts');
  if (!form) return;
  // One button per action, like the bar of the sheet list.
  const buttons = [...form.querySelectorAll('[data-accounts-button]')];
  const note = form.querySelector('[data-accounts-note]');
  const boxes = [...document.querySelectorAll('input[name="ids[]"][form="accounts"]')];
  const rows = boxes.map((box) => box.closest('tr'));
  const visible = () => boxes.filter((box) => !box.closest('tr').hidden);
  // « Tout cocher », in the header of the first column: the shown rows only.
  const all = document.createElement('input');
  all.type = 'checkbox';
  all.setAttribute('aria-label', 'Tout cocher');
  boxes[0]?.closest('table')?.querySelector('thead th')?.prepend(all);
  const refresh = () => {
    const chosen = boxes.filter((box) => box.checked).length;
    const shown = visible();
    const shownChosen = shown.filter((box) => box.checked).length;
    buttons.forEach((button) => {
      button.disabled = !chosen;
      button.textContent = chosen ? `${button.dataset.accountsButton} (${chosen})` : button.dataset.accountsButton;
    });
    note.textContent = chosen ? '' : 'Cochez des comptes dans la liste.';
    all.checked = shownChosen > 0 && shownChosen === shown.length;
    all.indeterminate = shownChosen > 0 && shownChosen < shown.length;
  };
  all.addEventListener('change', () => {
    visible().forEach((box) => { box.checked = all.checked; });
    refresh();
  });
  boxes.forEach((box) => box.addEventListener('change', refresh));

  // Filters: role, section, logged in or not, and one search over first
  // name, last name, username and email (every word must be found).
  const filters = document.querySelector('[data-account-filters]');
  if (filters) {
    const search = filters.querySelector('[data-filter-search]');
    const selects = [...filters.querySelectorAll('select[data-filter]')];
    const count = filters.querySelector('[data-filter-count]');
    const KEY = 'partotheque.accountFilters';
    const words = (text) => text.toLocaleLowerCase('fr').normalize('NFD').replace(/[\u0300-\u036f]/g, '').split(/\s+/).filter(Boolean);
    const apply = () => {
      const wanted = words(search.value);
      let n = 0;
      rows.forEach((row) => {
        const haystack = words(row.dataset.search || '').join(' ');
        const show = selects.every((select) => {
          const value = select.value;
          if (!value) return true;
          const data = row.dataset[select.dataset.filter] || '';
          return select.dataset.filter === 'role' ? data.split(' ').includes(value) : data === value;
        }) && wanted.every((word) => haystack.includes(word));
        row.hidden = !show;
        // A hidden account is never part of an action.
        if (!show && row.querySelector('input[name="ids[]"]')?.checked) {
          row.querySelector('input[name="ids[]"]').checked = false;
        }
        n += show ? 1 : 0;
      });
      count.textContent = n === rows.length ? `${n} comptes` : `${n} compte(s) sur ${rows.length}`;
      try {
        sessionStorage.setItem(KEY, JSON.stringify({ search: search.value, ...Object.fromEntries(selects.map((s) => [s.dataset.filter, s.value])) }));
      }
      catch (e) { /* Storage unavailable: filters not remembered. */ }
      refresh();
    };
    // Same filters after an action (page reloaded), until the tab is closed.
    try {
      const saved = JSON.parse(sessionStorage.getItem(KEY) || '{}');
      search.value = saved.search || '';
      selects.forEach((select) => {
        if ([...select.options].some((option) => option.value === saved[select.dataset.filter])) {
          select.value = saved[select.dataset.filter];
        }
      });
    }
    catch (e) { /* Nothing remembered. */ }
    search.addEventListener('input', apply);
    selects.forEach((select) => select.addEventListener('change', apply));
    apply();
  }
  window.addEventListener('pageshow', refresh);
  refresh();
});
