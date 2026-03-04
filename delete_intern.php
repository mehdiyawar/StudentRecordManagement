

<?php

include 'config.php';
session_start();

if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Delete related records first (attendance, performance)
    mysqli_query($conn, "DELETE FROM attendance WHERE intern_id = $id");
    mysqli_query($conn, "DELETE FROM performance WHERE intern_id = $id");
    
    // Delete intern
    $sql = "DELETE FROM interns WHERE intern_id = $id";
    
    if(mysqli_query($conn, $sql)) {
        header("Location: view_interns.php?msg=deleted");
    } else {
        echo "Error deleting: " . mysqli_error($conn);
    }
} else {
    header("Location: view_interns.php");
}
exit();
?>