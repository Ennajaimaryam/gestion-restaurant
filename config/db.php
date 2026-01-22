<?php
// Désactiver le rapport d'erreurs automatique sous forme d'exceptions (Comportement PHP 8.1+ par défaut)
// Cela permet de gérer les erreurs avec des if() comme appris en cours classique
mysqli_report(MYSQLI_REPORT_OFF);

// Configuration
$host = "localhost";
$user = "root";
$password = "YOUR PASSWORD"; 
$dbname = "restaurant_db";
$port = 3307; // Par défaut MySQL utilise le port 3306.

// 1. Tenter de se connecter D'ABORD au serveur seulement
$conn = mysqli_connect($host, $user, $password, "", $port);

// Vérifier si la connexion au serveur a échoué (Ex: mauvais mot de passe ou MySQL éteint)
if (!$conn) {
    die("<div style='font-family:sans-serif; padding:20px; background:#fff5f5; border:2px solid #fc8181; color:#c53030; max-width:600px; margin:20px auto; border-radius:8px;'>
            <h2 style='margin-top:0;'>⚠️ Erreur de connexion MySQL</h2>
            <p>Impossible de se connecter au serveur de base de données.</p>
            <p><strong>Message technique :</strong> " . mysqli_connect_error() . "</p>
            <hr style='border:none; border-top:1px solid #fc8181;'>
            <p><strong>Solutions possibles :</strong></p>
            <ul>
                <li>Vérifiez que WAMP / XAMPP est bien lancé.</li>
                <li>Vérifiez si l'utilisateur 'root' a un mot de passe (fichier <code>config/db.php</code>).</li>
            </ul>
         </div>");
}

// 2. Tenter de sélectionner la base de données
$db_selected = mysqli_select_db($conn, $dbname);

// Vérifier si la base de données existe
if (!$db_selected) {
    die("<div style='font-family:sans-serif; padding:20px; background:#feebc8; border:2px solid #f6ad55; color:#c05621; max-width:600px; margin:20px auto; border-radius:8px;'>
            <h2 style='margin-top:0;'>⚠️ Base de données introuvable</h2>
            <p>La connexion au serveur est réussie, mais la base <strong>'$dbname'</strong> n'existe pas.</p>
            <hr style='border:none; border-top:1px solid #f6ad55;'>
            <p><strong>Action requise :</strong></p>
            <ol>
                <li>Ouvrez <strong>phpMyAdmin</strong> (http://localhost/phpmyadmin).</li>
                <li>Allez dans l'onglet 'Importer'.</li>
                <li>Choisissez le fichier <code>restaurant_db.sql</code> situé à la racine du projet.</li>
                <li>Cliquez sur 'Exécuter' en bas.</li>
                <li>Rechargez cette page.</li>
            </ol>
         </div>");
}

// Définir l'encodage pour éviter les problèmes d'accents
mysqli_set_charset($conn, "utf8");
?>