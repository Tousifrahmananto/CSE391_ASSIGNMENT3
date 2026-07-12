<?php
session_start();

function admin_logged_in() {
    return !empty($_SESSION['admin_logged_in']);
}

function require_admin() {
    if (!admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
}
?>
