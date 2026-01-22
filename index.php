<?php
// Point d'entrée principal (Router)

// 1. Démarrer la session (IMPORTANT : Doit être la première chose)
session_start();

// Inclusion de la configuration de la base de données
require_once 'config/db.php';

// Gestion du routage
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// 2. VÉRIFICATION SÉCURITÉ : Si l'utilisateur n'est pas connecté et qu'il ne demande pas la page login
if (!isset($_SESSION['user']) && $page != 'login') {
    // On le force à aller sur login
    header("Location: index.php?page=login&action=login");
    exit;
}

// Pour la page de login, on n'affiche pas le header/footer habituel
if ($page == 'login') {
    require_once 'controllers/auth_controller.php';
    mysqli_close($conn);
    exit;
}

// Inclusion de l'en-tête HTML (Sauf pour login)
include 'views/layout/header.html';

switch ($page) {
    case 'home':
        require_once 'controllers/home_controller.php';
        break;
    case 'plats':
        require_once 'controllers/plat_controller.php';
        break;
    case 'commandes':
        require_once 'controllers/commande_controller.php';
        break;
    case 'stock':
        require_once 'controllers/stock_controller.php';
        break;
    case 'historique':
        require_once 'controllers/historique_controller.php';
        break;
    case 'stats':
        require_once 'controllers/stats_controller.php';
        break;
    case 'users':
        require_once 'controllers/user_controller.php';
        break;
    case 'tables':
        require_once 'controllers/table_controller.php';
        break;
    case 'pointage':
        require_once 'controllers/pointage_controller.php';
        break;
    default:
        echo "<h1>404 - Page non trouvée</h1>";
        break;
}

// Inclusion du pied de page HTML
include 'views/layout/footer.html';

// Fermer la connexion (bonne pratique en MySQLi procédural explicite)
mysqli_close($conn);
?>