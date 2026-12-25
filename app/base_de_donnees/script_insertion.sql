-- ==================================================
-- SIGNATURE COIFFURE — JEU DE DONNÉES DE TEST
-- À exécuter après script_creation.sql
-- Le catalogue (catégories, prestations, équipe) reprend exactement
-- le contenu des maquettes (Conception/maquettes/).
-- ==================================================

USE signature_coiffure;

-- --------------------------------------------------
-- UTILISATEUR
-- Mot de passe de test pour TOUS les comptes ci-dessous : motdepasse123
-- (haché avec password_hash(), le même hachage est réutilisé pour
-- chaque compte mais correspond bien à "motdepasse123" pour tous).
-- id 1 = l'administrateur, 2 à 6 = les clients.
-- --------------------------------------------------

INSERT INTO UTILISATEUR
  (id, nom, prenom, email, telephone, mot_de_passe_hash, role, date_creation)
VALUES
  (1, 'Admin',   'Administrateur', 'admin@signature-coiffure.fr', '0269601122', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'ADMINISTRATEUR', '2026-10-01 09:00:00'),
  (2, 'Laurent', 'Sophie',         'sophie.laurent@example.fr',   '0639101122', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'CLIENT',         '2026-11-12 10:15:00'),
  (3, 'Ali',     'Nadia',          'nadia.ali@example.fr',        '0639101123', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'CLIENT',         '2026-11-13 11:20:00'),
  (4, 'Martin',  'Karim',          'karim.martin@example.fr',     '0639101124', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'CLIENT',         '2026-11-14 14:05:00'),
  (5, 'Diallo',  'Yanis',          'yanis.diallo@example.fr',     '0639101125', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'CLIENT',         '2026-11-15 16:40:00'),
  (6, 'Petit',   'Claire',         'claire.petit@example.fr',     '0639101126', '$2y$10$hTowJntkhUjpXcCeFvF86.ahA0xiBtIB4Jky2oGHJXAkt/hfoOxgO', 'CLIENT',         '2026-11-16 08:30:00');

-- --------------------------------------------------
-- COIFFEUR
-- Les 6 professionnelles de la page "Notre équipe" de la maquette,
-- dans le même ordre (identifiants 1 à 6).
-- --------------------------------------------------

INSERT INTO COIFFEUR (id, nom, prenom, photo, presentation, est_disponible) VALUES
  (1, 'Fontaine', 'Sarah',  'equipe-sarah.png',  'À l’écoute de vos envies, Sarah vous accompagne pour une coupe et un coiffage qui vous ressemblent.', TRUE),
  (2, 'Rossi',    'Inès',   'equipe-ines.png',   'Inès soigne les couleurs et les détails pour mettre vos cheveux en valeur au quotidien comme en soirée.', TRUE),
  (3, 'Nguyen',   'Maya',   'equipe-maya.png',   'Maya prend soin de vos mains et de vos pieds avec précision, pour une finition soignée et élégante.', TRUE),
  (4, 'Benali',   'Amélie', 'equipe-amelie.png', 'Amélie vous accueille pour une parenthèse de soin et de détente adaptée à vos envies.', TRUE),
  (5, 'Hassan',   'Leïla',  'equipe-leila.png',  'Leïla vous accompagne avec attention lors de votre séance et vous explique chaque étape du soin.', TRUE),
  (6, 'Dubois',   'Julie',  'equipe-julie.png',  'Julie souligne vos traits avec une mise en beauté douce ou plus soutenue, selon votre occasion.', TRUE);

-- --------------------------------------------------
-- CATEGORIE
-- --------------------------------------------------

INSERT INTO CATEGORIE (id_categorie, nom, description) VALUES
  (1, 'Coiffure',   'Coupes, brushings et coiffures pour toutes les occasions.'),
  (2, 'Onglerie',   'Manucure, pédicure et pose de vernis.'),
  (3, 'Soins',      'Soins du visage et épilation.'),
  (4, 'Bien-être',  'Massages et moments de détente.'),
  (5, 'Maquillage', 'Maquillage pour tous les événements.');

-- --------------------------------------------------
-- PRESTATION
-- Les 16 prestations de la page "Prestations" de la maquette,
-- avec les mêmes identifiants, noms, descriptions, prix et photos.
-- --------------------------------------------------

INSERT INTO PRESTATION (id, nom, description, photo, prix, est_disponible, id_categorie) VALUES
  (1,  'Coupe femme & coiffage',
       'Une coupe personnalisée selon vos envies et la nature de vos cheveux. Le coiffage apporte une finition soignée à votre nouvelle coupe.',
       'prestation-coupe.png', 30.00, TRUE, 1),
  (2,  'Brushing lisse',
       'Un séchage travaillé pour des cheveux souples et disciplinés. Une finition lisse qui met en valeur votre coupe.',
       'brushing-lisse.png', 30.00, TRUE, 1),
  (3,  'Brushing ondulé',
       'Des ondulations souples pour apporter du mouvement et du volume. Un coiffage élégant pour le quotidien ou une occasion.',
       'brushing-ondule.png', 35.00, TRUE, 1),
  (4,  'Chignon de soirée',
       'Cheveux entièrement attachés, avec une forme adaptée à vos envies pour votre soirée.',
       'chignon-soiree.png', 45.00, TRUE, 1),
  (5,  'Demi-attache de soirée',
       'Une partie des cheveux attachée et des longueurs libres, lisses ou ondulées selon votre choix.',
       'demi-attache-soiree.png', 40.00, TRUE, 1),
  (6,  'Retouche des racines',
       'Une coloration ciblée pour harmoniser la repousse avec vos longueurs. Le choix de la teinte est défini avec la professionnelle.',
       'prestation-coloration.png', 45.00, TRUE, 1),
  (7,  'Manucure classique',
       'Mise en forme des ongles et soin des cuticules. Un entretien délicat pour des mains nettes et soignées.',
       'prestation-manucure.png', 25.00, TRUE, 2),
  (8,  'Pédicure esthétique',
       'Un soin de beauté des pieds avec entretien des ongles. Une pause agréable pour retrouver des pieds soignés.',
       'prestation-pedicure.png', 30.00, TRUE, 2),
  (9,  'Vernis semi-permanent',
       'Préparation des ongles et application d’une couleur de votre choix. Une finition brillante pour mettre vos mains en valeur.',
       'prestation-vernis.png', 30.00, TRUE, 2),
  (10, 'Soin capillaire hydratant',
       'Un soin adapté aux cheveux en manque de douceur. Il aide à retrouver des longueurs plus souples et faciles à coiffer.',
       'soin-capillaire.png', 35.00, TRUE, 3),
  (11, 'Soin hydrafacial',
       'Un soin du visage nettoyant et hydratant. Une parenthèse pour prendre soin de votre peau et raviver son éclat.',
       'prestation-hydrafacial.png', 60.00, TRUE, 3),
  (12, 'Massage du dos',
       'Un massage de bien-être ciblé sur le dos et les épaules. Un moment de détente pour relâcher les tensions du quotidien.',
       'massage-cabine.png', 35.00, TRUE, 4),
  (13, 'Maquillage naturel',
       'Un teint frais et un maquillage léger adapté à votre visage. Une mise en beauté discrète qui souligne vos traits.',
       'maquillage-naturel.png', 30.00, TRUE, 5),
  (14, 'Maquillage de soirée',
       'Un maquillage plus soutenu selon votre tenue et vos envies. Le regard et le teint sont travaillés pour votre occasion.',
       'maquillage-soiree.png', 45.00, TRUE, 5),
  (15, 'Épilation laser des aisselles',
       'Une séance ciblée sur les aisselles, précédée d’un échange avec la professionnelle pour vérifier si le soin vous convient.',
       'laser-aisselles.png', 45.00, TRUE, 3),
  (16, 'Épilation laser des demi-jambes',
       'Une séance sur la partie inférieure des jambes, avec un protocole adapté après vérification de votre peau et de votre pilosité.',
       'laser-demi-jambes.png', 80.00, TRUE, 3);

-- --------------------------------------------------
-- REALISER
-- Reprend exactement l'attribution de la page "Notre équipe" de la
-- maquette (attribut data-prestations de chaque professionnelle).
-- --------------------------------------------------

INSERT INTO REALISER (coiffeur_id, prestation_id) VALUES
  -- Sarah : coupe et brushings
  (1, 1), (1, 2), (1, 3),
  -- Inès : coiffures de soirée et coloration
  (2, 4), (2, 5), (2, 6),
  -- Maya : onglerie
  (3, 7), (3, 8), (3, 9),
  -- Amélie : soins et massage
  (4, 10), (4, 11), (4, 12),
  -- Leïla : épilation laser
  (5, 15), (5, 16),
  -- Julie : maquillage
  (6, 13), (6, 14);

-- --------------------------------------------------
-- RENDEZVOUS
-- Chaque ligne illustre un cas différent :
-- 1 et 2 confirmés à venir, 3 terminé, 4 annulé par le client.
-- --------------------------------------------------

INSERT INTO RENDEZVOUS
  (id, date_rendez_vous, heure_debut, prix_reserve, statut, date_creation, utilisateur_id, coiffeur_id, prestation_id)
VALUES
  (1, '2026-12-29', '10:00:00', 30.00, 'CONFIRME', '2026-12-20 09:12:00', 2, 1, 1),
  (2, '2026-12-30', '14:00:00', 60.00, 'CONFIRME', '2026-12-21 11:05:00', 3, 4, 11),
  (3, '2026-11-10', '11:00:00', 30.00, 'TERMINE',  '2026-11-02 15:30:00', 4, 1, 2),
  (4, '2026-12-05', '16:00:00', 25.00, 'ANNULE',   '2026-11-28 10:00:00', 5, 3, 7);
