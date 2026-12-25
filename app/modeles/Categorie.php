<?php

require_once __DIR__ . '/../config/connexion.php';

/*
 * Modèle de l'entité CATEGORIE.
 * Classe les prestations (Coiffure, Onglerie, Soins, Bien-être, Maquillage).
 */
class Categorie
{
    public static function listerToutes()
    {
        global $pdo;

        $stmt = $pdo->query('SELECT id_categorie, nom, description FROM CATEGORIE ORDER BY nom');

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Les catégories avec le nombre de prestations associées à chacune,
    // pour la page "Catégories" de l'administration. Triées par id
    // décroissant pour que la catégorie ajoutée le plus récemment
    // apparaisse en premier dans le tableau.
    public static function listerToutesAvecNombrePrestations()
    {
        global $pdo;

        $sql = "SELECT c.id_categorie, c.nom, c.description, COUNT(p.id) AS nombre_prestations
                FROM CATEGORIE c
                LEFT JOIN PRESTATION p ON p.id_categorie = c.id_categorie
                GROUP BY c.id_categorie, c.nom, c.description
                ORDER BY c.id_categorie DESC";

        $stmt = $pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouverParId(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare('SELECT id_categorie, nom, description FROM CATEGORIE WHERE id_categorie = ?');
        $stmt->execute([$id]);

        $categorie = $stmt->fetch(PDO::FETCH_ASSOC);

        return $categorie !== false ? $categorie : null;
    }

    public static function nomExiste(string $nom)
    {
        global $pdo;

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM CATEGORIE WHERE nom = ?');
        $stmt->execute([$nom]);

        return $stmt->fetchColumn() > 0;
    }

    public static function nomExistePourUneAutreCategorie(string $nom, int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM CATEGORIE WHERE nom = ? AND id_categorie != ?');
        $stmt->execute([$nom, $id]);

        return $stmt->fetchColumn() > 0;
    }

    public static function creer(string $nom, ?string $description)
    {
        global $pdo;

        $stmt = $pdo->prepare('INSERT INTO CATEGORIE (nom, description) VALUES (?, ?)');
        $stmt->execute([$nom, $description]);

        return (int) $pdo->lastInsertId();
    }

    public static function modifier(int $id, string $nom, ?string $description)
    {
        global $pdo;

        $stmt = $pdo->prepare('UPDATE CATEGORIE SET nom = ?, description = ? WHERE id_categorie = ?');
        $stmt->execute([$nom, $description, $id]);
    }

    // Une catégorie ne peut être supprimée que si elle n'est associée
    // à aucune prestation (contrainte ON DELETE RESTRICT en base,
    // vérifiée ici pour afficher un message clair plutôt qu'une erreur SQL).
    public static function estUtiliseeParUnePrestation(int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM PRESTATION WHERE id_categorie = ?');
        $stmt->execute([$id]);

        return $stmt->fetchColumn() > 0;
    }

    public static function supprimer(int $id)
    {
        global $pdo;

        $pdo->prepare('DELETE FROM CATEGORIE WHERE id_categorie = ?')->execute([$id]);
    }
}
