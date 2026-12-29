/**
 * Liens de partage : « Copier » (ou un clic dans le lien) copie le lien.
 */
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('input[data-copier]').forEach((input) => {
    const bouton = input.parentElement.querySelector('[data-copier-bouton]');
    const copier = async () => {
      input.select();
      try {
        await navigator.clipboard.writeText(input.value);
        if (bouton) {
          bouton.textContent = 'Copié';
          setTimeout(() => { bouton.textContent = 'Copier'; }, 2000);
        }
      } catch (e) {
        // Sans accès au presse-papiers : le lien reste sélectionné, à copier soi-même.
      }
    };
    input.addEventListener('click', copier);
    bouton?.addEventListener('click', copier);
  });
});

/**
 * Barre du haut : boutons actifs seulement quand des liens sont cochés.
 */
document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('form.partages');
  if (!form) return;
  const buttons = [...form.querySelectorAll('[data-partages-bouton]')];
  const note = form.querySelector('[data-partages-note]');
  const boxes = () => [...form.querySelectorAll('tbody input[type="checkbox"]')];
  const refresh = () => {
    const chosen = boxes().filter((box) => box.checked).length;
    buttons.forEach((button) => {
      button.disabled = !chosen;
      button.value = chosen ? `${button.dataset.partagesBouton} (${chosen})` : button.dataset.partagesBouton;
    });
    if (note) note.textContent = chosen ? '' : 'Cochez des liens dans le tableau.';
  };
  // « Tout cocher » de Drupal et Maj + clic changent les cases sans toujours prévenir : on écoute tout le formulaire.
  form.addEventListener('change', () => setTimeout(refresh));
  form.addEventListener('click', () => setTimeout(refresh));
  window.addEventListener('pageshow', refresh);
  refresh();
});
