/* Compte une lecture après 5 secondes passées sur l'article, onglet visible. */
let secondes = 0;
const minuteur = setInterval(() => {
  if (document.hidden) return;
  secondes += 1;
  if (secondes < 5) return;
  clearInterval(minuteur);
  fetch(lnLecture, { method: 'POST', keepalive: true, credentials: 'omit' }).catch(() => {});
}, 1000);
