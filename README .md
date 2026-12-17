# Quizzeo

Quizzeo est une application web de création et de partage de quizz. Une école crée des quizz notés, une entreprise crée des sondages, et les utilisateurs y répondent grâce à un lien.

Projet réalisé du 14 au 17 décembre 2026 pour notre client Julien Poirier.

## Sommaire

1. [Repository]
2. [Équipe : qui a fait quoi]
3. [Déroulement jour par jour]
4. [Documentation technique]
5. [Archives]

## 1. Repository

- Dépôt GitHub : <https://github.com/N0ctys/Quizzeo>
- Branche principale : `main`
- Méthode de travail : chacun envoie ses fichiers sur une branche (`pseudo-patch-n`), puis la branche est fusionnée dans `main` par une pull request.

```
Quizzeo/
├── backend/            connexion, inscription, création et réponse aux quizz
├── frontend/           pages d'accueil par rôle, pied de page, style, logo
├── BDD/                base de données actuelle (bdd_formv8.sql)
├── Docs/               cahier des charges, hiérarchie des pages, modèle Looping
└── Ancienne_version/   archives (BDD, backend, frontend, Looping, style)
```

## 2. Équipe : qui a fait quoi

| Membre | GitHub | Contributions |
| **Victor Michaut** | [N0ctys](https://github.com/N0ctys) | Modélisation de la base de données (Looping) et ses versions successives, organisation du dépôt, inscription et connexion (corrections et évolutions), page administrateur avec activation / désactivation des comptes et des quiz, ajout du nom, prénom et pseudo, README |
| **Sacha Wolf** | [SASINGE](https://github.com/SASINGE) | Cahier des charges et hiérarchie des pages, maquette puis pages d'accueil admin, école, entreprise et utilisateur, pied de page, feuille de style, contrôle d'accès par rôle (`verifier_role.php`) |
| **Lucas Jacquemand** | [Lucas-jcqd](https://github.com/Lucas-jcqd) | Page d'inscription et page de connexion (HTML et premières versions PHP), connexion à la base (`db.php`), feuille de style |
| **Alexandre Tobot** | [alex59356](https://github.com/alex59356) | Première version de l'inscription (`register.php`, `inscrire.php`), création de quiz, changement de statut, déconnexion et page de réponse aux quiz (`repondre.php`) |

Nombre de commits par jour sur `main`, hors commits de fusion :

| Membre    |  14/12 |  15/12 | 16/12 |  17/12 |  Total |
| --------- | -----: | -----: | ----: | -----: | -----: |
| Victor    |     19 |     22 |     3 |     19 | **63** |
| Lucas     |      4 |      7 |     0 |      1 | **12** |
| Sacha     |      3 |      9 |     0 |      1 | **13** |
| Alexandre |      2 |      1 |     1 |      2 |  **6** |
| **Total** | **28** | **39** | **4** | **23** | **94** |

## 3. Déroulement jour par jour

### Lundi 14 décembre : lancement et conception

| Membre    | Travail                                                                                                                                                        |
| --------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Victor    | Création du dépôt et des premiers fichiers, modèles Looping v1 à v3, base de données v2. Le soir, rangement en dossiers `frontend`, `backend`, `BDD` et `Docs` |
| Lucas     | Première feuille de style et mise à jour de la page `main.html`                                                                                                |
| Alexandre | Première page d'inscription (`register.php`), puis une deuxième version                                                                                        |
| Sacha     | Schéma de la hiérarchie des pages, cahier des charges, première page d'accueil admin                                                                           |

### Mardi 15 décembre : développement des pages

| Membre | Travail  
| Victor | Base de données v3 à v6, Looping v5 et v6, première version du créateur de questionnaires, redirection selon le rôle, correction des chemins, création du dossier `Ancienne_version` |
| Lucas | Nouvelle feuille de style, page de connexion, page d'inscription, connexion à la base avec `db.php`, page admin en PHP |
| Sacha | Pages d'accueil admin, utilisateur, école et entreprise, pied de page, style |
| Alexandre | Page d'inscription avec captcha (`inscrire.php`) et connexion.php |

### Mercredi 16 décembre : intégration et blocages

| Membre    | Travail                                                                                                                                                   |
| --------- | --------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Sacha     | Réponse aux quizz (`repondre.php`), changement de statut, déconnexion, évolution des pages d'accueil (envoyé par Victor dans le commit « Version Sacha ») |
| Victor    | Intégration de cette version, archivage de `inscrire.php`, base de données v7 avec l'ajout du pseudo                                                      |
| Alexandre | Envoi d'une copie complète du projet                                                                                                                      |
| Lucas     | Continuation du style et aide Sacha                                                                                                                       |

### Jeudi 17 décembre : corrections et finalisation

| Membre    | Travail                                                                                                                                                             |
| --------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Victor    | Nettoyage du dépôt, activation et désactivation des comptes et des quizz, publication de la version 1.0.0, ajout du nom, du prénom et du pseudo, base de données v8 |
| Sacha     | Modification des brouillons, contrôle des rôles (`verifier_role.php`), amélioration des pages d'accueil et du style                                                 |
| Lucas     | Mise à jour de la feuille de style                                                                                                                                  |
| Alexandre | Mise à jour de la page d'inscription, réorganisation de `repondre.php` en fonctions                                                                                 |

## Blocages

Victor : j'avais eu un problème pour le débogage des boutons administrateur la page n'en prenait pas en compte j'ai décortiquer ce que je faisais et je me suis rendu compte que je demandais pas l'information adéquate c'est pour ça que le site ne réagissait pas comme je le souhaitais et ne prennait pas en compte le bouton j ai trouver la solution avec la document sur https://www.w3schools.com/ en comparant dans ma base de donnée j'ai changer la valeur et sa fonctionnanit
Lucas :impossibilité de me connecter, j'ai liée les fichiers et fais les test et résolu le pbm
Sacha :L'inscription n'enregistrait plus personnes a cause d'une ancienne version de main.php j'ai remplacer avec la bonne
Alex :probleme de connection php que j'ai résolu en voyant avec mes collègues

## 4. Documentation technique

### Technologies

| Élément                   | Technologie                              | Version                             |
| ------------------------- | ---------------------------------------- | ----------------------------------- |
| Langage serveur           | PHP, sans framework                      | 8.6 (base exportée sous PHP 8.3.33) |
| Base de données           | MySQL, moteur InnoDB, encodage `utf8mb4` | 8.4.3                               |
| Accès aux données         | PDO (extension `pdo_mysql`)              | fournie avec PHP                    |
| Interface                 | HTML, CSS, JavaScript, sans bibliothèque | -                                   |
| Polices                   | Google Fonts : Inter et Montserrat       | -                                   |
| Administration de la base | phpMyAdmin                               | 6.0 (version de développement)      |
| Environnement local       | Laragon                                  | 8.7                                 |
| Modélisation              | Looping, méthode Merise                  | -                                   |
| Gestion de versions       | Git et GitHub                            | -                                   |
| Hébergeur                 | Tailscale                                | 1.106.6                             |

### Installation

1. Installer [Laragon](https://laragon.org/), ou un autre serveur local avec PHP et MySQL.
2. Cloner le projet dans le dossier web, par exemple `C:\laragon\www` :

   ```bash
   git clone https://github.com/N0ctys/Quizzeo.git
   ```

3. Dans phpMyAdmin, créer une base nommée `bdd_form`, puis y importer `BDD/bdd_formv8.sql`.
4. Vérifier les identifiants MySQL dans `backend/db.php`. Par défaut : utilisateur `root`, sans mot de passe.
5. Ouvrir <http://localhost/Quizzeo/backend/connexion.php>.

L'inscription permet de créer un compte école, entreprise ou utilisateur. Un compte administrateur se crée en donnant la valeur `administrateur` à la colonne `Role` dans la base.

### Rôles

| Rôle           | Fonctionnalités                                                                           |
| -------------- | ----------------------------------------------------------------------------------------- |
| Administrateur | Voir tous les comptes et tous les quizz, les activer ou les désactiver                    |
| École          | Créer, modifier, lancer et terminer des quizz, consulter la liste des notes sur 20        |
| Entreprise     | Créer, modifier, lancer et terminer des sondages, consulter les résultats en pourcentages |
| Utilisateur    | Répondre à un quizz grâce à son lien, revoir ses participations, modifier son profil      |

Un quizz passe par trois statuts : `brouillon` (modifiable), `publie` (ouvert aux réponses) puis `termine` (fermé). Il peut contenir des questions à choix unique, à choix multiple ou à texte libre. Chaque utilisateur répond une seule fois.

### Fichiers principaux

| Fichier                                              | Rôle                                             |
| ---------------------------------------------------- | ------------------------------------------------ |
| `backend/db.php`                                     | Connexion à la base avec PDO                     |
| `backend/main.php`                                   | Inscription avec captcha                         |
| `backend/connexion.php` et `backend/deconnexion.php` | Ouverture et fermeture de session                |
| `backend/verifier_role.php`                          | Contrôle du rôle avant l'accès à une page        |
| `backend/creer_questionnaire.php`                    | Création et modification d'un quizz              |
| `backend/changer_statut.php`                         | Lancement et clôture d'un quizz                  |
| `backend/repondre.php`                               | Réponse à un quizz et calcul de la note          |
| `backend/basculer_actif.php`                         | Activation et désactivation par l'administrateur |
| `frontend/index-*.php`                               | Page d'accueil de chaque rôle                    |
| `frontend/style.css`                                 | Style commun à toutes les pages                  |

### Base de données

La base `bdd_form` contient 8 tables.

```
    utilisateur ||--o{ questionnaire : "crée"
    utilisateur ||--o{ participation : "effectue"
    questionnaire ||--o{ question : "contient"
    questionnaire ||--o{ participation : "reçoit"
    participation ||--o{ reponse : "regroupe"
    question ||--o{ reponse : "concerne"
    question ||--o{ propose : ""
    option_reponse ||--o{ propose : ""
    reponse ||--o{ choisit : ""
    option_reponse ||--o{ choisit : ""
```

| Table            | Contenu                                                               |
| ---------------- | --------------------------------------------------------------------- |
| `utilisateur`    | Comptes : e-mail, nom, prénom, pseudo, mot de passe haché, rôle, état |
| `questionnaire`  | Quizz : titre, statut, état, jeton du lien de partage, créateur       |
| `question`       | Énoncé, type, points et ordre                                         |
| `option_reponse` | Choix possibles et indication de la bonne réponse                     |
| `propose`        | Lien entre une question et ses options                                |
| `participation`  | Passage d'un utilisateur sur un quizz : date et note                  |
| `reponse`        | Réponse à une question, avec le texte libre éventuel                  |
| `choisit`        | Lien entre une réponse et les options cochées                         |

### Sécurité

- Mots de passe hachés avec `password_hash` et vérifiés avec `password_verify`.
- Requêtes préparées PDO pour les données envoyées par l'utilisateur, contre les injections SQL.
- Affichage protégé par `htmlspecialchars`, contre les failles XSS.
- Jeton CSRF pour créer un quizz, changer son statut, y répondre et modifier son profil.
- Identifiant de session renouvelé à la connexion.
- Captcha à l'inscription.

## 5. Archives

### Version publiée

- [Release 1.0.0](https://github.com/N0ctys/Quizzeo/releases/tag/1.0.0), du 17 décembre 2026 avec dernieres fonctions ([télécharger le ZIP](https://github.com/N0ctys/Quizzeo/archive/refs/tags/1.0.0.zip))
- [Dernière version de `main` en ZIP](https://github.com/N0ctys/Quizzeo/archive/refs/heads/main.zip), avec les corrections(débogage) faites après la 1.0.0

### Anciennes versions

Le dossier [`Ancienne_version`](Ancienne_version) conserve les étapes du projet :

| Dossier     | Contenu                                                                          |
| ----------- | -------------------------------------------------------------------------------- |
| `BDD/`      | `BDD.sql`, `bdd_form.sql`, puis `bdd_formv2.sql` à `bdd_formv7.sql`              |
| `looping/`  | Modèles Looping v1, v2, v3 et v5                                                 |
| `backend/`  | `Form.php`, `register.php`, `inscrire.php`, `questionnaire.html`, `repondre.php` |
| `frontend/` | `main.html` et `index-admin.html`, avant le passage en PHP                       |
| `style/`    | Première feuille de style                                                        |

### Documents de conception

- Cahier des charges manuscrit : [page 1](Docs/IMG_2022.jpg) et [page 2](Docs/IMG_2023.jpg) et [page3](Docs/Projet Web - BTC 1 2 (2).pdf)
- [Hiérarchie des pages](<Docs/Capture d'écran 2026-12-14 155248.png>)
- [Modèle Looping v6](Docs/Quizzeov6.loo)
