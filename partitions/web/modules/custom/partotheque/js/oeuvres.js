/**
 * Tableau des œuvres : boutons actifs seulement quand des œuvres sont cochées.
 */
document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('form.oeuvres');
  if (!form) return;
  const buttons = [...form.querySelectorAll('[data-oeuvres-bouton]')];
  const note = form.querySelector('[data-oeuvres-note]');
  const boxes = () => [...form.querySelectorAll('tbody input[type="checkbox"]')];
  const refresh = () => {
    const chosen = boxes().filter((box) => box.checked).length;
    buttons.forEach((button) => {
      button.disabled = !chosen;
      button.value = chosen ? `${button.dataset.oeuvresBouton} (${chosen})` : button.dataset.oeuvresBouton;
    });
    if (note) note.textContent = chosen ? '' : 'Cochez des œuvres dans le tableau.';
  };
  // « Tout cocher » de Drupal et Maj + clic changent les cases sans toujours prévenir : on écoute tout le formulaire.
  form.addEventListener('change', () => setTimeout(refresh));
  form.addEventListener('click', () => setTimeout(refresh));
  window.addEventListener('pageshow', refresh);
  refresh();
});
