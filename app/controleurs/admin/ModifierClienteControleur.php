<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';

/*
 * Contrôleur du formulaire "Modifier une cliente" de l'administration.
 * Lit l'id dans l'URL (?id=...). Ne modifie que les coordonnées :
 * le mot de passe reste géré par la cliente elle-même, depuis son profil.
 */
class ModifierClienteControleur
{
    public function afficher()
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);
        $client = Utilisateur::trouverParId($id);

        if ($client !== null && $client['role'] !== 'CLIENT') {
            $client = null;
        }

        $erreurs = [];

        if ($client !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $erreurs = $this->traiterEnvoi($id);

            if (empty($erreurs)) {
                $client = Utilisateur::trouverParId($id);
            }
        }

        return [
            'client' => $client,
            'erreurs' => $erreurs,
        ];
    }

    private function traiterEnvoi(int $id)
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
        } elseif (Utilisateur::emailExistePourUnAutreCompte($email, $id)) {
            $erreurs['email'] = 'Un autre compte utilise déjà cette adresse e-mail.';
        }

        if (!empty($erreurs)) {
            return $erreurs;
        }

        Utilisateur::modifierInfos($id, $nom, $prenom, $email, $telephone);

        header('Location: clients.php?action=cliente-modifiee');
        exit;
    }
}
