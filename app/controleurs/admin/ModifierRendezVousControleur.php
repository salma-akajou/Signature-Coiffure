<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';
require_once __DIR__ . '/../../modeles/Prestation.php';
require_once __DIR__ . '/../../modeles/Coiffeur.php';
require_once __DIR__ . '/../../modeles/RendezVous.php';

/*
 * Contrôleur de la modification d'un rendez-vous par l'administration :
 * cliente, prestation, professionnelle, date, heure et statut.
 */
class ModifierRendezVousControleur
{
    public function afficher()
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $rendezVous = RendezVous::trouverParIdPourAdmin($id);

        // Seul un rendez-vous confirmé peut être modifié : un rendez-vous
        // terminé ou annulé est figé (même règle que le bouton "Modifier"
        // déjà masqué pour ces statuts dans la liste et le détail).
        if ($rendezVous !== null && $rendezVous['statut'] !== 'CONFIRME') {
            $rendezVous = null;
        }

        $erreurs = [];

        if ($rendezVous !== null && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmer'])) {
            $idClient = isset($_POST['id_utilisateur']) ? (int) $_POST['id_utilisateur'] : null;
            $idPrestation = isset($_POST['id_prestation']) ? (int) $_POST['id_prestation'] : null;
            $idCoiffeur = isset($_POST['id_professionnel']) ? (int) $_POST['id_professionnel'] : null;
            $date = trim($_POST['date_rendez_vous'] ?? '');
            $heure = trim($_POST['heure_debut'] ?? '');
            $statut = $_POST['statut'] ?? '';

            $erreurs = $this->traiterEnvoi($id, $idClient, $idPrestation, $idCoiffeur, $date, $heure, $statut);
        }

        return [
            'rendezVous' => $rendezVous,
            'clients' => Utilisateur::rechercherClients(''),
            'prestations' => Prestation::listerDisponibles(null),
            'coiffeurs' => Coiffeur::listerDisponiblesPourReservation(),
            'creneauxPossibles' => RendezVous::creneauxAutorises(),
            'creneauxReserves' => RendezVous::listerCreneauxReservesAVenir(),
            'erreurs' => $erreurs,
        ];
    }

    private function traiterEnvoi(int $id, ?int $idClient, ?int $idPrestation, ?int $idCoiffeur, string $date, string $heure, string $statut)
    {
        $statutsValides = ['CONFIRME', 'TERMINE', 'ANNULE'];

        if ($idClient === null || $idPrestation === null || $idCoiffeur === null || $date === '' || $heure === '' || !in_array($statut, $statutsValides, true)) {
            return ['Merci de renseigner la cliente, la prestation, la professionnelle, la date, le créneau et le statut.'];
        }

        $erreurs = [];

        $prestation = Prestation::trouverParId($idPrestation);

        if ($prestation === null) {
            $erreurs[] = 'Cette prestation est introuvable.';
        }

        $coiffeur = Coiffeur::trouverParId($idCoiffeur);

        if ($coiffeur === null) {
            $erreurs[] = 'Cette professionnelle est introuvable.';
        } elseif (!Coiffeur::realisePrestation($idCoiffeur, $idPrestation)) {
            $erreurs[] = 'Cette professionnelle ne réalise pas cette prestation.';
        }

        if (!RendezVous::estJourOuverture($date)) {
            $erreurs[] = 'Le salon est fermé le dimanche. Merci de choisir un autre jour.';
        }

        if (!RendezVous::estCreneauAutorise($heure)) {
            $erreurs[] = 'Ce créneau n’est pas proposé par le salon (10 h à 20 h, par heure).';
        } elseif ($statut === 'CONFIRME' && RendezVous::estDansLePasse($date, $heure)) {
            // Un rendez-vous confirmé doit rester dans le futur ; un
            // rendez-vous terminé ou annulé, lui, est forcément passé.
            $erreurs[] = 'Ce créneau est déjà passé.';
        }

        if (!empty($erreurs)) {
            return $erreurs;
        }

        if ($statut !== 'ANNULE') {
            if (!RendezVous::coiffeurEstLibre($idCoiffeur, $date, $heure, $id)) {
                $erreurs[] = 'Cette professionnelle a déjà un rendez-vous à ce créneau.';
            }

            if (!RendezVous::clientEstLibre($idClient, $date, $heure, $id)) {
                $erreurs[] = 'Cette cliente a déjà un rendez-vous à ce créneau.';
            }
        }

        if (!empty($erreurs)) {
            return $erreurs;
        }

        RendezVous::modifierParAdmin($id, $idClient, $idCoiffeur, $idPrestation, $date, $heure, (float) $prestation['prix'], $statut);

        header('Location: rendez-vous.php?action=modifie');
        exit;
    }
}
