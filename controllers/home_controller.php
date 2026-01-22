<?php
// controllers/home_controller.php
// Page d'accueil simple

require_once 'models/stats_model.php';
require_once 'models/pointage.php';

$caTotal = getChiffreAffairesTotal($conn);
$user_id = $_SESSION['user']['id'];
$pointage_du_jour = getPointageAujourdhui($conn, $user_id);

include 'views/home/index.html';
?>