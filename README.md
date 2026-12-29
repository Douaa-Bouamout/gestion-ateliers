# Gestion des inscriptions aux ateliers

Application web permettant de s'inscrire aux ateliers d'un club informatique.
Projet guidé, réalisé avec une correction.

## Fonctionnalités
- Liste des ateliers avec les places restantes
- Inscription à un atelier
- Refus automatique si l'atelier est complet
- Liste des inscrits
- Annulation d'une inscription

## Technologies
PHP (POO), PDO, MySQL, HTML, CSS, WampServer

## Ce que j'ai appris
- Organiser le code avec une classe et l'encapsulation
- Utiliser des requêtes préparées contre les injections SQL
- Utiliser les sessions et protéger l'affichage avec htmlspecialchars

## Captures d'écran
### Accueil
![Accueil](screenshots/accueil.png)

### Inscription
![Inscription](screenshots/inscription.png)

### Liste des inscrits
![Inscrits](screenshots/inscrits.png)

## Installation
1. Copier le projet dans `C:\wamp64\www\ateliers`
2. Importer `sql/ateliers_db.sql` dans phpMyAdmin
3. Ouvrir http://localhost/ateliers/
