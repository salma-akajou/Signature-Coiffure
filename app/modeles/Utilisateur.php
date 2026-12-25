<?php

require_once __DIR__ . '/../config/connexion.php';

/*
 * Modèle de l'entité UTILISATEUR (clients et administrateur).
 * Les coiffeurs n'ont pas de compte : voir le modèle Coiffeur.
 */
class Utilisateur
{
    // Recherche un compte par son adresse e-mail (utilisé pour la connexion).
    public static function trouverParEmail(string $email)
    {
        global $pdo;

        $sql = "SELECT id, nom, prenom, email, telephone, mot_de_passe_hash, role
                FROM UTILISATEUR
                WHERE email = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);

        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

        return $utilisateur !== false ? $utilisateur : null;
    }

    // Vérifie si une adresse e-mail est déjà utilisée par un compte.
    public static function emailExiste(string $email)
    {
        global $pdo;

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM UTILISATEUR WHERE email = ?");
        $stmt->execute([$email]);

        return $stmt->fetchColumn() > 0;
    }

    // Même vérification, mais en ignorant le compte lui-même (pour
    // modifier son profil sans se bloquer sur sa propre adresse).
    public static function emailExistePourUnAutreCompte(string $email, int $id)
    {
        global $pdo;

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM UTILISATEUR WHERE email = ? AND id != ?");
        $stmt->execute([$email, $id]);

        return $stmt->fetchColumn() > 0;
    }

    public static function trouverParId(int $id)
    {
        global $pdo;

        $sql = "SELECT id, nom, prenom, email, telephone, mot_de_passe_hash, role
                FROM UTILISATEUR
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

        return $utilisateur !== false ? $utilisateur : null;
    }

    public static function modifierInfos(int $id, string $nom, string $prenom, string $email, string $telephone)
    {
        global $pdo;

        $stmt = $pdo->prepare(
            "UPDATE UTILISATEUR SET nom = ?, prenom = ?, email = ?, telephone = ? WHERE id = ?"
        );
        $stmt->execute([$nom, $prenom, $email, $telephone, $id]);
    }

    // Le nouveau mot de passe est haché avant d'être enregistré,
    // comme à l'inscription.
    public static function modifierMotDePasse(int $id, string $nouveauMotDePasse)
    {
        global $pdo;

        $motDePasseHache = password_hash($nouveauMotDePasse, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("UPDATE UTILISATEUR SET mot_de_passe_hash = ? WHERE id = ?");
        $stmt->execute([$motDePasseHache, $id]);
    }

    // Crée un compte client. Le mot de passe est haché avant d'être
    // enregistré : on ne stocke jamais un mot de passe en clair.
    public static function creerCompte(string $nom, string $prenom, string $email, string $telephone, string $motDePasse)
    {
        global $pdo;

        $motDePasseHache = password_hash($motDePasse, PASSWORD_DEFAULT);

        $sql = "INSERT INTO UTILISATEUR (nom, prenom, email, telephone, mot_de_passe_hash, role)
                VALUES (?, ?, ?, ?, ?, 'CLIENT')";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $prenom, $email, $telephone, $motDePasseHache]);

        return (int) $pdo->lastInsertId();
    }

    // Nombre de clients (hors administrateur), pour le tableau de bord.
    public static function compterClients()
    {
        global $pdo;

        $stmt = $pdo->query("SELECT COUNT(*) FROM UTILISATEUR WHERE role = 'CLIENT'");

        return (int) $stmt->fetchColumn();
    }

    // Recherche les clients (jamais l'administrateur) selon leur nom,
    // prénom ou e-mail, pour la page "Clients" de l'administration.
    public static function rechercherClients(string $recherche)
    {
        global $pdo;

        $sql = "SELECT id, nom, prenom, email, telephone, date_creation
                FROM UTILISATEUR
                WHERE role = 'CLIENT'";
        $parametres = [];

        if ($recherche !== '') {
            $sql .= " AND (CONCAT(prenom, ' ', nom) LIKE ? OR email LIKE ?)";
            $parametres[] = '%' . $recherche . '%';
            $parametres[] = '%' . $recherche . '%';
        }

        $sql .= ' ORDER BY date_creation DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametres);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
