<?php

require_once __DIR__ . '/../../modeles/Coiffeur.php';
require_once __DIR__ . '/../../modeles/Prestation.php';
require_once __DIR__ . '/../../modeles/Categorie.php';

/*
 * Contrôleur du formulaire "Ajouter un coiffeur".
 * Page réservée à l'administrateur (vérifié dans la vue).
 */
class AjouterCoiffeurControleur
{
    public function afficher()
    {
        $erreurs = [];
        $valeurs = ['nom' => '', 'prenom' => '', 'presentation' => '', 'estDisponible' => true, 'idsPrestations' => []];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            [$erreurs, $valeurs] = $this->traiterEnvoi();
        }

        return [
            'erreurs' => $erreurs,
            'valeurs' => $valeurs,
            'categories' => Categorie::listerToutes(),
            'prestations' => Prestation::listerDisponibles(null),
        ];
    }

    private function traiterEnvoi()
    {
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $presentation = trim($_POST['presentation'] ?? '');
        $estDisponible = ($_POST['est_disponible'] ?? '1') === '1';
        $idsPrestations = array_map('intval', $_POST['prestations'] ?? []);

        $valeurs = ['nom' => $nom, 'prenom' => $prenom, 'presentation' => $presentation, 'estDisponible' => $estDisponible, 'idsPrestations' => $idsPrestations];

        $erreurs = $this->validerChamps($nom, $prenom, $presentation);

        if (!empty($erreurs)) {
            return [$erreurs, $valeurs];
        }

        $nomPhoto = $this->enregistrerPhotoEnvoyee();

        $idCoiffeur = Coiffeur::creer($nom, $prenom, $nomPhoto, $presentation);
        Coiffeur::definirPrestationsRealisees($idCoiffeur, $idsPrestations);

        if (!$estDisponible) {
            Coiffeur::definirDisponibilite($idCoiffeur, false);
        }

        header('Location: coiffeurs.php?action=ajoutee');
        exit;
    }

    private function validerChamps(string $nom, string $prenom, string $presentation)
    {
        $erreurs = [];

        if ($nom === '') {
            $erreurs['nom'] = 'Le nom est obligatoire.';
        }

        if ($prenom === '') {
            $erreurs['prenom'] = 'Le prénom est obligatoire.';
        }

        if ($presentation === '') {
            $erreurs['presentation'] = 'La présentation est obligatoire.';
        }

        return $erreurs;
    }

    // La photo est facultative pour un coiffeur.
    private function enregistrerPhotoEnvoyee()
    {
        if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $extensionsAutorisees = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
        $type = mime_content_type($_FILES['photo']['tmp_name']);

        if (!isset($extensionsAutorisees[$type])) {
            return null;
        }

        if ($_FILES['photo']['size'] > 5 * 1024 * 1024) {
            return null;
        }

        $nomFichier = 'coiffeur-' . uniqid() . '.' . $extensionsAutorisees[$type];
        $destination = __DIR__ . '/../../assets/images/' . $nomFichier;

        move_uploaded_file($_FILES['photo']['tmp_name'], $destination);

        return $nomFichier;
    }
}
