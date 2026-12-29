/**
 * PDF upload: one file per request, two at a time, with progress.
 */
((settings) => {
  document.addEventListener('DOMContentLoaded', () => {
    const root = document.querySelector('[data-upload]');
    if (!root) return;
    const { url, token, size } = settings.partothequeUpload;
    const input = root.querySelector('input[type="file"]');
    const progress = root.querySelector('progress');
    const text = root.querySelector('[data-upload-text]');
    const errors = root.querySelector('[data-upload-errors]');
    const next = root.querySelector('[data-upload-next]');
    let busy = false;

    const problem = (name, message) => {
      const item = document.createElement('li');
      item.textContent = name ? `${name} : ${message}` : message;
      errors.append(item);
    };

    const send = async (file, retry = true) => {
      const data = new FormData();
      // macOS decomposes accents in file names.
      data.append('file', file, file.name.normalize('NFC'));
      let response;
      try {
        response = await fetch(url, { method: 'POST', body: data, headers: { 'X-CSRF-Token': token }, credentials: 'same-origin' });
      } catch (e) {
        if (retry) return send(file, false);
        return { state: 'refused', message: 'connexion interrompue' };
      }
      if (response.status === 403) return { state: 'refused', message: 'session expirée, reconnectez-vous' };
      if (response.status === 413) return { state: 'refused', message: 'fichier trop lourd' };
      // Transient server error.
      if (response.status >= 500 && retry) return send(file, false);
      try { return await response.json(); } catch (e) { return { state: 'refused', message: `erreur du serveur (${response.status})` }; }
    };

    const start = async (list) => {
      if (busy || !list.length) return;
      root.querySelector('[data-upload-progress]').hidden = false;
      errors.replaceChildren();
      text.textContent = '';
      progress.hidden = true;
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
          if (!/\.pdf$/i.test(file.name)) result = { state: 'refused', message: 'ce n’est pas un PDF' };
          else if (size && file.size > size) result = { state: 'refused', message: 'fichier trop lourd' };
          else result = await send(file);
          if (result.state === 'ok') ok += 1;
          else {
            failed += 1;
            problem(file.name, result.state === 'duplicate' ? 'déjà dans la partothèque, non ajouté' : (result.message || 'erreur'));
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
      // With no problem, the page reloads: the uploaded sheets appear in the table.
      if (ok && !failed) window.location.assign(next.href);
      next.hidden = ok === 0;
    };

    input.addEventListener('change', () => start([...input.files]));
    root.addEventListener('dragover', (event) => { event.preventDefault(); root.classList.add('dragover'); });
    root.addEventListener('dragleave', () => root.classList.remove('dragover'));
    root.addEventListener('drop', (event) => {
      event.preventDefault();
      root.classList.remove('dragover');
      start([...event.dataTransfer.files]);
    });
    window.addEventListener('beforeunload', (event) => { if (busy) event.preventDefault(); });
  });
})(window.drupalSettings || {});
