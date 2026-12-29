/**
 * Import page: "+ Nouveau titre…" and "+ Plusieurs pupitres…" inputs, and
 * changes on the checked rows.
 */
(() => {
  document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('form.validation');
    const bar = form && form.querySelector('[data-batch-bar]');
    if (!bar) return;
    const rows = [...form.querySelectorAll('tr[data-row]')];
    const box = (row) => row.querySelector('td:first-child input[type="checkbox"]');
    const field = (row, name) => row.querySelector(`select[data-field="${name}"]`);
    const checked = () => rows.filter((row) => box(row).checked);

    // Shows the free title input, the section checkboxes.
    const refresh = (row) => {
      row.querySelectorAll('[data-new]').forEach((extra) => {
        extra.hidden = field(row, extra.dataset.new).value !== extra.dataset.when;
      });
    };
    // Copies a bar input (text or checkbox) onto the checked rows.
    const copy = (name, extra) => checked().forEach((row) => {
      const own = [...row.querySelectorAll(`[data-new="${name}"] input`)];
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

    const boxes = [...form.querySelectorAll('[data-check]')];
    const members = (b) => rows.filter((row) => b.dataset.check === 'all' || row.dataset.row === b.dataset.check);
    // With no checked row, the bar stays visible but inactive.
    const batchButtons = [...form.querySelectorAll('[name="validate_batch"], [name="delete_batch"]')];
    const count = () => {
      const n = checked().length;
      bar.querySelector('[data-batch-count]').textContent = n ? `${n} cochée${n > 1 ? 's' : ''}` : 'Aucune cochée';
      bar.querySelectorAll('select, input').forEach((e) => { e.disabled = n === 0; });
      batchButtons.forEach((b) => { b.disabled = n === 0; });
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

    // Batch bar: same choices as the rows, applied at once.
    bar.querySelectorAll('select[data-batch]').forEach((select) => {
      const name = select.dataset.batch;
      select.append(new Option('Ne pas changer', '-'));
      [...field(rows[0], name).children].forEach((child) => {
        // "– Choisir –" and the title read from the file belong to a single row.
        const own = name === 'section' ? !child.value : (child.value || '').startsWith('t:');
        if (!own) select.append(child.cloneNode(true));
      });
      select.value = '-';
      const extra = rows[0].querySelector(`[data-new="${name}"]`).cloneNode(true);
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
        extra.hidden = select.value !== extra.dataset.when;
        if (select.value === '-') return;
        checked().forEach((row) => { field(row, name).value = select.value; refresh(row); });
        if (select.value === extra.dataset.when) copy(name, extra);
      });
    });

    // The bar's choices apply to the rows checked at that moment: when a row
    // is checked or unchecked, the bar goes back to "Ne pas changer", so that
    // the same choice can be applied to newly checked rows.
    const resetBar = () => {
      bar.querySelectorAll('select[data-batch]').forEach((select) => { select.value = '-'; });
      bar.querySelectorAll('[data-new]').forEach((extra) => {
        extra.hidden = true;
        empty(extra);
      });
    };

    form.addEventListener('change', (event) => {
      const row = event.target.closest('tr[data-row]');
      if (row) refresh(row);
      if (event.target.matches('input[type="checkbox"]') && !event.target.closest('[data-new]') && !bar.contains(event.target)) resetBar();
      count();
    });
    form.addEventListener('click', (event) => {
      const text = event.target.dataset.confirm;
      if (text && !window.confirm(text)) event.preventDefault();
    });
    bar.hidden = false;
    rows.forEach(refresh);
    count();
  });
})();
