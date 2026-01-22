<?php
// models/plat_model.php

// Récupérer tous les plats avec leur catégorie
function getAllPlats($conn)
{
    $sql = "SELECT p.*, c.nom as categorie_nom, c.couleur as categorie_couleur 
            FROM plats p
            LEFT JOIN categories c ON p.categorie_id = c.id
            ORDER BY c.nom, p.nom";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Ajouter un plat
function addPlat($conn, $nom, $description, $prix, $categorie_id)
{
    // Validation
    if (empty($nom) || $prix <= 0) {
        return false;
    }

    // Échapper les caractères spéciaux pour la sécurité
    $nom = mysqli_real_escape_string($conn, $nom);
    $description = mysqli_real_escape_string($conn, $description);
    $categorie_id = (int) $categorie_id;
    $prix = (float) $prix;

    $sql = "INSERT INTO plats (nom, description, prix, categorie_id) 
            VALUES ('$nom', '$description', $prix, $categorie_id)";
    return mysqli_query($conn, $sql);
}

// Supprimer un plat
function deletePlat($conn, $id)
{
    $id = (int) $id; // Force le type en entier pour sécurité
    $sql = "DELETE FROM plats WHERE id = $id";
    return mysqli_query($conn, $sql);
}

// Récupérer un plat par ID
function getPlatById($conn, $id)
{
    $id = (int) $id;
    $sql = "SELECT * FROM plats WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}

// Modifier un plat
function updatePlat($conn, $id, $nom, $description, $prix, $categorie_id)
{
    // Validation
    if (empty($nom) || $prix <= 0) {
        return false;
    }

    $id = (int) $id;
    $nom = mysqli_real_escape_string($conn, $nom);
    $description = mysqli_real_escape_string($conn, $description);
    $categorie_id = (int) $categorie_id;
    $prix = (float) $prix;

    $sql = "UPDATE plats SET nom='$nom', description='$description', prix=$prix, categorie_id=$categorie_id WHERE id=$id";
    return mysqli_query($conn, $sql);
}
?>