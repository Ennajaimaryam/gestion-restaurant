<?php
// controllers/stock_controller.php

// Protection : Seuls admin et chef ont accès aux stocks
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin', 'chef'])) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Accès refusé.'];
    header("Location: index.php?page=home");
    exit;
}

require_once 'models/stock_model.php';

// Si formulaire soumis pour ajouter ingrédient
if (isset($_POST['add_ingredient'])) {
    $stock_alerte = isset($_POST['stock_alerte']) ? $_POST['stock_alerte'] : 5;
    addIngredient($conn, $_POST['nom'], $_POST['quantite'], $_POST['unite'], $_POST['fournisseur_id'], $stock_alerte);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Ingrédient ajouté avec seuil d\'alerte.'];
    header("Location: index.php?page=stock");
    exit;
}

// Si formulaire soumis pour ajouter fournisseur
if (isset($_POST['add_fournisseur'])) {
    addFournisseur($conn, $_POST['nom'], $_POST['email'], $_POST['telephone']);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Fournisseur enregistré.'];
    header("Location: index.php?page=stock");
    exit;
}

// Suppression ingrédient
if (isset($_GET['action']) && $_GET['action'] == 'delete_ingredient' && isset($_GET['id'])) {
    deleteIngredient($conn, $_GET['id']);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Ingrédient supprimé.'];
    header("Location: index.php?page=stock");
    exit;
}

// Récupération des données pour la vue
$ingredients = getAllIngredients($conn);
$fournisseurs = getAllFournisseurs($conn);

// Identifier les produits en alerte
$alertes_stock = array_filter($ingredients, function ($ing) {
    return $ing['quantite_stock'] <= $ing['stock_alerte'];
});

include 'views/stock/index.html';
?>