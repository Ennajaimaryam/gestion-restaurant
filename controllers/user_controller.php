<?php
// controllers/user_controller.php

// Protection Stricte : Seul l'admin a accès
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Accès réservé aux administrateurs.'];
    header("Location: index.php?page=home");
    exit;
}

require_once 'models/user_model.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';

if ($action == 'list') {
    $users = getAllUsers($conn);
    include 'views/users/index.html';
} elseif ($action == 'add') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $role = $_POST['role'];
        $nom_complet = $_POST['nom_complet'];

        if (addUser($conn, $username, $password, $role, $nom_complet)) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Utilisateur créé avec succès !'];
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erreur : Cet identifiant existe déjà.'];
        }
        header("Location: index.php?page=users");
        exit;
    }
} elseif ($action == 'delete' && isset($_GET['id'])) {
    // Empêcher de se supprimer soi-même
    if ($_GET['id'] == $_SESSION['user']['id']) {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Impossible de supprimer votre propre compte.'];
    } else {
        deleteUser($conn, $_GET['id']);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Utilisateur supprimé.'];
    }
    header("Location: index.php?page=users");
    exit;
}
?>