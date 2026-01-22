<?php
// models/historique_model.php

// Récupérer l'historique des commandes payées
function getHistoriqueCommandes($conn, $limit = 50)
{
    $limit = (int) $limit;
    $sql = "SELECT c.*, p.nom as plat_nom, p.prix as plat_prix, t.numero as table_numero 
            FROM commandes c
            JOIN plats p ON c.plat_id = p.id
            JOIN tables t ON c.table_id = t.id
            WHERE c.statut = 'paye'
            ORDER BY c.date_creation DESC
            LIMIT $limit";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>