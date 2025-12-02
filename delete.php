<?php
include 'connection.php';

$id = $_GET['id'];

$sql = "DELETE FROM userinfo WHERE id = $id";

if ($con->query($sql) === TRUE) {
    header("Location: index.php");
    exit;
} else {
    echo "Error deleting post: " . $con->error;
}

$con->close();
?>
