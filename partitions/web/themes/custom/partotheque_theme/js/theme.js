/**
 * Theme choice: auto (device setting), light or dark.
 * Loaded in <head> to avoid a flash. The choice stays in the browser.
 */
(() => {
  const KEY = 'partotheque-theme';
  const MODES = { auto: 'Auto', light: 'Clair', dark: 'Sombre' };
  const root = document.documentElement;
  let mode = 'auto';
  try {
    mode = localStorage.getItem(KEY) || 'auto';
  } catch (e) { /* Storage refused: stay on auto. */ }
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
    } catch (e) { /* Not remembered. */ }
    apply();
  };

  document.addEventListener('DOMContentLoaded', () => {
    // My account: drop-down list.
    const select = document.querySelector('[data-theme-select]');
    if (select) {
      select.value = mode;
      select.closest('.theme-choice').hidden = false;
      select.addEventListener('change', () => {
        mode = MODES[select.value] ? select.value : 'auto';
        save();
      });
    }
    // Login page: button that cycles through the modes.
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
