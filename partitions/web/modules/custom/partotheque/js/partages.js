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
