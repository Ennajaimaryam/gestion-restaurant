<?php
// models/commande_model.php

// Récupérer toutes les commandes avec les noms des plats et tables
function getAllCommandes($conn)
{
    $sql = "SELECT c.*, p.nom as plat_nom, p.prix as plat_prix, t.numero as table_numero 
            FROM commandes c
            JOIN plats p ON c.plat_id = p.id
            JOIN tables t ON c.table_id = t.id
            ORDER BY c.date_creation DESC";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Récupérer les commandes d'une table spécifique (non payées)
function getCommandesByTable($conn, $table_id)
{
    $table_id = (int) $table_id;
    $sql = "SELECT c.*, p.nom as plat_nom, p.prix as plat_prix 
            FROM commandes c
            JOIN plats p ON c.plat_id = p.id
            WHERE c.table_id = $table_id AND c.statut != 'paye'";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Créer une commande
function createCommande($conn, $table_id, $plat_id, $quantite)
{
    $table_id = (int) $table_id;
    $plat_id = (int) $plat_id;
    $quantite = (int) $quantite;

    // Quand on crée une commande, la table devient occupée
    require_once 'models/table.php';
    updateTableStatus($conn, $table_id, 'occupee');

    $sql = "INSERT INTO commandes (table_id, plat_id, quantite, statut) VALUES ($table_id, $plat_id, $quantite, 'en_attente')";
    return mysqli_query($conn, $sql);
}

// Changer le statut (ex: 'servi')
function updateStatusCommande($conn, $id, $statut)
{
    $id = (int) $id;
    $statut = mysqli_real_escape_string($conn, $statut);
    $sql = "UPDATE commandes SET statut = '$statut' WHERE id = $id";
    return mysqli_query($conn, $sql);
}

// Payer toutes les commandes d'une table (Clôturer)
function payCommandesByTable($conn, $table_id)
{
    $table_id = (int) $table_id;

    // Libérer la table quand on paie
    require_once 'models/table.php';
    updateTableStatus($conn, $table_id, 'vide');

    $sql = "UPDATE commandes SET statut = 'paye' WHERE table_id = $table_id AND statut != 'paye'";
    return mysqli_query($conn, $sql);
}
?>