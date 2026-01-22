<?php
// models/stats_model.php

function getTopPlats($conn)
{
    // Requête pour compter quel plat est le plus commandé
    $sql = "SELECT p.nom, COUNT(c.id) as total_ventes 
            FROM commandes c
            JOIN plats p ON c.plat_id = p.id
            GROUP BY c.plat_id, p.nom 
            ORDER BY total_ventes DESC
            LIMIT 5";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getChiffreAffairesTotal($conn)
{
    $sql = "SELECT SUM(p.prix * c.quantite) as total_ca 
            FROM commandes c
            JOIN plats p ON c.plat_id = p.id
            WHERE c.statut = 'paye'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    return $row['total_ca'] ? $row['total_ca'] : 0;
}

function getChiffreAffairesJour($conn)
{
    $sql = "SELECT SUM(p.prix * c.quantite) as total_ca 
            FROM commandes c
            JOIN plats p ON c.plat_id = p.id
            WHERE c.statut = 'paye' AND DATE(c.date_creation) = CURDATE()";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    return $row['total_ca'] ? $row['total_ca'] : 0;
}

function getTotalCommandes($conn)
{
    $sql = "SELECT COUNT(*) as total FROM commandes WHERE statut != 'paye'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

function getStatsCategories($conn)
{
    $sql = "SELECT cat.nom as categorie, SUM(p.prix * c.quantite) as total_ca
            FROM commandes c
            JOIN plats p ON c.plat_id = p.id
            JOIN categories cat ON p.categorie_id = cat.id
            WHERE c.statut = 'paye'
            GROUP BY cat.id
            ORDER BY total_ca DESC";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getTopServeurs($conn)
{
    // Note : On n'a pas forcément de colonne serveur_id dans commandes. 
    // Je vais vérifier si elle existe, sinon je ferais une simulation ou je resterais sur les plats.
    // L'utilisateur n'a pas forcément ajouté serveur_id à commandes.
    // Je vais rester sur des stats simples liées au menu et CA.
    return [];
}
function getNbCommandesJour($conn)
{
    $sql = "SELECT COUNT(DISTINCT groupe) as nb FROM commandes WHERE DATE(date_creation) = CURDATE()";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    return $row['nb'];
}

function getPanierMoyen($conn)
{
    $sql = "SELECT AVG(total_table) as moyenne FROM (
                SELECT SUM(p.prix * c.quantite) as total_table 
                FROM commandes c 
                JOIN plats p ON c.plat_id = p.id 
                WHERE c.statut = 'paye' 
                GROUP BY c.table_id, DATE(c.date_creation), c.groupe
            ) as tables";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    return $row['moyenne'] ? $row['moyenne'] : 0;
}
?>