# Gestion des absences — INPTIC

Application web de suivi des absences des étudiants de l'INPTIC
(Institut National de la Poste, des Technologies de l'Information et de la Communication — Libreville, Gabon).

## Fonctionnalités

- **Tableau de bord** : nombre d'étudiants, absences justifiées et non justifiées, graphiques par filière et par classe.
- **Alertes** : liste des étudiants à 15 heures non justifiées ou plus.
- **Étudiants** : inscription, modification, suppression, dossier individuel avec historique.
- **Absences** : saisie rapide avec recherche par nom, registre filtrable (filière, classe, statut).
- **Rôles** : le surveillant général voit toutes les filières ; un admin de filière ne voit que la sienne.
- **Impression** : fiches d'assiduité et registres avec en-tête INPTIC.

## Technologies

PHP 8 (PDO), MySQL, HTML/CSS, Chart.js, Select2.

## Installation (WAMP)

1. Copier le projet dans `C:\wamp64\www\`.
2. Créer la base `gestion_absences` dans phpMyAdmin (tables `admins`, `etudiants`, `absences`, `filieres`, `classes`).
3. Adapter les identifiants MySQL dans `includes/db.php` si besoin.
4. Ouvrir http://localhost/gestions%20des%20etudiants/

## Structure

```
css/app.css            Styles de toute l'application
img/logo-inptic.png    Logo officiel
includes/              Connexion BDD, authentification, gabarit (header, footer, barre latérale)
index.php              Page d'accueil publique
login.php              Connexion
dashboard.php          Tableau de bord
etudiants.php …        Gestion des étudiants
absences.php …         Gestion des absences
```
