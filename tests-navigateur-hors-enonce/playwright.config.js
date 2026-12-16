// Tests de bout en bout d'OtakuList (hors énoncé) : configuration Playwright.
// Lancer depuis ce dossier : npm test [lent | fast] [fond]   (voir lancer.js et LISEZMOI.txt)

const fs = require('fs');
const { defineConfig } = require('@playwright/test');

// Délai (ms) attendu avant CHAQUE action : clic, saisie, changement de page.
// 400 par défaut : assez rapide, mais on suit encore à l'œil nu.
const PAUSE = Number(process.env.PAUSE ?? 400);

// Google Chrome s'il est installé, sinon le Chromium téléchargé par Playwright.
const chromeInstalle = fs.existsSync('/opt/google/chrome/chrome');

module.exports = defineConfig({
  testDir: '.',
  testMatch: '*.spec.js',
  timeout: 120_000,
  workers: 1,
  fullyParallel: false,
  reporter: [['list'], ['html', { open: 'never' }]],

  // Avant les tests : sauvegarde puis remise à neuf de la base.
  // Après : restauration de la base si elle a changé.
  globalSetup: require.resolve('./outils/preparer-base'),
  globalTeardown: require.resolve('./outils/restaurer-base'),

  use: {
    baseURL: process.env.BASE_URL ?? 'http://localhost:8000',
    // FOND=1 (npm test fond) : sans fenêtre, le navigateur ne vole plus le premier plan.
    headless: process.env.FOND === '1',
    actionTimeout: 10_000,
    // En cas d'échec : capture d'écran gardée dans test-results/ (utile en arrière-plan).
    screenshot: 'only-on-failure',
    ...(chromeInstalle ? { channel: 'chrome' } : {}),
    launchOptions: { slowMo: PAUSE },
    viewport: { width: 1280, height: 800 },
    locale: 'fr-FR',
  },
});
