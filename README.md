# La Bricothèque

Site de prêt d'outils d'une association de quartier rouennaise : catalogue, réservations et gestion des emprunts.

Projet réalisé dans le cadre de la formation développement web à Need for School (Rouen) : en binôme la première semaine, puis seule pour la deuxième semaine (lot 2).

## Équipe

- Louise Gratien : les deux semaines (socle F1 à F12, options et lot 2)
- Valentin Leclerc : première semaine (socle et options)

## Technologies

HTML, CSS, PHP (sans framework ni bibliothèque) et MySQL. Aucun JavaScript, conformément au cahier des charges.

## Installation (XAMPP)

1. Copier le dossier `bricotheque` dans le dossier `htdocs` de XAMPP.
2. Démarrer **Apache** et **MySQL** depuis le panneau de contrôle de XAMPP.
3. Dans phpMyAdmin, onglet **Importer**, importer `bricotheque.sql` : il crée la base `bricotheque`, ses tables et les données de test.
   Si une base `bricotheque` existe déjà, la supprimer avant l'import.
4. Ouvrir <http://localhost/bricotheque/>.

Si le dossier n'est pas `htdocs/bricotheque`, ou pour une mise en ligne, adapter :
- `config/config.php` : identifiants MySQL et `BASE_URL` (adresse de la racine du site) ;
- `.htaccess` : le chemin de la page 404 (`ErrorDocument 404`).

## Comptes de test

Mot de passe identique pour tous les comptes : **`Brico2026`**

| Rôle | E-mail | Cotisation (L1) | Pour tester |
|---|---|---|---|
| Bénévole | `marc@exemple.fr` | 2026 et 2027 | l'administration (voir ci-dessous) |
| Membre | `camille@exemple.fr` | 2026 | a un emprunt **en retard** : ne peut plus réserver (RG7) |
| Membre | `yanis@exemple.fr` | 2026 | un emprunt **en retard** depuis le 05/12/2026 et une demande en attente |
| Membre | `lucie@exemple.fr` | 2026 et 2027 | une demande en attente ; peut réserver (pour tester une réservation) |
| Membre | `hugo@exemple.fr` | **aucune** | cotisation non réglée : peut consulter le catalogue mais pas réserver (L1) |

## Accès à l'administration

Se connecter avec le compte bénévole, puis aller sur <http://localhost/bricotheque/admin/>.

Aucun lien public ne mène à l'administration, volontairement. Un visiteur ou un membre qui tape cette adresse voit la même page « Page introuvable » qu'une adresse inexistante : il ne peut pas deviner que l'administration existe. La protection elle-même est faite côté serveur, en haut de chaque page d'administration (`exiger_benevole()`).

Les comptes bénévoles sont attribués par l'association : on ne peut pas le devenir en s'inscrivant. Pour donner ce rôle à un membre, passer sa colonne `est_benevole` à 1 dans phpMyAdmin.

## Menus selon le profil

- **Visiteur** : L'association, Catalogue, Contact, et les boutons Connexion et S'inscrire.
- **Membre** : en plus, Mes emprunts et Mon profil, son pseudo (« Bonjour, … ») et le bouton Déconnexion.
- **Bénévole** : sur le site, le menu du membre avec le badge « Bénévole » ; dans l'administration, le menu de gestion (Accueil, Emprunts, Outils, Catégories, Membres, Adhésion, Messages) sous le bandeau « Mode gestion ».

## Fonctionnalités obligatoires

| | Fonctionnalité | Où | État |
|---|---|---|---|
| F1 | Découvrir l'association | `index.php`, `page/association/association.php` | ✅ |
| F2 | Consulter le catalogue (filtre par catégorie) | `page/catalogue/catalogue.php` | ✅ |
| F3 | Voir le détail d'un outil | `page/catalogue/outil.php` | ✅ |
| F4 | Créer un compte | `page/authentification/inscription.php` | ✅ |
| F5 | Se connecter et se déconnecter | `page/authentification/` | ✅ |
| F6 | Réserver un outil | `page/catalogue/outil.php` | ✅ |
| F7 | Suivre ses emprunts | `page/membre/mes-emprunts.php` | ✅ |
| F8 | Annuler une réservation | `page/membre/mes-emprunts.php` | ✅ |
| F9 | Accéder à l'administration | `admin/` | ✅ |
| F10 | Gérer le catalogue | `admin/outils.php`, `admin/outilForm.php`, `admin/retirerOutil.php`, `admin/categorie.php` | ✅ ajout, modification (avec remplacement de la photo), retrait, catégories |
| F11 | Gérer les emprunts | `admin/emprunts.php` | ✅ |
| F12 | Repérer les retards | `admin/emprunts.php`, `admin/index.php` | ✅ |

## Règles de gestion

| | Où elle est appliquée |
|---|---|
| RG1 | Inscription : pseudo et e-mail uniques (vérification PHP + contraintes `UNIQUE`), mot de passe de 8 caractères dont un chiffre |
| RG2 | `exiger_connexion()` avant toute réservation |
| RG3, RG4, RG5, RG7 | `erreurs_reservation()` dans `inc/fonction.php` |
| RG6 | Statuts `en_attente`, `en_cours`, `rendu`, `annule` ; le retard est calculé (`jours_retard()`), jamais enregistré |
| RG8 | `admin/retirerOutil.php` refuse le retrait d'un outil en cours d'emprunt |
| RG9 | Un outil n'est jamais supprimé : il est marqué `retirer = 1`, son historique reste |
| RG10 | `enregistrer_photo()` : JPG, PNG ou WebP de 2 Mo maximum, vraie image vérifiée sur son contenu |

## Options réalisées

| | Option | État |
|---|---|---|
| O1 | Recherche par nom | ✅ catalogue |
| O2 | Pagination (8 outils par page) | ✅ catalogue |
| O3 | Profil (ancien mot de passe demandé) | ✅ `page/membre/profil.php` |
| O4 | Avis (note sur 5 et commentaire) | ✅ `page/membre/avis.php`, affichés sur la fiche outil |
| O5 | Gestion des membres | ✅ `admin/membres.php` |
| O6 | Responsive | ✅ feuille de style adaptée aux petits écrans |
| O7 | Mise en ligne | ❌ non réalisée |

En plus du cahier des charges : formulaire de contact avec lecture des messages dans l'administration, thème clair / sombre, page 404 personnalisée.

## Lot 2 (deuxième semaine)

Le schéma de la base (papier et Workbench) a été mis à jour pour tout le lot 2 avant de coder : les tables des fonctionnalités pas encore codées sont prêtes pour la suite.

| | Fonctionnalité | État |
|---|---|---|
| L1 | Adhésions | ✅ voir le détail ci-dessous |
| L2 | Entretien des outils | 🗂️ prévu dans la base (table `entretiens`, colonne `fini`), pas encore codé |
| L3 | État au retour | 🗂️ prévu dans la base (colonnes `etat_retour` et `commentaire` de `emprunts`), pas encore codé |
| L4 | Ateliers du samedi | 🗂️ prévu dans la base (tables `ateliers` et `inscriptions`), pas encore codé |
| L5 | Catégories (renommer, supprimer) | ❌ non réalisé (ajout seulement, `admin/categorie.php`) |
| L6 | Tableau de bord | ❌ non réalisé (l'accueil de l'administration affiche déjà les demandes à valider, les emprunts en cours et les retards) |

**L1, les adhésions :**
- `admin/adhesion.php` : un bénévole enregistre chaque paiement (membre, année, montant, date, espèces ou chèque) et voit les cotisations de l'année et la liste des membres pas à jour.
- Un membre sans cotisation pour l'année en cours peut se connecter et consulter le catalogue, mais pas réserver : la fiche outil affiche un message à la place du formulaire, et `erreurs_reservation()` refuse la demande (fonction `cotisation_a_jour()` dans `inc/fonction.php`).
- Le membre voit l'état de sa cotisation en haut de « Mes emprunts ».

## Sécurité

- Mots de passe hashés (`password_hash` / `password_verify`), jamais enregistrés en clair.
- Requêtes préparées partout : protection contre les injections SQL.
- Textes échappés avec `htmlspecialchars` (méthode du projet : à l'entrée, avant l'enregistrement) : protection contre l'injection de code HTML ou JavaScript.
- Jeton CSRF sur tous les formulaires ; toute action qui modifie les données passe par un formulaire POST, jamais par un simple lien.
- Pages réservées protégées côté serveur, pas seulement masquées dans le menu.
- Photo envoyée vérifiée sur son contenu réel, puis renommée au hasard.
- `.htaccess` : pas de liste des fichiers dans les dossiers ; fichiers SQL, fichiers internes (`inc/`, `config/`) et fichiers cachés inaccessibles depuis le navigateur.

## Choix et précisions

- **Un bénévole est un membre** (colonne `est_benevole`) : il se connecte comme les autres et peut lui-même emprunter.
- **Retraits et retours se font un mercredi ou un samedi**, les seuls jours de permanence du local.
- **Un outil actuellement emprunté n'est pas réservable** tant qu'il n'est pas revenu au local.
- **Retirer un outil du catalogue annule ses réservations en attente** ; les membres concernés voient leur demande passer à « Annulé ».
- **Une cotisation par membre et par année civile** : contrainte `UNIQUE` sur le couple membre + année, vérifiée aussi en PHP pour afficher un message clair. Elle peut être réglée d'avance pour l'année suivante, mais pas enregistrée pour une année passée ; le montant ne peut pas dépasser la cotisation (15 €).
- **Les bénévoles cotisent aussi** : ce sont des membres. Sans cotisation, ils gèrent l'administration mais ne peuvent pas réserver.
- **Une cotisation non renouvelée ne bloque que les nouvelles réservations** : les emprunts en cours et les demandes déjà enregistrées ne sont pas annulés.
- **Textes échappés à l'entrée** (méthode demandée par notre formateur) : ils sont stockés en base sous forme échappée (une apostrophe devient `&#039;`) et affichés tels quels.

## Arborescence

```
bricotheque/
├── index.php            accueil
├── 404.php              page introuvable
├── theme.php            bascule du thème clair / sombre
├── .htaccess            réglages Apache
├── bricotheque.sql      base de données : structure (modèle Workbench, lot 2 compris) et données de test
├── admin/               administration (bénévoles)
├── config/              configuration et connexion à la base
├── inc/                 fonctions, en-tête, pied de page, carte outil
├── page/
│   ├── association/     l'association, contact
│   ├── authentification/ inscription, connexion, déconnexion
│   ├── catalogue/       catalogue, fiche outil et réservation
│   └── membre/          mes emprunts, profil, avis
├── css/                 feuille de style
├── img/                 logo et images du site
└── uploads/             photos des outils
```

## Contenu du rendu

- le code complet du site ;
- `bricotheque.sql` : l'export de la base de données, avec les données de test ;
- le schéma de la base : photo du schéma papier et fichier MySQL Workbench ;
- ce README, qui sert de notice d'installation.
