<?php
include 'connection.php';

$sql = "select * from userinfo";
$result = $con->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Home Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">Facebook</div>

<div class="main-container">

    <div class="sidebar-left">
        <h3>Navigation</h3>
        <ul>
            <li>Home</li>
            <li>Create Post</li>
            <li>Friends</li>
            <li>Groups</li>
        </ul>
    </div>


    <div class="container">
        <h1>Welcome to the Facebook</h1>
        <form action="submit.php" method="post">
            <input type="text" name="name" placeholder="Enter your name" required>
            <textarea name="post" placeholder= "what's on your mind?" required></textarea>
            <button type="submit">Post</button>
        </form>

        <div class="posts">
            <h2>Recent Posts</h2>
            <?php 
            if ($result->num_rows > 0) {
                while ($row = $result ->fetch_assoc()) {
                    echo '<div class="post">';
                    echo "<h3>" . htmlspecialchars($row['name']) . "</h3>";
                    echo "<p>" . htmlspecialchars($row['post']) . "</p>";
                    echo "<a href='update.php?id=" . $row['id'] . "'>Update</a> | ";
                    echo "<a href='delete.php?id=" . $row['id'] . "' onclick=\"return confirm('Are you sure you want to delete this post?');\">Delete</a>";
                    echo "</div>";
                }
            }
            $con->close(); 
            ?>
        </div>
    </div>

    <div class="sidebar-right">
        <img src="arefin.jpg" alt="Profile Image" class="profile-pic">
        <p><strong>Arefin Ahmed</strong></p>
        <ul>
            <li>Notifications</li>
            <li>Messages</li>
            <li>Settings</li>
        </ul>
    </div>

</div>

</body>
</html>
