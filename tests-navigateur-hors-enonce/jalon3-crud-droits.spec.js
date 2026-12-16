// Jalon 3 - CRUD des œuvres et contrôle des accès selon le rôle.

const { test, expect } = require('@playwright/test');
const { COMPTES, regarder, verifierPasDAnglais, seConnecter, idLancement, retenir, relire } = require('./outils/aide');

// L'œuvre créée au test 3.5, renommée au test 3.7.
const TITRE = `Œuvre de test ${idLancement()}`;
const TITRE_MODIFIE = `${TITRE} (modifiée)`;
const cartes = (page) => page.locator('a[href*="/oeuvres/"]:has(h2)');

test.describe.configure({ mode: 'default' });

test('3.1 Visiteur : la fiche d\'une œuvre demande de se connecter', async ({ page }) => {
  await page.goto('/oeuvres');
  await cartes(page).first().click();
  await expect(page).toHaveURL(/\/login/);
  await regarder(page);
});

test('3.2 Utilisateur : fiche visible, mais aucun bouton d\'ajout ni de modification', async ({ page }) => {
  await seConnecter(page, COMPTES.utilisateur);
  await page.goto('/oeuvres');
  await expect(page.getByRole('link', { name: 'Ajouter une oeuvre' })).toHaveCount(0);
  await expect(page.getByRole('link', { name: 'Modifier' })).toHaveCount(0);
  await cartes(page).first().click();
  await expect(page.getByText('Synopsis')).toBeVisible();
  await expect(page.getByRole('button', { name: 'Supprimer' })).toHaveCount(0);
  await regarder(page);
});

test('3.3 Utilisateur : ajout et modification tapés à la main → 403', async ({ page }) => {
  await seConnecter(page, COMPTES.utilisateur);
  expect((await page.goto('/oeuvres/create')).status()).toBe(403);
  await verifierPasDAnglais(page);
  await regarder(page);
  expect((await page.goto('/oeuvres/1/edit')).status()).toBe(403);
  await regarder(page);
});

test('3.4 Contributeur : formulaire d\'ajout vide → messages en français', async ({ page }) => {
  await seConnecter(page, COMPTES.contributeur);
  await page.goto('/oeuvres/create');
  await page.evaluate(() => document.querySelectorAll('[required]').forEach((c) => c.removeAttribute('required')));
  await page.fill('[name="titre"]', '');
  await page.getByRole('button', { name: 'Enregistrer' }).click();
  await expect(page.getByText('Le formulaire contient des erreurs.')).toBeVisible();
  await expect(page.getByText(/obligatoire/i).first()).toBeVisible();
  await verifierPasDAnglais(page);
  await regarder(page);
});

test('3.5 Contributeur : ajouter une œuvre complète', async ({ page }) => {
  await seConnecter(page, COMPTES.contributeur);
  await page.goto('/oeuvres');
  await page.getByRole('link', { name: 'Ajouter une oeuvre' }).click();
  await page.fill('[name="titre"]', TITRE);
  await page.selectOption('#type', 'anime');
  await page.fill('[name="synopsis"]', 'Une œuvre créée par les tests automatiques.');
  await page.fill('[name="annee"]', '2025');
  await page.selectOption('#status', 'en_cours');
  await page.fill('[name="nb_episodes_tomes"]', '12');
  retenir('studio', (await page.locator('#studio_id option').nth(1).textContent()).trim());
  await page.selectOption('#studio_id', { index: 1 });
  await page.fill('[name="note"]', '4.5');
  await page.getByRole('button', { name: 'Enregistrer' }).click();
  await expect(page.getByText('Oeuvre créée avec succès.')).toBeVisible();
  await expect(page.getByRole('heading', { level: 2, name: TITRE })).toBeVisible();
  await regarder(page);
});

test('3.6 Contributeur : la fiche affiche les informations saisies', async ({ page }) => {
  await seConnecter(page, COMPTES.contributeur);
  await page.goto('/oeuvres');
  await page.getByRole('heading', { level: 2, name: TITRE }).click();
  await expect(page.getByRole('heading', { level: 1, name: TITRE })).toBeVisible();
  for (const texte of ['Type : Anime', 'Année : 2025', 'Statut : En cours', 'Épisodes ou tomes : 12', 'Note : 4.5/5']) {
    await expect(page.getByText(texte)).toBeVisible();
  }
  // Depuis #37, le studio s'affiche dans une carte à part (composant x-studio)
  await expect(page.getByRole('heading', { level: 2, name: 'Studio', exact: true })).toBeVisible();
  await expect(page.getByText(relire('studio'), { exact: true })).toBeVisible();
  await regarder(page);
});

test('3.7 Contributeur : modifier l\'œuvre', async ({ page }) => {
  await seConnecter(page, COMPTES.contributeur);
  await page.goto('/oeuvres');
  await page.getByRole('heading', { level: 2, name: TITRE }).click();
  await page.getByRole('link', { name: 'Modifier' }).click();
  await page.fill('[name="titre"]', TITRE_MODIFIE);
  await page.getByRole('button', { name: 'Enregistrer' }).click();
  await expect(page.getByText('Oeuvre modifiée avec succès.')).toBeVisible();
  await expect(page.getByRole('heading', { level: 1, name: TITRE_MODIFIE })).toBeVisible();
  await regarder(page);
});

test('3.8 Contributeur : la suppression peut être annulée', async ({ page }) => {
  await seConnecter(page, COMPTES.contributeur);
  await page.goto('/oeuvres');
  await page.getByRole('heading', { level: 2, name: TITRE_MODIFIE }).click();
  await page.getByRole('button', { name: 'Supprimer' }).first().click();
  await regarder(page);
  await page.getByRole('button', { name: 'Annuler' }).click();
  await expect(page.getByRole('heading', { level: 1, name: TITRE_MODIFIE })).toBeVisible();
  await regarder(page);
});

test('3.9 Contributeur : supprimer l\'œuvre après confirmation', async ({ page }) => {
  await seConnecter(page, COMPTES.contributeur);
  await page.goto('/oeuvres');
  await page.getByRole('heading', { level: 2, name: TITRE_MODIFIE }).click();
  await page.getByRole('button', { name: 'Supprimer' }).first().click();
  await regarder(page);
  await page.locator('form[action*="/oeuvres/"] button[type="submit"]').click();
  await expect(page.getByText(`L'oeuvre « ${TITRE_MODIFIE} » a été supprimée.`)).toBeVisible();
  await expect(page.getByRole('heading', { level: 2, name: TITRE_MODIFIE })).toHaveCount(0);
  await regarder(page);
});

test('3.10 Administrateur : page Utilisateurs depuis le menu', async ({ page }) => {
  await seConnecter(page, COMPTES.admin);
  await page.locator('header button[type="button"]').first().click();
  await page.getByRole('link', { name: 'Utilisateurs' }).click();
  await expect(page.getByRole('heading', { level: 1, name: 'Utilisateurs' })).toBeVisible();
  for (const email of Object.values(COMPTES)) {
    await expect(page.getByRole('cell', { name: email })).toBeVisible();
  }
  await regarder(page);
});

test('3.11 Contributeur et utilisateur : page Utilisateurs interdite', async ({ page }) => {
  for (const email of [COMPTES.contributeur, COMPTES.utilisateur]) {
    await seConnecter(page, email);
    await page.locator('header button[type="button"]').first().click();
    await expect(page.getByRole('link', { name: 'Utilisateurs' })).toHaveCount(0);
    expect((await page.goto('/utilisateurs')).status()).toBe(403);
    await regarder(page);
    await page.context().clearCookies();
  }
});

test('3.12 Administrateur : peut modifier n\'importe quelle œuvre', async ({ page }) => {
  await seConnecter(page, COMPTES.admin);
  await page.goto('/oeuvres');
  await expect(page.getByRole('link', { name: 'Ajouter une oeuvre' })).toBeVisible();
  expect((await page.goto('/oeuvres/1/edit')).status()).toBe(200);
  await regarder(page);
});
