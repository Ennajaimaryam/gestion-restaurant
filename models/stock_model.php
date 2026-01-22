<?php
// models/stock_model.php

// --- INGRÉDIENTS ---

function getAllIngredients($conn)
{
    $sql = "SELECT i.*, f.nom as fournisseur_nom 
            FROM ingredients i
            LEFT JOIN fournisseurs f ON i.fournisseur_id = f.id";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function addIngredient($conn, $nom, $quantite, $unite, $fournisseur_id, $stock_alerte)
{
    $nom = mysqli_real_escape_string($conn, $nom);
    $unite = mysqli_real_escape_string($conn, $unite);
    $fournisseur_id = (int) $fournisseur_id;
    $stock_alerte = (float) $stock_alerte;

    $sql = "INSERT INTO ingredients (nom, quantite_stock, unite, fournisseur_id, stock_alerte) 
            VALUES ('$nom', $quantite, '$unite', $fournisseur_id, $stock_alerte)";
    return mysqli_query($conn, $sql);
}

function deleteIngredient($conn, $id)
{
    $id = (int) $id;
    $sql = "DELETE FROM ingredients WHERE id = $id";
    return mysqli_query($conn, $sql);
}

// --- FOURNISSEURS ---

function getAllFournisseurs($conn)
{
    $sql = "SELECT * FROM fournisseurs";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function addFournisseur($conn, $nom, $email, $telephone)
{
    $nom = mysqli_real_escape_string($conn, $nom);
    $email = mysqli_real_escape_string($conn, $email);
    $telephone = mysqli_real_escape_string($conn, $telephone);

    $sql = "INSERT INTO fournisseurs (nom, email, telephone) VALUES ('$nom', '$email', '$telephone')";
    return mysqli_query($conn, $sql);
}
?>