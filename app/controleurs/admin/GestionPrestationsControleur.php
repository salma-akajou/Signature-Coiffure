<?php

require_once __DIR__ . '/../../modeles/Prestation.php';
require_once __DIR__ . '/../../modeles/Categorie.php';

/*
 * Contrôleur de la page "Prestations" de l'administration.
 * Page réservée à l'administrateur (vérifié dans la vue).
 * L'ajout et la modification se font sur des pages dédiées
 * (ajouter-prestation.php, modifier-prestation.php) : cette page
 * se contente de lister, rechercher et supprimer.
 */
class GestionPrestationsControleur
{
    public function afficher()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'supprimer') {
            $this->supprimer();
        }

        return [
            'prestations' => Prestation::rechercherPourAdmin('', null),
            'categories' => Categorie::listerToutes(),
        ];
    }

    // Supprime une prestation, seulement si elle n'est liée à aucun
    // rendez-vous (le bouton est déjà désactivé dans ce cas, cette
    // vérification est une sécurité supplémentaire côté serveur).
    private function supprimer()
    {
        $id = (int) ($_POST['id'] ?? 0);

        if (Prestation::estUtiliseeParUnRendezVous($id)) {
            header('Location: prestations.php?action=utilisee');
            exit;
        }

        Prestation::supprimer($id);

        header('Location: prestations.php?action=supprimee');
        exit;
    }
}
