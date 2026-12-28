/**
 * Cocher une plage : Maj (ou Cmd / Ctrl) + clic coche ou décoche toutes les
 * lignes entre la dernière case cliquée et celle-ci, comme dans un explorateur
 * de fichiers.
 */
(() => {
  let last = null;
  const boxesOf = (table) => [...table.querySelectorAll('tbody input[type="checkbox"]:not([data-cocher]):not([data-nouveau] input)')]
    // Lignes masquées par un filtre : pas touchées.
    .filter((box) => box.closest('tr').offsetParent !== null);

  document.addEventListener('click', (event) => {
    const box = event.target;
    if (!(box instanceof HTMLInputElement) || box.type !== 'checkbox' || box.dataset.cocher !== undefined || box.closest('[data-nouveau]')) return;
    const table = box.closest('table');
    if (!table || !box.closest('tbody')) return;
    const range = event.shiftKey || event.metaKey || event.ctrlKey;
    if (range && last && last !== box && last.closest('table') === table) {
      const boxes = boxesOf(table);
      const [a, b] = [boxes.indexOf(last), boxes.indexOf(box)].sort((x, y) => x - y);
      if (a >= 0) {
        boxes.slice(a, b + 1).forEach((other) => {
          if (other !== box && other.checked !== box.checked) {
            other.checked = box.checked;
            other.dispatchEvent(new Event('change', { bubbles: true }));
          }
        });
      }
      // Maj + clic sélectionne aussi le texte entre les deux cases.
      window.getSelection()?.removeAllRanges();
    }
    last = box;
  });
})();
