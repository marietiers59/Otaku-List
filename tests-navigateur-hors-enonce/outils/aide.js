// Outils communs à tous les fichiers de tests.

const fs = require('fs');
const path = require('path');
const { expect } = require('@playwright/test');

const PAUSE = Number(process.env.PAUSE ?? 400);
const REGARD = PAUSE * 3;                 // temps laissé pour lire un résultat
const MOT_DE_PASSE = 'password';          // mot de passe des comptes créés par le seeder
const MAILPIT = process.env.MAILPIT_URL ?? 'http://localhost:8025';

const COMPTES = {
  utilisateur: 'test@example.com',
  contributeur: 'contributeur@example.com',
  admin: 'admin@example.com',
};

// Fichiers de travail, rangés avec la sauvegarde de la base (non suivis par Git).
const DOSSIER = path.resolve(__dirname, '..', '.sauvegarde-base');
const FICHIER_SESSIONS = path.join(DOSSIER, 'sessions.json');
const FICHIER_MEMOIRE = path.join(DOSSIER, 'memoire-tests.json');

// Phrases anglaises ou pages d'erreur qui ne doivent jamais apparaître.
const INTERDITS = [
  /These credentials do not match/i,
  /We can't find a user/i,
  /We have emailed your password reset link/i,
  /field is required/i,
  /must be a valid email/i,
  /This action is unauthorized/i,
  /does not match your current password/i,
  /\bForbidden\b/,
  /Too Many (Requests|Attempts)/i,
  /Internal Server Error/,
];

// --- Mémoire partagée entre les tests d'un même lancement ---
// (survit au redémarrage de Playwright après un test échoué)

function memoire() {
  return fs.existsSync(FICHIER_MEMOIRE) ? JSON.parse(fs.readFileSync(FICHIER_MEMOIRE, 'utf8')) : {};
}

function retenir(cle, valeur) {
  fs.writeFileSync(FICHIER_MEMOIRE, JSON.stringify({ ...memoire(), [cle]: valeur }));
}

function relire(cle) {
  return memoire()[cle];
}

// Un identifiant propre à ce lancement, identique dans tous les tests.
function idLancement() {
  return relire('lancement') ?? String(Date.now());
}

// --- Actions courantes ---

async function regarder(page, fois = 1) {
  await page.waitForTimeout(REGARD * fois);
}

// Signale chaque phrase interdite trouvée, sans arrêter le test.
async function verifierPasDAnglais(page) {
  const texte = await page.locator('body').innerText();
  for (const motif of INTERDITS) {
    expect.soft(texte, `Texte interdit trouvé : ${motif}`).not.toMatch(motif);
  }
}

// Comptes du seeder : on reprend la session ouverte au démarrage (pas de nouvelle connexion).
// Autres comptes, ou formulaire demandé : on passe par la page de connexion.
async function seConnecter(page, email, motDePasse = MOT_DE_PASSE, { formulaire = false } = {}) {
  const sessions = fs.existsSync(FICHIER_SESSIONS) ? JSON.parse(fs.readFileSync(FICHIER_SESSIONS, 'utf8')) : {};
  if (!formulaire && motDePasse === MOT_DE_PASSE && sessions[email]) {
    await page.context().clearCookies();
    await page.context().addCookies(sessions[email]);
    await page.goto('/');
    await expect(page.getByRole('link', { name: 'Connexion' })).toHaveCount(0);
    return;
  }
  await page.goto('/login');
  await page.fill('[name="email"]', email);
  await page.fill('[name="password"]', motDePasse);
  await page.getByRole('button', { name: 'Se connecter' }).click();
  await expect(page).not.toHaveURL(/\/login/);
}

// Ouvre le menu du compte (en haut à droite), puis clique sur Déconnexion.
async function seDeconnecter(page) {
  await page.locator('header button[type="button"]').first().click();
  await page.getByRole('button', { name: 'Déconnexion' }).click();
  await expect(page.getByRole('link', { name: 'Connexion' })).toBeVisible();
}

// Cherche dans Mailpit le dernier lien de réinitialisation envoyé à cette adresse.
async function lienDeReinitialisation(request, email) {
  for (let essai = 0; essai < 20; essai++) {
    const liste = await (await request.get(`${MAILPIT}/api/v1/messages`)).json();
    const message = (liste.messages ?? []).find((m) => (m.To ?? []).some((d) => d.Address === email));
    if (message) {
      const detail = await (await request.get(`${MAILPIT}/api/v1/message/${message.ID}`)).json();
      const lien = `${detail.Text ?? ''} ${detail.HTML ?? ''}`.match(/https?:\/\/[^\s"'<>)\]]*reset-password\/[^\s"'<>)\]]+/);
      if (lien) return lien[0].replace(/&amp;/g, '&');
    }
    await new Promise((fin) => setTimeout(fin, 500));
  }
  throw new Error(`Aucun mail de réinitialisation pour ${email} dans Mailpit (${MAILPIT})`);
}

module.exports = {
  PAUSE, REGARD, MOT_DE_PASSE, MAILPIT, COMPTES, FICHIER_SESSIONS, FICHIER_MEMOIRE,
  retenir, relire, idLancement,
  regarder, verifierPasDAnglais, seConnecter, seDeconnecter, lienDeReinitialisation,
};
