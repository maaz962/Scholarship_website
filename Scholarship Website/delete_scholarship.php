<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    die("Access Denied");
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "DELETE FROM scholarships WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        header("Location: admin_panel.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: admin_panel.php");
}
?>
