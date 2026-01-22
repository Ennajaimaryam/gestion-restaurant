<?php
// controllers/historique_controller.php

// Protection : Seul l'admin a accès à l'historique
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    die("<h2 style='text-align:center;'>Accès refusé</h2>");
}

require_once 'models/historique_model.php';

$historique = getHistoriqueCommandes($conn, 100);

include 'views/historique/index.html';
?>