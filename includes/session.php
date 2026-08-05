<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check Customer Login

function checkCustomerLogin()
{
    if (!isset($_SESSION['customer_id'])) {
        header("Location: login.php");
        exit();
    }
}

// Check Admin Login

function checkAdminLogin()
{
    if (!isset($_SESSION['admin_id'])) {
        header("Location: login.php");
        exit();
    }
}

?>