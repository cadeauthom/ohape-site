/**
 * Envoi des PDF : un fichier par requête, deux à la fois, avec suivi.
 */
((settings) => {
  document.addEventListener('DOMContentLoaded', () => {
    const root = document.querySelector('[data-envoi]');
    if (!root) return;
    const { url, jeton, max, taille } = settings.partothequeEnvoi;
    const input = root.querySelector('input[type="file"]');
    const progress = root.querySelector('progress');
    const text = root.querySelector('[data-envoi-texte]');
    const errors = root.querySelector('[data-envoi-erreurs]');
    const next = root.querySelector('[data-envoi-suite]');
    let busy = false;

    const problem = (name, message) => {
      const item = document.createElement('li');
      item.textContent = name ? `${name} : ${message}` : message;
      errors.append(item);
    };

    const send = async (file, retry = true) => {
      const data = new FormData();
      // macOS décompose les accents dans les noms de fichiers.
      data.append('fichier', file, file.name.normalize('NFC'));
      let response;
      try {
        response = await fetch(url, { method: 'POST', body: data, headers: { 'X-CSRF-Token': jeton }, credentials: 'same-origin' });
      } catch (e) {
        if (retry) return send(file, false);
        return { etat: 'refus', message: 'connexion interrompue' };
      }
      if (response.status === 403) return { etat: 'refus', message: 'session expirée, reconnectez-vous' };
      if (response.status === 413) return { etat: 'refus', message: 'fichier trop lourd' };
      // Erreur passagère du serveur.
      if (response.status >= 500 && retry) return send(file, false);
      try { return await response.json(); } catch (e) { return { etat: 'refus', message: `erreur du serveur (${response.status})` }; }
    };

    const start = async (list) => {
      if (busy || !list.length) return;
      root.querySelector('[data-envoi-suivi]').hidden = false;
      errors.replaceChildren();
      text.textContent = '';
      progress.hidden = true;
      if (list.length > max) {
        problem('', `${list.length} fichiers choisis : ${max} au maximum par envoi. Rien n’a été envoyé.`);
        input.value = '';
        return;
      }
      busy = true;
      input.disabled = true;
      next.hidden = true;
      progress.hidden = false;
      progress.max = list.length;
      progress.value = 0;
      const queue = [...list];
      const total = list.length;
      let done = 0;
      let ok = 0;
      let failed = 0;
      const show = () => {
        progress.value = done;
        text.textContent = `${done} sur ${total} fichiers traités…`;
      };
      show();
      const worker = async () => {
        while (queue.length) {
          const file = queue.shift();
          let result;
          if (!/\.pdf$/i.test(file.name)) result = { etat: 'refus', message: 'ce n’est pas un PDF' };
          else if (taille && file.size > taille) result = { etat: 'refus', message: 'fichier trop lourd' };
          else result = await send(file);
          if (result.etat === 'ok') ok += 1;
          else {
            failed += 1;
            problem(file.name, result.etat === 'doublon' ? 'déjà dans la partothèque, non ajouté' : (result.message || 'erreur'));
          }
          done += 1;
          show();
        }
      };
      await Promise.all([worker(), worker()]);
      busy = false;
      input.disabled = false;
      input.value = '';
      text.textContent = `${ok} ${ok > 1 ? 'fichiers envoyés' : 'fichier envoyé'}${failed ? `, ${failed} non ${failed > 1 ? 'ajoutés' : 'ajouté'} :` : '.'}`;
      // Sans problème, on passe directement à la suite.
      if (ok && !failed) window.location.assign(next.href);
      next.hidden = ok === 0;
    };

    input.addEventListener('change', () => start([...input.files]));
    root.addEventListener('dragover', (event) => { event.preventDefault(); root.classList.add('depot'); });
    root.addEventListener('dragleave', () => root.classList.remove('depot'));
    root.addEventListener('drop', (event) => {
      event.preventDefault();
      root.classList.remove('depot');
      start([...event.dataTransfer.files]);
    });
    window.addEventListener('beforeunload', (event) => { if (busy) event.preventDefault(); });
  });
})(window.drupalSettings || {});
