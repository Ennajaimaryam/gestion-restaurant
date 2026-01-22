<?php
// Contrôleur pour le pointage
require_once 'models/pointage.php';

$user_id = $_SESSION['user']['id'];
$action = isset($_GET['action']) ? $_GET['action'] : 'view';

// Actions de pointage (peuvent être appelées depuis l'accueil)
if ($action == 'entree') {
    if (enregistrerEntree($conn, $user_id)) {
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Pointage entrée enregistré !'];
    } else {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erreur ou déjà pointé aujourd\'hui.'];
    }
    // Rediriger vers l'accueil car le widget est là bas
    header("Location: index.php?page=home");
    exit;
}

if ($action == 'sortie') {
    if (enregistrerSortie($conn, $user_id)) {
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Pointage sortie enregistré !'];
    } else {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erreur ou sortie déjà faite.'];
    }
    header("Location: index.php?page=home");
    exit;
}

// Pour l'admin : voir tous les pointages (Historique)
if ($_SESSION['user']['role'] == 'admin') {
    $liste_pointages = getAllPointages($conn);
    include 'views/pointage/index.html';
} else {
    // Si pas admin, on le renvoie à l'accueil
    header("Location: index.php?page=home");
}
?>