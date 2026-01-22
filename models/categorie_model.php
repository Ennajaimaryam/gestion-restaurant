<?php
// models/categorie_model.php

function getAllCategories($conn)
{
    $sql = "SELECT * FROM categories ORDER BY nom";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getCategorieById($conn, $id)
{
    $id = (int) $id;
    $sql = "SELECT * FROM categories WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}
?>