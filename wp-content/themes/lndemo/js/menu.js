// 1. Le panneau du burger
const panneau = document.querySelector('#panneau');

document.querySelectorAll('[data-ouvre-panneau]').forEach((bouton) => {
  bouton.addEventListener('click', () => {
    panneau.showModal();
    // La loupe ouvre le même panneau, directement dans le champ de recherche.
    if (bouton.dataset.ouvrePanneau === 'recherche') {
      panneau.querySelector('.search-field').focus();
    }
  });
});

panneau.querySelector('.panneau-fermer').addEventListener('click', () => panneau.close());

// Un clic à côté du panneau le ferme aussi.
panneau.addEventListener('click', (evenement) => {
  if (evenement.target === panneau) panneau.close();
});

// 2. La liste « Topics »
const sujets = document.querySelector('.sujets');
const boutonSujets = sujets.querySelector('button');

function montrerSujets(ouvert) {
  boutonSujets.setAttribute('aria-expanded', String(ouvert));
}

// À la souris : elle s'ouvre au survol.
sujets.addEventListener('pointerenter', (evenement) => {
  if (evenement.pointerType === 'mouse') montrerSujets(true);
});
sujets.addEventListener('pointerleave', (evenement) => {
  if (evenement.pointerType === 'mouse') montrerSujets(false);
});

// Au doigt ou au clavier : elle s'ouvre et se ferme en appuyant.
boutonSujets.addEventListener('click', (evenement) => {
  if (evenement.pointerType === 'mouse') return; // déjà gérée par le survol
  montrerSujets(boutonSujets.getAttribute('aria-expanded') !== 'true');
});

// Elle se ferme avec Échap, ou quand on va ailleurs.
document.addEventListener('keydown', (evenement) => {
  if (evenement.key === 'Escape' && boutonSujets.getAttribute('aria-expanded') === 'true') {
    montrerSujets(false);
    boutonSujets.focus();
  }
});
document.addEventListener('pointerdown', (evenement) => {
  if (!sujets.contains(evenement.target)) montrerSujets(false);
});
sujets.addEventListener('focusout', (evenement) => {
  if (evenement.relatedTarget && !sujets.contains(evenement.relatedTarget)) montrerSujets(false);
});

/* Bouton « Copy link » sous le titre d'un article. Il apparaît seulement si le navigateur sait copier. */
document.querySelectorAll('.copier').forEach((bouton) => {
  if (!navigator.clipboard) return; // il faut une adresse en https (ou localhost)
  const texte = bouton.textContent;
  bouton.hidden = false;
  bouton.addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText(bouton.dataset.lien);
      bouton.textContent = bouton.dataset.fait;
      setTimeout(() => { bouton.textContent = texte; }, 2500);
    } catch { /* copie refusée par le navigateur : le bouton ne change pas */ }
  });
});
