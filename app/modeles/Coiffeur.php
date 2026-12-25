<?php

require_once __DIR__ . '/../config/connexion.php';

/*
 * Modèle de l'entité COIFFEUR.
 * Un coiffeur n'a pas de compte de connexion : seul l'administrateur
 * gère ces fiches.
 */
class Coiffeur
{
    // Tous les coiffeurs, disponibles ou non (utilisé côté administration).
    // "liee_rendez_vous" indique si le coiffeur ne peut pas être supprimé.
    public static function listerTous()
    {
        global $pdo;

        $sql = "SELECT id, nom, prenom, photo, presentation, est_disponible,
                       EXISTS(SELECT 1 FROM RENDEZVOUS r WHERE r.coiffeur_id = COIFFEUR.id) AS liee_rendez_vous
                FROM COIFFEUR
                ORDER BY nom, prenom";

        $stmt = $pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Tous les coiffeurs, avec leurs prestations réalisées, pour la page
    // "Professionnelles" de l'administration (liste et filtre). Triés
    // par id décroissant pour que la professionnelle ajoutée le plus
    // récemment apparaisse en premier dans le tableau.
    public static function listerTousAvecPrestations()
    {
        $coiffeurs = self::listerTous();
        usort($coiffeurs, fn ($a, $b) => $b['id'] <=> $a['id']);

        foreach ($coiffeurs as &$coiffeur) {
            $prestations = self::listerPrestationsRealisees((int) $coiffeur['id']);

            $coiffeur['idsPrestations'] = array_map(function ($p) {
                return (int) $p['id'];
            }, $prestations);

            $coiffeur['nomsPrestations'] = array_map(function ($p) {
                return $p['nom'];
            }, $prestations);
        }

        return $coiffeurs;
    }

    // Coiffeurs disponibles, pour la page publique "Notre équipe" et le
    // formulaire de réservation.
    public static function listerDisponibles()
    {
        global $pdo;

        $stmt = $pdo->query(
            'SELECT id, nom, prenom, photo, presentation
             FROM COIFFEUR
             WHERE est_disponible = TRUE
             ORDER BY nom, prenom'
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Coiffeurs disponibles avec la liste de leurs prestations, pour le
    // formulaire de réservation (le JS choisit la professionnelle selon
    // la prestation, sans redemander la page).
    public static function listerDisponiblesPourReservation()
    {
        $coiffeurs = self::listerDisponibles();

        foreach ($coiffeurs as &$coiffeur) {
            $coiffeur['prestations'] = self::listerIdsPrestationsRealisees((int) $coiffeur['id']);
        }

        return $coiffeurs;
    }

    // Nom de la catégorie de sa première prestation réalisée, utilisé
    // comme intitulé de métier (ex. "Coiffure", "Onglerie") sur les
    // pages publiques.
    public static function specialitePrincipale(int $id)
    {
        global $pdo;

        $sql = "SELECT c.nom
                FROM REALISER r
                JOIN PRESTATION p ON p.id = r.prestation_id
                JOIN CATEGORIE c ON c.id_categorie = p.id_categorie
                WHERE r.coiffeur_id = ?
                ORDER BY p.id
                LIMIT 1";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        $nom = $stmt->fetchColumn();

        return $nom !== false ? $nom : 'Professionnelle';
    }

    public static function trouverParId(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare('SELECT id, nom, prenom, photo, presentation, est_disponible FROM COIFFEUR WHERE id = ?');
        $stmt->execute([$id]);

        $coiffeur = $stmt->fetch(PDO::FETCH_ASSOC);

        return $coiffeur !== false ? $coiffeur : null;
    }

    // Vérifie qu'un coiffeur réalise bien une prestation donnée (règle
    // de gestion : le coiffeur choisi doit réaliser la prestation réservée).
    public static function realisePrestation(int $idCoiffeur, int $idPrestation)
    {
        global $pdo;

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM REALISER WHERE coiffeur_id = ? AND prestation_id = ?');
        $stmt->execute([$idCoiffeur, $idPrestation]);

        return $stmt->fetchColumn() > 0;
    }

    public static function creer(string $nom, string $prenom, ?string $photo, string $presentation)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'INSERT INTO COIFFEUR (nom, prenom, photo, presentation) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$nom, $prenom, $photo, $presentation]);

        return (int) $pdo->lastInsertId();
    }

    public static function modifier(int $id, string $nom, string $prenom, ?string $photo, string $presentation)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            'UPDATE COIFFEUR SET nom = ?, prenom = ?, photo = ?, presentation = ? WHERE id = ?'
        );
        $stmt->execute([$nom, $prenom, $photo, $presentation, $id]);
    }

    public static function definirDisponibilite(int $id, bool $estDisponible)
    {
        global $pdo;

        $stmt = $pdo->prepare('UPDATE COIFFEUR SET est_disponible = ? WHERE id = ?');
        $stmt->execute([$estDisponible, $id]);
    }

    // Un coiffeur ne peut être supprimé que s'il n'est lié à aucun
    // rendez-vous (contrainte ON DELETE RESTRICT en base, vérifiée ici
    // pour afficher un message clair plutôt qu'une erreur SQL).
    public static function estLieAUnRendezVous(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM RENDEZVOUS WHERE coiffeur_id = ?');
        $stmt->execute([$id]);

        return $stmt->fetchColumn() > 0;
    }

    // Les lignes de REALISER liées à ce coiffeur disparaissent automatiquement
    // (ON DELETE CASCADE, voir script_creation.sql).
    public static function supprimer(int $id)
    {
        global $pdo;

        $pdo->prepare('DELETE FROM COIFFEUR WHERE id = ?')->execute([$id]);
    }

    // Remplace la liste des prestations réalisées par ce coiffeur.
    public static function definirPrestationsRealisees(int $idCoiffeur, array $idsPrestations)
    {
        global $pdo;

        $pdo->prepare('DELETE FROM REALISER WHERE coiffeur_id = ?')->execute([$idCoiffeur]);

        $stmt = $pdo->prepare('INSERT INTO REALISER (coiffeur_id, prestation_id) VALUES (?, ?)');

        foreach ($idsPrestations as $idPrestation) {
            $stmt->execute([$idCoiffeur, (int) $idPrestation]);
        }
    }

    // Prestations réalisées par ce coiffeur (identifiant et nom), pour
    // les pages publiques "Notre équipe" et le filtre par prestation.
    public static function listerPrestationsRealisees(int $idCoiffeur)
    {
        global $pdo;

        $sql = "SELECT p.id, p.nom
                FROM PRESTATION p
                JOIN REALISER r ON r.prestation_id = p.id
                WHERE r.coiffeur_id = ?
                ORDER BY p.id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idCoiffeur]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Identifiants des prestations réalisées par ce coiffeur, pour
    // pré-cocher les cases du formulaire de modification.
    public static function listerIdsPrestationsRealisees(int $idCoiffeur)
    {
        global $pdo;

        $stmt = $pdo->prepare('SELECT prestation_id FROM REALISER WHERE coiffeur_id = ?');
        $stmt->execute([$idCoiffeur]);

        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }
}
