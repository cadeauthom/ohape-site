/**
 * « À valider » : saisies « + Nouveau titre… », « + Plusieurs pupitres… » et
 * changements sur les lignes cochées.
 */
(() => {
  document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('form.validation');
    const bar = form && form.querySelector('[data-lot-barre]');
    if (!bar) return;
    const rows = [...form.querySelectorAll('tr[data-ligne]')];
    const box = (row) => row.querySelector('td:first-child input[type="checkbox"]');
    const field = (row, name) => row.querySelector(`select[data-champ="${name}"]`);
    const checked = () => rows.filter((row) => box(row).checked);

    // Affiche la saisie libre du titre, les cases des pupitres.
    const refresh = (row) => {
      row.querySelectorAll('[data-nouveau]').forEach((extra) => {
        extra.hidden = field(row, extra.dataset.nouveau).value !== extra.dataset.si;
      });
    };
    // Recopie une saisie de la barre (texte ou case) sur les lignes cochées.
    const copy = (name, extra) => checked().forEach((row) => {
      const own = [...row.querySelectorAll(`[data-nouveau="${name}"] input`)];
      extra.querySelectorAll('input').forEach((input, i) => {
        if (!own[i]) return;
        if (input.type === 'checkbox') own[i].checked = input.checked;
        else own[i].value = input.value;
      });
    });
    const empty = (extra) => extra.querySelectorAll('input').forEach((input) => {
      if (input.type === 'checkbox') input.checked = false;
      else input.value = '';
    });

    const boxes = [...form.querySelectorAll('[data-cocher]')];
    const members = (b) => rows.filter((row) => b.dataset.cocher === 'tout' || row.dataset.ligne === b.dataset.cocher);
    // Sans ligne cochée, la barre reste visible mais inactive.
    const lotButtons = [...form.querySelectorAll('[name="valider_lot"], [name="supprimer_lot"]')];
    const count = () => {
      const n = checked().length;
      bar.querySelector('[data-lot-compte]').textContent = n ? `${n} cochée${n > 1 ? 's' : ''}` : 'Aucune cochée';
      bar.querySelectorAll('select, input').forEach((e) => { e.disabled = n === 0; });
      lotButtons.forEach((b) => { b.disabled = n === 0; });
      boxes.forEach((b) => {
        const list = members(b);
        const on = list.filter((row) => box(row).checked).length;
        b.checked = on === list.length;
        b.indeterminate = on > 0 && on < list.length;
      });
    };
    boxes.forEach((b) => b.addEventListener('change', () => {
      members(b).forEach((row) => { box(row).checked = b.checked; });
      count();
    }));

    // Barre de lot : mêmes choix que les lignes, appliqués aussitôt.
    bar.querySelectorAll('select[data-lot]').forEach((select) => {
      const name = select.dataset.lot;
      select.append(new Option('Ne pas changer', '-'));
      [...field(rows[0], name).children].forEach((child) => {
        // « – Choisir – » et le titre lu dans le fichier sont propres à une ligne.
        const own = name === 'pupitre' ? !child.value : (child.value || '').startsWith('t:');
        if (!own) select.append(child.cloneNode(true));
      });
      select.value = '-';
      const extra = rows[0].querySelector(`[data-nouveau="${name}"]`).cloneNode(true);
      extra.hidden = true;
      extra.querySelectorAll('[id], [name], [for]').forEach((e) => ['id', 'name', 'for', 'data-drupal-selector'].forEach((a) => e.removeAttribute(a)));
      empty(extra);
      extra.querySelectorAll('input[type="text"]').forEach((input) => {
        input.setAttribute('aria-label', 'Nouveau titre');
        input.placeholder = 'Nouveau titre';
      });
      extra.querySelectorAll('input').forEach((input) => {
        input.addEventListener(input.type === 'checkbox' ? 'change' : 'input', () => copy(name, extra));
      });
      select.closest('label').after(extra);
      select.addEventListener('change', () => {
        extra.hidden = select.value !== extra.dataset.si;
        if (select.value === '-') return;
        checked().forEach((row) => { field(row, name).value = select.value; refresh(row); });
        if (select.value === extra.dataset.si) copy(name, extra);
      });
    });

    // Les choix de la barre valent pour les lignes cochées à ce moment-là :
    // quand on coche ou décoche, la barre revient à « Ne pas changer », pour
    // qu'un même choix puisse être appliqué aux nouvelles lignes cochées.
    const resetBar = () => {
      bar.querySelectorAll('select[data-lot]').forEach((select) => { select.value = '-'; });
      bar.querySelectorAll('[data-nouveau]').forEach((extra) => {
        extra.hidden = true;
        empty(extra);
      });
    };

    form.addEventListener('change', (event) => {
      const row = event.target.closest('tr[data-ligne]');
      if (row) refresh(row);
      if (event.target.matches('input[type="checkbox"]') && !event.target.closest('[data-nouveau]') && !bar.contains(event.target)) resetBar();
      count();
    });
    form.addEventListener('click', (event) => {
      const text = event.target.dataset.confirmer;
      if (text && !window.confirm(text)) event.preventDefault();
    });
    bar.hidden = false;
    rows.forEach(refresh);
    count();
  });
})();
