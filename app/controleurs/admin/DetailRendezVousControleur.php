<?php

require_once __DIR__ . '/../../modeles/RendezVous.php';

/*
 * Contrôleur du détail d'un rendez-vous, côté administration.
 * Lit l'id dans l'URL (?id=...).
 */
class DetailRendezVousControleur
{
    public function afficher()
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        return [
            'rendezVous' => RendezVous::trouverParIdPourAdmin($id),
        ];
    }
}
