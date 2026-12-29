<?php

require_once __DIR__ . '/../../modeles/Coiffeur.php';
require_once __DIR__ . '/../../modeles/Prestation.php';
require_once __DIR__ . '/../../modeles/Categorie.php';

/*
 * Contrôleur du formulaire "Modifier un coiffeur".
 * Page réservée à l'administrateur (vérifié dans la vue).
 * Lit l'id dans l'URL (?id=...).
 */
class ModifierCoiffeurControleur
{
    public function afficher()
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);
        $coiffeur = Coiffeur::trouverParId($id);

        $erreurs = [];
        $idsPrestationsRealisees = $coiffeur !== null ? Coiffeur::listerIdsPrestationsRealisees($id) : [];

        if ($coiffeur !== null && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $erreurs = $this->traiterEnvoi($id, $coiffeur);

            if (empty($erreurs)) {
                $coiffeur = Coiffeur::trouverParId($id);
                $idsPrestationsRealisees = Coiffeur::listerIdsPrestationsRealisees($id);
            }
        }

        return [
            'coiffeur' => $coiffeur,
            'categories' => Categorie::listerToutes(),
            'prestations' => Prestation::listerDisponibles(null),
            'idsPrestationsRealisees' => $idsPrestationsRealisees,
            'erreurs' => $erreurs,
        ];
    }

    private function traiterEnvoi(int $id, array $coiffeurActuel)
    {
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $presentation = trim($_POST['presentation'] ?? '');
        $estDisponible = ($_POST['est_disponible'] ?? '1') === '1';
        $idsPrestations = array_map('intval', $_POST['prestations'] ?? []);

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

        if (!empty($erreurs)) {
            return $erreurs;
        }

        // La photo est facultative à la modification : si rien n'est
        // envoyé, on garde la photo actuelle.
        $nomPhoto = $this->enregistrerPhotoEnvoyee() ?? $coiffeurActuel['photo'];

        Coiffeur::modifier($id, $nom, $prenom, $nomPhoto, $presentation);
        Coiffeur::definirPrestationsRealisees($id, $idsPrestations);
        Coiffeur::definirDisponibilite($id, $estDisponible);

        header('Location: coiffeurs.php?action=modifiee');
        exit;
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

        $nomFichier = 'coiffeur-' . uniqid() . '.' . $extensionsAutorisees[$type];
        $destination = __DIR__ . '/../../assets/images/' . $nomFichier;

        move_uploaded_file($_FILES['photo']['tmp_name'], $destination);

        return $nomFichier;
    }
}
