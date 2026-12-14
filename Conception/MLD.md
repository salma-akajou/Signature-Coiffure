# Modèle Logique de Données (MLD) — Signature Coiffure

Traduction relationnelle du [MCD](MCD.md), en notation Merise : `TABLE(clé_primaire, attribut, ..., #clé_étrangère)`.

## Règles de passage appliquées

- Chaque entité devient une table ; son identifiant devient la clé primaire.
- Une association de cardinalité maximale 1 côté RENDEZVOUS (1,1) se traduit par une clé étrangère dans la table RENDEZ_VOUS, qui référence la table du côté 0,n.
- L'association plusieurs-à-plusieurs REALISER (0,n – 0,n) entre COIFFEUR et PRESTATION devient une table associative portant les deux clés étrangères.

## Tables

```text
UTILISATEUR (id, nom, prenom, email, telephone, mot_de_passe_hash, role, date_creation)

COIFFEUR (id, nom, prenom, photo, presentation, est_disponible)

PRESTATION (id, nom, description, photo, prix, est_disponible)

REALISER (#coiffeur_id, #prestation_id)

RENDEZ_VOUS (id, date_rendez_vous, heure_debut, prix_reserve, statut, date_creation,
             #utilisateur_id, #coiffeur_id, #prestation_id)
```

## Détail des clés

| Table | Clé primaire | Clés étrangères |
|---|---|---|
| UTILISATEUR | id | — |
| COIFFEUR | id | — |
| PRESTATION | id | — |
| REALISER | (coiffeur_id, prestation_id) | coiffeur_id → COIFFEUR(id) ; prestation_id → PRESTATION(id) |
| RENDEZ_VOUS | id | utilisateur_id → UTILISATEUR(id) ; coiffeur_id → COIFFEUR(id) ; prestation_id → PRESTATION(id) |

## Contraintes complémentaires à prévoir en base

- `UTILISATEUR.email` : contrainte `UNIQUE`.
- `UTILISATEUR.role` : contrainte `CHECK` ou énumération (`CLIENT`, `ADMINISTRATEUR`).
- `RENDEZ_VOUS.statut` : contrainte `CHECK` ou énumération (`CONFIRME`, `TERMINE`, `ANNULE`), valeur par défaut `CONFIRME`.
- `COIFFEUR.est_disponible` et `PRESTATION.est_disponible` : booléens, valeur par défaut vraie.
- Index unique partiel conseillé sur `RENDEZ_VOUS (coiffeur_id, date_rendez_vous, heure_debut)` et `RENDEZ_VOUS (utilisateur_id, date_rendez_vous, heure_debut)`, limité aux statuts non `ANNULE`, pour empêcher les doubles réservations au niveau base de données en complément du contrôle applicatif.
- Suppression de COIFFEUR ou PRESTATION interdite si des lignes existent dans RENDEZ_VOUS (`ON DELETE RESTRICT`) ; seule la désactivation via `est_disponible = faux` est permise.

Les règles qui ne peuvent pas être exprimées par le schéma relationnel seul (cohérence REALISER/ASSURER/CONCERNE, créneaux autorisés, transitions de statut, etc.) restent listées dans le [dictionnaire de données](dictionnaire_donnees.md) et seront vérifiées par l'application.
