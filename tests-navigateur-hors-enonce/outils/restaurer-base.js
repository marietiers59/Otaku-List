// Après tous les tests : restaure la base si elle a changé.
// Lancé à la main (npm run restaurer-base) : restaure toujours, par exemple après des tests interrompus.

const { restaurer } = require('./base-de-donnees');

module.exports = async () => restaurer(false);

if (require.main === module) restaurer(true);
