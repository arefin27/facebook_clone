<?php
// update.php
include 'connection.php'; // uses your connection.php which defines $con. :contentReference[oaicite:2]{index=2}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // handle form submission (update)
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $post = isset($_POST['post']) ? trim($_POST['post']) : '';

    if ($id <= 0) {
        echo "Invalid ID.";
        exit;
    }

    // prepared statement to avoid SQL injection
    $stmt = $con->prepare("UPDATE userinfo SET name = ?, post = ? WHERE id = ?");
    if ($stmt === false) {
        echo "Prepare failed: " . htmlspecialchars($con->error);
        exit;
    }
    $stmt->bind_param("ssi", $name, $post, $id);

    if ($stmt->execute()) {
        $stmt->close();
        $con->close();
        header("Location: index.php");
        exit;
    } else {
        echo "Error updating post: " . htmlspecialchars($stmt->error);
        $stmt->close();
        $con->close();
        exit;
    }
}

// if GET, show the form pre-filled
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    echo "No valid post ID provided.";
    exit;
}

$stmt = $con->prepare("SELECT name, post FROM userinfo WHERE id = ?");
if ($stmt === false) {
    echo "Prepare failed: " . htmlspecialchars($con->error);
    exit;
}
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($name, $post);
if (!$stmt->fetch()) {
    echo "Post not found.";
    $stmt->close();
    $con->close();
    exit;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Update Post</title>
    <link rel="stylesheet" href="style.css"> <!-- optional -->
    <style>
      /* small inline tweaks so it looks reasonable even without style.css */
      body { font-family: Arial, sans-serif; padding: 20px; background:#f0f2f5; }
      form { background:#fff; padding:15px; border-radius:8px; max-width:600px; }
      input[type="text"], textarea { width:100%; padding:10px; margin-bottom:10px; border-radius:6px; border:1px solid #ccc; }
      button { padding:10px 16px; border:none; border-radius:6px; background:#1877f2; color:#fff; cursor:pointer; }
    </style>
</head>
<body>
    <h2>Update Post</h2>
    <form action="update.php" method="post">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
        <label>
            Name:
            <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
        </label>
        <label>
            Post:
            <textarea name="post" rows="6" required><?php echo htmlspecialchars($post); ?></textarea>
        </label>
        <button type="submit">Save Changes</button>
        &nbsp;<a href="index.php">Cancel</a>
    </form>
</body>
</html>
