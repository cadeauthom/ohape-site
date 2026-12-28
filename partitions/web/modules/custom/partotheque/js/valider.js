/**
 * « À valider » : saisies « + Nouveau… » et changements sur les lignes cochées.
 */
(() => {
  document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('form.validation');
    const bar = form && form.querySelector('[data-lot-barre]');
    if (!bar) return;
    const rows = [...form.querySelectorAll('tr[data-ligne]')];
    const box = (row) => row.querySelector('input[type="checkbox"]');
    const field = (row, name) => row.querySelector(`select[data-champ="${name}"]`);
    const checked = () => rows.filter((row) => box(row).checked);

    // Affiche la saisie libre du titre.
    const refresh = (row) => {
      row.querySelector('[data-nouveau="titre"]').hidden = field(row, 'titre').value !== 'nouveau';
    };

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
        // Le titre lu et les pupitres doubles (« 9-10 ») sont propres à une ligne.
        const own = name === 'pupitre' ? (!child.value || child.value.includes('-')) : (child.value || '').startsWith('t:');
        if (!own) select.append(child.cloneNode(true));
      });
      select.value = '-';
      const extra = name === 'pupitre' ? null : rows[0].querySelector(`[data-nouveau="${name}"]`).cloneNode(true);
      if (extra) {
        extra.hidden = true;
        extra.querySelectorAll('[id], [name], [for]').forEach((e) => ['id', 'name', 'for', 'data-drupal-selector'].forEach((a) => e.removeAttribute(a)));
        extra.querySelectorAll('input').forEach((input, i) => {
          input.value = '';
          input.setAttribute('aria-label', 'Nouveau titre');
          input.placeholder = 'Nouveau titre';
          input.addEventListener('input', () => checked().forEach((row) => {
            row.querySelectorAll(`[data-nouveau="${name}"] input`)[i].value = input.value;
          }));
        });
        select.closest('label').after(extra);
      }
      select.addEventListener('change', () => {
        if (extra) extra.hidden = select.value !== 'nouveau';
        if (select.value === '-') return;
        checked().forEach((row) => { field(row, name).value = select.value; refresh(row); });
      });
    });

    // Les choix de la barre valent pour les lignes cochées à ce moment-là :
    // quand on coche ou décoche, la barre revient à « Ne pas changer », pour
    // qu'un même choix puisse être appliqué aux nouvelles lignes cochées.
    const resetBar = () => {
      bar.querySelectorAll('select[data-lot]').forEach((select) => { select.value = '-'; });
      bar.querySelectorAll('[data-nouveau]').forEach((extra) => {
        extra.hidden = true;
        extra.querySelectorAll('input').forEach((input) => { input.value = ''; });
      });
    };

    form.addEventListener('change', (event) => {
      const row = event.target.closest('tr[data-ligne]');
      if (row) refresh(row);
      if (event.target.matches('input[type="checkbox"]') && !bar.contains(event.target)) resetBar();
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
