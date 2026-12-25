-- ==================================================
-- SIGNATURE COIFFURE — SCRIPT DE CRÉATION DE LA BASE
-- Ce script crée la base de données et ses 6 tables,
-- à partir du MLD (Conception/MLD.md).
-- ==================================================

-- On crée la base si elle n'existe pas déjà.
-- utf8mb4 permet d'enregistrer les accents et les emojis sans problème.
CREATE DATABASE IF NOT EXISTS signature_coiffure
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

-- Toutes les instructions suivantes s'appliquent à cette base.
USE signature_coiffure;

-- On désactive un instant la vérification des clés étrangères,
-- pour pouvoir supprimer les tables dans n'importe quel ordre
-- (utile si on relance le script plusieurs fois pendant les tests).
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS RENDEZVOUS;
DROP TABLE IF EXISTS REALISER;
DROP TABLE IF EXISTS PRESTATION;
DROP TABLE IF EXISTS CATEGORIE;
DROP TABLE IF EXISTS COIFFEUR;
DROP TABLE IF EXISTS UTILISATEUR;

-- On réactive la vérification des clés étrangères pour la création.
SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------
-- UTILISATEUR
-- Les clients ET l'administrateur sont stockés dans la même table ;
-- la colonne "role" permet de les distinguer. Les coiffeurs ne sont
-- pas ici : ils n'ont pas de compte de connexion (voir COIFFEUR).
-- --------------------------------------------------

CREATE TABLE UTILISATEUR (
  -- Identifiant unique, généré automatiquement par MySQL (1, 2, 3...).
  id                 INT UNSIGNED AUTO_INCREMENT,

  nom                VARCHAR(50)  NOT NULL,
  prenom             VARCHAR(50)  NOT NULL,

  -- "email" est unique : deux comptes ne peuvent pas avoir le même.
  email              VARCHAR(100) NOT NULL,
  telephone          VARCHAR(20)  NOT NULL,

  -- On ne stocke jamais un mot de passe en clair : "mot_de_passe_hash"
  -- contiendra le résultat de password_hash(), d'où les 255 caractères.
  mot_de_passe_hash  VARCHAR(255) NOT NULL,

  -- ENUM : la colonne ne peut contenir qu'une de ces deux valeurs.
  role               ENUM('CLIENT', 'ADMINISTRATEUR') NOT NULL DEFAULT 'CLIENT',

  -- Remplie automatiquement à la création de la ligne.
  date_creation      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (id),
  UNIQUE KEY uq_utilisateur_email (email)
) ENGINE = InnoDB;

-- --------------------------------------------------
-- COIFFEUR
-- Fiche d'un coiffeur du salon. Pas de compte de connexion :
-- seul l'administrateur gère ces fiches.
-- --------------------------------------------------

CREATE TABLE COIFFEUR (
  id              INT UNSIGNED AUTO_INCREMENT,

  nom             VARCHAR(50)  NOT NULL,
  prenom          VARCHAR(50)  NOT NULL,

  -- On stocke seulement le nom du fichier (ou son chemin),
  -- pas l'image elle-même. Facultatif : un coiffeur peut ne pas
  -- encore avoir de photo.
  photo           VARCHAR(255) NULL,

  presentation    TEXT NOT NULL,

  -- Permet de retirer un coiffeur des nouvelles réservations sans
  -- supprimer sa fiche ni son historique de rendez-vous.
  est_disponible  BOOLEAN NOT NULL DEFAULT TRUE,

  PRIMARY KEY (id)
) ENGINE = InnoDB;

-- --------------------------------------------------
-- CATEGORIE
-- Les catégories de prestations (Coiffure, Onglerie, Soins,
-- Bien-être, Maquillage...). Modifiables par l'administrateur.
-- --------------------------------------------------

CREATE TABLE CATEGORIE (
  id_categorie  INT UNSIGNED AUTO_INCREMENT,

  -- "nom" est unique : pas deux fois la même catégorie.
  nom           VARCHAR(50) NOT NULL,
  description   TEXT NULL,

  PRIMARY KEY (id_categorie),
  UNIQUE KEY uq_categorie_nom (nom)
) ENGINE = InnoDB;

-- --------------------------------------------------
-- PRESTATION
-- Appartient à une seule catégorie.
-- --------------------------------------------------

CREATE TABLE PRESTATION (
  id              INT UNSIGNED AUTO_INCREMENT,

  nom             VARCHAR(100) NOT NULL,
  description     TEXT NOT NULL,
  photo           VARCHAR(255) NOT NULL,

  -- DECIMAL(6,2) : jusqu'à 9999,99 €, deux chiffres après la virgule.
  prix            DECIMAL(6, 2) NOT NULL,

  -- Permet de retirer une prestation des nouvelles réservations sans
  -- la supprimer ni perdre l'historique des rendez-vous qui l'utilisent.
  est_disponible  BOOLEAN NOT NULL DEFAULT TRUE,

  id_categorie    INT UNSIGNED NOT NULL,

  PRIMARY KEY (id),

  -- CHECK : MySQL refuse l'insertion si la condition est fausse.
  CONSTRAINT chk_prestation_prix CHECK (prix > 0),

  -- Une prestation appartient obligatoirement à une catégorie existante.
  -- ON DELETE RESTRICT : on ne peut pas supprimer une catégorie
  -- si des prestations l'utilisent encore.
  CONSTRAINT fk_prestation_categorie
    FOREIGN KEY (id_categorie) REFERENCES CATEGORIE (id_categorie)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE = InnoDB;

-- --------------------------------------------------
-- REALISER
-- Table d'association : les prestations qu'un coiffeur réalise.
-- --------------------------------------------------

CREATE TABLE REALISER (
  coiffeur_id     INT UNSIGNED NOT NULL,
  prestation_id   INT UNSIGNED NOT NULL,

  -- Clé primaire composée : un coiffeur ne réalise pas deux fois
  -- la même prestation.
  PRIMARY KEY (coiffeur_id, prestation_id),

  -- Si on supprime un coiffeur ou une prestation, les lignes
  -- d'association disparaissent avec lui/elle (un coiffeur ou une
  -- prestation lié à des rendez-vous ne peut, lui, pas être supprimé :
  -- voir la contrainte RESTRICT sur RENDEZVOUS plus bas).
  CONSTRAINT fk_realiser_coiffeur
    FOREIGN KEY (coiffeur_id) REFERENCES COIFFEUR (id)
    ON DELETE CASCADE ON UPDATE CASCADE,

  CONSTRAINT fk_realiser_prestation
    FOREIGN KEY (prestation_id) REFERENCES PRESTATION (id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB;

-- --------------------------------------------------
-- RENDEZVOUS
-- Réservation d'un créneau pour un client, un coiffeur et une
-- prestation.
-- --------------------------------------------------

CREATE TABLE RENDEZVOUS (
  id                INT UNSIGNED AUTO_INCREMENT,

  date_rendez_vous  DATE NOT NULL,
  heure_debut       TIME NOT NULL,

  -- Prix de la prestation au moment de la réservation : conservé
  -- même si le tarif de la prestation change ensuite.
  prix_reserve      DECIMAL(6, 2) NOT NULL,

  statut            ENUM('CONFIRME', 'TERMINE', 'ANNULE') NOT NULL DEFAULT 'CONFIRME',

  date_creation     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

  -- Mise à jour automatiquement par MySQL à chaque modification de la
  -- ligne : utilisée pour afficher le rendez-vous ajouté ou modifié
  -- en premier dans le tableau de l'administration.
  date_modification DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  utilisateur_id    INT UNSIGNED NOT NULL,
  coiffeur_id       INT UNSIGNED NOT NULL,
  prestation_id     INT UNSIGNED NOT NULL,

  -- Colonnes générées, utilisées uniquement pour les index uniques
  -- ci-dessous : NULL pour un rendez-vous ANNULE (MySQL autorise
  -- plusieurs NULL dans un index unique), sinon égales au coiffeur
  -- ou au client. C'est ce qui permet de reprendre un créneau libéré
  -- par une annulation, tout en bloquant les doubles réservations.
  creneau_coiffeur_actif
    INT UNSIGNED GENERATED ALWAYS AS (IF(statut = 'ANNULE', NULL, coiffeur_id)) STORED,
  creneau_client_actif
    INT UNSIGNED GENERATED ALWAYS AS (IF(statut = 'ANNULE', NULL, utilisateur_id)) STORED,

  PRIMARY KEY (id),

  CONSTRAINT chk_rendezvous_prix_reserve CHECK (prix_reserve > 0),

  -- Le client ayant réservé. On ne supprime jamais un compte client
  -- encore lié à des rendez-vous.
  CONSTRAINT fk_rendezvous_utilisateur
    FOREIGN KEY (utilisateur_id) REFERENCES UTILISATEUR (id)
    ON DELETE RESTRICT ON UPDATE CASCADE,

  CONSTRAINT fk_rendezvous_coiffeur
    FOREIGN KEY (coiffeur_id) REFERENCES COIFFEUR (id)
    ON DELETE RESTRICT ON UPDATE CASCADE,

  CONSTRAINT fk_rendezvous_prestation
    FOREIGN KEY (prestation_id) REFERENCES PRESTATION (id)
    ON DELETE RESTRICT ON UPDATE CASCADE,

  -- Empêche un même coiffeur d'avoir deux rendez-vous non annulés
  -- au même moment (en complément de la vérification applicative).
  UNIQUE KEY uq_rendezvous_coiffeur_creneau (creneau_coiffeur_actif, date_rendez_vous, heure_debut),

  -- Même logique côté client : un même client ne peut pas avoir
  -- deux rendez-vous non annulés au même moment.
  UNIQUE KEY uq_rendezvous_client_creneau (creneau_client_actif, date_rendez_vous, heure_debut)
) ENGINE = InnoDB;
