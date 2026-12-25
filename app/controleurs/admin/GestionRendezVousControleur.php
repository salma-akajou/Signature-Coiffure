<?php

require_once __DIR__ . '/../../modeles/RendezVous.php';
require_once __DIR__ . '/../../modeles/Coiffeur.php';

/*
 * Contrôleur du planning des rendez-vous de l'administration.
 * Page réservée à l'administrateur (vérifié dans la vue).
 */
class GestionRendezVousControleur
{
    public function afficher()
    {
        return [
            'rendezVous' => RendezVous::rechercherPourAdmin('', null, '', null),
            'coiffeurs' => Coiffeur::listerTous(),
        ];
    }
}
