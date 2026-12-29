<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';

/*
 * Contrôleur de la page "Mon profil".
 * Page réservée aux clientes/clients connectés (vérifié dans la vue).
 * Deux formulaires indépendants sur la même page : les informations
 * (nom, prénom, e-mail, téléphone) et le mot de passe. Un champ caché
 * "formulaire" permet de savoir lequel a été envoyé.
 */
class ProfilControleur
{
    public function afficher()
    {
        $idUtilisateur = (int) $_SESSION['utilisateur_id'];

        $erreursInfos = [];
        $erreursMotDePasse = [];
        $succesInfos = false;
        $succesMotDePasse = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formulaire = $_POST['formulaire'] ?? '';

            if ($formulaire === 'infos') {
                $erreursInfos = $this->traiterInfos($idUtilisateur);
                $succesInfos = empty($erreursInfos);
            } elseif ($formulaire === 'mot_de_passe') {
                $erreursMotDePasse = $this->traiterMotDePasse($idUtilisateur);
                $succesMotDePasse = empty($erreursMotDePasse);
            }
        }

        return [
            'utilisateur' => Utilisateur::trouverParId($idUtilisateur),
            'erreursInfos' => $erreursInfos,
            'erreursMotDePasse' => $erreursMotDePasse,
            'succesInfos' => $succesInfos,
            'succesMotDePasse' => $succesMotDePasse,
        ];
    }

    private function traiterInfos(int $idUtilisateur)
    {
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');

        $erreurs = [];

        if ($nom === '') {
            $erreurs['nom'] = 'Le nom est obligatoire.';
        }

        if ($prenom === '') {
            $erreurs['prenom'] = 'Le prénom est obligatoire.';
        }

        if ($telephone === '') {
            $erreurs['telephone'] = 'Le téléphone est obligatoire.';
        }

        if ($email === '') {
            $erreurs['email'] = 'L’adresse e-mail est obligatoire.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = 'L’adresse e-mail n’est pas valide.';
        } elseif (Utilisateur::emailExistePourUnAutreCompte($email, $idUtilisateur)) {
            $erreurs['email'] = 'Un autre compte utilise déjà cette adresse e-mail.';
        }

        if (empty($erreurs)) {
            Utilisateur::modifierInfos($idUtilisateur, $nom, $prenom, $email, $telephone);

            // Le prénom affiché dans la navbar doit être à jour tout de suite.
            $_SESSION['utilisateur_prenom'] = $prenom;
        }

        return $erreurs;
    }

    private function traiterMotDePasse(int $idUtilisateur)
    {
        $motDePasseActuel = $_POST['mot_de_passe_actuel'] ?? '';
        $nouveauMotDePasse = $_POST['nouveau_mot_de_passe'] ?? '';
        $confirmation = $_POST['confirmation'] ?? '';

        $utilisateur = Utilisateur::trouverParId($idUtilisateur);

        $erreurs = [];

        if ($motDePasseActuel === '') {
            $erreurs['mot_de_passe_actuel'] = 'Le mot de passe actuel est obligatoire.';
        } elseif (!password_verify($motDePasseActuel, $utilisateur['mot_de_passe_hash'])) {
            $erreurs['mot_de_passe_actuel'] = 'Le mot de passe actuel est incorrect.';
        }

        if ($nouveauMotDePasse === '') {
            $erreurs['nouveau_mot_de_passe'] = 'Le nouveau mot de passe est obligatoire.';
        } elseif (strlen($nouveauMotDePasse) < 8) {
            $erreurs['nouveau_mot_de_passe'] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
        }

        if ($confirmation === '') {
            $erreurs['confirmation'] = 'La confirmation du mot de passe est obligatoire.';
        } elseif ($nouveauMotDePasse !== '' && $nouveauMotDePasse !== $confirmation) {
            $erreurs['confirmation'] = 'Les mots de passe ne correspondent pas.';
        }

        if (empty($erreurs)) {
            Utilisateur::modifierMotDePasse($idUtilisateur, $nouveauMotDePasse);
        }

        return $erreurs;
    }
}
