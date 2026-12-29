/**
 * Pieces table: buttons enabled only when pieces are checked.
 */
document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('form.pieces');
  if (!form) return;
  const buttons = [...form.querySelectorAll('[data-pieces-button]')];
  const note = form.querySelector('[data-pieces-note]');
  const boxes = () => [...form.querySelectorAll('tbody input[type="checkbox"]')];
  const refresh = () => {
    const chosen = boxes().filter((box) => box.checked).length;
    buttons.forEach((button) => {
      button.disabled = !chosen;
      button.value = chosen ? `${button.dataset.piecesButton} (${chosen})` : button.dataset.piecesButton;
    });
    if (note) note.textContent = chosen ? '' : 'Cochez des œuvres dans le tableau.';
  };
  // Drupal's "select all" and Shift + click change boxes without always notifying: listen to the whole form.
  form.addEventListener('change', () => setTimeout(refresh));
  form.addEventListener('click', () => setTimeout(refresh));
  window.addEventListener('pageshow', refresh);
  refresh();
});
