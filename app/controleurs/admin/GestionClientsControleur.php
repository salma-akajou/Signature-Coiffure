<?php

require_once __DIR__ . '/../../modeles/Utilisateur.php';

/*
 * Contrôleur de la page "Clientes" de l'administration.
 * Page réservée à l'administrateur (vérifié dans la vue).
 * La recherche se fait côté client (JavaScript) : cette liste renvoie
 * toutes les clientes en une fois.
 */
class GestionClientsControleur
{
    public function afficher()
    {
        return [
            'clients' => Utilisateur::rechercherClients(''),
        ];
    }
}
