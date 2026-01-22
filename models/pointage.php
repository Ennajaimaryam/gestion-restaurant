<?php
// Modèle pour la gestion des pointages

function getPointageAujourdhui($conn, $user_id)
{
    $date = date('Y-m-d');
    // On cherche d'abord s'il y a une session ouverte (sans heure de sortie)
    $query = "SELECT * FROM pointages WHERE user_id = $user_id AND date_pointage = '$date' AND heure_sortie IS NULL ORDER BY id DESC LIMIT 1";
    $result = mysqli_query($conn, $query);
    $active = mysqli_fetch_assoc($result);

    if ($active)
        return $active;

    // Sinon on prend la dernière session terminée de la journée pour l'affichage du résumé
    $query = "SELECT * FROM pointages WHERE user_id = $user_id AND date_pointage = '$date' ORDER BY id DESC LIMIT 1";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

function enregistrerEntree($conn, $user_id)
{
    $date = date('Y-m-d');
    $heure = date('H:i:s');

    // Vérifier s'il y a déjà une session OUVERTE aujourd'hui
    $query = "SELECT id FROM pointages WHERE user_id = $user_id AND date_pointage = '$date' AND heure_sortie IS NULL";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) > 0)
        return false; // Déjà en poste

    $query = "INSERT INTO pointages (user_id, date_pointage, heure_entree) VALUES ($user_id, '$date', '$heure')";
    return mysqli_query($conn, $query);
}

function enregistrerSortie($conn, $user_id)
{
    $date = date('Y-m-d');
    $heure = date('H:i:s');

    // On ferme SEULEMENT la dernière session ouverte
    $query = "UPDATE pointages SET heure_sortie = '$heure' 
              WHERE user_id = $user_id AND date_pointage = '$date' AND heure_sortie IS NULL 
              ORDER BY id DESC LIMIT 1";
    return mysqli_query($conn, $query);
}

function getAllPointages($conn)
{
    $query = "SELECT p.*, u.nom_complet, u.username 
              FROM pointages p 
              JOIN users u ON p.user_id = u.id 
              ORDER BY p.date_pointage DESC, p.heure_entree DESC";
    return mysqli_query($conn, $query);
}
?>