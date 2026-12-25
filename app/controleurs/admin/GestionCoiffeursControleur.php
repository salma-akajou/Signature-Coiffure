<?php

require_once __DIR__ . '/../../modeles/Coiffeur.php';
require_once __DIR__ . '/../../modeles/Prestation.php';

/*
 * Contrôleur de la page "Coiffeurs" de l'administration.
 * Page réservée à l'administrateur (vérifié dans la vue).
 */
class GestionCoiffeursControleur
{
    public function afficher()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'supprimer') {
            $this->supprimer();
        }

        return [
            'coiffeurs' => Coiffeur::listerTousAvecPrestations(),
            'prestations' => Prestation::listerDisponibles(null),
        ];
    }

    // Supprime une professionnelle, seulement si elle n'est liée à aucun
    // rendez-vous (le bouton est déjà désactivé dans ce cas, cette
    // vérification est une sécurité supplémentaire côté serveur).
    private function supprimer()
    {
        $id = (int) ($_POST['id'] ?? 0);

        if (Coiffeur::estLieAUnRendezVous($id)) {
            header('Location: coiffeurs.php?action=utilisee');
            exit;
        }

        Coiffeur::supprimer($id);

        header('Location: coiffeurs.php?action=supprimee');
        exit;
    }
}
