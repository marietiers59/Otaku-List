// Avant tous les tests :
//  1. sauvegarde de la base, puis remise à neuf (migrate:fresh --seed) ;
//  2. une seule connexion par compte du seeder, dont on garde la session.
//     (Laravel refuse plus de 5 connexions par minute pour un même compte.)

const fs = require('fs');
const { execSync } = require('child_process');
const { chromium } = require('@playwright/test');
const { RACINE, sauvegarder, restaurer } = require('./base-de-donnees');
const { COMPTES, MOT_DE_PASSE, FICHIER_SESSIONS, FICHIER_MEMOIRE } = require('./aide');

async function enregistrerSessions(use) {
  const navigateur = await chromium.launch({ headless: true, ...(use.channel ? { channel: use.channel } : {}) });
  const sessions = {};
  for (const email of Object.values(COMPTES)) {
    const contexte = await navigateur.newContext({ baseURL: use.baseURL });
    const page = await contexte.newPage();
    await page.goto('/login');
    await page.fill('[name="email"]', email);
    await page.fill('[name="password"]', MOT_DE_PASSE);
    await page.getByRole('button', { name: 'Se connecter' }).click();
    await page.waitForLoadState();
    if (page.url().includes('/login')) throw new Error(`Connexion impossible pour ${email}`);
    sessions[email] = await contexte.cookies();
    await contexte.close();
  }
  await navigateur.close();
  fs.writeFileSync(FICHIER_SESSIONS, JSON.stringify(sessions));
  console.log('🔑 Sessions enregistrées pour les comptes du seeder.');
}

module.exports = async (config) => {
  sauvegarder();
  try {
    console.log('🧹 Base remise à neuf pour les tests (php artisan migrate:fresh --seed)…');
    execSync('php artisan migrate:fresh --seed --force', { cwd: RACINE, stdio: 'inherit' });
    fs.writeFileSync(FICHIER_MEMOIRE, JSON.stringify({ lancement: String(Date.now()) }));
    await enregistrerSessions(config.projects[0].use);
  } catch (erreur) {
    restaurer(true);
    throw erreur;
  }
};

