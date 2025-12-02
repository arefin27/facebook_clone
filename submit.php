<?php 
include "connection.php";

$username = trim($_POST['name']);
$post = trim($_POST['post']);

$sql = "INSERT INTO userinfo (name, post) VALUES ('$username', '$post')";

if ($con->query($sql) === TRUE) {
    header("Location: index.php");
    exit;
} else {
    echo "Error: " . $con->error;
}

$con->close();
?>
