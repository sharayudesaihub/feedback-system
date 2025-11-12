<?php
include('../includes/db.php');

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($conn, "DELETE FROM feedbacks WHERE id=$id");
}
header("Location: dashboard.php");
?>
