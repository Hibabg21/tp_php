# TP PHP & MySQL

Dans ce dépôt, je rassemble les 6 TP de PHP et MySQL que j'ai réalisés avec XAMPP (PHP 8.4, MySQL 8, phpMyAdmin 5.2). Chaque TP est dans son propre dossier et utilise la même base de données, `tp_php`.

## Sommaire

- [Structure du projet](#structure-du-projet)
- [Installation](#installation)
- [Le problème de mot de passe MySQL et ma solution avec le `.env`](#le-problème-de-mot-de-passe-mysql-et-ma-solution-avec-le-env)
- [Description de mes TP](#description-de-mes-tp)
- [Captures d'écran](#captures-décran)

## Structure du projet

```
TP_PHP_MySQL/
├── TP01_CRUD/
├── TP02_CAPTCHA/
├── TP03_CHAT/
├── TP04_FORMULAIRE/
├── TP05_SESSION/
├── TP06_UPLOAD/
├── screenshots/
├── .env.example
├── .gitignore
├── .htaccess
├── database.sql
└── README.md
```

## Installation

1. Je copie le dossier `TP_PHP_MySQL` dans `C:\xampp\htdocs\tps_php\`.
2. Je démarre **Apache** et **MySQL** depuis le panneau de contrôle XAMPP.
3. Je crée mon fichier `.env` à partir de `.env.example` (voir la section suivante).
4. Dans phpMyAdmin, j'importe `database.sql` : cela crée la base `tp_php` avec les tables `etudiants`, `messages` et `utilisateurs`.
5. J'ouvre `http://localhost/tps_php/TP_PHP_MySQL/TP01_CRUD/`, puis les autres dossiers.

Pour le TP05, j'ouvre d'abord `creer_compte_test.php`, qui crée le compte de test `admin` / `Admin@123`.

## Le problème de mot de passe MySQL et ma solution avec le `.env`

En lançant mes TP, j'ai rencontré une erreur d'accès à MySQL :

```
Access denied for user 'root'@'localhost' (using password: NO)
```

Mon serveur MySQL avait un mot de passe pour `root`, alors que mes fichiers `config.php` essayaient de se connecter **sans mot de passe** : il était écrit en dur et vide dans le code. phpMyAdmin avait le même problème, car il était configuré en mode `config` avec un mot de passe vide.

J'ai résolu le problème en deux étapes :

1. **phpMyAdmin** : dans `config.inc.php`, j'ai passé `auth_type` à `cookie`, défini un `blowfish_secret` d'au moins 32 caractères et mis `AllowNoPassword` à `false`. Un formulaire de connexion s'affiche maintenant et je tape mon mot de passe.
2. **Mes TP** : j'ai créé un fichier `.env` qui contient les paramètres de connexion, et j'ai modifié le `config.php` de chaque TP pour qu'il lise ce fichier avec `parse_ini_file()`, sans librairie externe. Comme ça, mon mot de passe n'est plus écrit dans le code.

Exemple de fichier `.env.example` (je copie ce fichier en `.env` et je mets mon vrai mot de passe) :

```ini
DB_HOST=localhost
DB_NAME=tp_php
DB_USER=root
DB_PASS="mon_mot_de_passe"
```

Le `.env` contient un secret : je l'ai ajouté au `.gitignore` pour qu'il ne soit jamais publié sur GitHub, et seul le `.env.example` est versionné. Si le mot de passe contient des caractères spéciaux (`#`, `!`, `(`, `)`, `=`), je le mets entre guillemets.

## Description de mes TP

### TP01 – CRUD (gestion des étudiants)

Je gère une liste d'étudiants (nom, e-mail, filière) avec les 4 opérations de base : **ajouter, modifier, supprimer** et **rechercher**. J'utilise PDO avec des requêtes préparées contre l'injection SQL, une validation de l'e-mail et un jeton CSRF sur chaque formulaire. Les données sont dans la table `etudiants`.

### TP02 – CAPTCHA

Je protège un formulaire de message avec un CAPTCHA en texte. Le serveur génère un code aléatoire de 6 caractères, le garde en session et l'affiche déformé (rotations, texte barré). Le message n'est accepté que si le code est recopié correctement (majuscules et minuscules comptent) et si le message n'est pas vide. Un nouveau code est généré après chaque essai. J'ai aussi modifié le TP pour qu'il réaffiche le message une fois accepté.

### TP03 – Salon de discussion (chat)

Je réalise un petit chat. Je choisis un pseudo (gardé en session), puis je publie des messages enregistrés dans la table `messages`. Les 20 derniers messages sont affichés, et la liste se rafraîchit toute seule toutes les 3 secondes grâce à `fetch()` (AJAX) qui appelle `messages.php`, sans recharger la page. Je peux aussi changer de pseudo.

### TP04 – Formulaire d'inscription

Je valide un formulaire d'inscription **côté serveur** : nom (2 à 50 lettres), e-mail valide, mot de passe fort (8 caractères minimum avec majuscule, minuscule, chiffre et symbole) et confirmation identique. Chaque champ affiche sa propre erreur, et le mot de passe n'est jamais réaffiché (il apparaît sous forme `********` après validation).

### TP05 – Sessions et authentification

Je gère une connexion avec identifiant et mot de passe. Les mots de passe sont stockés **hachés** (`password_hash`) dans la table `utilisateurs` et vérifiés avec `password_verify`. Après connexion, je régénère l'identifiant de session (`session_regenerate_id`) et j'accède à une page `profil.php` réservée aux membres, avec un bouton de déconnexion. Le fichier `creer_compte_test.php` crée le compte `admin` pour tester (je dois le supprimer après usage).

### TP06 – Upload de fichiers

J'envoie des fichiers sur le serveur (jpg, png, gif, pdf, txt, 2 Mo maximum). Je vérifie l'extension, la taille et le **vrai type MIME** du fichier, puis je le renomme avec un nom aléatoire avant de l'enregistrer. Un `.htaccess` dans `uploads/` interdit l'exécution de scripts PHP. La page affiche les fichiers envoyés (avec miniature pour les images) et permet de les supprimer.

## Captures d'écran

### Import de la base de données

![Import de database.sql dans phpMyAdmin](screenshots/Screenshot%202026-12-11%20184744.png)

Après avoir réglé le problème de connexion, j'ai importé `database.sql` dans phpMyAdmin : l'importation a réussi et a créé la base `tp_php` avec ses 3 tables.

### TP01 – CRUD

![TP01 CRUD](screenshots/Screenshot%202026-12-11%20185242.png)

J'ai ajouté un étudiant : le message « Étudiant ajouté » s'affiche et il apparaît dans le tableau avec les liens Modifier et Supprimer.

### TP02 – CAPTCHA

![TP02 CAPTCHA](screenshots/Screenshot%202026-12-11%20190019.png)

J'ai recopié le bon code : le message est accepté et réaffiché en vert, et un nouveau code est généré.

### TP03 – Salon de discussion

![TP03 Chat](screenshots/Screenshot%202026-12-11%20191219.png)

J'ai testé le chat avec deux pseudos dans deux navigateurs différents : les messages de chacun apparaissent avec leur date et leur heure.

### TP04 – Formulaire d'inscription

![TP04 Formulaire](screenshots/Screenshot%202026-12-11%20191348.png)

Mes données respectent toutes les règles de validation : l'inscription est validée et mon mot de passe est masqué.

### TP06 – Upload

![TP06 Upload](screenshots/Screenshot%202026-12-11%20191529.png)

J'ai envoyé une image : le message « Fichier envoyé » s'affiche, avec la miniature, le nom aléatoire du fichier et le bouton Supprimer.

## Sécurité : ce que j'ai appliqué

- Requêtes préparées PDO (contre l'injection SQL).
- `htmlspecialchars` sur tout ce qui est affiché (contre le XSS).
- Jeton CSRF sur les formulaires.
- Mots de passe hachés avec `password_hash`.
- Identifiants de base de données dans un `.env` non versionné.
- Contrôle du type MIME et nom aléatoire pour les fichiers envoyés.