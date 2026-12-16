// Sauvegarde et restauration de la base SQLite locale autour des tests.
// Principe : on copie la base avant les tests, on la remet à neuf pour les tests,
// puis on la restaure si elle a changé.

const fs = require('fs');
const path = require('path');
const crypto = require('crypto');

const RACINE = path.resolve(__dirname, '..', '..');                     // racine du projet Laravel
const SAUVEGARDE = path.resolve(__dirname, '..', '.sauvegarde-base');   // non suivi par Git
const ETAT = path.join(SAUVEGARDE, 'etat.json');
const SUFFIXES = ['', '-wal', '-shm', '-journal'];                       // fichiers annexes de SQLite

function lireEnv() {
  const env = {};
  const texte = fs.readFileSync(path.join(RACINE, '.env'), 'utf8');
  for (const ligne of texte.split('\n')) {
    const m = ligne.match(/^\s*([A-Z_]+)\s*=\s*"?([^"#\r]*)"?/);
    if (m) env[m[1]] = m[2].trim();
  }
  return env;
}

function cheminBase() {
  const env = lireEnv();
  const connexion = env.DB_CONNECTION || 'sqlite';
  if (connexion !== 'sqlite') {
    throw new Error(`La base est « ${connexion} » : la sauvegarde automatique ne gère que SQLite.`);
  }
  const chemin = env.DB_DATABASE || 'database/database.sqlite';
  return path.isAbsolute(chemin) ? chemin : path.join(RACINE, chemin);
}

function empreinte(fichier) {
  return fs.existsSync(fichier)
    ? crypto.createHash('sha256').update(fs.readFileSync(fichier)).digest('hex')
    : null;
}

function lireEtat() {
  return fs.existsSync(ETAT) ? JSON.parse(fs.readFileSync(ETAT, 'utf8')) : null;
}

function ecrireEtat(etat) {
  fs.writeFileSync(ETAT, JSON.stringify(etat, null, 2));
}

// Copie la base (et ses fichiers annexes) dans .sauvegarde-base/
function sauvegarder() {
  const etat = lireEtat();
  if (etat && etat.enCours) {
    throw new Error(
      'Une sauvegarde précédente n\'a pas été restaurée (tests interrompus ?).\n' +
      'Lancer d\'abord : npm run restaurer-base'
    );
  }
  const base = cheminBase();
  if (!fs.existsSync(base)) throw new Error(`Base introuvable : ${path.relative(RACINE, base)}`);

  fs.rmSync(SAUVEGARDE, { recursive: true, force: true });
  fs.mkdirSync(SAUVEGARDE, { recursive: true });
  const fichiers = [];
  for (const suffixe of SUFFIXES) {
    if (fs.existsSync(base + suffixe)) {
      fs.copyFileSync(base + suffixe, path.join(SAUVEGARDE, path.basename(base) + suffixe));
      fichiers.push(suffixe);
    }
  }
  ecrireEtat({ enCours: true, base, fichiers, empreinte: empreinte(base), date: new Date().toISOString() });
  console.log(`💾 Base sauvegardée : ${path.relative(RACINE, base)}`);
}

// Remet la base telle qu'elle était avant les tests.
// forcer = false : seulement si elle a changé.
function restaurer(forcer = false) {
  const etat = lireEtat();
  if (!etat) {
    console.log('Aucune sauvegarde à restaurer.');
    return;
  }
  if (!forcer && empreinte(etat.base) === etat.empreinte) {
    console.log('✅ Base inchangée par les tests : pas de restauration nécessaire.');
  } else {
    for (const suffixe of SUFFIXES) fs.rmSync(etat.base + suffixe, { force: true });
    for (const suffixe of etat.fichiers) {
      fs.copyFileSync(path.join(SAUVEGARDE, path.basename(etat.base) + suffixe), etat.base + suffixe);
    }
    if (empreinte(etat.base) !== etat.empreinte) {
      throw new Error('La base restaurée ne correspond pas à la sauvegarde : ne rien effacer dans .sauvegarde-base/');
    }
    console.log(`♻️  Base restaurée telle qu'avant les tests (sauvegarde du ${etat.date}).`);
  }
  ecrireEtat({ ...etat, enCours: false });
}

module.exports = { RACINE, sauvegarder, restaurer };
