# Dictionnaire de données — Signature Coiffure

Ce dictionnaire liste l'ensemble des données manipulées par l'application, à partir des besoins décrits dans le README et dans l'analyse MoSCoW. Il sert de base au MCD, au MLD et aux scripts SQL.

## UTILISATEUR

Compte de connexion, client ou administrateur.

| Champ | Type | Taille / format | Contraintes | Description |
|---|---|---|---|---|
| id | Entier | — | Clé primaire, auto-incrément | Identifiant unique de l'utilisateur |
| nom | Chaîne de caractères | 50 | Obligatoire | Nom de famille |
| prenom | Chaîne de caractères | 50 | Obligatoire | Prénom |
| email | Chaîne de caractères | 100 | Obligatoire, unique | Adresse e-mail, utilisée pour la connexion |
| telephone | Chaîne de caractères | 20 | Obligatoire | Numéro de téléphone |
| mot_de_passe_hash | Chaîne de caractères | 255 | Obligatoire | Mot de passe haché (jamais stocké en clair) |
| role | Énumération | CLIENT, ADMINISTRATEUR | Obligatoire | Rôle du compte, détermine les droits d'accès |
| date_creation | Date et heure | — | Obligatoire, valeur par défaut à la création | Date de création du compte |

## COIFFEUR

Fiche d'un coiffeur du salon. Ne dispose pas de compte de connexion.

| Champ | Type | Taille / format | Contraintes | Description |
|---|---|---|---|---|
| id | Entier | — | Clé primaire, auto-incrément | Identifiant unique du coiffeur |
| nom | Chaîne de caractères | 50 | Obligatoire | Nom de famille |
| prenom | Chaîne de caractères | 50 | Obligatoire | Prénom |
| photo | Chaîne de caractères | 255 | Facultatif | Chemin de la photo du coiffeur |
| presentation | Texte | — | Obligatoire | Courte présentation affichée sur la page équipe |
| est_disponible | Booléen | — | Obligatoire, valeur par défaut vraie | Disponibilité du coiffeur pour de nouvelles réservations |

## CATEGORIE

Catégorie permettant de classer les prestations dans le catalogue (par exemple Coiffure, Onglerie, Soins, Bien-être, Maquillage). Ces catégories sont des données modifiables par l'administrateur, pas des valeurs fixées dans le code.

| Champ | Type | Taille / format | Contraintes | Description |
|---|---|---|---|---|
| id_categorie | Entier | — | Clé primaire, auto-incrément | Identifiant unique de la catégorie |
| nom | Chaîne de caractères | 50 | Obligatoire, unique | Nom de la catégorie |
| description | Texte | — | Facultatif | Description de la catégorie |

## PRESTATION

Prestation proposée par le salon. Appartient à une seule catégorie.

| Champ | Type | Taille / format | Contraintes | Description |
|---|---|---|---|---|
| id | Entier | — | Clé primaire, auto-incrément | Identifiant unique de la prestation |
| nom | Chaîne de caractères | 100 | Obligatoire | Nom de la prestation |
| description | Texte | — | Obligatoire | Description affichée dans le catalogue |
| photo | Chaîne de caractères | 255 | Obligatoire | Chemin de la photo de la prestation |
| prix | Décimal | 6,2 | Obligatoire, positif | Tarif actuel de la prestation |
| est_disponible | Booléen | — | Obligatoire, valeur par défaut vraie | Disponibilité de la prestation pour de nouvelles réservations |
| id_categorie | Entier | — | Obligatoire, clé étrangère vers CATEGORIE | Catégorie à laquelle appartient la prestation |

## REALISER (association COIFFEUR ↔ PRESTATION)

Association plusieurs-à-plusieurs indiquant les prestations qu'un coiffeur réalise.

| Champ | Type | Taille / format | Contraintes | Description |
|---|---|---|---|---|
| coiffeur_id | Entier | — | Clé primaire (composée), clé étrangère vers COIFFEUR | Coiffeur concerné |
| prestation_id | Entier | — | Clé primaire (composée), clé étrangère vers PRESTATION | Prestation réalisée par ce coiffeur |

## RENDEZVOUS

Réservation d'un créneau pour un client, un coiffeur et une prestation.

| Champ | Type | Taille / format | Contraintes | Description |
|---|---|---|---|---|
| id | Entier | — | Clé primaire, auto-incrément | Identifiant unique du rendez-vous |
| date_rendez_vous | Date | — | Obligatoire, du lundi au samedi | Date du rendez-vous |
| heure_debut | Heure | — | Obligatoire, entre 10 h et 20 h, par créneau d'une heure | Heure de début du rendez-vous |
| prix_reserve | Décimal | 6,2 | Obligatoire | Prix de la prestation au moment de la réservation, conservé même si le tarif change ensuite |
| statut | Énumération | CONFIRME, TERMINE, ANNULE | Obligatoire, valeur par défaut CONFIRME | Statut du rendez-vous |
| date_creation | Date et heure | — | Obligatoire, valeur par défaut à la création | Date d'enregistrement du rendez-vous |
| utilisateur_id | Entier | — | Obligatoire, clé étrangère vers UTILISATEUR | Client ayant réservé (utilisateur de rôle CLIENT) |
| coiffeur_id | Entier | — | Obligatoire, clé étrangère vers COIFFEUR | Coiffeur assurant le rendez-vous |
| prestation_id | Entier | — | Obligatoire, clé étrangère vers PRESTATION | Prestation réservée |

## Règles de validation transversales

Ces règles, issues des fonctionnalités et règles de gestion décrites dans le README, ne sont pas toutes exprimables par le seul schéma relationnel ; elles sont appliquées par l'application (contrôleurs / modèles) en complément des contraintes de base de données.

- L'adresse e-mail d'un utilisateur est unique.
- Seul un utilisateur de rôle CLIENT peut être associé à un rendez-vous en tant que client.
- Le coiffeur assurant un rendez-vous doit réaliser la prestation réservée (présence dans REALISER).
- La prestation et le coiffeur doivent être disponibles au moment de la réservation.
- La date du rendez-vous doit être un jour d'ouverture (lundi à samedi).
- L'heure de début doit appartenir aux créneaux autorisés (10 h à 20 h, par heure).
- Le créneau ne doit pas être déjà passé au moment de la réservation.
- Un même coiffeur ne peut avoir qu'un seul rendez-vous non annulé à une date et une heure données.
- Un même client ne peut avoir qu'un seul rendez-vous non annulé à une date et une heure données.
- Le statut initial d'un rendez-vous est toujours CONFIRME.
- Le prix réservé correspond au prix de la prestation au moment de la réservation et ne change plus ensuite.
- Un rendez-vous ne peut être annulé que s'il est CONFIRME ; un client ne peut annuler que ses propres rendez-vous, avant l'heure de début.
- Un rendez-vous ne peut être marqué TERMINE que par l'administrateur, après la prestation.
- Les statuts TERMINE et ANNULE sont définitifs : un rendez-vous dans l'un de ces statuts ne peut plus être modifié, et un rendez-vous ANNULE ne peut pas être réactivé.
- Une prestation ou un coiffeur lié à des rendez-vous existants ne peut pas être supprimé, seulement rendu indisponible (`est_disponible = faux`) ; sans rendez-vous associé, la suppression est possible.
- Le nom d'une catégorie est unique.
- Chaque prestation appartient à exactement une catégorie.
- Une catégorie ne peut être supprimée que si elle n'est associée à aucune prestation.
