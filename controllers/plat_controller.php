<?php
// controllers/plat_controller.php

// Protection : Seuls admin, chef et serveur peuvent voir la carte
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin', 'chef', 'serveur'])) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Accès refusé à la carte.'];
    header("Location: index.php?page=home");
    exit;
}

require_once 'models/plat_model.php';
require_once 'models/categorie_model.php';

// Action par défaut : lister les plats
if (!isset($_GET['action'])) {
    $plats_raw = getAllPlats($conn);
    $categories = getAllCategories($conn);

    // Group plats by category for easy display
    $plats_by_category = [];
    foreach ($categories as $cat) {
        $plats_by_category[$cat['id']] = [];
    }
    foreach ($plats_raw as $plat) {
        $plats_by_category[$plat['categorie_id']][] = $plat;
    }

    include 'views/plats/index.html';
}
// Action : Ajouter un plat
elseif ($_GET['action'] == 'add') {
    // Seul admin peut ajouter
    if ($_SESSION['user']['role'] != 'admin') {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Action réservée aux administrateurs.'];
        header("Location: index.php?page=plats");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nom = $_POST['nom'];
        $description = $_POST['description'];
        $prix = $_POST['prix'];
        $categorie_id = $_POST['categorie_id'];

        if (addPlat($conn, $nom, $description, $prix, $categorie_id)) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Plat ajouté avec succès !'];
            header("Location: index.php?page=plats");
            exit;
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erreur invalide.'];
        }
    }
}
// Action : Modifier un plat
elseif ($_GET['action'] == 'edit' && isset($_GET['id'])) {
    // Seul admin peut modifier
    if ($_SESSION['user']['role'] != 'admin') {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Action réservée aux administrateurs.'];
        header("Location: index.php?page=plats");
        exit;
    }

    $id = $_GET['id'];
    $plat = getPlatById($conn, $id);
    $categories = getAllCategories($conn);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nom = $_POST['nom'];
        $description = $_POST['description'];
        $prix = $_POST['prix'];
        $categorie_id = $_POST['categorie_id'];

        if (updatePlat($conn, $id, $nom, $description, $prix, $categorie_id)) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Plat modifié !'];
            header("Location: index.php?page=plats");
            exit;
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erreur invalide.'];
        }
    }

    include 'views/plats/edit.html';
}
// Action : Supprimer un plat
elseif ($_GET['action'] == 'delete' && isset($_GET['id'])) {
    // Seul admin peut supprimer
    if ($_SESSION['user']['role'] != 'admin') {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Action réservée aux administrateurs.'];
        header("Location: index.php?page=plats");
        exit;
    }

    deletePlat($conn, $_GET['id']);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Plat supprimé.'];
    header("Location: index.php?page=plats");
    exit;
}
?>