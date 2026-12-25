<?php

require_once __DIR__ . '/../../modeles/Coiffeur.php';
require_once __DIR__ . '/../../modeles/Prestation.php';

/*
 * Contrôleur de la page publique "Notre équipe".
 * N'affiche que les coiffeurs disponibles, filtrables par prestation
 * réalisée (paramètre GET "prestation").
 */
class EquipeControleur
{
    public function afficher()
    {
        $idPrestation = isset($_GET['prestation']) && $_GET['prestation'] !== ''
            ? (int) $_GET['prestation']
            : null;

        $coiffeurs = Coiffeur::listerDisponibles();

        foreach ($coiffeurs as &$coiffeur) {
            $coiffeur['prestations'] = Coiffeur::listerPrestationsRealisees((int) $coiffeur['id']);
        }
        unset($coiffeur);

        if ($idPrestation !== null) {
            $coiffeurs = array_values(array_filter($coiffeurs, function ($coiffeur) use ($idPrestation) {
                foreach ($coiffeur['prestations'] as $prestation) {
                    if ((int) $prestation['id'] === $idPrestation) {
                        return true;
                    }
                }

                return false;
            }));
        }

        $prestations = Prestation::listerDisponibles(null);
        usort($prestations, fn ($a, $b) => $a['id'] <=> $b['id']);

        return [
            'coiffeurs' => $coiffeurs,
            'prestations' => $prestations,
            'idPrestation' => $idPrestation,
        ];
    }
}
