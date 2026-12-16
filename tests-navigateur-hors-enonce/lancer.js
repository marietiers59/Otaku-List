// Lanceur des tests : npm test [lent | fast] [fond] [autres options de Playwright]
//
//   npm test                 vitesse normale (0,4 s entre deux actions), fenêtre visible
//   npm test lent            1 s entre deux actions
//   npm test fast            aucune pause
//   npm test fond            sans fenêtre : les tests tournent en arrière-plan
//   npm test fast fond       les deux
//   npm test jalon3          un seul fichier (tout autre mot est transmis à Playwright)
//   npm test -- -g "403"     les options qui commencent par « - » se placent après « -- »

const path = require('path');
const { spawnSync } = require('child_process');

const VITESSES = { lent: 1000, normal: 400, fast: 0, rapide: 0 };
const FOND = ['fond', 'arriere-plan', 'background'];

let pause = VITESSES.normal;
let fond = false;
const pourPlaywright = [];

for (const mot of process.argv.slice(2)) {
  if (mot in VITESSES) pause = VITESSES[mot];
  else if (FOND.includes(mot)) fond = true;
  else pourPlaywright.push(mot);
}

console.log(`▶ Vitesse : ${pause} ms entre deux actions · ${fond ? 'en arrière-plan (sans fenêtre)' : 'fenêtre visible'}`);

const playwright = path.join(__dirname, 'node_modules', '.bin', 'playwright');
const resultat = spawnSync(playwright, ['test', ...pourPlaywright], {
  stdio: 'inherit',
  env: { ...process.env, PAUSE: String(pause), FOND: fond ? '1' : '0' },
});
process.exit(resultat.status ?? 1);
