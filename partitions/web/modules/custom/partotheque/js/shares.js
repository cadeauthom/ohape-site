/**
 * Share links: « Copier » (or a click in the link) copies the link.
 */
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('input[data-copy]').forEach((input) => {
    const button = input.parentElement.querySelector('[data-copy-button]');
    const copy = async () => {
      input.select();
      try {
        await navigator.clipboard.writeText(input.value);
        if (button) {
          button.textContent = 'Copié';
          setTimeout(() => { button.textContent = 'Copier'; }, 2000);
        }
      } catch (e) {
        // No clipboard access: the link stays selected, to copy by hand.
      }
    };
    input.addEventListener('click', copy);
    button?.addEventListener('click', copy);
  });
});

/**
 * Top action bar: buttons enabled only when links are checked.
 */
document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('form.shares');
  if (!form) return;
  const buttons = [...form.querySelectorAll('[data-shares-button]')];
  const note = form.querySelector('[data-shares-note]');
  const boxes = () => [...form.querySelectorAll('tbody input[type="checkbox"]')];
  const refresh = () => {
    const chosen = boxes().filter((box) => box.checked).length;
    buttons.forEach((button) => {
      button.disabled = !chosen;
      button.value = chosen ? `${button.dataset.sharesButton} (${chosen})` : button.dataset.sharesButton;
    });
    if (note) note.textContent = chosen ? '' : 'Cochez des liens dans le tableau.';
  };
  // Drupal's "select all" and Shift + click change the boxes without always notifying: listen to the whole form.
  form.addEventListener('change', () => setTimeout(refresh));
  form.addEventListener('click', () => setTimeout(refresh));
  window.addEventListener('pageshow', refresh);
  refresh();
});
