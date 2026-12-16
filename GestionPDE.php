<?php

require_once 'sauvegarde.php';

function afficherTousPDE(array $tabPDE): void
{
    afficherEntete("Liste de tous les PDE");

    if ( empty($tabPDE) )
    {
        echo "Aucun PDE enregistré.\n";
        return;
    }

    foreach ( $tabPDE as $pde )
    {
        $statutTexte = $pde['statut'] === 'actif' ? 'Actif' : 'Inactif';
        echo "ID: {$pde['id']} | ";
        echo "Localisation: {$pde['localisation']}, {$pde['region']} | ";
        echo "Capacité: {$pde['capacite']} MWh | ";
        echo "Consommation: {$pde['consommation']} MWh | ";
        echo "Statut: $statutTexte\n";
    }
}

/** * F112 - Afficher les PDE non actifs (inactifs) */

function afficherPDEInactifs(array $tabPDE): void
{
    afficherEntete("Liste des PDE inactifs");

    $pdeInactifs = array_filter($tabPDE, function($pde)
    {
        return $pde['statut'] === 'inactif';
    });

    if ( empty($pdeInactifs) )
    {
        echo "Aucun PDE inactif.\n";
        return;
    }

    foreach ( $pdeInactifs as $pde )
    {
        echo "ID: {$pde['id']} | ";
        echo "Localisation: {$pde['localisation']}, {$pde['region']} | ";
        echo "Capacité: {$pde['capacite']} MWh | ";
        echo "Statut: Inactif\n";
    }
}

/** * F120 - Ajouter un PDE */

function ajouterPDE(array &$tabPDE): void
{
    afficherEntete("Ajouter un nouveau PDE");

    // Localisation
    $localisation = trim(readline("Localisation (ville) : "));
    if ( empty($localisation) )
    {
        echo "Erreur : La localisation ne peut pas être vide.\n";
        return;
    }

    // Région
    $region = trim(readline("Région : "));
    if ( empty($region) )
    {
        echo "Erreur : La région ne peut pas être vide.\n";
        return;
    }

    // Capacité
    $capaciteInput = trim(readline("Capacité maximale (MWh) : "));
    $capacite = validerNombrePositif($capaciteInput);
    if ( $capacite === false )
    {
        echo "Erreur : La capacité doit être un nombre positif.\n";
        return;
    }

    // Consommation initiale
    $consommationInput = trim(readline("Consommation actuelle (MWh) : "));
    $consommation = validerNombrePositif($consommationInput);
    if ( $consommation === false )
    {
        echo "Erreur : La consommation doit être un nombre positif.\n";
        return;
    }

    // La consommation ne peut pas dépasser la capacité
    if ( $consommation > $capacite )
    {
        echo "Erreur : La consommation ($consommation MWh) ne peut pas dépasser la capacité ($capacite MWh).\n";
        return;
    }

    // Statut
    $statutInput = trim(strtolower(readline("Statut (actif/inactif) [actif] : ")));
    $statut = ($statutInput === 'inactif') ? 'inactif' : 'actif';

    // R1 : Si inactif, consommation = 0
    if ( $statut === 'inactif' )
    {
        $consommation = 0;
    }

    // Création du nouveau PDE
    $nouveauPDE = [
        'id' => genererNouvelId($tabPDE),
        'localisation' => $localisation,
        'region' => $region,
        'capacite' => $capacite,
        'consommation' => $consommation,
        'statut' => $statut
    ];

    $tabPDE[] = $nouveauPDE;
    sauvegarderDonnees($tabPDE);

    echo "\n✓ PDE ajouté avec succès (ID: {$nouveauPDE['id']}).\n";
}

/** * F130 - Supprimer un PDE */

function supprimerPDE(array &$tabPDE): void
{
    afficherEntete("Supprimer un PDE");

    if ( empty($tabPDE) )
    {
        echo "Aucun PDE à supprimer.\n";
        return;
    }

    // Afficher les PDE disponibles
    afficherTousPDE($tabPDE);

    $idInput = trim(readline("\nID du PDE à supprimer : "));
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

    // Confirmation
    $confirmation = trim(strtolower(readline("Confirmer la suppression du PDE {$resultat['pde']['localisation']} (oui/non) : ")));

    if ( $confirmation !== 'oui' && $confirmation !== 'o' )
    {
        echo "Suppression annulée.\n";
        return;
    }

    // Suppression
    array_splice($tabPDE, $resultat['index'], 1);
    sauvegarderDonnees($tabPDE);

    echo "\n✓ PDE supprimé avec succès.\n";
}

/** * F141 - Activer un PDE */

function activerPDE(array &$tabPDE): void
{
    afficherEntete("Activer un PDE");

    if ( empty($tabPDE) )
    {
        echo "Aucun PDE disponible.\n";
        return;
    }

    // Afficher les PDE inactifs
    afficherPDEInactifs($tabPDE);

    $idInput = trim(readline("\nID du PDE à activer : "));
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

    if ( $resultat['pde']['statut'] === 'actif' )
    {
        echo "Information : Ce PDE est déjà actif.\n";
        return;
    }

    // Activation
    $tabPDE[$resultat['index']]['statut'] = 'actif';
    sauvegarderDonnees($tabPDE);

    echo "\n✓ PDE activé avec succès.\n";
}

/** * F142 - Désactiver un PDE */

function desactiverPDE(array &$tabPDE): void
{
    afficherEntete("Désactiver un PDE");

    if ( empty($tabPDE) )
    {
        echo "Aucun PDE disponible.\n";
        return;
    }

    // Afficher tous les PDE
    afficherTousPDE($tabPDE);

    $idInput = trim(readline("\nID du PDE à désactiver : "));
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

    if ( $resultat['pde']['statut'] === 'inactif' )
    {
        echo "Information : Ce PDE est déjà inactif.\n";
        return;
    }

    // Désactivation = consommation à zéro
    $tabPDE[$resultat['index']]['statut'] = 'inactif';
    $tabPDE[$resultat['index']]['consommation'] = 0;
    sauvegarderDonnees($tabPDE);

    echo "\n✓ PDE désactivé avec succès (consommation mise à 0).\n";
}

/** * Menu Gestion des PDE (F100) */

function menuGestionPDE(): void
{
    $tabPDE = chargerDonnees();

    while ( true )
    {
        afficherEntete("Gestion des PDE");
        echo "1. Afficher la liste de tous les PDE\n";
        echo "2. Afficher la liste des PDE inactifs\n";
        echo "3. Ajouter un PDE\n";
        echo "4. Supprimer un PDE\n";
        echo "5. Activer un PDE\n";
        echo "6. Désactiver un PDE\n";
        echo "7. Retour au menu principal\n";
        afficherSeparateur();

        $choix = trim(readline("Choisissez une option : "));

        switch ( $choix )
        {
            case '1':
                afficherTousPDE($tabPDE);
                attendreEntree();
                break;
            case '2':
                afficherPDEInactifs($tabPDE);
                attendreEntree();
                break;
            case '3':
                ajouterPDE($tabPDE);
                attendreEntree();
                break;
            case '4':
                supprimerPDE($tabPDE);
                attendreEntree();
                break;
            case '5':
                activerPDE($tabPDE);
                attendreEntree();
                break;
            case '6':
                desactiverPDE($tabPDE);
                attendreEntree();
                break;
            case '7':
                return;
            default:
                echo "Option invalide. Veuillez choisir entre 1 et 7.\n";
                attendreEntree();
        }
    }
}