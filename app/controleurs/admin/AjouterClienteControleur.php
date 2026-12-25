<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';

/*
 * Contrôleur de l'ajout d'une cliente par l'administration
 * (compte créé pour une cliente reçue au salon ou par téléphone).
 */
class AjouterClienteControleur
{
    public function afficher()
    {
        $erreurs = [];
        $valeurs = ['nom' => '', 'prenom' => '', 'email' => '', 'telephone' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telephone = trim($_POST['telephone'] ?? '');
            $motDePasse = $_POST['mot_de_passe'] ?? '';
            $confirmation = $_POST['confirmation'] ?? '';
            $retour = $_POST['retour'] ?? '';

            $valeurs = ['nom' => $nom, 'prenom' => $prenom, 'email' => $email, 'telephone' => $telephone];

            if ($nom === '' || $prenom === '' || $telephone === '') {
                $erreurs[] = 'Le nom, le prénom et le téléphone sont obligatoires.';
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erreurs[] = 'L’adresse e-mail n’est pas valide.';
            } elseif (Utilisateur::emailExiste($email)) {
                $erreurs[] = 'Un compte existe déjà avec cette adresse e-mail.';
            }

            if (strlen($motDePasse) < 8) {
                $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';
            } elseif ($motDePasse !== $confirmation) {
                $erreurs[] = 'Les mots de passe ne correspondent pas.';
            }

            if (empty($erreurs)) {
                Utilisateur::creerCompte($nom, $prenom, $email, $telephone, $motDePasse);

                $pageRetour = $retour === 'rendez-vous' ? 'ajouter-rendez-vous.php' : 'clients.php';
                header('Location: ' . $pageRetour . '?action=cliente-ajoutee');
                exit;
            }
        }

        return [
            'erreurs' => $erreurs,
            'valeurs' => $valeurs,
            'retour' => $_GET['retour'] ?? $_POST['retour'] ?? '',
        ];
    }
}
