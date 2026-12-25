<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';
require_once __DIR__ . '/../../modeles/Prestation.php';
require_once __DIR__ . '/../../modeles/Coiffeur.php';
require_once __DIR__ . '/../../modeles/RendezVous.php';

/*
 * Contrôleur de l'ajout d'un rendez-vous par l'administration
 * (reçu par téléphone ou sur place). Mêmes règles de gestion qu'une
 * réservation en ligne.
 */
class AjouterRendezVousControleur
{
    public function afficher()
    {
        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmer'])) {
            $idClient = isset($_POST['id_utilisateur']) ? (int) $_POST['id_utilisateur'] : null;
            $idPrestation = isset($_POST['id_prestation']) ? (int) $_POST['id_prestation'] : null;
            $idCoiffeur = isset($_POST['id_professionnel']) ? (int) $_POST['id_professionnel'] : null;
            $date = trim($_POST['date_rendez_vous'] ?? '');
            $heure = trim($_POST['heure_debut'] ?? '');

            $erreurs = $this->traiterEnvoi($idClient, $idPrestation, $idCoiffeur, $date, $heure);
        }

        return [
            'clients' => Utilisateur::rechercherClients(''),
            'prestations' => Prestation::listerDisponibles(null),
            'coiffeurs' => Coiffeur::listerDisponiblesPourReservation(),
            'creneauxPossibles' => RendezVous::creneauxAutorises(),
            'creneauxReserves' => RendezVous::listerCreneauxReservesAVenir(),
            'erreurs' => $erreurs,
        ];
    }

    private function traiterEnvoi(?int $idClient, ?int $idPrestation, ?int $idCoiffeur, string $date, string $heure)
    {
        if ($idClient === null || $idPrestation === null || $idCoiffeur === null || $date === '' || $heure === '') {
            return ['Merci de renseigner la cliente, la prestation, la professionnelle, la date et le créneau.'];
        }

        $erreurs = [];

        $prestation = Prestation::trouverDisponibleParId($idPrestation);

        if ($prestation === null) {
            $erreurs[] = 'Cette prestation n’est plus disponible.';
        }

        $coiffeur = Coiffeur::trouverParId($idCoiffeur);

        if ($coiffeur === null || !$coiffeur['est_disponible']) {
            $erreurs[] = 'Cette professionnelle n’est plus disponible.';
        } elseif (!Coiffeur::realisePrestation($idCoiffeur, $idPrestation)) {
            $erreurs[] = 'Cette professionnelle ne réalise pas cette prestation.';
        }

        if (!RendezVous::estJourOuverture($date)) {
            $erreurs[] = 'Le salon est fermé le dimanche. Merci de choisir un autre jour.';
        }

        if (!RendezVous::estCreneauAutorise($heure)) {
            $erreurs[] = 'Ce créneau n’est pas proposé par le salon (10 h à 20 h, par heure).';
        } elseif (RendezVous::estDansLePasse($date, $heure)) {
            $erreurs[] = 'Ce créneau est déjà passé.';
        }

        if (!empty($erreurs)) {
            return $erreurs;
        }

        if (!RendezVous::coiffeurEstLibre($idCoiffeur, $date, $heure)) {
            $erreurs[] = 'Cette professionnelle a déjà un rendez-vous à ce créneau.';
        }

        if (!RendezVous::clientEstLibre($idClient, $date, $heure)) {
            $erreurs[] = 'Cette cliente a déjà un rendez-vous à ce créneau.';
        }

        if (!empty($erreurs)) {
            return $erreurs;
        }

        RendezVous::creerParAdmin($idClient, $idCoiffeur, $idPrestation, $date, $heure, (float) $prestation['prix']);

        header('Location: rendez-vous.php?action=ajoute');
        exit;
    }
}
