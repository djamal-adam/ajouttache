<?php
session_start();
function estConnecte() {
    return isset($_SESSION['user_id']);
}
function estAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin';
}
if (!estConnecte() && basename($_SERVER['PHP_SELF']) != 'login.php') {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'] ?? 0;
$user_nom = $_SESSION['user_nom'] ?? '';
$user_role = $_SESSION['user_role'] ?? 'utilisateur';
?>