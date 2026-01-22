<?php
// controllers/stats_controller.php

// Protection : Seul l'admin a accès aux statistiques
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Accès refusé aux statistiques.'];
    header("Location: index.php?page=home");
    exit;
}

require_once 'models/stats_model.php';

$topPlats_raw = getTopPlats($conn);
$topPlats = [];
if (!empty($topPlats_raw)) {
    $maxVentes = max(array_column($topPlats_raw, 'total_ventes'));
    $colors = ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'];
    foreach ($topPlats_raw as $i => $plat) {
        $plat['width'] = ($plat['total_ventes'] / $maxVentes) * 100;
        $plat['color'] = $colors[$i % 5];
        $topPlats[] = $plat;
    }
}

$caTotal = getChiffreAffairesTotal($conn);
$caJour = getChiffreAffairesJour($conn);
$commandesEnCours = getTotalCommandes($conn);
$nbCommandesJour = getNbCommandesJour($conn);
$panierMoyen = getPanierMoyen($conn);
$statsCategories = getStatsCategories($conn);

include 'views/stats/index.html';
?>