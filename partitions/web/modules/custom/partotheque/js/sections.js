/**
 * Sections page: custom names as chips.
 *
 * The text field (comma-separated names) stays the reference: it is hidden
 * and kept up to date. A chip is edited with a click, the cross removes it.
 * A click on a default name neutralizes it ("-name", struck through) or
 * restores it. A custom name that replaces, neutralizes or restores a default
 * name asks for confirmation, inside the row.
 */
document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('form.sections');
  if (!form) return;

  // Like SectionGuesser::word(): no accents or capitals, no final "s".
  const word = (text) => text.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase()
    .replace(/œ/g, 'o').replace(/æ/g, 'a').replace(/[^a-z]+/g, ' ').trim()
    .replace(/([a-z]{2})s\b/g, '$1');
  const splitList = (text) => text.split(/[,;\n]+/).map((m) => m.trim()).filter(Boolean);
  const isNeutral = (m) => m.startsWith('-');
  const bare = (m) => m.replace(/^[-\s]+/, '');

  const rows = [...form.querySelectorAll('input[data-custom]')].map((input) => ({
    input,
    section: input.dataset.custom,
    words: splitList(input.value),
    defaults: [...input.closest('td').querySelectorAll('[data-default]')],
  }));
  const defaults = rows.flatMap((l) => l.defaults.map((button) => ({ button, row: l })));

  // Default name of this row.
  const defaultHere = (row, m) => row.defaults.find((b) => b.dataset.word === m);
  // Section where this name is recognized by default, outside this row.
  const defaultElsewhere = (row, m) => defaults.find((d) => d.row !== row && d.button.dataset.word === m)?.row;
  const isNeutralized = (m) => rows.some((l) => l.words.some((x) => isNeutral(x) && word(x) === m));
  const customElsewhere = (row, m) => rows.find((l) => l !== row && l.words.some((x) => !isNeutral(x) && word(x) === m));
  const removeNeutral = (m) => rows.forEach((l) => { l.words = l.words.filter((x) => !(isNeutral(x) && word(x) === m)); });

  const say = (row, text) => {
    row.note.replaceChildren(text);
  };

  // Question inside the row, answered by buttons: [label, action, primary?].
  const choose = (row, question, choices) => {
    const text = document.createElement('span');
    text.textContent = question;
    const buttons = choices.map(([label, action, primary]) => {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = primary ? 'mini mini--primary' : 'mini';
      button.textContent = label;
      button.addEventListener('click', () => { say(row, ''); action(); });
      return button;
    });
    row.note.replaceChildren(text, ...buttons);
    buttons[0].focus();
  };
  // "Confirmer" applies, "Annuler" changes nothing.
  const ask = (row, question, yes, no = () => {}) => {
    choose(row, question, [['Confirmer', yes, true], ['Annuler', no]]);
  };

  const recompute = () => {
    const places = {};
    rows.forEach((l) => l.words.forEach((m) => {
      if (!isNeutral(m)) places[word(m)] = l.section;
    }));
    defaults.forEach(({ button, row }) => {
      const m = button.dataset.word;
      const neutralized = isNeutralized(m);
      const elsewhere = places[m] && places[m] !== row.section ? places[m] : null;
      button.classList.toggle('chip--neutral', neutralized);
      button.classList.toggle('chip--replaced', !neutralized && !!elsewhere);
      button.setAttribute('aria-pressed', neutralized ? 'true' : 'false');
      button.title = neutralized ? 'Neutralisé : cliquer pour le rétablir'
        : (elsewhere ? `Remplacé : va dans ${elsewhere}` : 'Cliquer pour neutraliser');
    });
  };

  const refresh = () => {
    rows.forEach((l) => {
      l.input.value = l.words.join(', ');
      render(l);
    });
    recompute();
  };

  // Neutralized names are not chips: only the default name is struck through.
  const render = (row) => {
    row.chips.replaceChildren();
    row.words.forEach((m, i) => {
      if (isNeutral(m)) return;
      const chipEl = document.createElement('span');
      chipEl.className = 'chip chip--custom';
      const text = document.createElement('button');
      text.type = 'button';
      text.className = 'chip__text';
      text.title = 'Cliquer pour modifier';
      const wordEl = document.createElement('span');
      wordEl.className = 'chip__word';
      wordEl.textContent = m;
      text.append(wordEl);
      const replaced = defaultElsewhere(row, word(m));
      if (replaced) {
        chipEl.classList.add('chip--replacing');
        text.title = `Remplace « ${m} » de ${replaced.section}. Cliquer pour modifier`;
      }
      const removeButton = document.createElement('button');
      removeButton.type = 'button';
      removeButton.className = 'chip__remove';
      removeButton.textContent = '×';
      removeButton.setAttribute('aria-label', `Retirer ${m}`);
      removeButton.addEventListener('click', () => {
        const remove = () => { row.words.splice(i, 1); refresh(); };
        if (replaced) {
          // Yes: back to its default section. No: neutralized (section to choose). Cancel: kept here.
          choose(row, `Retirer « ${m} » de ${row.section}. Le remettre dans ${replaced.section} ? Sinon il sera neutralisé (pupitre à choisir).`, [
            ['Oui', remove, true],
            ['Non', () => { row.words.splice(i, 1, `-${m}`); refresh(); }],
            ['Annuler', () => {}],
          ]);
        }
        else {
          say(row, '');
          remove();
        }
      });
      text.addEventListener('click', () => edit(row, i, chipEl));
      chipEl.append(text, removeButton);
      row.chips.append(chipEl);
    });
    row.chips.append(row.addInput);
  };

  /**
   * Adds a name (or "-name") to the row, asking for confirmation if it
   * affects a default name. previous: replaced name (when editing a chip).
   */
  const propose = (row, value, previous = null) => {
    const restore = () => {
      if (previous !== null) row.words.splice(previous.i, 0, previous.word);
      refresh();
    };
    if (previous !== null) row.words.splice(previous.i, 1);
    const m = word(value);
    if (m.length < 2) {
      say(row, `« ${bare(value)} » est trop court pour être reconnu.`);
      restore();
      return;
    }
    const here = defaultHere(row, m);
    if (here) {
      say(row, isNeutralized(m)
        ? `« ${here.dataset.default} » est neutralisé ici : cliquez dessus dans « Par défaut » pour le rétablir.`
        : `« ${here.dataset.default} » est déjà reconnu par défaut dans ${row.section}.`);
      restore();
      return;
    }
    const other = customElsewhere(row, m);
    if (other) {
      say(row, `« ${bare(value)} » est déjà personnalisé dans ${other.section} : retirez-le de là-bas d’abord.`);
      restore();
      return;
    }
    const former = previous !== null && !isNeutral(previous.word) ? defaultElsewhere(row, word(previous.word)) : null;
    const reminder = former && word(previous.word) !== m ? ` « ${previous.word} » ira de nouveau dans ${former.section}.` : '';
    if (isNeutral(value)) {
      if (isNeutralized(m)) {
        say(row, `« ${bare(value)} » est déjà neutralisé.`);
        restore();
        return;
      }
      ask(row, `Neutraliser « ${bare(value)} » ? L’instrument sera repéré, le pupitre à choisir.${reminder}`, () => {
        row.words.push(`-${bare(value)}`);
        refresh();
      }, restore);
      return;
    }
    if (row.words.some((x) => !isNeutral(x) && word(x) === m)) {
      restore();
      return;
    }
    const add = () => {
      removeNeutral(m);
      if (previous !== null) row.words.splice(previous.i, 0, value);
      else row.words.push(value);
      refresh();
    };
    const fallback = defaultElsewhere(row, m);
    if (isNeutralized(m)) {
      ask(row, `« ${value} » est neutralisé : le reconnaître désormais dans ${row.section} ?${reminder}`, add, restore);
    }
    else if (fallback) {
      ask(row, `« ${value} » est reconnu par défaut dans ${fallback.section} : le reconnaître désormais dans ${row.section} ?${reminder}`, add, restore);
    }
    else if (reminder) {
      ask(row, `Remplacer « ${previous.word} » par « ${value} » ?${reminder}`, add, restore);
    }
    else {
      say(row, '');
      add();
    }
  };

  // Input inside a chip: Enter or leaving the field validates, Escape cancels.
  const entryInput = (value, validate) => {
    const input = document.createElement('input');
    input.type = 'text';
    input.value = value;
    input.size = Math.max(8, value.length + 2);
    let done = false;
    const finish = (keep) => {
      if (done) return;
      done = true;
      validate(keep ? input.value.trim() : null);
    };
    input.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ',') {
        e.preventDefault();
        finish(true);
      }
      else if (e.key === 'Escape') {
        e.preventDefault();
        finish(false);
      }
    });
    input.addEventListener('blur', () => finish(true));
    return input;
  };

  const edit = (row, i, chipEl) => {
    const previous = row.words[i];
    const input = entryInput(previous, (value) => {
      if (value === null || value === previous) {
        refresh();
      }
      else if (value === '') {
        chipEl.querySelector('.chip__remove')?.click();
        refresh();
      }
      else {
        propose(row, value, { i, word: previous });
      }
    });
    chipEl.replaceChildren(input);
    input.focus();
    input.select();
  };

  rows.forEach((row) => {
    row.input.hidden = true;
    row.chips = document.createElement('span');
    row.chips.className = 'chips';
    row.note = document.createElement('span');
    row.note.className = 'section-note';
    row.note.setAttribute('role', 'status');
    row.addInput = document.createElement('input');
    row.addInput.type = 'text';
    row.addInput.className = 'chip-add';
    row.addInput.placeholder = '+ Ajouter';
    row.addInput.setAttribute('aria-label', `Ajouter un nom personnalisé : ${row.section}`);
    const add = () => {
      const value = splitList(row.addInput.value)[0];
      row.addInput.value = '';
      if (value) propose(row, value);
    };
    row.addInput.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ',') {
        e.preventDefault();
        add();
      }
    });
    row.addInput.addEventListener('blur', () => {
      if (row.addInput.value.trim()) add();
    });
    row.input.after(row.chips, row.note);

    // Click on a default name: neutralizes or restores, without confirmation.
    row.defaults.forEach((button) => {
      button.addEventListener('click', () => {
        const m = button.dataset.word;
        if (isNeutralized(m)) {
          removeNeutral(m);
          say(row, `« ${button.dataset.default} » est rétabli.`);
        }
        else if (button.classList.contains('chip--replaced')) {
          say(row, `« ${button.dataset.default} » est personnalisé dans un autre pupitre : retirez-le de là-bas d’abord.`);
          return;
        }
        else {
          row.words.push(`-${button.dataset.default}`);
          say(row, '');
        }
        refresh();
      });
    });
  });
  refresh();
});
