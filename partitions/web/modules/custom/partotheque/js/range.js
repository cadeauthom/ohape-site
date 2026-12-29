/**
 * Check a range: Shift (or Cmd / Ctrl) + click checks or unchecks all rows
 * between the last clicked box and this one, as in a file explorer.
 */
(() => {
  let last = null;
  const boxesOf = (table) => [...table.querySelectorAll('tbody input[type="checkbox"]:not([data-check]):not([data-new] input)')]
    // Rows hidden by a filter: left untouched.
    .filter((box) => box.closest('tr').offsetParent !== null);

  document.addEventListener('click', (event) => {
    const box = event.target;
    if (!(box instanceof HTMLInputElement) || box.type !== 'checkbox' || box.dataset.check !== undefined || box.closest('[data-new]')) return;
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
      // Shift + click also selects the text between the two boxes.
      window.getSelection()?.removeAllRanges();
    }
    last = box;
  });
})();
