<?php
// controllers/auth_controller.php

require_once 'models/user_model.php';

// Action : Connexion
if (isset($_GET['action']) && $_GET['action'] == 'login') {
    $error = null;
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $user = checkLogin($conn, $username, $password);

        if ($user) {
            // Connexion réussie : on stocke tout en session
            $_SESSION['user'] = [
                'id' => $user['id'],
                'username' => $user['username'],
                'nom_complet' => $user['nom_complet'], // Pour l'affichage
                'role' => $user['role']
            ];
            header("Location: index.php?page=home");
            exit;
        } else {
            $error = "Identifiants incorrects.";
        }
    }
    // Afficher le formulaire de login
    include 'views/auth/login.html';
}

// Action : Profil (Changer Login/Password)
if (isset($_GET['action']) && $_GET['action'] == 'profile') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $new_username = $_POST['username'];
        $new_password = $_POST['password'];
        $user_id = $_SESSION['user']['id'];

        if (updateProfile($conn, $user_id, $new_username, $new_password)) {
            // Mettre à jour la session
            $_SESSION['user']['username'] = $new_username;
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Profil mis à jour !'];
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erreur : Cet identifiant est déjà pris.'];
        }
        header("Location: index.php?page=home");
        exit;
    }
}

// Action : Déconnexion
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: index.php?page=login&action=login");
    exit;
}
?>