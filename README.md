# Signature Coiffure

Signature Coiffure est une application web de réservation de rendez-vous pour un salon de coiffure.

Elle permet de découvrir les prestations, de consulter la présentation des coiffeurs et de réserver un créneau disponible. Un espace d’administration permet de gérer les prestations, les coiffeurs, les clients et le planning des rendez-vous.

## Objectifs du projet

- Présenter le salon, ses prestations et son équipe.
- Classer les prestations par catégorie pour faciliter la consultation et le filtrage du catalogue.
- Faciliter la réservation de rendez-vous.
- Afficher les créneaux disponibles pour chaque coiffeur.
- Éviter les doubles réservations.
- Permettre aux clients de consulter et d’annuler leurs rendez-vous.
- Centraliser la gestion du planning du salon.
- Conserver l’historique des rendez-vous.

## Technologies utilisées

| Technologie | Utilisation |
|---|---|
| HTML5 | Structure des pages |
| CSS3 | Personnalisation de l’interface |
| Bootstrap | Mise en page responsive et composants |
| JavaScript | Interactions, formulaires et actualisation des créneaux |
| PHP | Traitements côté serveur |
| MySQL | Stockage des données |
| PDO | Accès à la base de données |

L’application est organisée selon une architecture **MVC (Modèle - Vue - Contrôleur)**.

## Profils utilisateurs

### Visiteur

Le visiteur peut :

- Consulter la page d’accueil.
- Découvrir la présentation du salon.
- Consulter le catalogue des prestations et leurs tarifs, et le filtrer par catégorie.
- Consulter la page de l’équipe.
- Découvrir les prestations réalisées par chaque coiffeur.
- Consulter les horaires et les coordonnées du salon.
- Créer un compte.
- Se connecter pour réserver un rendez-vous.

### Client connecté

En complément des fonctionnalités publiques, le client peut :

- Choisir une prestation.
- Choisir un coiffeur réalisant cette prestation.
- Sélectionner une date et un créneau disponible.
- Confirmer un rendez-vous.
- Consulter ses rendez-vous à venir et son historique.
- Consulter le détail d’un rendez-vous.
- Annuler un rendez-vous confirmé avant son heure de début.
- Modifier ses coordonnées et son mot de passe.
- Se déconnecter.

### Administrateur

L’administrateur peut :

- Consulter un tableau de bord.
- Ajouter et modifier les prestations, y compris leur disponibilité à la réservation.
- Supprimer une prestation non liée à un rendez-vous.
- Ajouter, modifier et supprimer les catégories de prestations, une catégorie n'étant supprimable que si elle n'est associée à aucune prestation.
- Ajouter et modifier les coiffeurs, y compris leur disponibilité pour les nouvelles réservations.
- Associer les prestations réalisées par chaque coiffeur.
- Supprimer un coiffeur non lié à un rendez-vous.
- Consulter le planning des rendez-vous.
- Rechercher une cliente et filtrer les rendez-vous par professionnelle et par statut.
- Enregistrer un rendez-vous reçu par téléphone ou sur place, pour une cliente existante ou nouvellement créée.
- Consulter le détail d’un rendez-vous.
- Modifier un rendez-vous confirmé (cliente, prestation, professionnelle, date, créneau) ou changer son statut (confirmé, terminé, annulé).
- Consulter les clients et leurs coordonnées.
- Créer un compte client si nécessaire pour une réservation reçue au salon.
- Modifier les coordonnées d’un client.
- Se déconnecter.

Les coiffeurs sont enregistrés pour organiser les réservations. Ils ne disposent pas de compte de connexion ni d’espace personnel.

## Fonctionnalités principales

### Présentation du salon et navigation

La page d’accueil présente plusieurs sections :

- Une présentation principale avec un bouton de réservation.
- Une sélection de prestations.
- Une section « À propos » présentant le salon.
- Un aperçu de l’équipe.
- Les étapes de réservation.
- Une invitation à prendre rendez-vous.
- Les horaires, l’adresse et les coordonnées du salon.

Les sections consacrées aux prestations et à l’équipe proposent des liens vers leurs pages complètes.

La barre de navigation comprend :

- Accueil.
- Prestations.
- Notre équipe.
- À propos.
- Un bouton « Réserver ».

Le lien « À propos » dirige vers la section correspondante de l’accueil, y compris depuis les autres pages.

Pour un visiteur, des liens permettent de se connecter ou de créer un compte.

Après connexion, un menu utilisateur à droite donne accès à :

- Mes rendez-vous.
- Mon profil.
- Déconnexion.

Aucun tableau de bord client séparé n’est prévu. Le client retrouve ses réservations dans la page « Mes rendez-vous ».

### Catalogue des prestations

La page « Les prestations » présente l’ensemble des prestations disponibles.

Chaque prestation comprend :

- Un nom.
- Une photo.
- Une description.
- Un prix.
- Une catégorie.
- Un bouton permettant de commencer la réservation.

Chaque prestation appartient à une seule catégorie (par exemple Coiffure, Onglerie, Soins, Bien-être ou Maquillage), utilisée pour classer le catalogue. Le client peut filtrer les prestations affichées par catégorie. Ces catégories sont des données gérées par l’administrateur, pas des valeurs fixées dans le code.

L’administrateur gère les catégories indépendamment des prestations : il peut en ajouter, en modifier ou en supprimer. Une catégorie ne peut être supprimée que si elle n’est associée à aucune prestation.

L’administrateur peut rendre une prestation indisponible. Elle n’est alors plus proposée pour les nouvelles réservations.

Toutes les prestations proposées à la réservation doivent pouvoir être réalisées en une heure maximum.

Chaque rendez-vous réserve un créneau entier d’une heure, quelle que soit la durée réelle de la prestation. Il n’est donc pas nécessaire de calculer les créneaux selon une durée variable.

### Présentation de l’équipe

La page « Notre équipe » présente les coiffeurs disponibles à la réservation.

Chaque coiffeur possède :

- Un nom et un prénom.
- Une photo facultative.
- Une courte présentation.
- Une liste de prestations réalisées.
- Une disponibilité pour les nouvelles réservations.

Un coiffeur peut réaliser plusieurs prestations. Une prestation peut être réalisée par plusieurs coiffeurs.

Un bouton permet de commencer une réservation avec le coiffeur choisi.

### Horaires et créneaux

Le salon fonctionne avec des horaires fixes communs à tous les coiffeurs :

- Ouverture du lundi au samedi.
- Horaires de 10 h à 21 h.
- Fermeture le dimanche.
- Créneaux d’une heure.
- Aucune gestion des pauses dans l’application.

Les heures de début proposées sont :

**10 h, 11 h, 12 h, 13 h, 14 h, 15 h, 16 h, 17 h, 18 h, 19 h et 20 h.**

Le dernier rendez-vous commence à 20 h et se termine à 21 h.

Tous les coiffeurs disponibles à la réservation suivent ces mêmes horaires. Aucun planning de travail individuel n’est à préparer.

### Réservation d’un rendez-vous

La réservation suit les étapes suivantes :

1. Choisir une prestation disponible.
2. Choisir un coiffeur réalisant cette prestation.
3. Sélectionner une date d’ouverture du salon.
4. Sélectionner un créneau disponible.
5. Vérifier le récapitulatif.
6. Confirmer la réservation.

Le formulaire peut être prérempli :

- Avec une prestation choisie depuis le catalogue.
- Avec un coiffeur choisi depuis la page de l’équipe.

Dans tous les cas, l’application vérifie que le coiffeur réalise la prestation sélectionnée.

Le récapitulatif affiche :

- La prestation.
- Le coiffeur.
- La date.
- L’heure du rendez-vous.
- Le prix.

Le rendez-vous est directement confirmé lorsqu’il est enregistré. Aucune validation supplémentaire de l’administrateur n’est nécessaire.

Le prix appliqué au moment de la réservation est conservé dans le rendez-vous. Une modification ultérieure du tarif ne change pas le prix des réservations déjà enregistrées.

Si un visiteur souhaite réserver, il est invité à se connecter ou à créer un compte avant de poursuivre.

### Vérification des disponibilités

Pour proposer un créneau, l’application vérifie que :

- La prestation est disponible.
- Le coiffeur est disponible à la réservation.
- Le coiffeur réalise la prestation choisie.
- La date correspond à un jour d’ouverture.
- L’heure appartient aux créneaux autorisés.
- Le créneau n’est pas dans le passé.
- Le coiffeur ne possède pas déjà un rendez-vous non annulé sur ce créneau.
- Le client ne possède pas déjà un rendez-vous non annulé sur ce même créneau.

Les créneaux occupés apparaissent comme indisponibles et ne peuvent pas être sélectionnés.

La disponibilité est vérifiée à nouveau au moment de l’enregistrement.

Si deux personnes tentent de réserver simultanément le même créneau pour un coiffeur, une seule réservation est confirmée. L’autre personne est invitée à choisir un autre créneau.

### Suivi des rendez-vous

La page « Mes rendez-vous » permet au client de retrouver ses réservations à venir et son historique.

Chaque rendez-vous affiche :

- La prestation.
- Le coiffeur.
- La date.
- L’heure.
- Le prix réservé.
- Le statut.
- Un accès au détail.

Les statuts prévus sont :

| Statut | Signification |
|---|---|
| Confirmé | Le rendez-vous est réservé et figure dans le planning. |
| Terminé | La prestation a été réalisée et le rendez-vous a été clôturé par l’administrateur. |
| Annulé | Le rendez-vous a été annulé par le client ou l’administrateur. |

Un rendez-vous annulé reste conservé dans l’historique, mais ne bloque plus le créneau.

Le passage au statut terminé est réalisé par l’administrateur après la prestation.

### Annulation et nouvelle réservation

Le client peut annuler uniquement ses propres rendez-vous confirmés, avant leur heure de début.

Pour changer de prestation, de coiffeur ou de date, il annule son rendez-vous puis effectue une nouvelle réservation.

L’administrateur peut également annuler un rendez-vous confirmé.

Un rendez-vous terminé n’est plus modifiable ni annulable.

### Gestion du profil

Le client peut modifier :

- Son nom.
- Son prénom.
- Son adresse e-mail.
- Son téléphone.
- Son mot de passe.

La modification du mot de passe nécessite la saisie du mot de passe actuel et la confirmation du nouveau.

L’adresse e-mail doit rester unique parmi les comptes enregistrés.

### Gestion des clients

Les clients peuvent créer leur compte depuis la page d’inscription.

L’administrateur peut également créer un compte client pour enregistrer un rendez-vous reçu par téléphone ou sur place.

Il renseigne les coordonnées et un mot de passe initial qu’il communique au client. Celui-ci peut ensuite modifier son mot de passe depuis son profil.

L’administrateur peut consulter et corriger les coordonnées d’un client sans créer un nouveau compte.

### Administration et planning

Le tableau de bord présente notamment :

- Le nombre de rendez-vous à venir.
- Le nombre de prestations disponibles.
- Le nombre de clients.
- La liste des rendez-vous du jour.

Le planning permet de consulter les réservations, de rechercher une cliente et de filtrer par professionnelle et par statut.

L’administrateur accède au détail d’un rendez-vous pour consulter ses informations, puis à sa modification (y compris le changement de statut) si le rendez-vous est confirmé.

Les rendez-vous ajoutés par l’administrateur respectent les mêmes règles de disponibilité que ceux réservés par les clients.

### Limites fonctionnelles

Cette version concerne un seul salon.

Elle ne prévoit pas :

- De paiement en ligne.
- De gestion des produits ou des stocks.
- De compte ou d’espace personnel pour les coiffeurs.
- De notifications automatiques par SMS ou e-mail.
- De réservation de plusieurs prestations dans un même rendez-vous.
- De gestion des pauses, des congés ou des horaires individuels.

Le règlement des prestations s’effectue directement au salon.

## Pages de l’application

### Partie publique

| Page | Contenu |
|---|---|
| Accueil | Présentation principale, aperçu des prestations et de l’équipe, section À propos, étapes de réservation et informations pratiques |
| Les prestations | Catalogue complet des prestations disponibles, classées par catégorie et filtrables par catégorie ou par recherche texte, avec photos, descriptions, tarifs et accès à la réservation |
| Notre équipe | Présentation des coiffeurs disponibles, prestations réalisées, filtrables par prestation, et accès à la réservation |
| Inscription | Création d’un compte client |
| Connexion | Authentification des clients et de l’administrateur |

Le lien « À propos » dirige vers une section de l’accueil. Aucune page séparée n’est nécessaire.

Le bouton « Réserver » dirige vers le formulaire de réservation, après authentification si nécessaire.

### Espace client

| Page | Contenu |
|---|---|
| Réserver un rendez-vous | Choix de la prestation, du coiffeur, de la date et du créneau, puis confirmation |
| Mes rendez-vous | Liste des rendez-vous à venir et historique |
| Détail d’un rendez-vous | Récapitulatif, statut et possibilité d’annulation |
| Mon profil | Modification des coordonnées et du mot de passe |

Le client conserve l’accès aux pages publiques.

Un menu utilisateur dans la barre de navigation permet d’accéder à « Mes rendez-vous », « Mon profil » et « Déconnexion ».

Les pages du client utilisent la même identité visuelle et la même navigation générale que la partie publique.

### Espace administrateur

| Page | Contenu |
|---|---|
| Tableau de bord | Indicateurs et rendez-vous du jour |
| Gestion des prestations | Liste des prestations, avec suppression possible uniquement si la prestation n'est liée à aucun rendez-vous |
| Ajouter / modifier une prestation | Nom, description, photo, prix, catégorie et disponibilité |
| Gestion des catégories | Liste des catégories, avec suppression possible uniquement si aucune prestation ne leur est associée |
| Ajouter / modifier une catégorie | Nom et description |
| Gestion des coiffeurs | Liste des coiffeurs, filtrable par prestation et par disponibilité, avec suppression possible uniquement si le coiffeur n'est lié à aucun rendez-vous |
| Ajouter / modifier un coiffeur | Informations du coiffeur, disponibilité et prestations réalisées |
| Planning des rendez-vous | Liste des rendez-vous avec recherche par cliente et filtres par professionnelle et statut |
| Enregistrer un rendez-vous | Réservation pour une cliente existante ou nouvellement créée |
| Détail d’un rendez-vous | Client, prestation, coiffeur, date, heure, prix réservé et statut |
| Modifier un rendez-vous | Cliente, prestation, professionnelle, date, créneau et statut, pour un rendez-vous confirmé |
| Gestion des clients | Liste et coordonnées des clients |
| Ajouter / modifier un client | Création d’un compte ou modification des coordonnées |

Une seule page de connexion est prévue. Après authentification, le client est dirigé vers « Mes rendez-vous » et l’administrateur vers son tableau de bord.

## Règles de fonctionnement

- L’application concerne un seul salon.
- Les comptes de connexion possèdent le rôle client ou administrateur.
- Les coiffeurs ne disposent pas de compte de connexion.
- La réservation nécessite un compte client.
- Le salon est ouvert du lundi au samedi, de 10 h à 21 h.
- Aucun rendez-vous ne peut être réservé le dimanche.
- Les heures de début autorisées vont de 10 h à 20 h, par intervalles d’une heure.
- Chaque rendez-vous occupe un créneau d’une heure.
- Les prestations proposées doivent pouvoir être réalisées en une heure maximum.
- Chaque prestation appartient à une seule catégorie ; une catégorie peut regrouper zéro, une ou plusieurs prestations.
- Le nom d’une catégorie est unique.
- Une catégorie ne peut être supprimée que si elle n’est associée à aucune prestation.
- Une prestation ou un coiffeur ne peut être supprimé que s’il n’est associé à aucun rendez-vous ; sinon, seule sa disponibilité peut être modifiée.
- Une réservation concerne un seul client, un seul coiffeur et une seule prestation.
- Seules les prestations et les coiffeurs disponibles peuvent être sélectionnés.
- Le coiffeur choisi doit réaliser la prestation sélectionnée.
- Un rendez-vous ne peut pas être réservé dans le passé.
- Un coiffeur ne peut pas avoir plusieurs rendez-vous non annulés à la même date et à la même heure.
- Un client ne peut pas avoir plusieurs rendez-vous non annulés à la même date et à la même heure.
- Les doubles réservations doivent être empêchées, y compris lors de confirmations simultanées.
- Une réservation enregistrée reçoit directement le statut confirmé.
- Un client consulte uniquement ses propres rendez-vous.
- Un client peut annuler ses rendez-vous confirmés avant leur heure de début.
- L’annulation libère le créneau et conserve le rendez-vous dans l’historique.
- Seul l’administrateur peut marquer un rendez-vous comme terminé, après la prestation.
- Les rendez-vous terminés ne peuvent plus être modifiés ou annulés.
- Un rendez-vous annulé ne peut pas être réactivé ; une nouvelle réservation est nécessaire.
- Le prix réservé est conservé même si le tarif de la prestation change ensuite.
- Les prestations et les coiffeurs associés à des rendez-vous sont conservés pour préserver l’historique.
- Rendre une prestation ou un coiffeur indisponible ne supprime pas les rendez-vous existants ; leur éventuelle annulation est gérée séparément.
- Les pages d’administration sont réservées à l’administrateur.

## Interface et sécurité

- Interface responsive adaptée aux ordinateurs, tablettes et téléphones.
- Navigation et formulaires cohérents entre les pages.
- Affichage clair des créneaux disponibles et indisponibles.
- Validation des données côté client et côté serveur.
- Vérification des disponibilités au moment de confirmer une réservation.
- Enregistrement sécurisé empêchant les réservations simultanées incompatibles.
- Adresse e-mail unique pour chaque compte.
- Stockage sécurisé des mots de passe par hachage.
- Requêtes préparées avec PDO.
- Contrôle des rôles et des droits d’accès.
- Protection des formulaires contre les requêtes non autorisées (CSRF).
- Échappement des contenus affichés pour prévenir les injections de scripts (XSS).
- Vérification du type et de la taille des photos envoyées.

## Exemple de parcours utilisateur

1. Un visiteur découvre le salon depuis la page d’accueil.
2. Il consulte la page des prestations et choisit une coupe.
3. Il crée un compte ou se connecte.
4. Il sélectionne un coiffeur réalisant cette prestation.
5. Il choisit une date et un créneau disponible à 14 h.
6. Il vérifie le récapitulatif et confirme.
7. Le rendez-vous apparaît dans « Mes rendez-vous » et dans le planning administrateur.
8. Après la prestation, l’administrateur marque le rendez-vous comme terminé.
9. Le client retrouve ce rendez-vous dans son historique.

Si le client annule avant l’heure prévue, le créneau redevient disponible.

## Méthodologie de travail

Le projet est développé en suivant les phases ci-dessous, dans l’ordre. Chaque phase produit un ou plusieurs livrables, rangés dans le dossier correspondant.

| Phase | Livrable | Dossier | Statut |
|---|---|---|---|
| 1. Analyse des besoins | Tableau des besoins priorisés selon la méthode MoSCoW | `Analyse/` | Fait |
| 2. Conception des données | Dictionnaire de données, MCD et MLD en notation Merise | `Conception/` | Fait |
| 3. Maquettage | Maquettes des pages principales en HTML/CSS/Bootstrap, avec JavaScript si nécessaire | `Conception/maquettes/` | Fait |
| 4. Création de la base de données | Scripts SQL de création et d’insertion des données de test | `app/base_de_donnees/` | Fait |
| 5. Développement | Code PHP MVC, accès aux données avec PDO et interfaces | `app/` | Fait |
| 6. Tests | Scénarios de test manuels et vérification des règles de gestion | `Tests/` | Fait |
| 7. Déploiement | Procédure de mise en ligne et plan de retour arrière | `Deploiement/` | Fait |
| 8. Documentation et soutenance | Support de présentation finale | `Documentation/` | À faire |

Chaque phase s’appuie sur la précédente :

- Le MLD sert de base aux scripts SQL.
- Le dictionnaire de données encadre les champs et leur validation.
- Les maquettes définissent l’organisation des interfaces.
- Les règles de gestion servent de référence pour les tests.

Les tests porteront notamment sur les disponibilités, les doubles réservations, les annulations et les droits d’accès.

## Structure du projet

```text
Signature-Coiffure/
├── Analyse/
│   └── tableau_besoins_moscow.md
│
├── Maquettes/
│   ├── public/
│   ├── client/
│   └── admin/
│
├── Conception/
│   ├── dictionnaire_donnees.md
│   ├── MCD.md
│   ├── MLD.md
│   └── maquettes/
│       ├── public/
│       ├── client/
│       ├── admin/
│       └── assets/
│           ├── css/
│           ├── js/
│           └── images/
│
├── app/
│   ├── base_de_donnees/
│   │   ├── script_creation.sql
│   │   └── script_insertion.sql
│   ├── config/
│   │   └── connexion.php
│   ├── controleurs/
│   │   ├── public/
│   │   ├── cliente/
│   │   └── admin/
│   ├── modeles/
│   ├── layouts/
│   │   ├── public/
│   │   └── admin/
│   ├── assets/
│   │   ├── css/
│   │   └── images/
│   └── vues/
│       ├── public/
│       ├── cliente/
│       └── admin/
│
├── Tests/
│   └── scenarios_de_test.md
│
├── Deploiement/
│   ├── procedure_deploiement.md
│   └── plan_rollback.md
│
├── Documentation/
│   └── presentation_soutenance.pptx
│
└── README.md
```

Les dossiers sont organisés de la manière suivante :

- `Analyse/` : définition et priorisation des besoins.
- `Maquettes/` : visuels de référence des interfaces.
- `Conception/` : description des données et modèles Merise.
- `Conception/maquettes/` : intégration des maquettes en HTML/CSS/Bootstrap.
- `app/` : code de l’application et scripts de base de données.
- `Tests/` : scénarios de vérification des fonctionnalités.
- `Deploiement/` : procédures de mise en ligne et de retour arrière.
- `Documentation/` : support de présentation du projet.

## État du projet

Les fonctionnalités présentées dans ce document sont implémentées et fonctionnelles (phases 1 à 7, voir le tableau des phases ci-dessus). Reste à produire le support de présentation de la phase 8.

