<?php require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_unset();
    session_destroy();
    setcookie(session_name(), '', time() - 3600, '/');
}
header('Location: index.php');
