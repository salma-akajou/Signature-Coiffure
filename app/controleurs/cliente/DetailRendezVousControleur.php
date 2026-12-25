<?php

require_once __DIR__ . '/../../modeles/RendezVous.php';

/*
 * Contrôleur du détail d'un rendez-vous, côté client.
 * Lit l'id dans l'URL (?id=...). Traite aussi l'annulation (POST),
 * uniquement possible si le rendez-vous est CONFIRME et appartient
 * bien au client connecté, avant l'heure de début.
 */
class DetailRendezVousControleur
{
    public function afficher()
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $idUtilisateur = (int) $_SESSION['utilisateur_id'];

        $messageAnnulation = null;
        $succesAnnulation = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['annuler'])) {
            $succesAnnulation = RendezVous::annulerSiAutorise($id, $idUtilisateur);
            $messageAnnulation = $succesAnnulation
                ? 'Votre rendez-vous a bien été annulé.'
                : 'Ce rendez-vous ne peut plus être annulé.';
        }

        $rendezVous = RendezVous::trouverParIdEtUtilisateur($id, $idUtilisateur);

        return [
            'rendezVous' => $rendezVous,
            'messageAnnulation' => $messageAnnulation,
            'succesAnnulation' => $succesAnnulation,
        ];
    }
}
