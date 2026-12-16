# OtakuList — Groupe B4

Application Laravel de consultation et de gestion d'animes et de mangas, réalisée dans le cadre des ressources R3.01 et R3.03 du BUT Informatique (IUT de Lens).

**Groupe B4** : Ikram Alouli, Thibault Breguet, Aurora Thellier, Marie Tiers.

## Installation

```bash
git clone https://gitlab.univ-artois.fr/marie_tiers/projet-otaku-list_groupe-b4_r3.01-03.git
cd projet-otaku-list_groupe-b4_r3.01-03
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite   # base SQLite par défaut
php artisan migrate:fresh --seed
php artisan storage:link        # rend visibles les images envoyées (public/storage)
composer run dev
```

### E-mails en local avec Mailpit

Les e-mails (lien de réinitialisation du mot de passe) partent vers Mailpit, qui les garde sans les envoyer. `.env.example` est déjà réglé pour lui : `MAIL_MAILER=smtp`, `MAIL_HOST=127.0.0.1`, `MAIL_PORT=1025`. Lancer Mailpit à part (`mailpit` dans un terminal, ou `docker run -p 8025:8025 -p 1025:1025 axllent/mailpit`), cliquer sur « Mot de passe oublié ? » depuis la page de connexion, puis ouvrir http://localhost:8025 : l'e-mail y apparaît.

### Comptes de test (mot de passe : `password`)

| Rôle | E-mail |
| --- | --- |
| Utilisateur | test@example.com |
| Contributeur | contributeur@example.com |
| Administrateur | admin@example.com |

## Jalons

| Jalon | Tag | État |
| --- | --- | --- |
| 1. Fondations (premier rendu) | [jalon-1](https://gitlab.univ-artois.fr/marie_tiers/projet-otaku-list_groupe-b4_r3.01-03/-/tags/jalon-1) | Rendu le 1er novembre 2026 |
| 1. Fondations (corrigé) | [jalon-1.1](https://gitlab.univ-artois.fr/marie_tiers/projet-otaku-list_groupe-b4_r3.01-03/-/tags/jalon-1.1) | Corrections demandées au rendu (#53 à #59) |
| 2. Authentification | [Jalon-2](https://gitlab.univ-artois.fr/marie_tiers/projet-otaku-list_groupe-b4_r3.01-03/-/tags/Jalon-2) | Rendu le 15 novembre 2026 |
| 2. Authentification (corrigé) | [jalon-2.1](https://gitlab.univ-artois.fr/marie_tiers/projet-otaku-list_groupe-b4_r3.01-03/-/tags/jalon-2.1) | Corrections demandées au retour du 18 novembre (#62 à #73) |
| 3. CRUD et contrôle d'accès | [jalon-3](https://gitlab.univ-artois.fr/marie_tiers/projet-otaku-list_groupe-b4_r3.01-03/-/tags/jalon-3) | Rendu le 22 novembre 2026 (gestion des utilisateurs : liste seulement) |
| 3. CRUD et contrôle d'accès (corrigé) | [jalon-3.1](https://gitlab.univ-artois.fr/marie_tiers/projet-otaku-list_groupe-b4_r3.01-03/-/tags/jalon-3.1) | Corrections demandées à l'oral du 26 novembre (#81 à #84) et à celui du 10 décembre (#87) |
| 4. Studios, épisodes, médias | [Jalon_4](https://gitlab.univ-artois.fr/marie_tiers/projet-otaku-list_groupe-b4_r3.01-03/-/tags/Jalon_4) | Terminé le 29 novembre 2026 |
| 5. Genres, avis, lectures | [jalon-5](https://gitlab.univ-artois.fr/marie_tiers/projet-otaku-list_groupe-b4_r3.01-03/-/tags/jalon-5) | Rendu le 13 décembre 2026 : genres, lectures et avis (#40 à #42, #44 à #48, #89) ; le choix des genres dans le formulaire d'une œuvre (#43) n'a pas été livré |

## Qui a fait quoi

| Membre | Tâches réalisées                                                                                | Tickets réalisés                                             | Relectures assignées |
| --- |-------------------------------------------------------------------------------------------------|--------------------------------------------------------------| --- |
| Marie Tiers | Création du dépôt, découpage en tickets, développement des jalons 1 à 3, clôtures des jalons 1 à 3, corrections des jalons 1, 2 et 3, épisodes et clôture du jalon 4, tests navigateur hors énoncé, genres, avis et lectures du jalon 5 (base, relations, droits, vues), œil du mot de passe, fiche publique des œuvres, messages de succès et d'erreur, README des corrections | #2 à #13, #15 à #17, #19, #20, #22 à #30, #32 à #35, #39, #50, #53 à #60, #65, #66, #69, #73, #74, #76, #78 à #80, #82, #85, #40 à #42, #44 à #48, #62, #63, #68, #75, #84, #86 à #89, #49 | #14, #18, #21, #33, #52, #70, #72, #77 |
| Thibault Breguet | Début de la gestion des médias, relecture et fusion des merge requests du jalon 5 | #38 (début) | #4, #6, #7, #12, #20, #26, #29, #50, #40 à #48, #86 à #89 |
| Ikram Alouli | —                                                                                               | —                                                            | #5, #8, #10, #13, #19, #23, #27, #30 |
| Aurora Thellier | Ajout du fichier de consignes, Utilisation de Mailpit et Emails personnalisées, Controleur Plus Court, Regles de Validation Oeuvres, Code Mort, Gestion Média, Relation Eloquent, Numéros Episode Unique                  | #18, #21, #36, #37, #38, #64, #67, #71, #81, #83                                                     | #2, #3, #11, #15, #24, #25, #28 |

## Retour d'expérience

- **Outils** : GitLab (tickets, une branche `issue-N` par ticket, merge requests vers `dev`, fusion de `dev` dans `main` en fin de jalon), PhpStorm, `composer run dev` (serveur et Vite en parallèle). Des tests navigateur Playwright, ajoutés hors énoncé dans `tests-navigateur-hors-enonce/` (!62), rejouent les parcours des jalons 1 à 4 ; ils sauvegardent la base avant de la remettre à neuf, puis la restaurent. Un assistant d'IA a servi de guide pour comprendre les notions et structurer le travail. Chaque ticket a été testé et compris avant d'être fusionné.
- **Objectifs atteints** : les jalons 1 à 4 tournent, ainsi que les genres, lectures et avis du jalon 5 ; les corrections demandées aux jalons 1 à 3 sont faites. Le travail ayant longtemps reposé sur une seule personne, nous avons préféré des fonctionnalités maîtrisées et couvertes par des tests (`php artisan test`) à une couverture complète mais fragile.

## Conventions Git

- Une branche `issue-N` par ticket, créée depuis `dev` à jour.
- Des commits atomiques : un changement cohérent, qui fonctionne seul, sans commit pour chaque ligne modifiée. Message : « #N Verbe + ce qui change » (pas de « Small Edit » ni de « Update fichier »).
- Une merge request par ticket, ou par petit groupe de tickets liés, vers `dev`, avec « Closes #N » et un relecteur ; jamais de push direct sur `dev`. « Squash commits » à la fusion si la branche contient trop de petites retouches.
- En fin de jalon : `dev` fusionnée dans `main` par une merge request, tag posé sur `main`, lien du tag dans ce README et sur Moodle.

## Notes d'intention

### Jalon 1 : Fondations
**Choix techniques.** Layout Blade sous forme de composant (`x-layouts.app`) et Tailwind compilé par Vite. Pages statiques en `Route::view`. Modèle `Oeuvre` avec migration, fabrique et seeder : celui-ci lit un fichier JSON s'il existe, sinon il génère 20 œuvres. La liste utilise des composants réutilisables (`oeuvre-grid`, `oeuvre-card`). Le filtre passe par un formulaire en GET, pour que l'URL soit partageable, et par un *scope* local `filtre()` dans le modèle, pour que le contrôleur reste lisible. Le dernier filtre est mémorisé 30 jours dans un cookie chiffré par Laravel, et effacé par le bouton « Réinitialiser ».
**Difficultés.** Mise en place du dépôt (commande lancée dans le mauvais dossier, push refusé à cause d'un commit concurrent). Sur une page en GET, `validate()` peut boucler en redirigeant vers la même page : les valeurs du filtre sont donc nettoyées plutôt que validées.
**Recul critique.** Le filtre se limite au type, au statut et à l'année, et la liste n'a pas de pagination.
**Corrections (tag `jalon-1.1`).** Suite au retour sur le premier rendu : `.env.example` adapté au projet (#53) ; layout découpé en composants `head`, `header` et `footer` (#54) et favicon (#55) ; champ `type` (anime ou manga) ajouté par une nouvelle migration plutôt qu'en modifiant l'ancienne, puis saisi, affiché et filtré (#56, #57) ; base remplie avec le fichier `oeuvres.json` de l'énoncé (#58). Les tags avaient tous été posés sur le même commit : `jalon-1` reste la trace du premier rendu, `jalon-1.1` porte les corrections, et les tags des jalons 2 et 3 seront posés à leur clôture (#59).

### Jalon 2 : Authentification
**Choix techniques.** Alpine.js et FontAwesome. Un composant d'alerte unique (`x-partials.alert`) sert aux erreurs de validation des deux layouts et aux messages flash. Fortify gère l'inscription et la connexion avec nos propres vues Blade. Le menu s'adapte grâce à `@auth` et `@guest`. La page profil permet de modifier son compte ; changer de mot de passe exige le mot de passe actuel. Une mise à jour de sécurité de `symfony/mime` a été appliquée (#50).
**Difficultés.** Comprendre ce que Fortify fournit (routes, logique) et ce qui reste à écrire (les vues).
**Recul critique.** Le premier rendu oubliait des messages : rien ne confirmait la connexion, la déconnexion ou l'inscription, et une action refusée tombait sur la page 403 brute de Laravel, sans le menu du site. Le profil refaisait aussi des vérifications que Fortify fournit déjà.
**Corrections (tag `jalon-2.1`).** Suite au retour du 18 novembre :

- *Partie de Marie (#65, #66, #69, #73, puis #62 et #63).* Le profil s'appuie sur les actions de Fortify, avec le prénom et le nom séparés, et un formulaire à part pour changer de mot de passe. `APP_URL` vaut `http://localhost:8000`, l'adresse où le site tourne. Les mauvaises pratiques relevées par l'analyse qualité sont corrigées. Pour les messages, Fortify répond après la connexion, la déconnexion et l'inscription avec ses classes `LoginResponse`, `LogoutResponse` et `RegisterResponse` : les nôtres en héritent, ajoutent un message sous la clé `success`, et sont déclarées à leur place dans `FortifyServiceProvider::register()`, comme la réponse au lien de réinitialisation. Une action refusée garde son code 403, mais `resources/views/errors/403.blade.php` l'affiche dans le layout du site, avec une alerte rouge et un lien de retour. **Difficultés** : la déconnexion vide la session avant de répondre, le message est donc rangé dans la nouvelle session. Le ticket proposait de rediriger vers la page précédente ; nous avons gardé le 403, que vérifient les tests des droits et qui reste la bonne réponse pour une requête JSON.
- *Partie d'Aurora (#64, #67, #71).* La clé `status` de Fortify s'affiche dans le layout principal, le code mort de la double authentification et des passkeys est supprimé, et tout le site est traduit en français (traductions de Laravel et de Fortify).
- *Partie de Thibault (#70, #72).* Les formulaires utilisent les composants `x-label` et `x-input`, et les commentaires du code sont courts, les explications longues étant réservées à ce README.

### Jalon 3 : CRUD des œuvres et contrôle d'accès
**Choix techniques.** `Route::resource` pour les sept actions. Règles de validation communes à la création et à la modification. Redirection après chaque envoi de formulaire, puis message flash (motif PRG). Le formulaire de modification réutilise le composant de champs, pré-rempli avec `old()`. La suppression passe par un composant `oeuvre-delete` réutilisable, avec une fenêtre de confirmation en Alpine. Les rôles sont stockés dans une colonne `role`, avec la valeur `administrateur` demandée par l'énoncé du jalon 3 (le jalon 4 écrit `admin`, mais nous donnons la priorité au jalon 3), centralisée avec les autres rôles dans des constantes du modèle `User` ; `role` est volontairement exclu de `$fillable` pour qu'on ne puisse pas devenir administrateur via le formulaire d'inscription. Les droits reposent sur trois mécanismes : la policy `OeuvrePolicy` (ajout, modification et suppression réservés aux contributeurs et administrateurs, `@can` dans les vues), le middleware `auth` sur toutes les routes sauf la liste, et la gate `manage-users` qui réserve la liste des utilisateurs à l'administrateur.
**Difficultés.** `/oeuvres/create` était intercepté par la route `oeuvres/{oeuvre}`, à cause d'une double déclaration de `Route::resource` : corrigé en #25. Depuis Laravel 11, `$this->authorize()` impose d'ajouter le trait `AuthorizesRequests` au contrôleur de base.
**Recul critique.** La gestion des utilisateurs (#31, optionnelle) se limite à une liste, sans modification des rôles.
**Corrections (tag `jalon-3.1`).** Suite à l'oral du 26 novembre : règles de validation dans une Form Request (#81, Thibault), droits de l'administrateur confiés à `Gate::before` (#82, Marie), contrôleur des œuvres raccourci (#83, Thibault), clôture et tag `jalon-3.1` (#84, Aurora).

- *Partie de Marie (#82, MR !57).* Le prof demandait ce qui se passe quand on ajoute un rôle : avec une méthode qui liste les rôles autorisés, il faudrait la retoucher partout. L'administrateur devient une exception déclarée une seule fois : un `Gate::before` dans `AppServiceProvider` lui accorde tout, et renvoie `null` pour les autres rôles, que la policy ou la gate jugent alors. `OeuvrePolicy` ne teste plus que le rôle contributeur, et `User::hasRole()` ne prend plus qu'un seul rôle, comme le demande la question 2.1. La gate `manage-users` reste, sans répéter ce que `Gate::before` assure. **Difficulté** : comprendre que `Gate::before` doit renvoyer `null`, et non `false`, pour laisser la décision à la policy ; `false` aurait tout refusé aux autres rôles.
- *Partie d'Aurora (#81, #83).* Le prof a demandé de sortir les règles de validation du contrôleur. Elles sont maintenant dans `OeuvreRequest` (`php artisan make:request OeuvreRequest`), écrites une seule fois pour `store` et `update`. Le contrôleur reçoit `OeuvreRequest` à la place de `Request` : Laravel valide avant d'exécuter la méthode, et renvoie vers le formulaire avec les erreurs si une règle échoue. `authorize()` renvoie `true` : les droits restent vérifiés par `OeuvrePolicy`. **Difficulté** : la validation passe donc avant la vérification des droits ; un utilisateur sans droit qui envoie des données invalides voit les erreurs de validation et non un 403, sans que rien ne soit enregistré.
- *Partie de Marie (#87), après l'oral du 10 décembre.* La question 3.2 réservait la fiche d'une œuvre (`oeuvres.show`) aux membres connectés, ce que nous avions appliqué (#29). À l'oral, l'enseignant a demandé qu'un visiteur puisse l'ouvrir depuis la liste : `show` rejoint `index` dans les routes publiques. Elles sont déclarées après le groupe `auth`, sinon `/oeuvres/create` serait pris pour la fiche d'une œuvre nommée « create » (le bug déjà rencontré en #25). Le test du visiteur redirigé vers la connexion est remplacé par un test qui vérifie qu'il voit la fiche.

**Difficultés rencontrées par l'équipe**

- Perte d'un membre : Ikram a quitté le groupe à sa demande le 12 novembre 2026 ; nous avons poursuivi à trois.
- Mauvaise communication persistante entre les membres.
- Délais avant la création des merge requests, puis avant leur validation. Ces attentes s'avèrent parfois bloquantes pour les autres membres, d'autant qu'une personne sur les trois est presque toujours absente pendant une période de travail.
- Autonomie inégale dans le travail à distance : en dehors des moments où nous travaillons ensemble, certaines tâches attribuées restent en attente sans que la personne concernée ne signale de blocage. Nous devons mettre en place des points de suivi réguliers pour détecter ces blocages plus tôt.

### Jalon 4 : Studios, épisodes et médias
**Studios (#33).** Table `studios` (nom, pays, année de fondation) avec fabrique et seeder, et clé étrangère `studio_id` dans `oeuvres` à la place de l'ancien champ texte : développés par Ikram avant son départ (commit du 1er novembre), ticket repris par Marie pour la vérification et la clôture.

**Épisodes : partie de Marie (#34, #35, MR !60 et !61).**
- *Choix techniques.* La table `episodes` relie chaque épisode à son œuvre (`oeuvre_id`, supprimé avec elle grâce à `cascadeOnDelete`) et à la personne qui l'a créé (`user_id`, mis à `null` si le compte disparaît, pour garder l'épisode). Le seeder crée jusqu'à 5 épisodes par œuvre, numérotés à partir de 1, au nom du compte contributeur ; il passe donc après celui des œuvres. Les routes sont imbriquées et « shallow » (`Route::resource('oeuvres.episodes')->except('index')->shallow()`) : seul l'ajout passe par l'URL de l'œuvre, la fiche, la modification et la suppression ont une adresse courte `/episodes/{id}`. L'œuvre vient de l'URL et l'auteur de la personne connectée, jamais du formulaire : on ne peut ni rattacher un épisode à une autre œuvre, ni le créer au nom de quelqu'un d'autre. `EpisodePolicy` réserve l'ajout aux contributeurs et à l'administrateur, la modification et la suppression à l'administrateur et au contributeur qui a créé l'épisode. Les vues reprennent le modèle des œuvres : composants `episode-fields` et `episode-delete`, bouton « Ajouter un épisode » derrière `@can`.
- *Difficultés.* Avec les routes « shallow », la fiche d'un épisode n'a plus l'œuvre dans son URL : il faut la retrouver à partir de `oeuvre_id`.
- *Recul critique.* Une fois `Gate::before` en place (!57), `EpisodePolicy` a pu se limiter au contributeur propriétaire : l'administrateur n'y apparaît plus. Le numéro d'épisode est désormais unique pour une même œuvre (#36). Les épisodes n'ont pas de page de liste à part (`except('index')`) : ils s'affichent sur la fiche de leur œuvre.

**Médias : partie de Thibault (#38).** Début d'écriture de la gestion des médias (disque public + php artisan storage:link). J'avais choisis d'utiliser des médias locaux au lieu d'URL afin d'être sûr d'avoir accès en permanence à ces médias. Aurora a repris la main par la suite et a fait en sorte que le code accepte aussi bien les médias locaux que les médias URL.

**Partie d'Aurora (#36, #37, #38).**
- *Choix techniques.* 
  - Relations Eloquent : `Oeuvre` a un `studio()` (`belongsTo`) et des `episodes()` (`hasMany`, rangés par numéro) ; `Episode` a une `oeuvre()` et un `user()` (`belongsTo`) ; `User` a des `episodes()`. 
  - Les contrôleurs chargent les relations d'avance (`with`, `load`, `withCount`) pour éviter une requête par ligne affichée. Quatre composants anonymes : `studio`, `episode` (détail), `episode-card` (résumé cliquable) et `episode-list` (liste, avec message si elle est vide). 
  - La vue passe un modèle au composant, qui ne fait que l'afficher : la fiche d'une œuvre montre son studio et ses épisodes, la page d'un épisode son œuvre et son auteur (le `findOrFail` du contrôleur disparaît, la relation s'en charge).
  - Les deux méthodes de l'énoncé coexistent dans la même colonne `image` : une adresse externe (elle commence par `http`) ou un fichier envoyé, rangé sur le disque `public` dans `storage/app/public/medias` (nom unique généré par Laravel) et lu par `public/storage` grâce à `php artisan storage:link`. L'accesseur `Oeuvre::image_url` distingue les cas ; les vues n'ont pas changé. Le formulaire propose un champ fichier, un champ adresse et une case « Supprimer l'image actuelle ». Le fichier est prioritaire. Sans rien saisir, l'image actuelle est conservée. Un fichier remplacé, supprimé ou dont l'œuvre disparaît est effacé du disque (`Oeuvre::supprimerImageLocale()`). Validation : `image`, jpg/png/gif/webp, 2 Mo maximum
- *Numéro d'épisode unique par œuvre.* Deux protections complémentaires. (1) Un **index unique `(oeuvre_id, episode_number)`**, dans une nouvelle migration plutôt que dans celle qui crée la table, déjà jouée chez nous (même leçon que pour `type` au jalon 1.1). (2) Une **règle de validation** `Rule::unique('episodes')->where('oeuvre_id', …)->ignore($episode)`.
- *Difficultés.* Le champ d'adresse, de type `url`, était pré-rempli avec le chemin du fichier local : le navigateur refusait alors le formulaire. Il n'est donc rempli que pour une adresse externe. Les formulaires ont aussi besoin de `enctype="multipart/form-data"`.
- *Recul critique.* Pas de table `medias` : une seule image par œuvre, sans vidéo ni description. Pas de miniatures non plus : l'image est affichée telle qu'envoyée.

### Jalon 5 : Genres, avis et lectures
**Base de données et relations : partie de Marie (#40, #41, #42).**
- *Choix techniques.* La table `genres` (nom, description) est remplie par un seeder avec les 29 genres cités dans `oeuvres.json`. La table pivot `genre_oeuvre` n'a que deux colonnes, `genre_id` et `oeuvre_id`, qui forment ensemble sa clé primaire ; elle n'a pas de modèle, donc son seeder écrit directement avec `DB::table()`, en reprenant les genres de chaque œuvre dans le fichier JSON. Les tables `avis` (titre, contenu, note, date) et `lectures` (statut `en_cours`, `termine` ou `a_voir`, note personnelle) relient aussi `users` et `oeuvres`, mais avec des colonnes en plus : elles ont donc un modèle qui hérite de `Pivot` (`make:model -mfs --pivot`). Leur clé primaire `(oeuvre_id, user_id)` empêche de laisser deux avis sur la même œuvre, même si un contrôleur l'oubliait, et supprimer une œuvre ou un compte efface ses avis et ses lectures (`onDelete('cascade')`). Les relations sont des `belongsToMany` des deux côtés ; pour les avis et les lectures, `using()` donne le modèle pivot, `withPivot()` les colonnes à lire, `withTimestamps()` remplit les dates, et `as('avis')` ou `as('lecture')` remplace le nom `pivot` : on écrit `$oeuvre->lecture->status`. Un test (`RelationsJalon5Test`) vérifie les relations, le refus d'un deuxième avis et la suppression en cascade.
- *Difficultés.* L'énoncé fait lancer `make:migration create_avis_table` puis `make:model Avis -mfs --pivot` : l'option `-m` crée déjà la migration, les deux commandes l'auraient créée deux fois. Avec `--pivot`, Laravel nomme en plus ces migrations au singulier (`create_avi_table`, `create_lecture_table`) et un modèle pivot cherche sa table au singulier : les fichiers ont été renommés et `$table = 'avis'` et `$table = 'lectures'` sont écrits dans les modèles. Le fichier JSON écrit à la fois « Surnaturel » et « Supernaturel » : le seeder les ramène au même genre.
- *Recul critique.* Ce socle a été poussé tard, le 11 décembre, après l'oral : les tickets qui en dépendent (genres dans le formulaire, avis, lectures) n'ont pas pu avancer avant. Les genres n'ont pas d'écran de gestion : l'énoncé les veut statiques, ils ne changent que par le seeder. Une table pivot n'a pas de colonne `id` : pour modifier ou supprimer un avis ou une lecture, on passe par la relation (`updateExistingPivot`, `detach`).

**Lectures, avis et mot de passe : partie de Marie (#44 à #48, #89, clôture #49).**
- *Choix techniques.* Une lecture ou un avis n'a pas de colonne `id` : les routes portent les deux clés (`/lectures/{oeuvre}/{user}`, `/avis/{oeuvre}/{user}`) et les contrôleurs passent par la relation (`attach`, `updateExistingPivot`, `detach`). `LecturePolicy` et `AvisPolicy` réservent la modification et la suppression à leur auteur ; l'administrateur garde tous les droits grâce à `Gate::before`. `LectureRequest` refuse d'ajouter deux fois la même œuvre à ses lectures et `AvisRequest` refuse un second avis sur la même œuvre (méthode `after()`), en plus de la clé primaire. Les lectures se gèrent depuis le profil, dans une fenêtre modale en Alpine (composants `fenetre-modale`, `lecture-card`, `liste-lectures`). Les avis se déposent depuis la fiche d'une œuvre, ou depuis une lecture pas encore notée (`avis-fenetre`), et le profil liste « Mes avis ». Fonctionnalité en plus (question 5.1) : un œil affiche ou masque le mot de passe à la connexion, à l'inscription et à la réinitialisation (composant `mot-de-passe`).
- *Difficultés.* Sans identifiant à mettre dans l'URL, il a fallu deux paramètres de route pour désigner une lecture ou un avis. La MR de #47 a été fusionnée avant son dernier commit, repris dans #89.
- *Recul critique.* Le choix des genres d'une œuvre dans son formulaire (#43, attribué à Thibault) n'a pas été livré avant le rendu : les genres sont en base grâce au seeder, mais ne se choisissent pas depuis le site. Faute de relecteur disponible le soir du rendu, les dernières merge requests (!87 à !89) ont été fusionnées par Marie.
