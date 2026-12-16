# Zeus Energy

Application PHP en console pour gérer des points de distribution d'électricité (PDE) et suivre leur consommation. Projet de première année de BTS SIO (décembre 2025), pour une entreprise fictive.

## Fonctionnalités

- Liste, ajout, suppression, activation et désactivation des PDE
- Consommations, PDE saturés et capacité disponible
- Taux de disponibilité, moyenne par région et pourcentage d'utilisation
- Sauvegarde et chargement en JSON

## Lancement

PHP 8 avec l'extension `readline` :

```bash
git clone https://github.com/Amine-Pro-1/zeus-energy.git
cd zeus-energy
php General.php
```

## Organisation

| Fichier | Rôle |
| --- | --- |
| `General.php` | Menu principal |
| `GestionPDE.php` | Gestion des points de distribution |
| `GestionConso.php` | Consommations instantanées |
| `Statistique.php` | Statistiques |
| `sauvegarde.php` | Lecture et écriture de `donnees.json` |

## Compte rendu

Le contexte, la démarche et le bilan sont présentés sur [mhidaoui.fr](https://mhidaoui.fr).
