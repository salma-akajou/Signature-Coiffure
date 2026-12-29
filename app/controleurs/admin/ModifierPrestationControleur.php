<?php

require_once __DIR__ . '/../../modeles/Prestation.php';
require_once __DIR__ . '/../../modeles/Categorie.php';

/*
 * Contrôleur du formulaire "Modifier une prestation".
 * Page réservée à l'administrateur (vérifié dans la vue).
 * Lit l'id dans l'URL (?id=...).
 */
class ModifierPrestationControleur
{
    public function afficher()
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);
        $prestation = Prestation::trouverParId($id);

        $erreurs = [];

        if ($prestation !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $erreurs = $this->traiterEnvoi($id, $prestation);

            if (empty($erreurs)) {
                $prestation = Prestation::trouverParId($id);
            }
        }

        return [
            'prestation' => $prestation,
            'categories' => Categorie::listerToutes(),
            'erreurs' => $erreurs,
        ];
    }

    private function traiterEnvoi(int $id, array $prestationActuelle)
    {
        $nom = trim($_POST['nom'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $prix = isset($_POST['prix']) ? (float) str_replace(',', '.', $_POST['prix']) : 0.0;
        $idCategorie = (int) ($_POST['id_categorie'] ?? 0);
        $estDisponible = ($_POST['est_disponible'] ?? '1') === '1';

        $erreurs = $this->validerChamps($nom, $description, $prix, $idCategorie);

        if (!empty($erreurs)) {
            return $erreurs;
        }

        // La photo est facultative à la modification : si rien n'est
        // envoyé, on garde la photo actuelle.
        $nomPhoto = $this->enregistrerPhotoEnvoyee() ?? $prestationActuelle['photo'];

        Prestation::modifier($id, $nom, $description, $nomPhoto, $prix, $idCategorie);
        Prestation::definirDisponibilite($id, $estDisponible);

        header('Location: prestations.php?action=modifiee');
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
