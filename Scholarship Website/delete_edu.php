<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (isset($_get['id'])) {
    $id = intval($_GET['id']);
    $user_id = $_SESSION['user_id'];

    // Ensure users can only delete their own data
    $query = "DELETE FROM education WHERE id = '$id' AND user_id = '$user_id'";
    
    if (mysqli_query($conn, $query)) {
        header("Location: dashboard.php");
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    // If getting 'id' from param fails, try $_REQUEST or just redirect
    if (isset($_GET['id'])) {
         $id = intval($_GET['id']);
         $user_id = $_SESSION['user_id'];
         $query = "DELETE FROM education WHERE id = '$id' AND user_id = '$user_id'";
         mysqli_query($conn, $query);
    }
    header("Location: dashboard.php");
}
?>
