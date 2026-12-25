# Scénarios de test manuels

Ce document liste les scénarios de test de l'application Signature Coiffure, organisés par acteur et par fonctionnalité, ainsi que les règles de gestion définies en phase 2 (`Conception/dictionnaire_donnees.md`).

Chaque ligne se teste à la main dans le navigateur : on suit les étapes, on compare avec le résultat attendu, et on note OK ou KO dans la colonne Statut.

- **OK** : testé, fonctionne comme attendu.
- **KO** : testé et problème constaté.

---

## 1. Visiteur (non connecté)

| ID | Scénario | Étapes | Résultat attendu | Statut |
|---|---|---|---|---|
| V1 | Consulter le catalogue des prestations | Aller sur `accueil.php` puis `prestations.php` | Seules les prestations disponibles apparaissent | OK |
| V2 | Filtrer les prestations par catégorie | Choisir une catégorie dans les filtres | Seules les prestations de cette catégorie s'affichent | OK |
| V3 | Consulter l'équipe | Ouvrir `equipe.php` | Seuls les coiffeurs disponibles apparaissent | OK |
| V4 | Accès refusé aux pages réservées | Essayer d'ouvrir une URL `admin/...` ou `cliente/...` sans être connecté | Redirection vers `connexion.php` | OK |
| V5 | Créer un compte | Remplir le formulaire d'inscription | Compte créé, connexion automatique ensuite | OK |
| V6 | Créer un compte avec un e-mail déjà utilisé | Reprendre l'e-mail d'un compte existant | Message d'erreur, aucun compte créé | OK |
| V7 | Se connecter | E-mail + mot de passe corrects | Connexion réussie, redirigé selon le rôle (client ou administrateur) | OK |
| V8 | Se connecter avec un mauvais mot de passe | E-mail correct, mot de passe faux | Message d'erreur, pas de connexion | OK |

## 2. Client connecté

| ID | Scénario | Étapes | Résultat attendu | Statut |
|---|---|---|---|---|
| C1 | Réserver un rendez-vous | Choisir une prestation, un coiffeur qui la réalise, une date et un créneau libres, confirmer | Rendez-vous créé avec le statut **confirmé**, prix de la prestation figé au moment de la réservation | OK |
| C2 | Le choix du coiffeur dépend de la prestation | Changer de prestation dans le formulaire | Seuls les coiffeurs réalisant cette prestation sont proposés | OK |
| C3 | Réserver un créneau déjà pris par ce coiffeur | Choisir un coiffeur, une date et une heure déjà réservées (statut confirmé ou terminé) | Message d'erreur, aucun rendez-vous créé | OK |
| C4 | Réserver un créneau où le client a déjà un rendez-vous | Essayer de réserver un deuxième rendez-vous au même horaire | Message d'erreur, aucun rendez-vous créé | OK |
| C5 | Réserver un dimanche | Choisir une date tombant un dimanche | Message d'erreur, le salon est fermé ce jour-là | OK |
| C6 | Réserver un créneau hors horaires d'ouverture | Essayer un créneau en dehors de 10 h - 20 h | Créneau non proposé dans la liste déroulante | OK |
| C7 | Réserver un créneau déjà passé | Choisir une date/heure déjà passées | Message d'erreur, aucun rendez-vous créé | OK |
| C8 | Consulter mes rendez-vous | Aller sur « Mes rendez-vous » | Affiche uniquement les rendez-vous du client connecté, avec leur statut | OK |
| C9 | Consulter le détail d'un rendez-vous | Ouvrir un rendez-vous depuis la liste | Prestation, coiffeur, date, heure et prix réservé s'affichent | OK |
| C10 | Annuler un rendez-vous confirmé à venir | Depuis le détail, cliquer sur « Annuler », confirmer | Statut passe à **annulé** | OK |
| C11 | Annuler un rendez-vous déjà terminé | Essayer d'annuler un rendez-vous au statut « terminé » | Action non proposée (bouton absent), refusée aussi côté serveur | OK |
| C12 | Annuler un rendez-vous déjà commencé | Essayer d'annuler un rendez-vous dont l'horaire est passé | Action non proposée (bouton absent), refusée aussi côté serveur | OK |
| C13 | Consulter le rendez-vous d'un autre client | Modifier l'URL pour viser l'id d'un rendez-vous qui n'est pas le sien | Rendez-vous introuvable | OK |
| C14 | Modifier mes informations | Changer nom, prénom, e-mail ou téléphone, enregistrer | Informations mises à jour | OK |
| C15 | Changer mon mot de passe | Saisir l'ancien mot de passe et un nouveau, enregistrer | Mot de passe modifié, reconnexion possible avec le nouveau | OK |
| C16 | Changer mon mot de passe avec le mauvais mot de passe actuel | Saisir un mauvais mot de passe actuel | Message d'erreur, mot de passe inchangé | OK |

## 3. Administrateur

| ID | Scénario | Étapes | Résultat attendu | Statut |
|---|---|---|---|---|
| A1 | Tableau de bord | Se connecter en administrateur | Affiche le nombre de rendez-vous à venir, de prestations disponibles, de clients, et les rendez-vous du jour | OK |
| A2 | Ajouter une catégorie | « Catégories », saisir un nom, enregistrer | Nouvelle catégorie dans la liste | OK |
| A3 | Ajouter une catégorie avec un nom déjà pris | Saisir un nom de catégorie existant | Message d'erreur, pas de doublon créé | OK |
| A4 | Supprimer une catégorie utilisée par une prestation | Essayer de supprimer une catégorie liée à au moins une prestation | Suppression bloquée | OK |
| A5 | Ajouter une prestation | « Prestations », remplir le formulaire avec une photo, enregistrer | Prestation créée, visible dans le catalogue public | OK |
| A6 | Ajouter une prestation sans photo | Laisser le champ photo vide | Message d'erreur, prestation non créée | OK |
| A7 | Rendre une prestation indisponible | Depuis le formulaire de modification, choisir « Indisponible », enregistrer | Prestation masquée du catalogue public et du formulaire de réservation | OK |
| A8 | Modifier une prestation sans changer la photo | Modifier le nom ou le prix, ne pas envoyer de nouvelle photo | Photo existante conservée | OK |
| A8b | Supprimer une prestation non liée à un rendez-vous | « Prestations », cliquer sur supprimer, confirmer | Prestation supprimée de la liste | OK |
| A8c | Supprimer une prestation liée à un rendez-vous | Essayer de supprimer une prestation utilisée dans au moins un rendez-vous | Bouton désactivé ; suppression bloquée aussi côté serveur | OK |
| A9 | Ajouter un coiffeur et lui associer des prestations | « Coiffeurs », remplir le formulaire, cocher des prestations | Coiffeur créé, proposé pour ces prestations lors d'une réservation | OK |
| A10 | Rendre un coiffeur indisponible | Depuis le formulaire de modification, choisir « Indisponible », enregistrer | Coiffeur absent de l'équipe publique et du formulaire de réservation | OK |
| A10b | Supprimer un coiffeur non lié à un rendez-vous | « Coiffeurs », cliquer sur supprimer, confirmer | Coiffeur supprimé de la liste | OK |
| A10c | Supprimer un coiffeur lié à un rendez-vous | Essayer de supprimer un coiffeur ayant au moins un rendez-vous | Bouton désactivé ; suppression bloquée aussi côté serveur | OK |
| A11 | Consulter la liste des clients | « Clients » | Liste de tous les clients, avec recherche par nom/e-mail | OK |
| A12 | Créer un rendez-vous pour une cliente existante (téléphone/sur place) | « Ajouter un rendez-vous », choisir la cliente, la prestation, la professionnelle, le créneau | Rendez-vous créé avec les mêmes règles qu'une réservation en ligne, visible en premier dans le planning | OK |
| A12b | Créer un rendez-vous pour une nouvelle cliente | Depuis « Ajouter un rendez-vous », créer la cliente à la volée | Compte client créé, puis rendez-vous enregistré pour cette cliente | OK |
| A13 | Créer un rendez-vous sur un créneau déjà pris | Choisir un coiffeur et un créneau déjà réservés | Message d'erreur, aucun rendez-vous créé | OK |
| A13b | Créer ou modifier un rendez-vous à une date/heure déjà passée | Choisir une date et une heure déjà passées | Message d'erreur, aucun enregistrement | OK |
| A14 | Modifier un rendez-vous confirmé | Depuis le détail, « Modifier ce rendez-vous », changer la date, l'heure ou la professionnelle, enregistrer | Rendez-vous mis à jour, visible en premier dans le planning | OK |
| A15 | Changer le statut d'un rendez-vous | Depuis « Modifier ce rendez-vous », choisir « Terminé » ou « Annulé », enregistrer | Statut mis à jour en conséquence | OK |
| A15b | Modifier directement par l'URL un rendez-vous terminé ou annulé | Ouvrir `modifier-rendez-vous.php?id=...` pour un rendez-vous non confirmé | Page refusée (« non modifiable »), même si le bouton est absent ailleurs | OK |
| A16 | Filtrer le planning des rendez-vous | « Rendez-vous », rechercher une cliente et filtrer par professionnelle ou statut | Seuls les rendez-vous correspondants s'affichent | OK |
| A17 | Accès admin refusé à un client | Un client (non administrateur) essaie d'ouvrir une page `admin/...` | Redirection, accès refusé | OK |
| A18 | Ajouter une catégorie, une prestation, un coiffeur ou un rendez-vous | Créer un nouvel élément dans la page de gestion correspondante | Le nouvel élément apparaît en première position de la liste | OK |

## 4. Règles de gestion transversales

| ID | Règle | Vérification | Statut |
|---|---|---|---|
| R1 | Un coiffeur ne peut être choisi que s'il réalise la prestation demandée | Voir C2 | OK |
| R2 | Un même coiffeur ne peut pas avoir deux rendez-vous non annulés au même horaire | Voir C3 | OK |
| R3 | Un même client ne peut pas avoir deux rendez-vous non annulés au même horaire | Voir C4 | OK |
| R4 | Le salon n'accepte des rendez-vous que du lundi au samedi, de 10 h à 20 h | Voir C5 et C6 | OK |
| R5 | Le prix réservé lors de la prise de rendez-vous ne change pas, même si le prix de la prestation évolue ensuite | Voir C1 | OK |
| R6 | Un client ne peut annuler que ses propres rendez-vous, confirmés et non encore commencés | Voir C10, C11, C12 et C13 | OK |
| R7 | Seul l'administrateur peut changer le statut d'un rendez-vous (terminé, annulé) | Voir A15 | OK |
| R8 | Une catégorie, une prestation ou un coiffeur liés à des rendez-vous existants ne peuvent pas être supprimés, seulement désactivés ; sans rendez-vous associé, la suppression est possible | Voir A4, A8b, A8c, A10b et A10c | OK |
| R9 | Les pages d'administration sont réservées à l'administrateur | Voir A17 | OK |
| R10 | Un rendez-vous terminé ou annulé n'est plus modifiable, même par accès direct à l'URL | Voir C11, C12 et A15b | OK |
