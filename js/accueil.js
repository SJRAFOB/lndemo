// Les animations de l'accueil. Sans JavaScript, tout reste lisible : on fait défiler à la main.
const page = document.documentElement;
const mouvementReduit = matchMedia('(prefers-reduced-motion: reduce)').matches;
const enPause = () => page.classList.contains('en-pause');

// 1. La grande publication : elle change toutes les 6 secondes.
const une = document.querySelector('.une');
if (une) {
  const piste = une.querySelector('.une-piste');

  function changer(sens) {
    const total = piste.children.length;
    const actuelle = Math.round(piste.scrollLeft / piste.clientWidth);
    const suivante = (actuelle + sens + total) % total; // après la dernière, on revient à la première
    piste.scrollTo({ left: suivante * piste.clientWidth, behavior: mouvementReduit ? 'auto' : 'smooth' });
  }

  let dernierGeste = 0;
  une.querySelectorAll('[data-sens]').forEach((bouton) => {
    bouton.addEventListener('click', () => {
      dernierGeste = Date.now();
      changer(Number(bouton.dataset.sens));
    });
  });
  piste.addEventListener('pointerdown', () => { dernierGeste = Date.now(); });

  if (!mouvementReduit) {
    setInterval(() => {
      // On ne bouge pas pendant que la personne lit, touche ou a mis en pause.
      const occupe = une.matches(':hover') || une.querySelector(':focus-visible') || Date.now() - dernierGeste < 6000;
      if (!enPause() && !document.hidden && !occupe) changer(1);
    }, 6000);
  }

  const boutonPause = une.querySelector('.bouton-pause');
  if (mouvementReduit) boutonPause.hidden = true;
  boutonPause.addEventListener('click', () => {
    page.classList.toggle('en-pause');
    const texte = boutonPause.textContent;
    boutonPause.textContent = boutonPause.dataset.autre;
    boutonPause.dataset.autre = texte;
  });
}

// 2. Les lignes de cartes qui défilent à l'infini.
function animerLigne(ligne, sens) {
  const piste = ligne.querySelector('.ligne-piste');
  const originales = [...piste.children];

  // On copie les cartes à la suite : quand la première série est passée, on revient au début sans que ça se voie.
  function copier() {
    originales.forEach((carte) => {
      const copie = carte.cloneNode(true);
      copie.setAttribute('aria-hidden', 'true'); // les lecteurs d'écran ne lisent pas les copies
      copie.querySelectorAll('a').forEach((lien) => { lien.tabIndex = -1; });
      piste.append(copie);
    });
  }
  copier();
  const longueur = () => piste.children[originales.length].offsetLeft - originales[0].offsetLeft;
  while (piste.scrollWidth < longueur() + Math.max(screen.width, innerWidth)) copier();
  ligne.classList.add('anime');

  let position = 0;
  let avant = 0;
  let visible = false;
  let doigt = null;

  function avancer(maintenant) {
    const secondes = Math.min((maintenant - avant) / 1000, 0.1);
    avant = maintenant;
    const arret = enPause() || doigt !== null || ligne.matches(':hover') || ligne.querySelector(':focus-visible');
    if (!arret) position += sens * 32 * secondes; // 32 pixels par seconde
    const serie = longueur();
    position = ((position % serie) + serie) % serie;
    piste.style.transform = `translate3d(${-position}px, 0, 0)`;
    if (visible) requestAnimationFrame(avancer);
  }

  // Une ligne hors de l'écran ne travaille pas : ça économise la batterie.
  new IntersectionObserver(([entree]) => {
    const etaitVisible = visible;
    visible = entree.isIntersecting;
    if (visible && !etaitVisible) requestAnimationFrame((t) => { avant = t; avancer(t); });
  }).observe(ligne);

  // Au doigt, on pousse la ligne soi-même.
  ligne.addEventListener('pointerdown', (e) => { if (e.pointerType === 'touch') doigt = e.clientX; });
  ligne.addEventListener('pointermove', (e) => {
    if (doigt === null) return;
    position -= e.clientX - doigt;
    doigt = e.clientX;
  });
  ['pointerup', 'pointercancel', 'pointerleave'].forEach((nom) => ligne.addEventListener(nom, () => { doigt = null; }));

  // Au clavier, la carte choisie vient dans l'écran.
  ligne.addEventListener('focusin', (e) => {
    if (!e.target.matches(':focus-visible')) return;
    ligne.scrollLeft = 0;
    position = e.target.closest('.carte').offsetLeft - 16;
  });
}

if (!mouvementReduit) {
  document.querySelectorAll('.ligne').forEach((ligne, i) => animerLigne(ligne, i % 2 ? -1 : 1));
}
