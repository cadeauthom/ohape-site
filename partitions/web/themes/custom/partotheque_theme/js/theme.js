/**
 * Choix du thème : auto (réglage de l'appareil), clair ou sombre.
 * Chargé dans <head> pour éviter un flash. Le choix reste dans le navigateur.
 */
(() => {
  const KEY = 'partotheque-theme';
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

  const save = () => {
    try {
      if (mode === 'auto') localStorage.removeItem(KEY);
      else localStorage.setItem(KEY, mode);
    } catch (e) { /* Non mémorisé. */ }
    apply();
  };

  document.addEventListener('DOMContentLoaded', () => {
    // Mon compte : menu déroulant.
    const select = document.querySelector('[data-theme-select]');
    if (select) {
      select.value = mode;
      select.closest('.theme-choix').hidden = false;
      select.addEventListener('change', () => {
        mode = MODES[select.value] ? select.value : 'auto';
        save();
      });
    }
    // Page de connexion : bouton qui passe d'un mode au suivant.
    const button = document.querySelector('[data-theme-toggle]');
    if (button) {
      const label = () => { button.textContent = `Thème : ${MODES[mode]}`; };
      label();
      button.hidden = false;
      button.addEventListener('click', () => {
        const keys = Object.keys(MODES);
        mode = keys[(keys.indexOf(mode) + 1) % keys.length];
        save();
        label();
      });
    }
  });
})();
