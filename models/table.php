<?php
// Modèle pour la gestion des tables

function getAllTables($conn)
{
    // On sélectionne les tables et on calcule le nombre de commandes actives (non payées)
    // Cela permet de garantir que la table affiche le bon statut même si l'admin a oublié de changer manuellement
    $query = "SELECT t.*, 
              (SELECT COUNT(*) FROM commandes c WHERE c.table_id = t.id AND c.statut != 'paye') as active_orders
              FROM tables t 
              ORDER BY numero ASC";
    return mysqli_query($conn, $query);
}

function updateTableStatus($conn, $table_id, $status, $heure_reservation = null, $date_reservation = null)
{
    $table_id = (int) $table_id;
    $status = mysqli_real_escape_string($conn, $status);

    if ($status == 'reservee') {
        $heure = $heure_reservation ? "'" . mysqli_real_escape_string($conn, $heure_reservation) . "'" : "NULL";
        $date = $date_reservation ? "'" . mysqli_real_escape_string($conn, $date_reservation) . "'" : "NULL";
        $query = "UPDATE tables SET statut = '$status', heure_reservation = $heure, date_reservation = $date WHERE id = $table_id";
    } else {
        // Si on change vers Libre ou Occupé, on vide les infos de réservation
        $query = "UPDATE tables SET statut = '$status', heure_reservation = NULL, date_reservation = NULL WHERE id = $table_id";
    }
    return mysqli_query($conn, $query);
}

function addTable($conn, $numero, $places)
{
    $query = "INSERT INTO tables (numero, places, statut) VALUES ($numero, $places, 'vide')";
    return mysqli_query($conn, $query);
}

function deleteTable($conn, $table_id)
{
    $query = "DELETE FROM tables WHERE id = $table_id";
    return mysqli_query($conn, $query);
}
?>