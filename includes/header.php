<?php
/*
 * Début de page de l'espace administration.
 * Variables optionnelles à définir avant l'include :
 *   $page_title   Titre de l'onglet et du fil d'Ariane
 *   $page_section Section dans le fil d'Ariane (ex : "Étudiants")
 *   $extra_head   HTML supplémentaire dans <head> (CSS d'une librairie…)
 */
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/helpers.php';

$page_title   = $page_title   ?? 'Espace administration';
$page_section = $page_section ?? 'Administration';
$extra_head   = $extra_head   ?? '';

$jours = ['dimanche','lundi','mardi','mercredi','jeudi','vendredi','samedi'];
$mois  = ['janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre'];
$aujourdhui = $jours[(int)date('w')] . ' ' . date('j') . ' ' . $mois[(int)date('n') - 1] . ' ' . date('Y');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?> · INPTIC</title>
    <link rel="icon" type="image/png" href="img/logo-arobase.png?v=2">
    <link rel="apple-touch-icon" href="img/logo-arobase.png?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="css/app.css?v=<?= filemtime(__DIR__ . '/../css/app.css') ?>">
    <?= $extra_head ?>
</head>
<body class="app">

<?php include __DIR__ . '/barre_laterale.php'; ?>
<div class="scrim" onclick="document.body.classList.remove('nav-open')"></div>

<div class="app-main">
    <header class="topbar">
        <button class="burger" type="button" aria-label="Ouvrir le menu"
                onclick="document.body.classList.toggle('nav-open')">
            <i class="fas fa-bars"></i>
        </button>
        <div class="topbar__crumb"><?= e($page_section) ?> &nbsp;/&nbsp; <b><?= e($page_title) ?></b></div>
        <div class="topbar__right">
            <span class="topbar__date"><i class="far fa-calendar"></i>&nbsp; <?= $aujourdhui ?></span>
        </div>
    </header>

    <main class="page">
        <div class="print-head">
            <img src="img/logo-inptic.png" alt="INPTIC">
            <div>
                <h2><?= e($print_title ?? $page_title) ?></h2>
                <p><?= e($print_subtitle ?? '') ?> · Édité le <?= date('d/m/Y à H:i') ?></p>
            </div>
        </div>
