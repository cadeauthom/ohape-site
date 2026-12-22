/**
 * Choix du thème : auto (réglage de l'appareil), clair ou sombre.
 * Chargé dans <head> pour éviter un flash. Le choix reste dans le navigateur.
 */
(() => {
  const KEY = 'ohape-theme';
  const MODES = { auto: 'Auto', light: 'Clair', dark: 'Sombre' };
  const root = document.documentElement;
  let mode = 'auto';
  try {
    mode = localStorage.getItem(KEY) || 'auto';
  } catch (e) { /* Stockage refusé : on reste en auto. */ }
  if (!MODES[mode]) mode = 'auto';
  const apply = () => {
    if (mode === 'auto') root.removeAttribute('data-theme');
    else root.setAttribute('data-theme', mode);
  };
  apply();

  document.addEventListener('DOMContentLoaded', () => {
    // Le menu du compte se ferme par un clic ailleurs ou Échap.
    const menu = document.querySelector('details.compte');
    if (menu) {
      document.addEventListener('click', (event) => {
        if (!menu.contains(event.target)) menu.open = false;
      });
      menu.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || !menu.open) return;
        menu.open = false;
        menu.querySelector('summary').focus();
      });
    }
    const button = document.querySelector('[data-theme-toggle]');
    if (!button) return;
    const label = () => { button.textContent = `Thème : ${MODES[mode]}`; };
    label();
    button.hidden = false;
    button.addEventListener('click', () => {
      const keys = Object.keys(MODES);
      mode = keys[(keys.indexOf(mode) + 1) % keys.length];
      try {
        if (mode === 'auto') localStorage.removeItem(KEY);
        else localStorage.setItem(KEY, mode);
      } catch (e) { /* Non mémorisé. */ }
      apply();
      label();
    });
  });
})();
