# Journal de travail : TD E-commerce FlightPHP

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | P19B |
| Date du TD | 15/12/2026 |
| Dépôt Git (URL) | https://github.com/Mitiaratsiresy/etu004790-etu004844-.git |
| Branche rendue | `main` |
| Dernier commit rendu (hash) | `b424f25` |
| Lien vers le dépôt public ou accès donné à l'enseignant | https://github.com/Mitiaratsiresy/etu004790-etu004844-.git |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git |
|---|---|---|---|---|---|
| 1 | ANDRIANAIVO | Sambatriniaina Shania | ETU004844 | shanisazoandrianshanisazo@gmail.com | Shania-ctr / shanisazoandrianshanisazo@gmail.com |
| 2 | RATSIRESY | Aromitia Fandresena | ETU004790 | mitiaratsiresy@gmail.com | Mitiaratsiresy / mitiaratsiresy@gmail.com |

## 2. Répartition des tâches

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, chemins `/assets` | Aromitia | Shania | terminé | `dada41f` |
| 1 | Table `categorie`, menu issu de la base | Aromitia | Shania | terminé | |
| 2 | Table `produit`, liste des produits d'une catégorie | Aromitia | Shania | terminé | |
| 3 | Fiche produit | Aromitia | Shania | terminé | |
| 4 | Backoffice : ajout et liste | Shania | Aromitia | à faire | |
| 5 | Backoffice : modification | Shania | Aromitia | à faire | |
| 6 | Backoffice : suppression, photos multiples | Shania | Aromitia | à faire | |
| 7 | CRUD catégorie, validations | Shania | Aromitia | à faire | |

## 3. Journal chronologique

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat |
|---|---|---|---|---|---|---|---|---|
| 15/12/2026 | 16:03 | Non relevée | Aromitia Fandresena RATSIRESY | 0 | Installation de FlightPHP et mise en place du layout, du header et du footer. | `routes.php`, `ShopController.php`, `index.php`, `layout.php`, fichiers partiels | `dada41f` | OK |
| 15/12/2026 | 16:06 | Non relevée | Shania Sambatriniaina ANDRIANAIVO | Organisation | Remplissage du TODO du projet. | À confirmer | `23cfe88` | OK |
| 15/12/2026 | 16:09 | Non relevée | Shania Sambatriniaina ANDRIANAIVO | Organisation | Fusion de la branche distante `main` avec la branche locale. | Fusion Git | `f979889` | OK |
| 15/12/2026 | 16:42 | Non relevée | Aromitia Fandresena RATSIRESY | Journal | Mise à jour du journal de travail. | `JOURNAL-DE-TRAVAIL.md` | `ca78694` | OK |
| 15/12/2026 | 16:52 | Non relevée | Aromitia Fandresena RATSIRESY | Journal | Nouvelle mise à jour du journal de travail. | `JOURNAL-DE-TRAVAIL.md` | `b424f25` | OK |
| 17/12/2026 | 19:00 | 19:20 | Aromitia Fandresena RATSIRESY | 0 | Correction des pages pour montrer le css | `index.php` | `` | OK |
| 17/12/2026 | 19:25 | 20:18 | Aromitia Fandresena RATSIRESY | 1 | Création de Categorie.php | `Categorie.php`, `index.php` | `` | OK |
| 18/12/2026 | 10:55 | 11:28 | Aromitia Fandresena RATSIRESY | 2 | Création de Produit.php et views/produits.php | `Categorie.php`, `index.php`, `produits.php`, `models/Produit.php` | `` | OK |
| 18/12/2026 | 12:25 | 12:50 | Aromitia Fandresena RATSIRESY | 3 | faire fonctionner la fiche | `fiche.php`, `index.php`, `produits.php`, `models/Produit.php` | `` | OK |

## 4. Journal des prompts (usage d'une IA)

### Prompt n° 1

- **Date et heure :** 15/12/2026, heure à compléter
- **Auteur :** Shania Sambatriniaina ANDRIANAIVO
- **Outil et modèle :** ChatGPT, GPT-6
- **Étape concernée :** Organisation du journal de travail
- **Objectif visé :** Compléter le journal à partir des informations disponibles et des commits Git.

**Prompt envoyé :**

```text
voici les trucs commit complete le todo mtn avec ce que tu as la mtn et on a fini que l'etape 0 je crois bref complet
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> L'IA a utilisé les informations de l'historique Git pour renseigner les commits, les auteurs et les étapes réalisées. Elle a également proposé une répartition des tâches et un journal chronologique.

**Utilisation de la réponse :** utilisée après modification.

- **Modifications faites par l'étudiant et raison :** Vérifier les informations et compléter les champs qui ne sont pas disponibles.
- **Vérification :** comparaison avec les résultats des commandes `git log` et `git log --oneline --graph --all`.
- **Fichier(s) et commit concernés :** `JOURNAL-DE-TRAVAIL.md`, commit à renseigner après validation.
- **Explication personnelle :** Le journal permet de suivre le travail de chaque membre du groupe. Les commits Git permettent de retrouver les modifications effectuées et leur auteur.

### Autres prompts utilisés

Les autres questions posées à une IA pendant le TD doivent être ajoutées ici avec leur texte exact, leur auteur et leur étape concernée. Il faut les recopier depuis l'historique des conversations : ne pas les reconstituer de mémoire.

### Prompt n° 2

- **Date et heure :** 17/12/2026, 19:10
- **Auteur :** RATSIRESY Aromitia Fandresena 
- **Outil et modèle :** Claude
- **Étape concernée :** 0
- **Objectif visé :** Comprendre pourquoi le css ne marche pas

**Prompt envoyé :**

```text
pourquoi le css ne s'affiche pas?
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> Le CSS ne s’affichait pas parce que les liens vers les feuilles de style ne correspondaient pas correctement aux fichiers du projet. Il fallait vérifier que la page chargeait bien le layout contenant les balises `<link>` et que les chemins `/assets/css/...` étaient accessibles depuis le serveur.

**Utilisation de la réponse :** utilisée après vérification.

- **Modifications faites par l'étudiant et raison :** Vérification des liens CSS dans `layout.php`, des fichiers présents dans `public/assets/css` et des chemins utilisés par le navigateur.
- **Vérification :** Test d’ouverture de la feuille de style depuis le serveur local et actualisation de la page.
- **Fichier(s) concernés :** `app/views/layout.php`, `public/index.php`, `public/assets/css`.
- **Explication personnelle :** Les fichiers CSS existaient, mais leur chargement devait être confirmé dans la page rendue et les chemins vers `assets` devaient être correctement configurés.

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation | Commit |
|---|---|---|---|---|
| 1 | Shania | Organisation du journal | Utilisée après modification | À renseigner |
| 2 | Aromitia | 0 | Compréhension du pourquoi le css ne marche pas| après vérification |


## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée |
|---|---|---|---|---|---|---|
| 15/12/2026 | Shania | Git / organisation | `fatal: pas dans un répertoire git` | Les commandes `git config` ont été exécutées en dehors du dossier du dépôt Git. | Se placer dans le dossier du projet avant d'exécuter les commandes Git. | IA |
| 15/12/2026 | Aromitia | 0 | le css | La page ne chargeait pas `layout.php` | permettre à index.php de charger la page | IA |

## 6. Contribution et compréhension

### Contribution de chaque membre

Résultat provisoire déduit des commits visibles dans l'historique fourni. À vérifier avec la commande :

```bash
git shortlog -sne --all
```

| Membre | Nombre de commits visibles | Part estimée du travail (%) | Parties réalisées |
|---|---:|---|---|
| Shania Sambatriniaina ANDRIANAIVO | 3 | À estimer | Remplissage du TODO et fusion Git |
| Aromitia Fandresena RATSIRESY | 5 | À estimer | Mise en place du layout, du header, du footer et mises à jour du journal, création de la page produit et fiche |

### Questions de compréhension

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/...` du template ont-ils été remplacés par `/assets/...` ? | Parce que les chemins sans `/` dépendent de la page où on se trouve. Avec `/assets/`, le navigateur cherche directement les fichiers depuis la racine du site, peu importe la page. | Un chemin relatif casse dès qu'on est sur une URL à plusieurs segments (ex. `/produit/5`). Le `/` initial garantit que le CSS, le JS et les images pointent toujours vers `/assets/...`. |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | Pour éviter les injections SQL et aussi pour séparer les données de la requête. Comme ça, l'identifiant est envoyé séparément et ne peut pas modifier la requête SQL. | Elle empêche qu'une valeur malveillante modifie la structure SQL et évite les erreurs de syntaxe ou de typage liées aux guillemets et échappements. |
| Pourquoi la suppression d'un produit passe-t-elle par POST et non par un lien simple ? | Parce que supprimer un produit modifie les données dans la base. POST permet d'envoyer une demande de suppression, alors qu'un simple lien GET sert normalement à accéder à une page. | Un lien GET peut être déclenché par un simple chargement de page, un préchargement ou un clic accidentel, ce qui risquerait de supprimer des données sans action explicite. |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | La partie la plus difficile pour moi est la gestion des routes et des données, parce qu'il faut comprendre comment récupérer les informations, les envoyer au modèle et les afficher dans la vue. | Faire communiquer proprement les contrôleurs, les requêtes SQL et les vues (notamment le layout et les variables passées) sans casser les chemins ni provoquer d'erreurs. |

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | Oui | Vérifier une dernière fois le fonctionnement du layout, du header, du footer et des chemins `/assets`. |
| 1 | Oui | Créer la table `categorie` et afficher le menu à partir de la base de données. |
| 2 | Oui | Créer la table `produit` et afficher les produits par catégorie. |
| 3 | Oui | Créer la fiche détaillée d'un produit. |
| 4 | Non | Ajouter des produits depuis le backoffice et afficher la liste. |
| 5 | Non | Permettre la modification des produits. |
| 6 | Non | Permettre la suppression des produits et la gestion de plusieurs photos. |
| 7 | Non | Ajouter la gestion des catégories et les validations. |

## 8. Liste de contrôle avant rendu

- [x] Le dépôt est accessible à l'enseignant (public ou accès accordé).
- [x] Le lien du dépôt est renseigné.
- [x] Le hash du dernier commit connu est renseigné.
- [x] Les deux membres ont des commits visibles à leur nom.
- [ ] Les messages de commit suivent le format `[etape-N] description courte`.
- [ ] Le fichier `sql/schema.sql` crée la base et insère des données de test.
- [x] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`.
- [ ] Les sections 2, 3, 4 et 6 sont vérifiées et complétées.
- [ ] Chaque prompt IA utilisé pendant le TD figure dans la section 4, avec son auteur.
- [x] La ligne d'exemple du journal a été supprimée.