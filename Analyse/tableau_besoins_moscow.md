# Analyse des besoins — Méthode MoSCoW

Ce tableau priorise les besoins fonctionnels de Signature Coiffure selon la méthode **MoSCoW** :

- **Must have** : indispensable, sans quoi l'application n'a pas de sens.
- **Should have** : important, mais l'application peut fonctionner en mode dégradé sans lui dans un premier temps.
- **Could have** : confort, apporte de la valeur mais peut être reporté sans bloquer le projet.
- **Won't have** : explicitement hors périmètre de cette version.

## Must have

| N° | Besoin | Justification |
|---|---|---|
| M01 | Création de compte et connexion client | La réservation nécessite un compte ; sans authentification, aucune fonctionnalité métier n'est accessible. |
| M02 | Connexion de l'administrateur avec rôle dédié | L'espace d'administration doit être protégé et distinct de l'espace client. |
| M03 | Catalogue des prestations (nom, photo, description, prix, catégorie, disponibilité) | Cœur de la vitrine : sans prestations visibles, aucune réservation n'est possible. |
| M04 | Présentation des coiffeurs et des prestations qu'ils réalisent | Nécessaire pour choisir un coiffeur compatible avec la prestation sélectionnée. |
| M05 | Réservation d'un rendez-vous (prestation → coiffeur → date → créneau → confirmation) | Fonctionnalité centrale de l'application. |
| M06 | Vérification complète des disponibilités avant confirmation (prestation, coiffeur, jour d'ouverture, créneau autorisé, créneau non passé) | Garantit des rendez-vous valides et cohérents avec les règles du salon. |
| M07 | Blocage des doubles réservations, y compris en cas de tentative simultanée | Exigence explicite du projet ; une réservation invalide bloquerait le planning réel du salon. |
| M08 | Consultation de « Mes rendez-vous » (à venir et historique) et détail d'un rendez-vous | Permet au client de suivre ses réservations sans passer par l'administrateur. |
| M09 | Annulation d'un rendez-vous confirmé par le client, avant son heure de début | Besoin explicite ; libère le créneau pour d'autres clients. |
| M10 | Gestion des prestations par l'administrateur (ajout, modification, disponibilité, suppression si non liée à un rendez-vous) | Le salon doit pouvoir faire évoluer son offre sans intervention technique. |
| M11 | Gestion des coiffeurs par l'administrateur (ajout, modification, disponibilité, prestations associées, suppression si non lié à un rendez-vous) | Nécessaire pour maintenir le planning à jour avec l'équipe réelle du salon. |
| M12 | Planning des rendez-vous avec recherche par cliente et filtres par professionnelle et statut | Outil de travail quotidien de l'administrateur. |
| M13 | Enregistrement d'un rendez-vous par l'administrateur (téléphone ou sur place), y compris pour une nouvelle cliente créée à la volée | Besoin métier explicite ; tous les clients ne réservent pas en ligne. |
| M14 | Modification complète d'un rendez-vous par l'administrateur (cliente, prestation, professionnelle, date, créneau, statut) | Nécessaire pour corriger une erreur de saisie et refléter la réalité du salon. |
| M15 | Gestion des clients par l'administrateur (consultation, création, modification des coordonnées) | Nécessaire pour les réservations prises hors ligne et le support client. |
| M16 | Modification du profil client (coordonnées et mot de passe) | Besoin explicite ; garantit des coordonnées à jour. |
| M17 | Conservation du prix au moment de la réservation | Exigence explicite ; évite qu'un changement de tarif modifie des réservations passées. |
| M18 | Sécurité de base : requêtes préparées (PDO), hachage des mots de passe, contrôle des rôles, protection CSRF et XSS | Exigences non négociables pour une application manipulant des comptes et des données personnelles. |
| M19 | Gestion des catégories par l'administrateur (ajout, modification, suppression si non utilisée par une prestation) | Nécessaire pour classer durablement un catalogue varié ; la suppression protégée évite de casser le rattachement des prestations existantes. |

## Should have

| N° | Besoin | Justification |
|---|---|---|
| S01 | Tableau de bord administrateur (rendez-vous à venir, prestations disponibles, nombre de clients, liste des rendez-vous du jour) | Facilite le pilotage quotidien, mais l'administrateur peut temporairement s'appuyer sur le planning seul. |
| S02 | Préremplissage du formulaire de réservation depuis le catalogue ou la page équipe | Améliore l'expérience utilisateur sans être indispensable au parcours de réservation. |
| S03 | Récapitulatif de la réservation avant confirmation | Réduit les erreurs de saisie ; peut être simplifié dans une première version. |
| S04 | Interface responsive (ordinateur, tablette, téléphone) | Important pour l'usage réel, mais le parcours fonctionne d'abord sur ordinateur. |
| S05 | Page d'accueil complète (présentation, aperçu prestations/équipe, section « À propos », étapes de réservation, horaires) | Valorise la vitrine, mais une version simplifiée de l'accueil n'empêche pas de réserver. |
| S06 | Filtrage du catalogue des prestations par catégorie | Facilite la navigation dans un catalogue varié ; le catalogue reste consultable et réservable sans ce filtre. |

## Could have

| N° | Besoin | Justification |
|---|---|---|
| C01 | Message d'aide si aucun créneau n'est disponible pour une prestation ou un coiffeur | Confort d'usage, contournable par un simple affichage vide. |
| C02 | Photo facultative pour la fiche d'un coiffeur | Élément esthétique, sans impact sur la réservation. |
| C03 | Filtres supplémentaires sur le planning administrateur (au-delà de date, coiffeur, statut) | Amélioration possible une fois les filtres de base en place. |
| C04 | Recherche texte libre sur le catalogue public des prestations | Complète le filtre par catégorie pour retrouver une prestation rapidement par son nom. |
| C05 | Filtrage de la page « Notre équipe » par prestation réalisée | Aide la cliente à trouver une professionnelle compatible avec la prestation souhaitée. |
| C06 | Filtres par prestation et par disponibilité sur la liste des coiffeurs en administration | Facilite la recherche d'une professionnelle dans une équipe nombreuse. |

## Won't have (hors périmètre de cette version)

| N° | Besoin exclu | Justification |
|---|---|---|
| W01 | Paiement en ligne | Le règlement s'effectue directement au salon. |
| W02 | Gestion des produits ou des stocks | Hors périmètre fonctionnel défini pour cette version. |
| W03 | Compte ou espace personnel pour les coiffeurs | Les coiffeurs sont de simples fiches associées aux rendez-vous, sans connexion. |
| W04 | Notifications automatiques par SMS ou e-mail | Non prévues dans cette version. |
| W05 | Réservation de plusieurs prestations dans un même rendez-vous | Chaque rendez-vous concerne une seule prestation, réalisable en une heure maximum. |
| W06 | Gestion des pauses, congés ou horaires individuels par coiffeur | Tous les coiffeurs suivent les horaires fixes communs du salon. |
| W07 | Gestion de plusieurs salons | L'application est conçue pour un seul salon. |
