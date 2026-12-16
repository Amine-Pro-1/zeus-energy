<?php

require_once 'sauvegarde.php';

/** * F201 - Afficher la consommation associée à un PDE */

function afficherConsommationPDE(array $tabPDE): void
{
    afficherEntete("Afficher la consommation d'un PDE");

    if ( empty($tabPDE) )
    {
        echo "Aucun PDE disponible.\n";
        return;
    }

    $idInput = trim(readline("ID du PDE : "));
    $id = validerId($idInput);

    if ( $id === false )
    {
        echo "Erreur : ID invalide.\n";
        return;
    }

    $resultat = trouverPDEParId($tabPDE, $id);

    if ( $resultat === null )
    {
        echo "Erreur : Aucun PDE trouvé avec l'ID $id.\n";
        return;
    }

    $pde = $resultat['pde'];
    $pourcentage = ($pde['capacite'] > 0) ? round(($pde['consommation'] / $pde['capacite']) * 100, 2) : 0;
    $statutTexte = $pde['statut'] === 'actif' ? 'Actif' : 'Inactif';

    echo "\n";
    echo "PDE : {$pde['localisation']}, {$pde['region']}\n";
    echo "Capacité maximale : {$pde['capacite']} MWh\n";
    echo "Consommation actuelle : {$pde['consommation']} MWh\n";
    echo "Utilisation : $pourcentage%\n";
    echo "Statut : $statutTexte\n";

    // R2 : Vérifier si saturé
    if ( $pde['consommation'] >= $pde['capacite'] )
    {
        echo "⚠ PDE SATURÉ\n";
    }
}

/** * F202 - Modifier la consommation d'un PDE */

function modifierConsommationPDE(array &$tabPDE): void
{
    afficherEntete("Modifier la consommation d'un PDE");

    if ( empty($tabPDE) )
    {
        echo "Aucun PDE disponible.\n";
        return;
    }

    $idInput = trim(readline("ID du PDE : "));
    $id = validerId($idInput);

    if ( $id === false )
    {
        echo "Erreur : ID invalide.\n";
        return;
    }

    $resultat = trouverPDEParId($tabPDE, $id);

    if ( $resultat === null )
    {
        echo "Erreur : Aucun PDE trouvé avec l'ID $id.\n";
        return;
    }

    $pde = $resultat['pde'];
    $index = $resultat['index'];

    // Afficher info
    echo "\nPDE : {$pde['localisation']} (Capacité : {$pde['capacite']} MWh)\n";
    echo "Consommation actuelle : {$pde['consommation']} MWh\n";

    // Vérifier si inactif
    if ( $pde['statut'] === 'inactif' )
    {
        echo "\n⚠ Ce PDE est inactif. La consommation ne peut être modifiée que pour un PDE actif.\n";
        return;
    }

    $nouvelleConso = trim(readline("\nNouvelle consommation (MWh) : "));
    $consommation = validerNombrePositif($nouvelleConso);

    if ( $consommation === false )
    {
        echo "Erreur : La consommation doit être un nombre positif.\n";
        return;
    }

    // La consommation ne peut pas dépasser la capacité
    if ( $consommation > $pde['capacite'] )
    {
        echo "Erreur : La consommation ($consommation MWh) ne peut pas dépasser la capacité ({$pde['capacite']} MWh).\n";
        return;
    }

    // Modification
    $tabPDE[$index]['consommation'] = $consommation;
    sauvegarderDonnees($tabPDE);

    echo "\n✓ Consommation modifiée avec succès.\n";

    // Avertir si saturé
    if ( $consommation >= $pde['capacite'] )
    {
        echo "⚠ Attention : Le PDE est maintenant SATURÉ.\n";
    }
}

/** * F203 - Afficher la liste des PDE saturés */

function afficherPDESatures(array $tabPDE): void
{
    afficherEntete("Liste des PDE saturés");

    if ( empty($tabPDE) )
    {
        echo "Aucun PDE disponible.\n";
        return;
    }

    // PDE saturé = consommation >= capacité
    $pdeSatures = array_filter($tabPDE, function($pde)
    {
        return $pde['consommation'] >= $pde['capacite'];
    });

    if ( empty($pdeSatures) )
    {
        echo "Aucun PDE saturé.\n";
        return;
    }

    echo "Nombre de PDE saturés : " . count($pdeSatures) . "\n\n";

    foreach ( $pdeSatures as $pde )
    {
        echo "ID: {$pde['id']} | ";
        echo "Localisation: {$pde['localisation']}, {$pde['region']} | ";
        echo "Capacité: {$pde['capacite']} MWh | ";
        echo "Consommation: {$pde['consommation']} MWh | ";
        echo "⚠ SATURÉ\n";
    }
}

/** * F204 - Afficher la capacité de production disponible des PDE non saturés */

function afficherCapaciteDisponible(array $tabPDE): void
{
    afficherEntete("Capacité disponible des PDE non saturés");

    if ( empty($tabPDE) )
    {
        echo "Aucun PDE disponible.\n";
        return;
    }

    // PDE non saturés = consommation < capacité
    $pdeNonSatures = array_filter($tabPDE, function($pde)
    {
        return $pde['consommation'] < $pde['capacite'];
    });

    if ( empty($pdeNonSatures) )
    {
        echo "Aucun PDE non saturé (tous les PDE sont à pleine capacité).\n";
        return;
    }

    echo "Nombre de PDE non saturés : " . count($pdeNonSatures) . "\n\n";

    $capaciteTotaleDisponible = 0;

    foreach ( $pdeNonSatures as $pde )
    {
        $disponible = $pde['capacite'] - $pde['consommation'];
        $capaciteTotaleDisponible += $disponible;

        echo "ID: {$pde['id']} | ";
        echo "Localisation: {$pde['localisation']}, {$pde['region']} | ";
        echo "Capacité: {$pde['capacite']} MWh | ";
        echo "Consommation: {$pde['consommation']} MWh | ";
        echo "Disponible: " . round($disponible, 2) . " MWh\n";
    }

    echo "\n";
    afficherSeparateur();
    echo "Capacité totale disponible : " . round($capaciteTotaleDisponible, 2) . " MWh\n";
}

/** * Menu Gestion des consommations (F200) */

function menuGestionConsommations(): void
{
    $tabPDE = chargerDonnees();

    while ( true )
    {
        afficherEntete("Gestion des consommations instantanées");
        echo "1. Afficher la consommation d'un PDE\n";
        echo "2. Modifier la consommation d'un PDE\n";
        echo "3. Afficher la liste des PDE saturés\n";
        echo "4. Afficher la capacité disponible des PDE non saturés\n";
        echo "5. Retour au menu principal\n";
        afficherSeparateur();

        $choix = trim(readline("Choisissez une option : "));

        switch ( $choix )
        {
            case '1':
                afficherConsommationPDE($tabPDE);
                attendreEntree();
                break;
            case '2':
                modifierConsommationPDE($tabPDE);
                attendreEntree();
                break;
            case '3':
                afficherPDESatures($tabPDE);
                attendreEntree();
                break;
            case '4':
                afficherCapaciteDisponible($tabPDE);
                attendreEntree();
                break;
            case '5':
                return;
            default:
                echo "Option invalide. Veuillez choisir entre 1 et 5.\n";
                attendreEntree();
        }
    }
}