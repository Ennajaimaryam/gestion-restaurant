<?php
// controllers/commande_controller.php

// Protection simple : chef, serveur et admin peuvent gérer les commandes
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin', 'chef', 'serveur'])) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Accès refusé.'];
    header("Location: index.php?page=home");
    exit;
}

require_once 'models/commande_model.php';
require_once 'models/plat_model.php';
require_once 'models/table.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';

if ($action == 'list') {
    // Liste globale des commandes
    $commandes_raw = getAllCommandes($conn);
    $tables = getAllTables($conn);
    $plats = getAllPlats($conn);

    $commandes_list = [];
    foreach ($commandes_raw as $c) {
        $c['status_label'] = '';
        $c['status_class'] = '';

        if ($c['statut'] == 'en_attente') {
            $c['status_label'] = 'En attente';
            $c['status_class'] = 'badge-en-attente';
        } elseif ($c['statut'] == 'en_preparation') {
            $c['status_label'] = 'Préparation...';
            $c['status_class'] = 'badge-en-preparation';
        } elseif ($c['statut'] == 'pret') {
            $c['status_label'] = 'PRÊT !';
            $c['status_class'] = 'badge-pret';
        } elseif ($c['statut'] == 'servi') {
            $c['status_label'] = 'Servi';
            $c['status_class'] = 'badge-servi';
        }

        $commandes_list[] = $c;
    }
    $commandes = $commandes_list;

    include 'views/commandes/index.html';

} elseif ($action == 'create') {
    if ($_SESSION['user']['role'] == 'chef') {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Les chefs ne peuvent pas prendre de commande.'];
        header("Location: index.php?page=commandes");
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        createCommande($conn, $_POST['table_id'], $_POST['plat_id'], $_POST['quantite']);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Commande créée !'];
        header("Location: index.php?page=commandes");
        exit;
    }

} elseif ($action == 'preparer' && isset($_GET['id'])) {
    if ($_SESSION['user']['role'] != 'chef') {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Action réservée aux chefs.'];
        header("Location: index.php?page=commandes");
        exit;
    }
    updateStatusCommande($conn, $_GET['id'], 'en_preparation');
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Plat en préparation !'];
    header("Location: index.php?page=commandes");
    exit;

} elseif ($action == 'pret' && isset($_GET['id'])) {
    if ($_SESSION['user']['role'] != 'chef') {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Action réservée aux chefs.'];
        header("Location: index.php?page=commandes");
        exit;
    }
    updateStatusCommande($conn, $_GET['id'], 'pret');
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Plat prêt à servir !'];
    header("Location: index.php?page=commandes");
    exit;

} elseif ($action == 'servir' && isset($_GET['id'])) {
    if (!in_array($_SESSION['user']['role'], ['admin', 'serveur'])) {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Action réservée aux serveurs.'];
        header("Location: index.php?page=commandes");
        exit;
    }
    updateStatusCommande($conn, $_GET['id'], 'servi');
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Commande servie.'];
    header("Location: index.php?page=commandes");
    exit;

} elseif ($action == 'facture' && isset($_GET['table_id'])) {
    if (!in_array($_SESSION['user']['role'], ['admin', 'serveur'])) {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Action réservée aux serveurs.'];
        header("Location: index.php?page=commandes");
        exit;
    }
    // Affichage de la facture pour une table
    $table_id = $_GET['table_id'];
    $lignesFacture = getCommandesByTable($conn, $table_id);


    // Calcul du total
    $total = 0;
    foreach ($lignesFacture as $ligne) {
        $total += $ligne['plat_prix'] * $ligne['quantite'];
    }

    include 'views/commandes/facture.html';

} elseif ($action == 'payer' && isset($_GET['table_id'])) {
    if (!in_array($_SESSION['user']['role'], ['admin', 'serveur'])) {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Action réservée aux serveurs.'];
        header("Location: index.php?page=commandes");
        exit;
    }
    // Marquer comme payé
    payCommandesByTable($conn, $_GET['table_id']);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Table payée !'];
    header("Location: index.php?page=commandes");
    exit;
}
?>