/**
 * Page Instruments : noms personnalisés en cases.
 *
 * Le champ texte (noms séparés par des virgules) reste la référence : il est
 * caché et tenu à jour. Une case se modifie d'un clic, la croix la retire.
 * Un clic sur un nom par défaut le neutralise (« -nom », nom barré) ou le
 * rétablit. Un personnalisé qui remplace, neutralise ou rétablit un nom par
 * défaut demande une confirmation, dans la ligne.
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

  // Nom par défaut de cette ligne.
  const defautIci = (ligne, m) => ligne.defauts.find((b) => b.dataset.mot === m);
  // Pupitre où ce nom est reconnu par défaut, hors de cette ligne.
  const defautAilleurs = (ligne, m) => defauts.find((d) => d.ligne !== ligne && d.bouton.dataset.mot === m)?.ligne;
  const estNeutralise = (m) => lignes.some((l) => l.mots.some((x) => neutre(x) && mot(x) === m));
  const personnaliseAilleurs = (ligne, m) => lignes.find((l) => l !== ligne && l.mots.some((x) => !neutre(x) && mot(x) === m));
  const retirerNeutre = (m) => lignes.forEach((l) => { l.mots = l.mots.filter((x) => !(neutre(x) && mot(x) === m)); });

  const dire = (ligne, texte) => {
    ligne.note.replaceChildren(texte);
  };

  // Question dans la ligne : « Confirmer » applique, « Annuler » ne change rien.
  const demander = (ligne, question, oui, non = () => {}) => {
    const confirmer = document.createElement('button');
    confirmer.type = 'button';
    confirmer.className = 'mini mini--primaire';
    confirmer.textContent = 'Confirmer';
    const annuler = document.createElement('button');
    annuler.type = 'button';
    annuler.className = 'mini';
    annuler.textContent = 'Annuler';
    confirmer.addEventListener('click', () => { dire(ligne, ''); oui(); });
    annuler.addEventListener('click', () => { dire(ligne, ''); non(); });
    const texte = document.createElement('span');
    texte.textContent = question;
    ligne.note.replaceChildren(texte, confirmer, annuler);
    confirmer.focus();
  };

  const recalculer = () => {
    const places = {};
    lignes.forEach((l) => l.mots.forEach((m) => {
      if (!neutre(m)) places[mot(m)] = l.pupitre;
    }));
    defauts.forEach(({ bouton, ligne }) => {
      const m = bouton.dataset.mot;
      const neutralise = estNeutralise(m);
      const ailleurs = places[m] && places[m] !== ligne.pupitre ? places[m] : null;
      bouton.classList.toggle('case--neutre', neutralise);
      bouton.classList.toggle('case--remplace', !neutralise && !!ailleurs);
      bouton.setAttribute('aria-pressed', neutralise ? 'true' : 'false');
      bouton.title = neutralise ? 'Neutralisé : cliquer pour le rétablir'
        : (ailleurs ? `Remplacé : va dans ${ailleurs}` : 'Cliquer pour neutraliser');
    });
  };

  const tout = () => {
    lignes.forEach((l) => {
      l.input.value = l.mots.join(', ');
      afficher(l);
    });
    recalculer();
  };

  // Les neutralisés ne sont pas des cases : seul le nom par défaut est barré.
  const afficher = (ligne) => {
    ligne.cases.replaceChildren();
    ligne.mots.forEach((m, i) => {
      if (neutre(m)) return;
      const caseEl = document.createElement('span');
      caseEl.className = 'case case--perso';
      const texte = document.createElement('button');
      texte.type = 'button';
      texte.className = 'case__texte';
      texte.title = 'Cliquer pour modifier';
      const motEl = document.createElement('span');
      motEl.className = 'case__mot';
      motEl.textContent = m;
      texte.append(motEl);
      const remplace = defautAilleurs(ligne, mot(m));
      if (remplace) {
        caseEl.classList.add('case--remplacant');
        texte.title = `Remplace « ${m} » de ${remplace.pupitre}. Cliquer pour modifier`;
      }
      const retirer = document.createElement('button');
      retirer.type = 'button';
      retirer.className = 'case__retirer';
      retirer.textContent = '×';
      retirer.setAttribute('aria-label', `Retirer ${m}`);
      retirer.addEventListener('click', () => {
        const enlever = () => { ligne.mots.splice(i, 1); tout(); };
        if (remplace) {
          demander(ligne, `Retirer « ${m} » : il ira de nouveau dans ${remplace.pupitre} ?`, enlever);
        }
        else {
          dire(ligne, '');
          enlever();
        }
      });
      texte.addEventListener('click', () => modifier(ligne, i, caseEl));
      caseEl.append(texte, retirer);
      ligne.cases.append(caseEl);
    });
    ligne.cases.append(ligne.ajout);
  };

  /**
   * Ajoute un nom (ou « -nom ») à la ligne, en demandant confirmation s'il
   * touche un nom par défaut. $avant : nom remplacé (modification d'une case).
   */
  const proposer = (ligne, valeur, avant = null) => {
    const remettre = () => {
      if (avant !== null) ligne.mots.splice(avant.i, 0, avant.mot);
      tout();
    };
    if (avant !== null) ligne.mots.splice(avant.i, 1);
    const m = mot(valeur);
    if (m.length < 2) {
      dire(ligne, `« ${nu(valeur)} » est trop court pour être reconnu.`);
      remettre();
      return;
    }
    const ici = defautIci(ligne, m);
    if (ici) {
      dire(ligne, estNeutralise(m)
        ? `« ${ici.dataset.defaut} » est neutralisé ici : cliquez dessus dans « Par défaut » pour le rétablir.`
        : `« ${ici.dataset.defaut} » est déjà reconnu par défaut dans ${ligne.pupitre}.`);
      remettre();
      return;
    }
    const autre = personnaliseAilleurs(ligne, m);
    if (autre) {
      dire(ligne, `« ${nu(valeur)} » est déjà personnalisé dans ${autre.pupitre} : retirez-le de là-bas d’abord.`);
      remettre();
      return;
    }
    const ancien = avant !== null && !neutre(avant.mot) ? defautAilleurs(ligne, mot(avant.mot)) : null;
    const rappel = ancien && mot(avant.mot) !== m ? ` « ${avant.mot} » ira de nouveau dans ${ancien.pupitre}.` : '';
    if (neutre(valeur)) {
      if (estNeutralise(m)) {
        dire(ligne, `« ${nu(valeur)} » est déjà neutralisé.`);
        remettre();
        return;
      }
      demander(ligne, `Neutraliser « ${nu(valeur)} » ? L’instrument sera repéré, le pupitre à choisir.${rappel}`, () => {
        ligne.mots.push(`-${nu(valeur)}`);
        tout();
      }, remettre);
      return;
    }
    if (ligne.mots.some((x) => !neutre(x) && mot(x) === m)) {
      remettre();
      return;
    }
    const ajouter = () => {
      retirerNeutre(m);
      if (avant !== null) ligne.mots.splice(avant.i, 0, valeur);
      else ligne.mots.push(valeur);
      tout();
    };
    const defaut = defautAilleurs(ligne, m);
    if (estNeutralise(m)) {
      demander(ligne, `« ${valeur} » est neutralisé : le reconnaître désormais dans ${ligne.pupitre} ?${rappel}`, ajouter, remettre);
    }
    else if (defaut) {
      demander(ligne, `« ${valeur} » est reconnu par défaut dans ${defaut.pupitre} : le reconnaître désormais dans ${ligne.pupitre} ?${rappel}`, ajouter, remettre);
    }
    else if (rappel) {
      demander(ligne, `Remplacer « ${avant.mot} » par « ${valeur} » ?${rappel}`, ajouter, remettre);
    }
    else {
      dire(ligne, '');
      ajouter();
    }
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
    const input = saisie(avant, (valeur) => {
      if (valeur === null || valeur === avant) {
        tout();
      }
      else if (valeur === '') {
        caseEl.querySelector('.case__retirer')?.click();
        tout();
      }
      else {
        proposer(ligne, valeur, { i, mot: avant });
      }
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
      const valeur = liste(ligne.ajout.value)[0];
      ligne.ajout.value = '';
      if (valeur) proposer(ligne, valeur);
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

    // Clic sur un nom par défaut : neutralise ou rétablit, sans confirmation.
    ligne.defauts.forEach((bouton) => {
      bouton.addEventListener('click', () => {
        const m = bouton.dataset.mot;
        if (estNeutralise(m)) {
          retirerNeutre(m);
          dire(ligne, `« ${bouton.dataset.defaut} » est rétabli.`);
        }
        else if (bouton.classList.contains('case--remplace')) {
          dire(ligne, `« ${bouton.dataset.defaut} » est personnalisé dans un autre pupitre : retirez-le de là-bas d’abord.`);
          return;
        }
        else {
          ligne.mots.push(`-${bouton.dataset.defaut}`);
          dire(ligne, '');
        }
        tout();
      });
    });
  });
  tout();
});
