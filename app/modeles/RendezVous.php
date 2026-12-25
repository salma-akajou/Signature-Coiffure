<?php

require_once __DIR__ . '/../config/connexion.php';

/*
 * Modèle de l'entité RENDEZVOUS.
 * Centralise la vérification des créneaux (ouverture, horaires,
 * disponibilité) et les règles de gestion des réservations.
 */
class RendezVous
{
    // Créneaux proposés par le salon : 10 h à 20 h, par heure.
    public static function creneauxAutorises()
    {
        $creneaux = [];

        for ($heure = 10; $heure <= 20; $heure++) {
            $creneaux[] = sprintf('%02d:00', $heure);
        }

        return $creneaux;
    }

    // Le salon est ouvert du lundi (1) au samedi (6) ; fermé le dimanche (7).
    public static function estJourOuverture(string $date)
    {
        return (int) date('N', strtotime($date)) !== 7;
    }

    public static function estCreneauAutorise(string $heure)
    {
        return in_array($heure, self::creneauxAutorises(), true);
    }

    // Un créneau ne peut pas être dans le passé.
    public static function estDansLePasse(string $date, string $heure)
    {
        return strtotime("$date $heure") < time();
    }

    // Tous les créneaux déjà pris (à venir), pour que le formulaire de
    // réservation sache quelles heures griser sans redemander la page.
    public static function listerCreneauxReservesAVenir()
    {
        global $pdo;

        $sql = "SELECT coiffeur_id, date_rendez_vous, heure_debut FROM RENDEZVOUS
                WHERE statut != 'ANNULE' AND date_rendez_vous >= CURDATE()";

        $stmt = $pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Vérifie qu'un coiffeur est libre à ce créneau (aucun rendez-vous
    // CONFIRME ou TERMINE à la même date et à la même heure).
    public static function coiffeurEstLibre(int $idCoiffeur, string $date, string $heure, ?int $idExclu = null)
    {
        global $pdo;

        $sql = "SELECT COUNT(*) FROM RENDEZVOUS
                WHERE coiffeur_id = ? AND date_rendez_vous = ? AND heure_debut = ?
                AND statut != 'ANNULE'";
        $parametres = [$idCoiffeur, $date, $heure];

        if ($idExclu !== null) {
            $sql .= ' AND id != ?';
            $parametres[] = $idExclu;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametres);

        return $stmt->fetchColumn() == 0;
    }

    // Même vérification côté client : un même client ne peut pas avoir
    // deux rendez-vous non annulés au même moment.
    public static function clientEstLibre(int $idUtilisateur, string $date, string $heure, ?int $idExclu = null)
    {
        global $pdo;

        $sql = "SELECT COUNT(*) FROM RENDEZVOUS
                WHERE utilisateur_id = ? AND date_rendez_vous = ? AND heure_debut = ?
                AND statut != 'ANNULE'";
        $parametres = [$idUtilisateur, $date, $heure];

        if ($idExclu !== null) {
            $sql .= ' AND id != ?';
            $parametres[] = $idExclu;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametres);

        return $stmt->fetchColumn() == 0;
    }

    // Crée le rendez-vous. Le statut initial est toujours CONFIRME, et
    // le prix réservé est celui de la prestation au moment de la réservation.
    public static function creer(int $idUtilisateur, int $idCoiffeur, int $idPrestation, string $date, string $heure, float $prixReserve)
    {
        global $pdo;

        $sql = "INSERT INTO RENDEZVOUS
                    (date_rendez_vous, heure_debut, prix_reserve, statut, utilisateur_id, coiffeur_id, prestation_id)
                VALUES (?, ?, ?, 'CONFIRME', ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$date, $heure, $prixReserve, $idUtilisateur, $idCoiffeur, $idPrestation]);

        return (int) $pdo->lastInsertId();
    }

    // Rendez-vous d'un client, les plus proches d'abord, pour "Mes rendez-vous".
    public static function listerParUtilisateur(int $idUtilisateur)
    {
        global $pdo;

        $sql = "SELECT
                    r.id, r.date_rendez_vous, r.heure_debut, r.prix_reserve, r.statut,
                    p.nom AS prestation, p.photo AS prestation_photo, cat.nom AS categorie,
                    c.nom AS coiffeur_nom, c.prenom AS coiffeur_prenom
                FROM RENDEZVOUS r
                JOIN PRESTATION p ON p.id = r.prestation_id
                JOIN CATEGORIE cat ON cat.id_categorie = p.id_categorie
                JOIN COIFFEUR c ON c.id = r.coiffeur_id
                WHERE r.utilisateur_id = ?
                ORDER BY r.date_rendez_vous DESC, r.heure_debut DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idUtilisateur]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Un rendez-vous appartenant à ce client (pour le détail / l'annulation).
    public static function trouverParIdEtUtilisateur(int $id, int $idUtilisateur)
    {
        global $pdo;

        $sql = "SELECT
                    r.id, r.date_rendez_vous, r.heure_debut, r.prix_reserve, r.statut, r.date_creation,
                    p.nom AS prestation, p.description AS prestation_description, p.photo AS prestation_photo,
                    cat.nom AS categorie, c.nom AS coiffeur_nom, c.prenom AS coiffeur_prenom,
                    u.telephone AS client_telephone
                FROM RENDEZVOUS r
                JOIN PRESTATION p ON p.id = r.prestation_id
                JOIN CATEGORIE cat ON cat.id_categorie = p.id_categorie
                JOIN COIFFEUR c ON c.id = r.coiffeur_id
                JOIN UTILISATEUR u ON u.id = r.utilisateur_id
                WHERE r.id = ? AND r.utilisateur_id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id, $idUtilisateur]);

        $rendezVous = $stmt->fetch(PDO::FETCH_ASSOC);

        return $rendezVous !== false ? $rendezVous : null;
    }

    // Annule un rendez-vous, seulement s'il est CONFIRME, appartient bien
    // à ce client, et n'a pas encore commencé.
    public static function annulerSiAutorise(int $id, int $idUtilisateur)
    {
        global $pdo;

        $sql = "UPDATE RENDEZVOUS SET statut = 'ANNULE'
                WHERE id = ? AND utilisateur_id = ? AND statut = 'CONFIRME'
                AND TIMESTAMP(date_rendez_vous, heure_debut) > NOW()";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id, $idUtilisateur]);

        return $stmt->rowCount() > 0;
    }

    // Recherche pour le planning de l'administration, avec filtres.
    public static function rechercherPourAdmin(string $recherche, ?int $idCoiffeur, string $statut, ?string $date)
    {
        global $pdo;

        $sql = "SELECT
                    r.id, r.date_rendez_vous, r.heure_debut, r.prix_reserve, r.statut,
                    p.nom AS prestation, c.id AS coiffeur_id, c.nom AS coiffeur_nom, c.prenom AS coiffeur_prenom,
                    u.nom AS client_nom, u.prenom AS client_prenom
                FROM RENDEZVOUS r
                JOIN PRESTATION p ON p.id = r.prestation_id
                JOIN COIFFEUR c ON c.id = r.coiffeur_id
                JOIN UTILISATEUR u ON u.id = r.utilisateur_id
                WHERE 1 = 1";
        $parametres = [];

        if ($recherche !== '') {
            $sql .= " AND (CONCAT(u.prenom, ' ', u.nom) LIKE ? OR p.nom LIKE ?)";
            $parametres[] = '%' . $recherche . '%';
            $parametres[] = '%' . $recherche . '%';
        }

        if ($idCoiffeur !== null) {
            $sql .= ' AND c.id = ?';
            $parametres[] = $idCoiffeur;
        }

        if ($statut !== '') {
            $sql .= ' AND r.statut = ?';
            $parametres[] = $statut;
        }

        if ($date !== null) {
            $sql .= ' AND r.date_rendez_vous = ?';
            $parametres[] = $date;
        }

        // Le rendez-vous ajouté ou modifié le plus récemment apparaît en
        // premier, quelle que soit sa date de rendez-vous.
        $sql .= ' ORDER BY r.date_modification DESC, r.id DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametres);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouverParIdPourAdmin(int $id)
    {
        global $pdo;

        $sql = "SELECT
                    r.id, r.date_rendez_vous, r.heure_debut, r.prix_reserve, r.statut, r.date_creation,
                    p.id AS prestation_id, p.nom AS prestation, p.description AS prestation_description, p.photo AS prestation_photo,
                    cat.nom AS categorie,
                    c.id AS coiffeur_id, c.nom AS coiffeur_nom, c.prenom AS coiffeur_prenom,
                    u.id AS client_id, u.nom AS client_nom, u.prenom AS client_prenom, u.telephone AS client_telephone, u.email AS client_email
                FROM RENDEZVOUS r
                JOIN PRESTATION p ON p.id = r.prestation_id
                JOIN CATEGORIE cat ON cat.id_categorie = p.id_categorie
                JOIN COIFFEUR c ON c.id = r.coiffeur_id
                JOIN UTILISATEUR u ON u.id = r.utilisateur_id
                WHERE r.id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        $rendezVous = $stmt->fetch(PDO::FETCH_ASSOC);

        return $rendezVous !== false ? $rendezVous : null;
    }

    // Rendez-vous créé directement par l'administration (reçu par
    // téléphone ou sur place) : mêmes règles qu'une réservation en ligne.
    public static function creerParAdmin(int $idUtilisateur, int $idCoiffeur, int $idPrestation, string $date, string $heure, float $prixReserve)
    {
        return self::creer($idUtilisateur, $idCoiffeur, $idPrestation, $date, $heure, $prixReserve);
    }

    // Met à jour un rendez-vous existant, y compris son statut
    // (action administrateur, depuis la page "Modifier un rendez-vous").
    public static function modifierParAdmin(int $id, int $idUtilisateur, int $idCoiffeur, int $idPrestation, string $date, string $heure, float $prixReserve, string $statut)
    {
        global $pdo;

        $sql = "UPDATE RENDEZVOUS
                SET utilisateur_id = ?, coiffeur_id = ?, prestation_id = ?,
                    date_rendez_vous = ?, heure_debut = ?, prix_reserve = ?, statut = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idUtilisateur, $idCoiffeur, $idPrestation, $date, $heure, $prixReserve, $statut, $id]);
    }

    // Rendez-vous du jour, pour le tableau de bord administrateur.
    public static function listerDuJour()
    {
        global $pdo;

        $sql = "SELECT
                    r.id, r.heure_debut, r.statut,
                    p.nom AS prestation,
                    c.nom AS coiffeur_nom, c.prenom AS coiffeur_prenom,
                    u.nom AS client_nom, u.prenom AS client_prenom
                FROM RENDEZVOUS r
                JOIN PRESTATION p ON p.id = r.prestation_id
                JOIN COIFFEUR c ON c.id = r.coiffeur_id
                JOIN UTILISATEUR u ON u.id = r.utilisateur_id
                WHERE r.date_rendez_vous = CURDATE()
                ORDER BY r.heure_debut ASC";

        $stmt = $pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Nombre de rendez-vous confirmés à venir, pour le tableau de bord.
    public static function compterConfirmesAVenir()
    {
        global $pdo;

        $sql = "SELECT COUNT(*) FROM RENDEZVOUS
                WHERE statut = 'CONFIRME' AND TIMESTAMP(date_rendez_vous, heure_debut) >= NOW()";

        $stmt = $pdo->query($sql);

        return (int) $stmt->fetchColumn();
    }
}
