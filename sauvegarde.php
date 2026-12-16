<?php

const FICHIER_DONNEES = 'donnees.json';

function chargerDonnees(): array
{
    if ( !file_exists(FICHIER_DONNEES) )
    {
        return [];
    }

    $contenu = file_get_contents(FICHIER_DONNEES);
    $donnees = json_decode($contenu, true);

    return is_array($donnees) ? $donnees : [];
}

/** * Sauvegarde les données dans le fichier JSON */

function sauvegarderDonnees(array $tabPDE): bool
{
    $json = json_encode($tabPDE, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents(FICHIER_DONNEES, $json) !== false;
}

/** * Initialise les données par défaut si le fichier n'existe pas */

function initialiserDonneesDefaut(): void
{
    if ( !file_exists(FICHIER_DONNEES) )
    {
        $donneesDefaut = [
            [
                'id' => 1,
                'localisation' => 'Paris',
                'region' => 'Île-de-France',
                'capacite' => 500,
                'consommation' => 180,
                'statut' => 'actif'
            ],
            [
                'id' => 2,
                'localisation' => 'Saint Raphaël',
                'region' => 'Sud',
                'capacite' => 250,
                'consommation' => 0,
                'statut' => 'inactif'
            ],
            [
                'id' => 3,
                'localisation' => 'Lyon',
                'region' => 'Auvergne-Rhône-Alpes',
                'capacite' => 400,
                'consommation' => 400,
                'statut' => 'actif'
            ],
            [
                'id' => 4,
                'localisation' => 'Marseille',
                'region' => 'Sud',
                'capacite' => 350,
                'consommation' => 200,
                'statut' => 'actif'
            ]
        ];
        sauvegarderDonnees($donneesDefaut);
    }
}

/** * Trouve un PDE par son ID */

function trouverPDEParId(array $tabPDE, int $id): ?array
{
    foreach ( $tabPDE as $index => $pde )
    {
        if ( $pde['id'] === $id )
        {
            return ['index' => $index, 'pde' => $pde];
        }
    }
    return null;
}

/** * Génère un nouvel ID unique */

function genererNouvelId(array $tabPDE): int
{
    if ( empty($tabPDE) )
    {
        return 1;
    }

    $maxId = 0;
    foreach ( $tabPDE as $pde )
    {
        if ( $pde['id'] > $maxId )
        {
            $maxId = $pde['id'];
        }
    }

    return $maxId + 1;
}

/** * Valide un nombre décimal positif */

function validerNombrePositif(string $valeur)
{
    $nombre = filter_var($valeur, FILTER_VALIDATE_FLOAT);
    if ( $nombre === false || $nombre < 0 )
    {
        return false;
    }
    return $nombre;
}

/** * Valide un ID (entier positif) */

function validerId(string $valeur)
{
    $id = filter_var($valeur, FILTER_VALIDATE_INT);
    if ( $id === false || $id <= 0 )
    {
        return false;
    }
    return $id;
}

/** * Affiche un séparateur visuel */

function afficherSeparateur(): void
{
    echo "\n" . str_repeat("-", 60) . "\n";
}

/** * Affiche un en-tête de section */
function afficherEntete(string $titre): void
{
    echo "\n";
    afficherSeparateur();
    echo $titre . "\n";
    afficherSeparateur();
}

/** * Attend que l'utilisateur appuie sur Entrée */
function attendreEntree(): void
{
    echo "\nAppuyez sur Entrée pour continuer...";
    readline();
}

/** * Efface l'écran (multiplateforme) */

function effacerEcran(): void
{
    if ( strtoupper(substr(PHP_OS, 0, 3)) === 'WIN' )
    {
        system('cls');
    }
    else
    {
        system('clear');
    }
}