/**
 * Lists filter as soon as a value changes, without an "Afficher" button.
 */
document.addEventListener('DOMContentLoaded', () => {
  const KEY = 'partotheque-filter';
  const form = document.querySelector('form[data-filter-auto]');
  if (!form) return;
  const button = form.querySelector('.form-actions');
  if (button) button.style.display = 'none';
  form.addEventListener('change', (event) => {
    // A title does not necessarily belong to the new concert.
    const title = form.elements.title;
    if (event.target.name === 'concert' && title) title.value = 'All';
    try { sessionStorage.setItem(KEY, event.target.name); } catch (e) { /* Not important. */ }
    form.submit();
  });
  // Gives focus back to the list used, for the keyboard.
  try {
    const name = sessionStorage.getItem(KEY);
    sessionStorage.removeItem(KEY);
    if (name && form.elements[name]) form.elements[name].focus();
  } catch (e) { /* Not important. */ }
});
