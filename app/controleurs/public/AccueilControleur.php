<?php

require_once __DIR__ . '/../../modeles/Prestation.php';
require_once __DIR__ . '/../../modeles/Coiffeur.php';

/*
 * Contrôleur de la page d'accueil.
 * Rassemble un aperçu des prestations et de l'équipe, affiché sur
 * la page publique.
 */
class AccueilControleur
{
    // Vitrine de la page d'accueil : mêmes photos, mêmes intitulés et
    // même ordre que la maquette (Conception/maquettes/public/accueil.html).
    // Ces intitulés et photos sont volontairement différents de ceux du
    // catalogue complet (page Prestations) : c'est un aperçu, pas une
    // duplication du catalogue. Chaque carte renvoie malgré tout vers la
    // vraie prestation du catalogue pour la réservation et le prix.
    private const VITRINE = [
        ['id' => 1,  'nom' => 'Coupe & coiffage',  'photo' => 'prestation-coupe.png'],
        ['id' => 2,  'nom' => 'Brushing',           'photo' => 'prestation-brushing.png'],
        ['id' => 6,  'nom' => 'Coloration express',  'photo' => 'prestation-coloration.png'],
        ['id' => 7,  'nom' => 'Manucure',            'photo' => 'prestation-manucure.png'],
        ['id' => 8,  'nom' => 'Pédicure',            'photo' => 'prestation-pedicure.png'],
        ['id' => 9,  'nom' => 'Pose de vernis',      'photo' => 'prestation-vernis.png'],
        ['id' => 11, 'nom' => 'Soin hydrafacial',    'photo' => 'prestation-hydrafacial.png'],
        ['id' => 12, 'nom' => 'Massage relaxant',    'photo' => 'prestation-massage.png'],
    ];

    public function afficher()
    {
        $prestationsReelles = Prestation::listerParIds(array_column(self::VITRINE, 'id'));
        $prixParId = [];

        foreach ($prestationsReelles as $prestation) {
            $prixParId[(int) $prestation['id']] = $prestation['prix'];
        }

        $prestations = array_map(function ($carte) use ($prixParId) {
            $carte['prix'] = $prixParId[$carte['id']] ?? 0;

            return $carte;
        }, self::VITRINE);

        $coiffeurs = Coiffeur::listerDisponibles();
        usort($coiffeurs, fn ($a, $b) => $a['id'] <=> $b['id']);

        return [
            'prestations' => $prestations,
            'coiffeurs' => array_slice($coiffeurs, 0, 4),
        ];
    }
}
