// Jalon 2 - Authentification : inscription, connexion, mot de passe oublié, profil.
// Les tests 2.2 à 2.9 utilisent un compte créé pour l'occasion (les comptes du seeder restent intacts).

const { test, expect } = require('@playwright/test');
const {
  COMPTES, MAILPIT, regarder, verifierPasDAnglais,
  seConnecter, seDeconnecter, lienDeReinitialisation, idLancement,
} = require('./outils/aide');

// Le compte créé au test 2.2, avec ses mots de passe successifs (2.2 → 2.7 → 2.9).
const compte = {
  prenom: 'Camille', nouveauPrenom: 'Camille-Anne', nom: 'Essai',
  email: `camille.${idLancement()}@example.com`,
  mdp1: 'MotDePasse-1', mdp2: 'MotDePasse-2', mdp3: 'MotDePasse-3',
};

test.describe.configure({ mode: 'default' });

test('2.1 Inscription avec tous les champs vides : messages en français', async ({ page }) => {
  await page.goto('/register');
  // Le navigateur bloque l'envoi d'un champ « required » vide : on retire cette protection.
  await page.evaluate(() => document.querySelectorAll('[required]').forEach((c) => c.removeAttribute('required')));
  await page.getByRole('button', { name: 'Créer mon compte' }).click();
  for (const message of [
    'Veuillez indiquer votre prénom.',
    'Veuillez indiquer votre nom.',
    'Veuillez indiquer une adresse e-mail.',
    'Veuillez indiquer un mot de passe.',
  ]) {
    await expect(page.getByText(message)).toBeVisible();
  }
  await verifierPasDAnglais(page);
  await regarder(page);
});

test('2.2 Inscription réussie : connecté avec son prénom et son nom', async ({ page }) => {
  await page.goto('/register');
  await page.fill('[name="prenom"]', compte.prenom);
  await page.fill('[name="nom"]', compte.nom);
  await page.fill('[name="email"]', compte.email);
  await page.fill('[name="password"]', compte.mdp1);
  await page.fill('[name="password_confirmation"]', compte.mdp1);
  await page.getByRole('button', { name: 'Créer mon compte' }).click();
  await expect(page.locator('header')).toContainText(`${compte.prenom} ${compte.nom}`);
  await regarder(page);
  await seDeconnecter(page);
  await regarder(page);
});

test('2.3 Inscription avec une adresse déjà utilisée', async ({ page }) => {
  await page.goto('/register');
  await page.fill('[name="prenom"]', 'Autre');
  await page.fill('[name="nom"]', 'Personne');
  await page.fill('[name="email"]', compte.email);
  await page.fill('[name="password"]', compte.mdp1);
  await page.fill('[name="password_confirmation"]', compte.mdp1);
  await page.getByRole('button', { name: 'Créer mon compte' }).click();
  await expect(page.getByText('Cette adresse e-mail est déjà utilisée.')).toBeVisible();
  await regarder(page);
});

test('2.4 Connexion avec un mauvais mot de passe', async ({ page }) => {
  await page.goto('/login');
  await page.fill('[name="email"]', COMPTES.utilisateur);
  await page.fill('[name="password"]', 'mauvais-mot-de-passe');
  await page.getByRole('button', { name: 'Se connecter' }).click();
  await expect(page.getByText('Ces identifiants ne sont pas dans nos dossiers.')).toBeVisible();
  await verifierPasDAnglais(page);
  await regarder(page);
});

test('2.5 Connexion puis déconnexion', async ({ page }) => {
  await seConnecter(page, COMPTES.utilisateur, undefined, { formulaire: true });
  await expect(page.locator('header')).toContainText('Utilisateur Test');
  await regarder(page);
  await seDeconnecter(page);
  await regarder(page);
});

test('2.6 Mot de passe oublié avec une adresse inconnue', async ({ page }) => {
  await page.goto('/forgot-password');
  await page.fill('[name="email"]', 'inconnu@example.com');
  await page.getByRole('button', { name: 'Envoyer le lien' }).click();
  await expect(page.getByText('Nous ne trouvons pas un utilisateur avec cette adresse mail.')).toBeVisible();
  await verifierPasDAnglais(page);
  await regarder(page);
});

test('2.7 Mot de passe oublié : mail dans Mailpit, puis nouveau mot de passe', async ({ page }) => {
  await page.goto('/forgot-password');
  await page.fill('[name="email"]', compte.email);
  await page.getByRole('button', { name: 'Envoyer le lien' }).click();
  await page.waitForLoadState();
  await verifierPasDAnglais(page);
  await regarder(page);

  const lien = await lienDeReinitialisation(page.request, compte.email);
  await page.goto(MAILPIT);          // on montre la boîte de réception
  await regarder(page, 2);

  await page.goto(lien);
  await expect(page.getByRole('heading', { name: 'Nouveau mot de passe' })).toBeVisible();
  await page.fill('[name="password"]', compte.mdp2);
  await page.fill('[name="password_confirmation"]', compte.mdp2);
  await page.getByRole('button', { name: 'Enregistrer le mot de passe' }).click();
  await expect(page.getByText('Votre mot de passe a été réinitialisé.')).toBeVisible();
  await regarder(page);

  await seConnecter(page, compte.email, compte.mdp2);
  await regarder(page);
});

test('2.8 Profil : consulter puis modifier son prénom', async ({ page }) => {
  await seConnecter(page, compte.email, compte.mdp2);
  await page.goto('/profil');
  await expect(page.getByRole('heading', { name: 'Mon profil' })).toBeVisible();
  await expect(page.getByText(compte.email)).toBeVisible();
  await regarder(page);
  await page.getByRole('link', { name: 'Modifier' }).click();
  await page.fill('[name="prenom"]', compte.nouveauPrenom);
  await page.getByRole('button', { name: 'Enregistrer' }).click();
  await expect(page.getByText('Votre profil a été mis à jour.')).toBeVisible();
  await expect(page.locator('header')).toContainText(`${compte.nouveauPrenom} ${compte.nom}`);
  await regarder(page);
});

test('2.9 Profil : changer son mot de passe (mauvais puis bon mot de passe actuel)', async ({ page }) => {
  await seConnecter(page, compte.email, compte.mdp2);
  await page.goto('/profil/edit');

  await page.fill('[name="current_password"]', 'pas-le-bon');
  await page.fill('#password', compte.mdp3);
  await page.fill('[name="password_confirmation"]', compte.mdp3);
  await page.getByRole('button', { name: 'Changer le mot de passe' }).click();
  await expect(page.getByText('Votre mot de passe a été modifié.')).toHaveCount(0);
  await verifierPasDAnglais(page);
  await regarder(page);

  await page.fill('[name="current_password"]', compte.mdp2);
  await page.fill('#password', compte.mdp3);
  await page.fill('[name="password_confirmation"]', compte.mdp3);
  await page.getByRole('button', { name: 'Changer le mot de passe' }).click();
  await expect(page.getByText('Votre mot de passe a été modifié.')).toBeVisible();
  await regarder(page);

  await seDeconnecter(page);
  await seConnecter(page, compte.email, compte.mdp3);
  await regarder(page);
});

test('2.10 Pages du profil réservées aux membres connectés', async ({ page }) => {
  await page.goto('/profil');
  await expect(page).toHaveURL(/\/login/);
  await regarder(page);
});
