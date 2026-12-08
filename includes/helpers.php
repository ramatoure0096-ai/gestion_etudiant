<?php
// Petites fonctions d'affichage partagées par toutes les pages.

if (!function_exists('e')) {
    /** Échappe une valeur pour l'afficher dans le HTML. */
    function e($valeur): string {
        return htmlspecialchars((string)($valeur ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('initiales')) {
    /** "NDONG Jean" -> "NJ" */
    function initiales(?string $nom, ?string $prenom = ''): string {
        $a = mb_substr(trim((string)$nom), 0, 1);
        $b = mb_substr(trim((string)$prenom), 0, 1);
        return mb_strtoupper($a . $b) ?: '?';
    }
}

if (!function_exists('date_fr')) {
    /** "2026-12-08" -> "08/12/2026" */
    function date_fr(?string $date): string {
        return $date ? date('d/m/Y', strtotime($date)) : '—';
    }
}

if (!function_exists('heures')) {
    /** Affiche un volume horaire : 2 -> "2h", 1.5 -> "1,5h" */
    function heures($h): string {
        $h = (float)$h;
        $txt = (floor($h) == $h) ? (string)(int)$h : number_format($h, 1, ',', '');
        return '<span class="hours">' . $txt . '<small>h</small></span>';
    }
}

if (!function_exists('badge_statut')) {
    function badge_statut(?string $statut): string {
        return $statut === 'justifiee'
            ? '<span class="badge badge--ok">Justifiée</span>'
            : '<span class="badge badge--nj">Non justifiée</span>';
    }
}
