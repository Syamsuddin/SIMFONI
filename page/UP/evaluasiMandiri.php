<?php
session_start();

// Access control: Only allow Penanggungjawab_UP to access this module
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Penanggungjawab_UP') {
    // Optionally, redirect to a no access page or display an error message
    header('Location: /page/no_access.php');
    exit;
}

// ...existing code...