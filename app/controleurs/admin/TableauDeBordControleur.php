<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';
require_once __DIR__ . '/../../modeles/Prestation.php';
require_once __DIR__ . '/../../modeles/RendezVous.php';

/*
 * Contrôleur du tableau de bord de l'administration.
 * Page réservée à l'administrateur (vérifié dans la vue).
 */
class TableauDeBordControleur
{
    public function afficher()
    {
        return [
            'totalClients' => Utilisateur::compterClients(),
            'totalPrestationsDisponibles' => Prestation::compterDisponibles(),
            'totalRendezVousAVenir' => RendezVous::compterConfirmesAVenir(),
            'rendezVousDuJour' => RendezVous::listerDuJour(),
        ];
    }
}
