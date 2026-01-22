<?php
// Contrôleur pour la gestion des tables
require_once 'models/table.php';

// Sécurité : Seul l'admin peut gérer les tables (ou le serveur peut voir ?)
// L'énoncé dit "admin peut gerer les table"
if ($_SESSION['user']['role'] != 'admin' && $_SESSION['user']['role'] != 'serveur') {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Accès refusé.'];
    header("Location: index.php?page=home");
    exit;
}

$action = isset($_GET['action']) ? $_GET['action'] : 'view';

if ($action == 'add' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $numero = (int) $_POST['numero'];
    $places = (int) $_POST['places'];
    if (addTable($conn, $numero, $places)) {
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Table ajoutée !'];
    } else {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erreur lors de l\'ajout.'];
    }
    header("Location: index.php?page=tables");
    exit;
}

if ($action == 'update_status') {
    $id = (int) $_GET['id'];
    $status = $_GET['status'];
    $heure = isset($_GET['heure']) ? $_GET['heure'] : null;
    $date = isset($_GET['date']) ? $_GET['date'] : null;

    updateTableStatus($conn, $id, $status, $heure, $date);
    header("Location: index.php?page=tables");
    exit;
}

if ($action == 'delete') {
    $id = (int) $_GET['id'];
    deleteTable($conn, $id);
    header("Location: index.php?page=tables");
    exit;
}

$tables_raw = getAllTables($conn);
$tables_list = [];

while ($table = mysqli_fetch_assoc($tables_raw)) {
    $current_status = $table['statut'];
    if ($table['active_orders'] > 0) {
        $current_status = 'occupee';
    }

    switch ($current_status) {
        case 'vide':
            $table['status_class'] = 'status-success';
            $table['status_label'] = 'Libre';
            $table['border_color'] = '#48bb78';
            break;
        case 'occupee':
            $table['status_class'] = 'status-error';
            $table['status_label'] = 'Occupée';
            $table['border_color'] = '#f56565';
            break;
        case 'reservee':
            $table['status_class'] = 'status-warning';
            $table['status_label'] = 'Réservée';
            $table['border_color'] = '#ed8936';
            break;
        default:
            $table['status_class'] = 'status-neutral';
            $table['status_label'] = 'Inconnu';
            $table['border_color'] = '#cbd5e0';
            break;
    }

    $table['display_status'] = $current_status;
    $tables_list[] = $table;
}

$tables = $tables_list; // For compatibility if I want to keep the name, but usually better names help

include 'views/tables/index.html';
?>