<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';

/*
 * Contrôleur de l'inscription.
 * Affiche le formulaire, et traite son envoi (méthode POST) :
 * validation des champs, création du compte, puis connexion
 * automatique et redirection vers l'accueil.
 */
class InscriptionControleur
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

            // On garde les valeurs saisies pour réafficher le formulaire
            // en cas d'erreur (sauf les mots de passe, jamais renvoyés).
            $valeurs = ['nom' => $nom, 'prenom' => $prenom, 'email' => $email, 'telephone' => $telephone];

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
            } elseif (Utilisateur::emailExiste($email)) {
                $erreurs['email'] = 'Un compte existe déjà avec cette adresse e-mail.';
            }

            if ($motDePasse === '') {
                $erreurs['mot_de_passe'] = 'Le mot de passe est obligatoire.';
            } elseif (strlen($motDePasse) < 8) {
                $erreurs['mot_de_passe'] = 'Le mot de passe doit contenir au moins 8 caractères.';
            }

            if ($confirmation === '') {
                $erreurs['confirmation'] = 'La confirmation du mot de passe est obligatoire.';
            } elseif ($motDePasse !== '' && $motDePasse !== $confirmation) {
                $erreurs['confirmation'] = 'Les mots de passe ne correspondent pas.';
            }

            if (empty($erreurs)) {
                $idUtilisateur = Utilisateur::creerCompte($nom, $prenom, $email, $telephone, $motDePasse);

                // Connexion automatique : pas besoin de ressaisir
                // son mot de passe juste après avoir créé le compte.
                $_SESSION['utilisateur_id'] = $idUtilisateur;
                $_SESSION['utilisateur_prenom'] = $prenom;
                $_SESSION['utilisateur_role'] = 'CLIENT';
                session_regenerate_id(true);

                header('Location: accueil.php?bienvenue=1');
                exit;
            }
        }

        return [
            'erreurs' => $erreurs,
            'valeurs' => $valeurs,
        ];
    }
}
