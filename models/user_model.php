<?php
// models/user_model.php

// Récupérer tous les utilisateurs
function getAllUsers($conn)
{
    $sql = "SELECT * FROM users ORDER BY role, username";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Ajouter un utilisateur
function checkLogin($conn, $username, $password)
{
    $username = mysqli_real_escape_string($conn, $username);
    // Dans ce projet académique, mots de passe en clair.
    // En prod : password_verify()
    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        return $row;
    }
    return false;
}

// Ajouter un utilisateur
function addUser($conn, $username, $password, $role, $nom_complet)
{
    // Échapper les données
    $username = mysqli_real_escape_string($conn, $username);
    $password = mysqli_real_escape_string($conn, $password); // Password stocké en clair (Pédagogique)
    $role = mysqli_real_escape_string($conn, $role);
    $nom_complet = mysqli_real_escape_string($conn, $nom_complet);

    // Vérifier si username existe déjà
    $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
    if (mysqli_num_rows($check) > 0) {
        return false; // Existe déjà
    }

    $sql = "INSERT INTO users (username, password, role, nom_complet) 
            VALUES ('$username', '$password', '$role', '$nom_complet')";
    return mysqli_query($conn, $sql);
}

// Supprimer un utilisateur
function deleteUser($conn, $id)
{
    $id = (int) $id;
    // Protection : On empêche de supprimer l'admin principal (ID 1 par convention ici)
    // ou on pourrait vérifier le username 'admin'
    $sql = "DELETE FROM users WHERE id = $id AND username != 'admin'";
    return mysqli_query($conn, $sql);
}
// Mettre à jour le profil (Login et Password)
function updateProfile($conn, $user_id, $new_username, $new_password)
{
    $user_id = (int) $user_id;
    $new_username = mysqli_real_escape_string($conn, $new_username);
    $new_password = mysqli_real_escape_string($conn, $new_password);

    // Vérifier si le nouveau login est déjà utilisé par un autre
    $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$new_username' AND id != $user_id");
    if (mysqli_num_rows($check) > 0) {
        return false;
    }

    $sql = "UPDATE users SET username = '$new_username', password = '$new_password' WHERE id = $user_id";
    return mysqli_query($conn, $sql);
}
?>