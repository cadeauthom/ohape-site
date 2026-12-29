/**
 * Liens de partage : un clic sélectionne le lien et le copie.
 */
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('input[data-copier]').forEach((input) => {
    const note = document.createElement('span');
    note.className = 'copie';
    note.setAttribute('role', 'status');
    input.after(note);
    input.addEventListener('click', async () => {
      input.select();
      try {
        await navigator.clipboard.writeText(input.value);
        note.textContent = 'Copié';
        setTimeout(() => { note.textContent = ''; }, 2000);
      } catch (e) {
        // Sans accès au presse-papiers : le lien reste sélectionné, à copier soi-même.
      }
    });
  });
});
