<?php

require_once __DIR__ . '/../../modeles/Prestation.php';
require_once __DIR__ . '/../../modeles/Categorie.php';

/*
 * Contrôleur du catalogue public des prestations.
 * Lit le filtre de catégorie dans l'URL (?categorie=...).
 */
class PrestationsControleur
{
    public function afficher()
    {
        $idCategorie = isset($_GET['categorie']) && $_GET['categorie'] !== ''
            ? (int) $_GET['categorie']
            : null;

        $recherche = trim($_GET['recherche'] ?? '');

        $prestations = Prestation::listerDisponibles($idCategorie);

        if ($recherche !== '') {
            $termeNormalise = mb_strtolower($recherche);

            $prestations = array_values(array_filter($prestations, function ($prestation) use ($termeNormalise) {
                $texte = mb_strtolower($prestation['nom'] . ' ' . $prestation['description']);

                return str_contains($texte, $termeNormalise);
            }));
        }

        return [
            'prestations' => $prestations,
            'categories' => Categorie::listerToutes(),
            'idCategorie' => $idCategorie,
            'recherche' => $recherche,
        ];
    }
}
