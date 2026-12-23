/**
 * Tri d'un tableau par ses en-têtes th[data-tri], sans recharger la page.
 *
 * Une cellule peut donner sa valeur de tri dans data-cle (une date, par exemple).
 */
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('table th[data-tri]').forEach((th) => {
    const table = th.closest('table');
    const body = table.tBodies[0];
    const key = (row) => { const cell = row.cells[th.cellIndex]; return cell.dataset.cle ?? cell.textContent.trim(); };
    const button = document.createElement('button');
    button.type = 'button';
    button.textContent = th.textContent;
    th.replaceChildren(button);
    button.addEventListener('click', () => {
      const sens = th.getAttribute('aria-sort') === 'ascending' ? -1 : 1;
      table.querySelectorAll('th[aria-sort]').forEach((other) => other.removeAttribute('aria-sort'));
      th.setAttribute('aria-sort', sens === 1 ? 'ascending' : 'descending');
      // À égalité, l'ordre précédent est gardé.
      body.append(...[...body.rows].sort((a, b) => sens * key(a).localeCompare(key(b), 'fr', { numeric: true, sensitivity: 'base' })));
    });
  });
});
