/**
 * Sorts a table by its th[data-sort] headers, without reloading the page.
 */
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('table th[data-sort]').forEach((th) => {
    const table = th.closest('table');
    const body = table.tBodies[0];
    const key = (row) => row.cells[th.cellIndex].textContent.trim();
    const button = document.createElement('button');
    button.type = 'button';
    button.textContent = th.textContent;
    th.replaceChildren(button);
    button.addEventListener('click', () => {
      const direction = th.getAttribute('aria-sort') === 'ascending' ? -1 : 1;
      table.querySelectorAll('th[aria-sort]').forEach((other) => other.removeAttribute('aria-sort'));
      th.setAttribute('aria-sort', direction === 1 ? 'ascending' : 'descending');
      // On ties, the previous order is kept.
      body.append(...[...body.rows].sort((a, b) => direction * key(a).localeCompare(key(b), 'fr', { numeric: true, sensitivity: 'base' })));
    });
  });
});
