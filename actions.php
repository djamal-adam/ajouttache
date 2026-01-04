<?php
// AJOUTEZ CES LIGNES AU DÉBUT DU FICHIER
// session_start();
include 'db.php';

// Vérifier connexion
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];
// 1. AJOUTER
if (isset($_POST['action']) && $_POST['action'] === 'ajouter') {
    extract($_POST);
   
    $stmt = $pdo->prepare("INSERT INTO taches (titre, description, statut, utilisateur_id) VALUES (?, ?, ?, ?)");
    $stmt->execute([$titre, $description, $statut, $user_id]);
    
    header("Location: index.php");
    exit;
}

// 2. SUPPRIMER
if (isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];
    
    if ($user_role === 'admin') {
        $stmt = $pdo->prepare("DELETE FROM taches WHERE id = ?");
        $stmt->execute([$id]);
    } else {
        $stmt = $pdo->prepare("DELETE FROM taches WHERE id = ? AND utilisateur_id = ?");
        $stmt->execute([$id, $user_id]);
    }
    
    header("Location: index.php");
    exit;
}

// 3. RÉCUPÉRER POUR MODIFIER
$tache_a_modifier = null;

if (isset($_GET['modifier'])) {
    $id = $_GET['modifier'];
   // MODIFIEZ pour vérifier les droits
    if ($user_role === 'admin') {
        $stmt = $pdo->prepare("SELECT * FROM taches WHERE id = ?");
        $stmt->execute([$id]);
    } else {
        $stmt = $pdo->prepare("SELECT * FROM taches WHERE id = ? AND utilisateur_id = ?");
        $stmt->execute([$id, $user_id]); 
    }
}
if (isset($_POST['action']) && $_POST['action'] === 'modifier') {
    $id = $_POST['id'];
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $statut = $_POST['statut'];

    if ($user_role === 'admin') {
        $stmt = $pdo->prepare("UPDATE taches SET titre = ?, description = ?, statut = ? WHERE id = ?");
        $stmt->execute([$titre, $description, $statut, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE taches SET titre = ?, description = ?, statut = ? WHERE id = ? AND utilisateur_id = ?");
        $stmt->execute([$titre, $description, $statut, $id, $user_id]);
    }
    
    header("Location: index.php");
    exit;
}

// 5. RÉCUPÉRER LISTE DES TACHES
if ($user_role === 'admin') {
    // Admin voit toutes les taches
    $taches = $pdo->query("SELECT * FROM taches ORDER BY id DESC")->fetchAll();
} else {
    // Utilisateur voit seulement ses taches
    $stmt = $pdo->prepare("SELECT * FROM taches WHERE utilisateur_id = ? ORDER BY id DESC");
    $stmt->execute([$user_id]);
    $taches = $stmt->fetchAll();
}
?>