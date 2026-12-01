<?php

session_start();

function checkRole($requiredRole) {

    if (!isset($_SESSION['user_id'])) {
        header("Location: ../login.php");
        exit();
    }

    if ($_SESSION['role'] !== $requiredRole) {
        die("Access Denied! You do not have permission.");
    }
}

?>