#!/usr/bin/env bash
# Vérifie que tout est prêt pour lancer les tests visuels (prévu pour Fedora 42 Workstation).
# À lancer depuis ce dossier :  bash verifier-installation.sh   (ou : npm run verifier)

erreurs=0

ok()       { echo "  ✅ $1"; }
manque()   { echo "  ❌ $1"; echo "     → $2"; erreurs=$((erreurs + 1)); }
attention(){ echo "  ⚠️  $1"; echo "     → $2"; }

echo "1. Outils"
if command -v node >/dev/null 2>&1 && node -e 'process.exit(+process.versions.node.split(".")[0] >= 18 ? 0 : 1)'; then
  ok "Node.js $(node --version) (18 ou plus)"
else
  manque "Node.js 18 ou plus introuvable" "sudo dnf install nodejs"
fi
if command -v npm >/dev/null 2>&1; then ok "npm $(npm --version)"; else manque "npm introuvable" "sudo dnf install npm"; fi
if command -v curl >/dev/null 2>&1; then ok "curl"; else manque "curl introuvable" "sudo dnf install curl"; fi
if command -v php >/dev/null 2>&1; then ok "PHP $(php -r 'echo PHP_VERSION;')"; else manque "PHP introuvable" "sudo dnf install php-cli"; fi
if php -m 2>/dev/null | grep -qi '^pdo_sqlite$'; then ok "Extension PHP pdo_sqlite"; else manque "Extension PHP pdo_sqlite absente" "sudo dnf install php-pdo"; fi

echo "2. Paquets de ce dossier"
if [ -f node_modules/@playwright/test/package.json ]; then
  ok "@playwright/test $(node -p 'require("./node_modules/@playwright/test/package.json").version')"
else
  manque "@playwright/test non installé" "npm install   (dans ce dossier)"
fi

echo "3. Navigateur"
if [ -x /opt/google/chrome/chrome ]; then
  ok "Google Chrome (utilisé en priorité)"
elif compgen -G "$HOME/.cache/ms-playwright/chromium-*" >/dev/null; then
  ok "Chromium de Playwright"
else
  manque "Ni Google Chrome ni le Chromium de Playwright" "npx playwright install chromium"
fi

echo "4. Projet Laravel (dossier parent)"
if [ -f ../.env ]; then
  if grep -q '^APP_LOCALE=fr' ../.env; then ok "APP_LOCALE=fr dans ../.env"
  else manque "Le site n'est pas en français" "mettre APP_LOCALE=fr dans ../.env, puis redémarrer « composer run dev »"; fi
  if grep -q '^FILESYSTEM_DISK=public' ../.env; then ok "FILESYSTEM_DISK=public dans ../.env"
  else attention "FILESYSTEM_DISK n'est pas « public »" "mettre FILESYSTEM_DISK=public dans ../.env (médias du jalon 4)"; fi
  if grep -q '^DB_CONNECTION=sqlite' ../.env; then ok "Base SQLite (sauvegardée et restaurée automatiquement)"
  else manque "La base n'est pas SQLite" "la sauvegarde automatique ne gère que SQLite (DB_CONNECTION=sqlite dans ../.env)"; fi
else
  manque "Fichier ../.env absent" "cd .. && cp .env.example .env && php artisan key:generate"
fi
if [ -f .sauvegarde-base/etat.json ] && grep -q '"enCours": true' .sauvegarde-base/etat.json; then
  manque "Une sauvegarde de la base n'a pas été restaurée (tests interrompus ?)" "npm run restaurer-base"
fi

echo "5. Services en marche"
if curl -s -o /dev/null --max-time 3 http://localhost:8000; then ok "Site joignable sur http://localhost:8000"
else manque "Site injoignable sur http://localhost:8000" "dans un autre terminal, à la racine du projet : composer run dev"; fi
if curl -s -o /dev/null --max-time 3 http://localhost:8025; then ok "Mailpit joignable sur http://localhost:8025"
else attention "Mailpit injoignable (nécessaire au test 2.7, mot de passe oublié)" "dans un autre terminal : mailpit"; fi

echo
if [ "$erreurs" -eq 0 ]; then
  echo "Tout est prêt. Lancer les tests : npm test"
else
  echo "$erreurs point(s) bloquant(s) : corriger les ❌ ci-dessus, puis relancer ce script."
fi
exit "$erreurs"
