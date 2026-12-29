<?php

require_once __DIR__ . '/../../modeles/Prestation.php';
require_once __DIR__ . '/../../modeles/Categorie.php';

/*
 * Contrôleur du formulaire "Ajouter une prestation".
 * Page réservée à l'administrateur (vérifié dans la vue).
 */
class AjouterPrestationControleur
{
    public function afficher()
    {
        $erreurs = [];
        $valeurs = ['nom' => '', 'description' => '', 'prix' => '', 'idCategorie' => null, 'estDisponible' => true];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            [$erreurs, $valeurs] = $this->traiterEnvoi();
        }

        return [
            'erreurs' => $erreurs,
            'valeurs' => $valeurs,
            'categories' => Categorie::listerToutes(),
        ];
    }

    private function traiterEnvoi()
    {
        $nom = trim($_POST['nom'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $prix = isset($_POST['prix']) ? (float) str_replace(',', '.', $_POST['prix']) : 0.0;
        $idCategorie = (int) ($_POST['id_categorie'] ?? 0);
        $estDisponible = ($_POST['est_disponible'] ?? '1') === '1';

        $valeurs = ['nom' => $nom, 'description' => $description, 'prix' => $_POST['prix'] ?? '', 'idCategorie' => $idCategorie, 'estDisponible' => $estDisponible];

        $erreurs = $this->validerChamps($nom, $description, $prix, $idCategorie);

        $nomPhoto = null;

        if (empty($erreurs)) {
            $nomPhoto = $this->enregistrerPhotoEnvoyee();

            if ($nomPhoto === null) {
                $erreurs['photo'] = 'La photo est obligatoire (JPG ou PNG, 5 Mo maximum).';
            }
        }

        if (!empty($erreurs)) {
            return [$erreurs, $valeurs];
        }

        $idPrestation = Prestation::creer($nom, $description, $nomPhoto, $prix, $idCategorie);

        if (!$estDisponible) {
            Prestation::definirDisponibilite($idPrestation, false);
        }

        header('Location: prestations.php?action=ajoutee');
        exit;
    }

    private function validerChamps(string $nom, string $description, float $prix, int $idCategorie)
    {
        $erreurs = [];

        if ($nom === '') {
            $erreurs['nom'] = 'Le nom de la prestation est obligatoire.';
        }

        if ($description === '') {
            $erreurs['description'] = 'La description est obligatoire.';
        }

        if ($prix <= 0) {
            $erreurs['prix'] = 'Le prix doit être strictement positif.';
        }

        if (Categorie::trouverParId($idCategorie) === null) {
            $erreurs['id_categorie'] = 'Choisissez une catégorie.';
        }

        return $erreurs;
    }

    // Déplace la photo envoyée vers le dossier des images du site, et
    // retourne son nouveau nom de fichier (ou null si elle est invalide).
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

        $nomFichier = 'prestation-' . uniqid() . '.' . $extensionsAutorisees[$type];
        $destination = __DIR__ . '/../../assets/images/' . $nomFichier;

        move_uploaded_file($_FILES['photo']['tmp_name'], $destination);

        return $nomFichier;
    }
}
