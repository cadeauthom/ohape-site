/**
 * Page Instruments : noms personnalisés en cases.
 *
 * Le champ texte (noms séparés par des virgules) reste la référence : il est
 * caché et tenu à jour. Une case se modifie d'un clic, la croix la retire.
 * Un clic sur un nom par défaut le neutralise (« -nom ») ou le rétablit.
 */
document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('form.instruments');
  if (!form) return;

  // Comme PupitreGuesser::mot() : sans accents ni majuscules, sans « s » final.
  const mot = (texte) => texte.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase()
    .replace(/œ/g, 'o').replace(/æ/g, 'a').replace(/[^a-z]+/g, ' ').trim()
    .replace(/([a-z]{2})s\b/g, '$1');
  const liste = (texte) => texte.split(/[,;\n]+/).map((m) => m.trim()).filter(Boolean);
  const neutre = (m) => m.startsWith('-');
  const nu = (m) => m.replace(/^[-\s]+/, '');

  const lignes = [...form.querySelectorAll('input[data-personnalises]')].map((input) => ({
    input,
    pupitre: input.dataset.personnalises,
    mots: liste(input.value),
    defauts: [...input.closest('td').querySelectorAll('[data-defaut]')],
  }));
  const defauts = lignes.flatMap((l) => l.defauts.map((bouton) => ({ bouton, ligne: l })));

  const dire = (ligne, texte) => {
    ligne.note.textContent = texte;
  };

  const recalculer = () => {
    const places = {};
    const neutres = new Set();
    lignes.forEach((l) => l.mots.forEach((m) => {
      if (neutre(m)) neutres.add(mot(m));
      else places[mot(m)] = l.pupitre;
    }));
    defauts.forEach(({ bouton, ligne }) => {
      const m = bouton.dataset.mot;
      const ailleurs = places[m] && places[m] !== ligne.pupitre ? places[m] : null;
      bouton.classList.toggle('case--neutre', neutres.has(m));
      bouton.classList.toggle('case--remplace', !neutres.has(m) && !!ailleurs);
      let small = bouton.querySelector('small');
      const note = neutres.has(m) ? 'neutralisé' : (ailleurs ? `→ ${ailleurs}` : '');
      if (!small && note) {
        small = document.createElement('small');
        bouton.append(small);
      }
      if (small) small.textContent = note;
      bouton.setAttribute('aria-pressed', neutres.has(m) ? 'true' : 'false');
    });
  };

  // Avertit (sans bloquer) quand un nom est déjà connu ailleurs.
  const verifier = (ligne, texte) => {
    if (neutre(texte)) return;
    const m = mot(texte);
    const autre = lignes.find((l) => l !== ligne && l.mots.some((x) => !neutre(x) && mot(x) === m));
    if (autre) {
      dire(ligne, `« ${texte} » est déjà personnalisé dans ${autre.pupitre} : retirez-le de l’une des deux lignes.`);
      return;
    }
    const defaut = defauts.find(({ bouton, ligne: l }) => l !== ligne && bouton.dataset.mot === m);
    if (defaut) {
      dire(ligne, `« ${texte} » est reconnu par défaut dans ${defaut.ligne.pupitre} : il ira désormais dans ${ligne.pupitre}.`);
      return;
    }
    dire(ligne, '');
  };

  const enregistrer = (ligne) => {
    ligne.input.value = ligne.mots.join(', ');
    afficher(ligne);
    recalculer();
  };

  const afficher = (ligne) => {
    ligne.cases.replaceChildren();
    ligne.mots.forEach((m, i) => {
      const caseEl = document.createElement('span');
      caseEl.className = 'case case--perso' + (neutre(m) ? ' case--neutre' : '');
      const texte = document.createElement('button');
      texte.type = 'button';
      texte.className = 'case__texte';
      const motEl = document.createElement('span');
      motEl.className = 'case__mot';
      motEl.textContent = nu(m);
      texte.append(motEl);
      texte.title = 'Cliquer pour modifier';
      if (neutre(m)) {
        const small = document.createElement('small');
        small.textContent = 'neutralisé';
        texte.append(small);
      }
      const retirer = document.createElement('button');
      retirer.type = 'button';
      retirer.className = 'case__retirer';
      retirer.textContent = '×';
      retirer.setAttribute('aria-label', `Retirer ${nu(m)}`);
      retirer.addEventListener('click', () => {
        ligne.mots.splice(i, 1);
        dire(ligne, '');
        enregistrer(ligne);
      });
      texte.addEventListener('click', () => modifier(ligne, i, caseEl));
      caseEl.append(texte, retirer);
      ligne.cases.append(caseEl);
    });
    ligne.cases.append(ligne.ajout);
  };

  // Champ de saisie dans une case : Entrée ou sortie du champ valide, Échap annule.
  const saisie = (valeur, valider) => {
    const input = document.createElement('input');
    input.type = 'text';
    input.value = valeur;
    input.size = Math.max(8, valeur.length + 2);
    let fini = false;
    const finir = (garder) => {
      if (fini) return;
      fini = true;
      valider(garder ? input.value.trim() : null);
    };
    input.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ',') {
        e.preventDefault();
        finir(true);
      }
      else if (e.key === 'Escape') {
        e.preventDefault();
        finir(false);
      }
    });
    input.addEventListener('blur', () => finir(true));
    return input;
  };

  const modifier = (ligne, i, caseEl) => {
    const avant = ligne.mots[i];
    const input = saisie(nu(avant), (valeur) => {
      if (valeur === null) {
        afficher(ligne);
        return;
      }
      if (valeur === '') ligne.mots.splice(i, 1);
      else {
        ligne.mots[i] = neutre(avant) ? `-${valeur}` : valeur;
        verifier(ligne, ligne.mots[i]);
      }
      enregistrer(ligne);
    });
    caseEl.replaceChildren(input);
    input.focus();
    input.select();
  };

  lignes.forEach((ligne) => {
    ligne.input.hidden = true;
    ligne.cases = document.createElement('span');
    ligne.cases.className = 'cases';
    ligne.note = document.createElement('span');
    ligne.note.className = 'note-instrument';
    ligne.note.setAttribute('role', 'status');
    ligne.ajout = document.createElement('input');
    ligne.ajout.type = 'text';
    ligne.ajout.className = 'case-ajout';
    ligne.ajout.placeholder = '+ Ajouter';
    ligne.ajout.setAttribute('aria-label', `Ajouter un nom personnalisé : ${ligne.pupitre}`);
    const ajouter = () => {
      const valeurs = liste(ligne.ajout.value);
      ligne.ajout.value = '';
      if (!valeurs.length) return;
      valeurs.forEach((v) => {
        if (!ligne.mots.some((m) => mot(m) === mot(v) && neutre(m) === neutre(v))) {
          verifier(ligne, v);
          ligne.mots.push(v);
        }
      });
      enregistrer(ligne);
      ligne.ajout.focus();
    };
    ligne.ajout.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ',') {
        e.preventDefault();
        ajouter();
      }
    });
    ligne.ajout.addEventListener('blur', () => {
      if (ligne.ajout.value.trim()) ajouter();
    });
    ligne.input.after(ligne.cases, ligne.note);
    afficher(ligne);

    ligne.defauts.forEach((bouton) => {
      bouton.addEventListener('click', () => {
        const m = bouton.dataset.mot;
        const i = ligne.mots.findIndex((x) => neutre(x) && mot(x) === m);
        if (i >= 0) {
          ligne.mots.splice(i, 1);
          dire(ligne, `« ${bouton.dataset.defaut} » est rétabli.`);
        }
        else if (bouton.classList.contains('case--remplace')) {
          dire(ligne, `« ${bouton.dataset.defaut} » est personnalisé sur une autre ligne : retirez-le de là-bas d’abord.`);
          return;
        }
        else {
          // Neutralisé sur une autre ligne ? On le rétablit là-bas.
          const autre = lignes.find((l) => l.mots.some((x) => neutre(x) && mot(x) === m));
          if (autre) {
            autre.mots = autre.mots.filter((x) => !(neutre(x) && mot(x) === m));
            enregistrer(autre);
            dire(ligne, `« ${bouton.dataset.defaut} » est rétabli.`);
            return;
          }
          ligne.mots.push(`-${bouton.dataset.defaut}`);
          dire(ligne, `« ${bouton.dataset.defaut} » est neutralisé : l’instrument sera repéré, le pupitre à choisir.`);
        }
        enregistrer(ligne);
      });
    });
  });
  recalculer();
});
