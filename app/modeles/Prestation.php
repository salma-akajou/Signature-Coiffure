<?php

require_once __DIR__ . '/../config/connexion.php';

/*
 * Modèle de l'entité PRESTATION.
 */
class Prestation
{
    // Prestations disponibles, avec leur catégorie, pour le catalogue public.
    // Filtrable par catégorie (id_categorie = null pour tout afficher).
    public static function listerDisponibles(?int $idCategorie)
    {
        global $pdo;

        $sql = "SELECT p.id, p.nom, p.description, p.photo, p.prix, c.id_categorie, c.nom AS categorie
                FROM PRESTATION p
                JOIN CATEGORIE c ON c.id_categorie = p.id_categorie
                WHERE p.est_disponible = TRUE";
        $parametres = [];

        if ($idCategorie !== null) {
            $sql .= ' AND p.id_categorie = ?';
            $parametres[] = $idCategorie;
        }

        // Trié par identifiant (ordre du catalogue de la maquette),
        // pas par nom de catégorie : sinon "Bien-être" passerait
        // avant "Coiffure".
        $sql .= ' ORDER BY p.id';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametres);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Plusieurs prestations par identifiant, renvoyées dans le même ordre
    // que la liste d'identifiants fournie (utilisé par la vitrine de la
    // page d'accueil, pour respecter l'ordre fixé par la maquette).
    public static function listerParIds(array $ids)
    {
        $prestations = [];

        foreach ($ids as $id) {
            $prestation = self::trouverParId((int) $id);

            if ($prestation !== null) {
                $prestations[] = $prestation;
            }
        }

        return $prestations;
    }

    // Toutes les prestations, disponibles ou non (utilisé côté administration).
    // "liee_rendez_vous" indique si la prestation ne peut pas être supprimée.
    public static function rechercherPourAdmin(string $recherche, ?int $idCategorie)
    {
        global $pdo;

        $sql = "SELECT p.id, p.nom, p.description, p.photo, p.prix, p.est_disponible, c.id_categorie, c.nom AS categorie,
                       EXISTS(SELECT 1 FROM RENDEZVOUS r WHERE r.prestation_id = p.id) AS liee_rendez_vous
                FROM PRESTATION p
                JOIN CATEGORIE c ON c.id_categorie = p.id_categorie
                WHERE 1 = 1";
        $parametres = [];

        if ($recherche !== '') {
            $sql .= ' AND p.nom LIKE ?';
            $parametres[] = '%' . $recherche . '%';
        }

        if ($idCategorie !== null) {
            $sql .= ' AND p.id_categorie = ?';
            $parametres[] = $idCategorie;
        }

        // Triées par id décroissant pour que la prestation ajoutée
        // le plus récemment apparaisse en premier dans le tableau.
        $sql .= ' ORDER BY p.id DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametres);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouverParId(int $id)
    {
        global $pdo;

        $sql = "SELECT p.id, p.nom, p.description, p.photo, p.prix, p.est_disponible, c.id_categorie, c.nom AS categorie
                FROM PRESTATION p
                JOIN CATEGORIE c ON c.id_categorie = p.id_categorie
                WHERE p.id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        $prestation = $stmt->fetch(PDO::FETCH_ASSOC);

        return $prestation !== false ? $prestation : null;
    }

    // Seules les prestations disponibles peuvent être réservées.
    public static function trouverDisponibleParId(int $id)
    {
        global $pdo;

        $sql = "SELECT id, nom, description, photo, prix, id_categorie
                FROM PRESTATION
                WHERE id = ? AND est_disponible = TRUE";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        $prestation = $stmt->fetch(PDO::FETCH_ASSOC);

        return $prestation !== false ? $prestation : null;
    }

    public static function creer(string $nom, string $description, string $photo, float $prix, int $idCategorie)
    {
        global $pdo;

        $sql = "INSERT INTO PRESTATION (nom, description, photo, prix, id_categorie)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $description, $photo, $prix, $idCategorie]);

        return (int) $pdo->lastInsertId();
    }

    public static function modifier(int $id, string $nom, string $description, string $photo, float $prix, int $idCategorie)
    {
        global $pdo;

        $sql = "UPDATE PRESTATION SET nom = ?, description = ?, photo = ?, prix = ?, id_categorie = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $description, $photo, $prix, $idCategorie, $id]);
    }

    public static function definirDisponibilite(int $id, bool $estDisponible)
    {
        global $pdo;

        $stmt = $pdo->prepare('UPDATE PRESTATION SET est_disponible = ? WHERE id = ?');
        $stmt->execute([$estDisponible, $id]);
    }

    // Une prestation ne peut être supprimée que si elle n'est associée
    // à aucun rendez-vous (contrainte ON DELETE RESTRICT en base,
    // vérifiée ici pour afficher un message clair plutôt qu'une erreur SQL).
    public static function estUtiliseeParUnRendezVous(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM RENDEZVOUS WHERE prestation_id = ?');
        $stmt->execute([$id]);

        return $stmt->fetchColumn() > 0;
    }

    public static function supprimer(int $id)
    {
        global $pdo;

        $pdo->prepare('DELETE FROM PRESTATION WHERE id = ?')->execute([$id]);
    }

    public static function compterDisponibles()
    {
        global $pdo;

        $stmt = $pdo->query('SELECT COUNT(*) FROM PRESTATION WHERE est_disponible = TRUE');

        return (int) $stmt->fetchColumn();
    }
}
