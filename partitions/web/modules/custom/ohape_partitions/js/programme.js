/**
 * Recherche dans la liste des œuvres d'un concert.
 */
document.addEventListener('DOMContentLoaded', () => {
  const list = document.querySelector('.programme');
  if (!list) return;
  const items = [...list.querySelectorAll('.form-item')].filter((item) => item.querySelector('input[type="checkbox"]'));
  if (items.length < 10) return;
  const plain = (text) => text.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
  const input = document.createElement('input');
  input.type = 'search';
  input.placeholder = 'Chercher une œuvre';
  input.setAttribute('aria-label', 'Chercher une œuvre');
  input.addEventListener('input', () => {
    items.forEach((item) => { item.hidden = !plain(item.textContent).includes(plain(input.value)); });
  });
  // Entrée filtre, sans envoyer le formulaire.
  input.addEventListener('keydown', (event) => { if (event.key === 'Enter') event.preventDefault(); });
  list.before(input);
});
