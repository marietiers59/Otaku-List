// Jalon 4 - Studios et épisodes (droits selon le rôle).
// Médias (#38), liste des épisodes (#37) et numéros uniques (#36) : à ajouter une fois développés.

const { test, expect } = require('@playwright/test');
const { COMPTES, regarder, seConnecter, retenir, relire } = require('./outils/aide');

const OEUVRE = 1;          // œuvre utilisée pour les essais sur les épisodes

async function ajouterEpisode(page, numero, titre) {
  await page.goto(`/oeuvres/${OEUVRE}`);
  await page.getByRole('link', { name: 'Ajouter un épisode' }).click();
  await page.fill('[name="episode_number"]', String(numero));
  await page.fill('[name="title"]', titre);
  await page.fill('[name="release_date"]', '2026-11-27');
  await page.getByRole('button', { name: 'Enregistrer' }).click();
  await expect(page.getByRole('heading', { name: `Épisode ${numero} : ${titre}` })).toBeVisible();
  return Number(page.url().match(/\/episodes\/(\d+)/)[1]);
}

async function supprimerEpisodeAffiche(page) {
  await page.getByRole('button', { name: 'Supprimer' }).first().click();
  await regarder(page);
  await page.locator('form[action*="/episodes/"] button').click();
  await expect(page.getByText('Épisode supprimé.')).toBeVisible();
}

test.describe.configure({ mode: 'default' });

// --- Studios ---

test('4.1 Liste des œuvres : les cartes affichent le nom du studio', async ({ page }) => {
  await page.goto('/oeuvres');
  const cartes = page.locator('a[href*="/oeuvres/"]:has(h2)');
  const avecStudio = cartes.filter({ hasNotText: 'Studio non renseigné' });
  expect(await avecStudio.count()).toBeGreaterThan(0);
  await regarder(page);
});

test('4.2 Formulaire d\'une œuvre : choix du studio dans une liste', async ({ page }) => {
  await seConnecter(page, COMPTES.contributeur);
  await page.goto('/oeuvres/create');
  await expect(page.locator('#studio_id option').first()).toHaveText('Non renseigné');
  expect(await page.locator('#studio_id option').count()).toBeGreaterThan(1);
  await regarder(page);
});

// --- Épisodes ---

test('4.3 Utilisateur : pas de bouton « Ajouter un épisode »', async ({ page }) => {
  await seConnecter(page, COMPTES.utilisateur);
  await page.goto(`/oeuvres/${OEUVRE}`);
  await expect(page.getByRole('link', { name: 'Ajouter un épisode' })).toHaveCount(0);
  await regarder(page);
});

test('4.4 Utilisateur : formulaire d\'ajout tapé à la main → 403', async ({ page }) => {
  await seConnecter(page, COMPTES.utilisateur);
  expect((await page.goto(`/oeuvres/${OEUVRE}/episodes/create`)).status()).toBe(403);
  await regarder(page);
});

test('4.5 Contributeur : ajouter, modifier puis supprimer son épisode', async ({ page }) => {
  await seConnecter(page, COMPTES.contributeur);
  await ajouterEpisode(page, 99, 'Épisode de test');
  await page.getByRole('link', { name: 'Modifier' }).click();
  await page.fill('[name="title"]', 'Épisode de test modifié');
  await page.getByRole('button', { name: 'Enregistrer' }).click();
  await expect(page.getByRole('heading', { name: 'Épisode 99 : Épisode de test modifié' })).toBeVisible();
  await regarder(page);
  await supprimerEpisodeAffiche(page);
  await regarder(page);
});

test('4.6 Contributeur : modifier un épisode de test (le sien) → autorisé', async ({ page }) => {
  await seConnecter(page, COMPTES.contributeur);
  expect((await page.goto('/episodes/1/edit')).status()).toBe(200);
  await regarder(page);
});

test('4.7 Administrateur : ajouter un épisode', async ({ page }) => {
  await seConnecter(page, COMPTES.admin);
  retenir('episodeAdmin', await ajouterEpisode(page, 98, "Épisode de l'admin"));
  await regarder(page);
});

test('4.8 Contributeur : modifier l\'épisode de l\'administrateur → 403', async ({ page }) => {
  await seConnecter(page, COMPTES.contributeur);
  expect((await page.goto(`/episodes/${relire('episodeAdmin')}/edit`)).status()).toBe(403);
  await regarder(page);
});

test('4.9 Administrateur : modifier l\'épisode du contributeur, puis ménage', async ({ page }) => {
  await seConnecter(page, COMPTES.admin);
  expect((await page.goto('/episodes/1/edit')).status()).toBe(200);
  await regarder(page);
  await page.goto(`/episodes/${relire('episodeAdmin')}`);
  await supprimerEpisodeAffiche(page);
  await regarder(page);
});
