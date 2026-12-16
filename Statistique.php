<?php

require_once 'sauvegarde.php';

/** * F301 - Afficher le taux de disponibilité des PDE */

function afficherTauxDisponibilite(array $tabPDE): void
{
    afficherEntete("Taux de disponibilité des PDE");

    if ( empty($tabPDE) )
    {
        echo "Aucun PDE disponible.\n";
        return;
    }

    $nombreTotal = count($tabPDE);

    // Taux = nombre PDE actifs / ensemble des PDE
    $nombreActifs = 0;
    foreach ( $tabPDE as $pde )
    {
        if ( $pde['statut'] === 'actif' )
        {
            $nombreActifs++;
        }
    }

    $tauxDisponibilite = ($nombreTotal > 0) ? ($nombreActifs / $nombreTotal) * 100 : 0;

    echo "Nombre total de PDE : $nombreTotal\n";
    echo "Nombre de PDE actifs : $nombreActifs\n";
    echo "Nombre de PDE inactifs : " . ($nombreTotal - $nombreActifs) . "\n";
    echo "\n";
    echo "Taux de disponibilité : " . round($tauxDisponibilite, 2) . "%\n";
}

/** * F302 - Afficher la moyenne des consommations par région */

function afficherMoyenneParRegion(array $tabPDE): void
{
    afficherEntete("Moyenne des consommations par région");

    if ( empty($tabPDE) )
    {
        echo "Aucun PDE disponible.\n";
        return;
    }

    // Regrouper par région
    $regionsData = [];

    foreach ( $tabPDE as $pde )
    {
        $region = $pde['region'];

        if ( !isset($regionsData[$region]) )
        {
            $regionsData[$region] = [
                'total_consommation' => 0,
                'nombre_pde' => 0
            ];
        }

        $regionsData[$region]['total_consommation'] += $pde['consommation'];
        $regionsData[$region]['nombre_pde']++;
    }

    // Calculer et afficher les moyennes
    foreach ( $regionsData as $region => $data )
    {
        $moyenne = ($data['nombre_pde'] > 0) ? $data['total_consommation'] / $data['nombre_pde'] : 0;

        echo "Région : $region\n";
        echo "  Nombre de PDE : {$data['nombre_pde']}\n";
        echo "  Consommation totale : " . round($data['total_consommation'], 2) . " MWh\n";
        echo "  Consommation moyenne : " . round($moyenne, 2) . " MWh\n";
        echo "\n";
    }
}

/** * F303 - Afficher le pourcentage d'utilisation des PDE, trié par ordre décroissant */

function afficherPourcentageUtilisation(array $tabPDE): void
{
    afficherEntete("Pourcentage d'utilisation des PDE (ordre décroissant)");

    if ( empty($tabPDE) )
    {
        echo "Aucun PDE disponible.\n";
        return;
    }

    // Calculer le pourcentage pour chaque PDE
    $pdeAvecPourcentage = [];

    foreach ( $tabPDE as $pde )
    {
        $pourcentage = ($pde['capacite'] > 0) ? ($pde['consommation'] / $pde['capacite']) * 100 : 0;

        $pdeAvecPourcentage[] = [
            'id' => $pde['id'],
            'localisation' => $pde['localisation'],
            'region' => $pde['region'],
            'capacite' => $pde['capacite'],
            'consommation' => $pde['consommation'],
            'pourcentage' => $pourcentage,
            'statut' => $pde['statut']
        ];
    }

    // Tri par ordre décroissant du pourcentage
    usort($pdeAvecPourcentage, function($a, $b)
    {
        if ( $a['pourcentage'] === $b['pourcentage'] )
        {
            return 0;
        }
        return ($a['pourcentage'] > $b['pourcentage']) ? -1 : 1;
    });

    // Affichage
    echo sprintf("%-5s | %-25s | %-12s | %-12s | %-12s | %s\n",
        "ID", "Localisation", "Capacité", "Consommation", "Utilisation", "Statut");
    afficherSeparateur();

    foreach ( $pdeAvecPourcentage as $pde )
    {
        $statutTexte = $pde['statut'] === 'actif' ? 'Actif' : 'Inactif';
        $localisation = $pde['localisation'] . ', ' . $pde['region'];

        // Tronquer si trop long
        if ( strlen($localisation) > 25 )
        {
            $localisation = substr($localisation, 0, 22) . '...';
        }

        echo sprintf("%-5d | %-25s | %9.2f MWh | %9.2f MWh | %9.2f%% | %s",
            $pde['id'],
            $localisation,
            $pde['capacite'],
            $pde['consommation'],
            $pde['pourcentage'],
            $statutTexte);

        // Indicateur de saturation
        if ( $pde['pourcentage'] >= 100 )
        {
            echo " ⚠ SATURÉ";
        }

        echo "\n";
    }

    // Statistiques globales
    echo "\n";
    afficherSeparateur();

    $consommationTotale = 0;
    $capaciteTotale = 0;

    foreach ( $pdeAvecPourcentage as $pde )
    {
        $consommationTotale += $pde['consommation'];
        $capaciteTotale += $pde['capacite'];
    }

    $utilisationGlobale = ($capaciteTotale > 0) ? ($consommationTotale / $capaciteTotale) * 100 : 0;

    echo "Capacité totale : " . round($capaciteTotale, 2) . " MWh\n";
    echo "Consommation totale : " . round($consommationTotale, 2) . " MWh\n";
    echo "Utilisation globale : " . round($utilisationGlobale, 2) . "%\n";
}

/** * Menu Statistiques (F300) */

function menuStatistiques(): void
{
    $tabPDE = chargerDonnees();

    while ( true )
    {
        afficherEntete("Statistiques");
        echo "1. Afficher le taux de disponibilité des PDE\n";
        echo "2. Afficher la moyenne des consommations par région\n";
        echo "3. Afficher le pourcentage d'utilisation (ordre décroissant)\n";
        echo "4. Retour au menu principal\n";
        afficherSeparateur();

        $choix = trim(readline("Choisissez une option : "));

        switch ( $choix )
        {
            case '1':
                afficherTauxDisponibilite($tabPDE);
                attendreEntree();
                break;
            case '2':
                afficherMoyenneParRegion($tabPDE);
                attendreEntree();
                break;
            case '3':
                afficherPourcentageUtilisation($tabPDE);
                attendreEntree();
                break;
            case '4':
                return;
            default:
                echo "Option invalide. Veuillez choisir entre 1 et 4.\n";
                attendreEntree();
        }
    }
}