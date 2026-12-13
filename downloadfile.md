# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | ETU004389 |
| ETU 1 (numéro étudiant du membre 1) | ETU4389 |
| Membre 2 (nom, prénom) | tojorabekoto |
| ETU 2 (numéro étudiant du membre 2) | ETU4289 |
| Contexte choisi (gargote, papeterie, autre) | Gestion de Pharmacie |
| Nom du projet | Pharmacie Central |
| Adresse du dépôt Git | https://github.com/tojorabekoto/Pharmacie-Central.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Fini | 7/12/2026 |
| 2 | Environnement installé | Fini | 7/12/2026 |
| 3 | Premier « Hello » avec Flight | Fini | 7/12/2026 |
| 4 | Cahier des charges lu et note de recherche commencée | Fini | 7/12/2026 |
| 5 | Modèle de données et base SQLite | Fini | 9/12/2026 |
| 6 | Première entité de bout en bout (clients) | À faire | … |
| 7 | Authentification et rôles | Fini | 11/12/2026 |
| 8 | Maquettes et retours visuels | À faire | … |
| 9 | Jalon de fin de séance | À faire | … |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** …

**Difficultés rencontrées :** …

---

## Étape 2 : Environnement

- [x] PHP installé (version : …)
- [x] Composer installé (version : …)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** …

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : minimal / squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

Le navigateur appele le controlleur grace au URL ( configurer dans routes.php ) et ensuite le controlleur appele le model et ce dernier va parler a la db pour la collection des donnes et ensuite le controlleur vas renvoyer la reponse a la navigateur entant que JSON

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Consulter les produits | Oui | Oui | Oui | Oui |
| Consulter les catégories | Oui | Oui | Oui | Oui |
| Consulter les stocks | Non | Oui | Oui | Oui |
| Consulter les commandes | Non | Oui | Oui | Oui |
| Créer une commande | Non | Oui | Oui | Oui |
| Modifier une commande | Non | Non | Oui | Oui |
| Annuler une commande | Non | Oui | Oui | Oui |
| Ajouter un produit | Non | Non | Oui | Oui |
| Modifier un produit | Non | Non | Oui | Oui |
| Supprimer un produit | Non | Non | Oui | Oui |
| Gérer les stocks | Non | Non | Oui | Oui |
| Consulter les ventes | Non | Non | Oui | Oui |
| Consulter les statistiques de vente | Non | Non | Oui | Oui |
| Gérer les utilisateurs | Non | Non | Non | Oui |
| Gérer les rôles et permissions | Non | Non | Non | Oui |

**Pistes de recherche traitées :**

| Piste | Réponse | Source |
|---|---|---|
| Stocker un mot de passe | On ne le garde pas en clair. On utilise `password_hash()` et `password_verify()` . | OWASP Password Storage |
| Session ou jeton | On prend la session PHP. Le serveur retient qui est connecté. | OWASP Session Management |
| Authentification vs autorisation | Authentification : qui je suis. Autorisation : ce que je peux faire. | OWASP Authorization |
| Où vérifier les droits | Dans le serveur, au début de chaque route sensible. | OWASP Authorization |
| Une route | Elle relie une adresse à une fonction : `Flight::route('GET /produits', ...)`. | Documentation Flight |
| Adresse inexistante | On affiche une page 404 avec `Flight::map('notFound', ...)`. | Documentation Flight |
| Pagination | Côté serveur, avec `LIMIT` et `OFFSET`. | Documentation SQLite |
| Trier et filtrer | Dans la requête SQL, avec `WHERE` et `ORDER BY`. | Documentation SQLite |
| Problème N+1 | Trop de requêtes. On les regroupe avec un `JOIN`. | Documentation PHP, PDO |
| Identifiant inexistant | On affiche la page 404. | Documentation Flight |
| Où valider | Dans le serveur, avant d'écrire en base. | OWASP Input Validation |
| Double envoi | Après l'envoi, on fait `Flight::redirect()`. | Documentation Flight |
| Suppression | Logique si lié à des commandes. Sinon définitive. | Documentation SQLite |
| Donnée liée | `RESTRICT` bloque la suppression. `CASCADE` supprime aussi le reste. | Documentation SQLite |
| Indicateurs | Ventes du jour, ruptures de stock, produits bientôt périmés. **Source à trouver.** | À trouver |
| Quel graphique | Courbe pour le temps. Barres pour comparer. | Data to Viz |
| Vérification en plus | On redemande le mot de passe actuel. | OWASP Authentication |
| États d'un écran | Chargement, succès, erreur, vide. | Nielsen Norman Group |
| Erreur sans détail | Message simple pour l'utilisateur. Détails dans les logs. | OWASP Error Handling |
---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [x] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

# Entités retenues et choix importants

1. Entités retenues

Pour notre application de gestion de pharmacie, nous avons retenu les entités suivantes :

| Entité | Rôle |
| --- | --- |
| `user` | Stocker les informations des utilisateurs. |
| `role` | Définir les rôles des utilisateurs. |
| `user_role` | Associer les utilisateurs à leurs rôles. |
| `permission` | Stocker les permissions disponibles. |
| `role_permission` | Associer les permissions aux rôles. |
| `categorie` | Classer les médicaments par catégorie. |
| `fournisseur` | Enregistrer les fournisseurs. |
| `medicament` | Stocker les informations des médicaments. |
| `lot` | Gérer les lots, les quantités et les dates d'expiration. |
| `commande` | Enregistrer les commandes effectuées. |
| `commande_medicament` | Associer les médicaments aux commandes avec leurs prix et quantités. |

2. Choix des clés

Chaque table possède une clé primaire `id` auto-incrémentée, sauf les tables d'association (`user_role`, `role_permission` et `commande_medicament`) qui utilisent des clés primaires composées.

Les clés étrangères permettent de relier les différentes tables.

3. Contraintes

Nous avons utilisé plusieurs contraintes :

- `NOT NULL` pour les champs obligatoires.
- `UNIQUE` pour éviter les doublons.
- `CHECK` pour contrôler les prix et les quantités.
- `DEFAULT` pour définir des valeurs automatiques.
- `FOREIGN KEY` pour garantir l'intégrité des relations.

4. Suppression des données

Nous avons choisi la suppression physique, car aucune colonne de suppression logique (`is_deleted` ou `deleted_at`) n'a été ajoutée.

La règle `ON DELETE CASCADE` permet de supprimer automatiquement les données associées lorsqu'un enregistrement parent est supprimé.


**Difficultés rencontrées :** 
Conception de la base de données et organisation des relations entre les différentes entités.
Gestion des rôles et des permissions des utilisateurs.
Organisation du stock par lots et gestion des dates de péremption.
Mise en place de la connexion entre PHP et SQLite avec PDO.
Organisation du code selon l'architecture MVC avec Flight PHP.
Gestion des erreurs et tests du bon fonctionnement de l'application.

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 9/12/2026 | ETU4389 |
| Pagination | [x] | 9/12/2026 | ETU4289 , ETU4389 |
| Détail | [x] | 9/12/2026 | ETU4289 |
| Page 404 pour un identifiant inexistant | [x] | 10/12/2026 | ETU4389 |
| Formulaire de création avec validation côté serveur | [x] | 11/12/2026 | ETU4289 |
| Modification | [x] | 11/12/2026 | ETU4289 |
| Suppression avec confirmation | [x] | 11/12/2026 | ETU4289 |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

…

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [x] | 8/12/2026 | ETU4289 |
| Connexion avec mot de passe haché | [x] | 8/12/2026 | ETU4289 |
| Déconnexion | [x] | 8/12/2026 | ETU4289 |
| Protection des pages selon le rôle | [x] | 8/12/2026 | ETU4289 |
| Contrôle des droits sur chaque route | [x] | 8/12/2026 | ETU4289 |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

…

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [ ] Messages de succès et d'erreur présents
- [ ] État « liste vide » présent
- [ ] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …

---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` expliquant comment installer et lancer le projet
- [ ] Base SQLite créée par script
- [ ] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | … |
| Membre 2 | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
