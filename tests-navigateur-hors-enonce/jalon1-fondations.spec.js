// Jalon 1 - Fondations : pages, menu, liste des œuvres, filtres et cookie.

const { test, expect } = require('@playwright/test');
const { regarder, verifierPasDAnglais } = require('./outils/aide');

const cartes = (page) => page.locator('a[href*="/oeuvres/"]:has(h2)');

async function filtrer(page, champ, valeur) {
  await page.selectOption(`#${champ}`, valeur);
  await page.getByRole('button', { name: 'Filtrer' }).click();
}

test.describe.configure({ mode: 'default' });

test('1.1 Accueil : titre, favicon et pied de page', async ({ page }) => {
  await page.goto('/');
  await expect(page.getByRole('heading', { level: 1, name: 'Bienvenue sur OtakuList' })).toBeVisible();
  await expect(page.locator('link[rel="icon"]')).toHaveAttribute('href', /favicon\.svg/);
  await expect(page.getByText('OtakuList - Groupe B4')).toBeVisible();
  await verifierPasDAnglais(page);
  await regarder(page);
});

test('1.2 Menu : chaque lien mène à sa page', async ({ page }) => {
  await page.goto('/');
  const menu = page.getByRole('navigation');
  for (const [lien, titre] of [
    ['Présentation', 'Présentation'],
    ['Contact', 'Contact'],
    ['Oeuvres', 'Les oeuvres'],
    ['Accueil', 'Bienvenue sur OtakuList'],
  ]) {
    await menu.getByRole('link', { name: lien, exact: true }).click();
    await expect(page.getByRole('heading', { level: 1, name: titre })).toBeVisible();
    await regarder(page);
  }
});

test('1.3 Présentation : les membres du groupe', async ({ page }) => {
  await page.goto('/presentation');
  for (const membre of ['Thibault Breguet', 'Aurora Thellier', 'Marie Tiers']) {
    await expect(page.getByText(membre)).toBeVisible();
  }
  await regarder(page);
});

test('1.4 Liste des œuvres : publique, avec des cartes et un compteur', async ({ page }) => {
  await page.goto('/oeuvres');
  await expect(page.getByRole('heading', { level: 1, name: 'Les oeuvres' })).toBeVisible();
  await expect(page.getByText(/\d+ oeuvre\(s\)/)).toBeVisible();
  expect(await cartes(page).count()).toBeGreaterThan(0);
  // Un visiteur ne peut pas ajouter d'œuvre.
  await expect(page.getByRole('link', { name: 'Ajouter une oeuvre' })).toHaveCount(0);
  await regarder(page);
});

test('1.5 Filtre par type : seulement des mangas', async ({ page }) => {
  await page.goto('/oeuvres');
  await filtrer(page, 'type', 'manga');
  await expect(page).toHaveURL(/type=manga/);
  const n = await cartes(page).count();
  expect(n).toBeGreaterThan(0);
  for (let i = 0; i < n; i++) await expect(cartes(page).nth(i)).toContainText('Manga');
  await regarder(page);
});

test('1.6 Filtre par statut : seulement des œuvres terminées', async ({ page }) => {
  await page.goto('/oeuvres');
  await filtrer(page, 'status', 'termine');
  const n = await cartes(page).count();
  expect(n).toBeGreaterThan(0);
  for (let i = 0; i < n; i++) await expect(cartes(page).nth(i)).toContainText('Terminé');
  await regarder(page);
});

test('1.7 Filtre par année : seulement les œuvres de cette année', async ({ page }) => {
  await page.goto('/oeuvres');
  const annee = await page.locator('#annee option').nth(1).getAttribute('value');
  await filtrer(page, 'annee', annee);
  const n = await cartes(page).count();
  expect(n).toBeGreaterThan(0);
  for (let i = 0; i < n; i++) await expect(cartes(page).nth(i).locator('h2')).toContainText(`(${annee})`);
  await regarder(page);
});

test('1.8 Filtre mémorisé dans un cookie, puis réinitialisé', async ({ page }) => {
  await page.goto('/oeuvres');
  await filtrer(page, 'type', 'anime');
  await regarder(page);
  // On quitte la liste, puis on y revient sans rien dans l'adresse.
  await page.getByRole('navigation').getByRole('link', { name: 'Accueil', exact: true }).click();
  await page.goto('/oeuvres');
  await expect(page.locator('#type')).toHaveValue('anime');
  await regarder(page);
  await page.getByRole('link', { name: 'Réinitialiser' }).click();
  await expect(page.locator('#type')).toHaveValue('');
  await regarder(page);
});
