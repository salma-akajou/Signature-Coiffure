# Modèle Conceptuel de Données (MCD) — Signature Coiffure

Notation Merise. Basé sur le dictionnaire de données et sur les besoins décrits dans le README et l'analyse MoSCoW.

## Entités

### UTILISATEUR

| Propriété | Type |
|---|---|
| id (identifiant) | Entier |
| nom | Chaîne de caractères |
| prenom | Chaîne de caractères |
| email | Chaîne de caractères |
| telephone | Chaîne de caractères |
| mot_de_passe_hash | Chaîne de caractères |
| role | Énumération |
| date_creation | Date et heure |

### COIFFEUR

| Propriété | Type |
|---|---|
| id (identifiant) | Entier |
| nom | Chaîne de caractères |
| prenom | Chaîne de caractères |
| photo | Chaîne de caractères |
| presentation | Texte |
| est_disponible | Booléen |

### CATEGORIE

| Propriété | Type |
|---|---|
| id_categorie (identifiant) | Entier |
| nom | Chaîne de caractères |
| description | Texte |

### PRESTATION

| Propriété | Type |
|---|---|
| id (identifiant) | Entier |
| nom | Chaîne de caractères |
| description | Texte |
| photo | Chaîne de caractères |
| prix | Décimal |
| est_disponible | Booléen |

### RENDEZVOUS

| Propriété | Type |
|---|---|
| id (identifiant) | Entier |
| date_rendez_vous | Date |
| heure_debut | Heure |
| prix_reserve | Décimal |
| statut | Énumération |
| date_creation | Date et heure |

## Associations et cardinalités

### CLASSER — entre CATEGORIE et PRESTATION

Une prestation appartient à exactement une catégorie ; une catégorie peut classer plusieurs prestations, ou aucune.

| Entité | Cardinalité | Lecture |
|---|---|---|
| CATEGORIE | 0,n | Une catégorie classe de 0 à n prestations |
| PRESTATION | 1,1 | Une prestation est classée dans exactement 1 catégorie |

### REALISER — entre COIFFEUR et PRESTATION

Un coiffeur réalise plusieurs prestations ; une prestation peut être réalisée par plusieurs coiffeurs.

| Entité | Cardinalité | Lecture |
|---|---|---|
| COIFFEUR | 0,n | Un coiffeur réalise de 0 à n prestations |
| PRESTATION | 0,n | Une prestation est réalisée par 0 à n coiffeurs |

Association porteuse d'aucune propriété propre.

### CONCERNE — entre PRESTATION et RENDEZVOUS

Un rendez-vous concerne exactement une prestation ; une prestation peut être concernée par plusieurs rendez-vous.

| Entité | Cardinalité | Lecture |
|---|---|---|
| PRESTATION | 0,n | Une prestation est concernée par 0 à n rendez-vous |
| RENDEZVOUS | 1,1 | Un rendez-vous concerne exactement 1 prestation |

### ASSURER — entre COIFFEUR et RENDEZVOUS

Un rendez-vous est assuré par exactement un coiffeur ; un coiffeur peut assurer plusieurs rendez-vous.

| Entité | Cardinalité | Lecture |
|---|---|---|
| COIFFEUR | 0,n | Un coiffeur assure de 0 à n rendez-vous |
| RENDEZVOUS | 1,1 | Un rendez-vous est assuré par exactement 1 coiffeur |

### RESERVER — entre UTILISATEUR et RENDEZVOUS

Un rendez-vous est réservé par exactement un utilisateur (de rôle CLIENT) ; un utilisateur peut réserver plusieurs rendez-vous.

| Entité | Cardinalité | Lecture |
|---|---|---|
| UTILISATEUR | 0,n | Un utilisateur réserve de 0 à n rendez-vous |
| RENDEZVOUS | 1,1 | Un rendez-vous est réservé par exactement 1 utilisateur |

## Schéma global (vue d'ensemble)

Les cardinalités Merise exactes sont celles des tableaux ci-dessus ; ce schéma n'est qu'une vue d'ensemble des liens entre entités.

```mermaid
erDiagram
    UTILISATEUR ||--o{ RENDEZVOUS : "reserver"
    COIFFEUR ||--o{ RENDEZVOUS : "assurer"
    PRESTATION ||--o{ RENDEZVOUS : "concerner"
    COIFFEUR }o--o{ PRESTATION : "realiser"
    CATEGORIE ||--o{ PRESTATION : "classer"
```

## Contraintes d'intégrité (hors cardinalités)

Ces règles complètent le MCD ; elles sont détaillées dans le [dictionnaire de données](dictionnaire_donnees.md) et seront implémentées au niveau de la base de données et de l'application :

- Unicité du nom dans CATEGORIE.
- Une CATEGORIE ne peut être supprimée que si aucune PRESTATION ne lui est associée.
- Un COIFFEUR ou une PRESTATION ne peut être supprimé(e) que s'il/elle n'est associé(e) à aucun RENDEZVOUS ; sinon, seule sa disponibilité peut être modifiée.
- Unicité de l'e-mail dans UTILISATEUR.
- Seul un UTILISATEUR de rôle CLIENT peut être lié à un RENDEZVOUS via RESERVER.
- Le COIFFEUR lié à un RENDEZVOUS doit réaliser la PRESTATION liée à ce même RENDEZVOUS (cohérence entre ASSURER, CONCERNE et REALISER).
- PRESTATION et COIFFEUR disponibles au moment de la réservation.
- date_rendez_vous du lundi au samedi ; heure_debut comprise entre 10 h et 20 h, par créneau d'une heure ; créneau non passé.
- Un seul RENDEZVOUS non ANNULE par couple (coiffeur, date, heure) et par couple (client, date, heure).
- statut initial = CONFIRME ; TERMINE et ANNULE sont définitifs.
- prix_reserve figé à la valeur de PRESTATION.prix au moment de la réservation.
