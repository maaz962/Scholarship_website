<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['add_education'])) {
    $user_id = $_SESSION['user_id'];
    $degree_name = mysqli_real_escape_string($conn, $_POST['degree_name']);
    $institute = mysqli_real_escape_string($conn, $_POST['institute']);
    $percentage = floatval($_POST['percentage']);
    $passing_year = intval($_POST['passing_year']);

    $query = "INSERT INTO education (user_id, degree_name, institute, percentage, passing_year) 
              VALUES ('$user_id', '$degree_name', '$institute', '$percentage', '$passing_year')";

    if (mysqli_query($conn, $query)) {
        header("Location: dashboard.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: dashboard.php");
}
?>
