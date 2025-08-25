<?php
session_start();
include "config.php";

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit();
}

// Handle delete
if (isset($_GET["delete"])) {
    $id = intval($_GET["delete"]);
    $conn->query("DELETE FROM messages WHERE id=$id");
}

// Fetch messages
$result = $conn->query("SELECT * FROM messages ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Admin Dashboard</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>
<main>
    <h2>Messages</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo htmlspecialchars($row["name"]); ?></td>
                <td><?php echo htmlspecialchars($row["email"]); ?></td>
                <td><?php echo nl2br(htmlspecialchars($row["message"])); ?></td>
                <td><?php echo $row["created_at"]; ?></td>
                <td><a href="admin.php?delete=<?php echo $row["id"]; ?>" onclick="return confirm('Delete this message?')">Delete</a></td>
            </tr>
        <?php endwhile; ?>
    </table>
</main>
</body>
</html>