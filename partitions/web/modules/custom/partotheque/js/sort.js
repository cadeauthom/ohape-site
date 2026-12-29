/**
 * Sorts a table by its th[data-sort] headers, without reloading the page.
 *
 * th[data-sort="number"]: numeric order; otherwise text (French, numbers in
 * the text in natural order). A cell's data-sort-value, if present, is used
 * instead of its text (date as a timestamp, section in score order...).
 * On ties, the previous order is kept: sort by title, then by section, and
 * each section stays in title order.
 */
document.addEventListener('DOMContentLoaded', () => {
  const collator = new Intl.Collator('fr', { numeric: true, sensitivity: 'base' });
  document.querySelectorAll('table th[data-sort]').forEach((th) => {
    const table = th.closest('table');
    const body = table.tBodies[0];
    if (!body) return;
    const numeric = th.dataset.sort === 'number';
    const value = (row) => {
      const cell = row.cells[th.cellIndex];
      if (!cell) return numeric ? -Infinity : '';
      const text = cell.dataset.sortValue ?? cell.textContent.trim();
      return numeric ? (parseFloat(text) || 0) : text;
    };
    const button = document.createElement('button');
    button.type = 'button';
    button.textContent = th.textContent.trim();
    // Only the text becomes a button: a « Tout cocher » box stays in place.
    [...th.childNodes].filter((node) => node.nodeType === Node.TEXT_NODE || node.nodeName === 'A').forEach((node) => node.remove());
    th.append(button);
    button.addEventListener('click', () => {
      const direction = th.getAttribute('aria-sort') === 'ascending' ? -1 : 1;
      table.querySelectorAll('th[aria-sort]').forEach((other) => other.removeAttribute('aria-sort'));
      th.setAttribute('aria-sort', direction === 1 ? 'ascending' : 'descending');
      const compare = numeric ? (a, b) => a - b : (a, b) => collator.compare(a, b);
      body.append(...[...body.rows]
        .map((row) => [row, value(row)])
        .sort((a, b) => direction * compare(a[1], b[1]))
        .map(([row]) => row));
    });
  });
});
