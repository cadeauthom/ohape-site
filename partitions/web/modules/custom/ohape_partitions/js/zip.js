/**
 * Choix des partitions à télécharger ensemble.
 */
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('zip');
  if (!form) return;
  const max = Number(form.dataset.max);
  const button = form.querySelector('[type="submit"]');
  const note = form.querySelector('[data-zip-note]');
  const boxes = [...document.querySelectorAll('input[name="ids[]"][form="zip"]')];
  const groups = [];

  // Une case par œuvre, dans le titre de son tableau.
  document.querySelectorAll('.view-partitions table').forEach((table) => {
    const caption = table.caption;
    const members = [...table.querySelectorAll('input[name="ids[]"]')];
    if (!caption || !members.length) return;
    const label = document.createElement('label');
    label.className = 'option';
    const box = document.createElement('input');
    box.type = 'checkbox';
    label.append(box, ...caption.childNodes);
    caption.append(label);
    groups.push({ box, members });
    box.addEventListener('change', () => {
      members.forEach((member) => { member.checked = box.checked; });
      refresh();
    });
  });

  const refresh = () => {
    const chosen = boxes.filter((box) => box.checked).length;
    const n = chosen || boxes.length;
    button.value = chosen ? `Télécharger la sélection (${chosen})` : `Tout télécharger (${boxes.length})`;
    button.disabled = n > max;
    note.textContent = n > max ? `${max} partitions au maximum : choisissez un concert ou un pupitre.` : '';
    groups.forEach(({ box, members }) => {
      const on = members.filter((member) => member.checked).length;
      box.checked = on === members.length;
      box.indeterminate = on > 0 && on < members.length;
    });
  };
  boxes.forEach((box) => box.addEventListener('change', refresh));
  // Le navigateur peut rétablir les cases après un retour en arrière.
  window.addEventListener('pageshow', refresh);
  refresh();
});
