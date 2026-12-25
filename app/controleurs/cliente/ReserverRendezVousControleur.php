<?php

require_once __DIR__ . '/../../modeles/Prestation.php';
require_once __DIR__ . '/../../modeles/Coiffeur.php';
require_once __DIR__ . '/../../modeles/RendezVous.php';
require_once __DIR__ . '/../../modeles/Utilisateur.php';

/*
 * Contrôleur de la réservation d'un rendez-vous.
 * Page réservée aux clients connectés (vérifié dans la vue).
 */
class ReserverRendezVousControleur
{
    public function afficher()
    {
        // Présélection possible depuis une fiche prestation ou une fiche
        // professionnelle ("?prestation=" ou "?professionnel=" dans le lien).
        $idPrestation = isset($_GET['prestation']) ? (int) $_GET['prestation'] : null;
        $idCoiffeur = isset($_GET['professionnel']) ? (int) $_GET['professionnel'] : null;
        $date = '';
        $heure = '';

        $erreurs = [];
        $succes = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmer'])) {
            $idPrestation = isset($_POST['id_prestation']) && $_POST['id_prestation'] !== '' ? (int) $_POST['id_prestation'] : null;
            $idCoiffeur = isset($_POST['id_coiffeur']) && $_POST['id_coiffeur'] !== '' ? (int) $_POST['id_coiffeur'] : null;
            $date = trim($_POST['date_rendez_vous'] ?? '');
            $heure = trim($_POST['heure_debut'] ?? '');

            $erreurs = $this->traiterReservation($idPrestation, $idCoiffeur, $date, $heure);
            $succes = empty($erreurs);

            if ($succes) {
                // Après confirmation, on repart d'un formulaire vide.
                $idPrestation = null;
                $idCoiffeur = null;
                $date = '';
                $heure = '';
            }
        }

        $utilisateur = Utilisateur::trouverParId((int) $_SESSION['utilisateur_id']);

        return [
            'prestations' => Prestation::listerDisponibles(null),
            'coiffeurs' => Coiffeur::listerDisponiblesPourReservation(),
            'creneauxPossibles' => RendezVous::creneauxAutorises(),
            'creneauxReserves' => RendezVous::listerCreneauxReservesAVenir(),
            'idPrestation' => $idPrestation,
            'idCoiffeur' => $idCoiffeur,
            'date' => $date,
            'heure' => $heure,
            'telephone' => $utilisateur['telephone'],
            'erreurs' => $erreurs,
            'succes' => $succes,
        ];
    }

    private function traiterReservation(?int $idPrestation, ?int $idCoiffeur, string $date, string $heure)
    {
        $erreurs = [];

        if ($idPrestation === null || $idCoiffeur === null || $date === '' || $heure === '') {
            $erreurs[] = 'Merci de renseigner la prestation, le coiffeur, la date et le créneau.';

            return $erreurs;
        }

        $prestation = Prestation::trouverDisponibleParId($idPrestation);

        if ($prestation === null) {
            $erreurs[] = 'Cette prestation n’est plus disponible.';
        }

        $coiffeur = Coiffeur::trouverParId($idCoiffeur);

        if ($coiffeur === null || !$coiffeur['est_disponible']) {
            $erreurs[] = 'Ce coiffeur n’est plus disponible.';
        } elseif (!Coiffeur::realisePrestation($idCoiffeur, $idPrestation)) {
            $erreurs[] = 'Ce coiffeur ne réalise pas cette prestation.';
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

        $idUtilisateur = (int) $_SESSION['utilisateur_id'];

        if (!RendezVous::coiffeurEstLibre($idCoiffeur, $date, $heure)) {
            $erreurs[] = 'Ce coiffeur a déjà un rendez-vous à ce créneau. Merci d’en choisir un autre.';
        }

        if (!RendezVous::clientEstLibre($idUtilisateur, $date, $heure)) {
            $erreurs[] = 'Vous avez déjà un rendez-vous à ce créneau.';
        }

        if (!empty($erreurs)) {
            return $erreurs;
        }

        RendezVous::creer($idUtilisateur, $idCoiffeur, $idPrestation, $date, $heure, (float) $prestation['prix']);

        return [];
    }
}
