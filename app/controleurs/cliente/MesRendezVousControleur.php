<?php

require_once __DIR__ . '/../../modeles/RendezVous.php';

/*
 * Contrôleur de la page "Mes rendez-vous".
 * Page réservée aux clientes/clients connectés (vérifié dans la vue).
 */
class MesRendezVousControleur
{
    public function afficher()
    {
        $idUtilisateur = (int) $_SESSION['utilisateur_id'];
        $messageAnnulation = null;
        $succesAnnulation = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['annuler'])) {
            $succesAnnulation = RendezVous::annulerSiAutorise((int) $_POST['annuler'], $idUtilisateur);
            $messageAnnulation = $succesAnnulation
                ? 'Votre rendez-vous a bien été annulé.'
                : 'Ce rendez-vous ne peut plus être annulé.';
        }

        return [
            'rendezVous' => RendezVous::listerParUtilisateur($idUtilisateur),
            'messageAnnulation' => $messageAnnulation,
            'succesAnnulation' => $succesAnnulation,
        ];
    }
}
