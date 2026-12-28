/**
 * Les listes filtrent dès qu'on change une valeur, sans bouton « Afficher ».
 */
document.addEventListener('DOMContentLoaded', () => {
  const KEY = 'partotheque-filtre';
  const form = document.querySelector('form[data-filtre-auto]');
  if (!form) return;
  const button = form.querySelector('.form-actions');
  if (button) button.style.display = 'none';
  form.addEventListener('change', (event) => {
    // Un titre n'appartient pas forcément au nouveau concert.
    const title = form.elements.titre;
    if (event.target.name === 'concert' && title) title.value = 'All';
    try { sessionStorage.setItem(KEY, event.target.name); } catch (e) { /* Sans importance. */ }
    form.submit();
  });
  // Rend le focus à la liste utilisée, pour le clavier.
  try {
    const name = sessionStorage.getItem(KEY);
    sessionStorage.removeItem(KEY);
    if (name && form.elements[name]) form.elements[name].focus();
  } catch (e) { /* Sans importance. */ }
});
