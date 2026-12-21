# Plugin printerStatus pour Jeedom

Ce plugin permet de récupérer par **SNMP** les informations d'état et de consommation d'une imprimante réseau dans **Jeedom** (statut, temps d'activité, niveaux de toners/cartouches, références des consommables, compteurs de pages, état des bacs papier).

## Prérequis

- Jeedom 4.0 ou supérieur
- Extension PHP SNMP (`php-snmp`), installable directement depuis la gestion des dépendances du plugin

## Fonctionnalités

- Interrogation périodique configurable via les crons Jeedom (1 min, 5 min, 10 min, 15 min, 30 min, horaire ou quotidien)
- Configuration des paramètres SNMP par équipement (adresse IP/hôte, communauté, version SNMP v1 / v2c, timeout, vérification par ping optionnelle)
- Import / export des profils d'OIDs au format JSON
- Widget dédié compatible Dashboard, Mobile et thèmes clair / sombre Jeedom

## Documentation

- [Documentation utilisateur](docs/fr_FR/index.md)
- [Changelog](docs/fr_FR/changelog.md)
