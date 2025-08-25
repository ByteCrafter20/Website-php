<?php
$title = "Contact Us";
$success = "";
$error = "";

include "config.php"; // Database connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $message = htmlspecialchars($_POST["message"]);

    if ($name && $email && $message) {
        $stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            $success = "✅ Thank you, $name! Your message has been saved.";
        } else {
            $error = "⚠️ Database error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $error = "⚠️ Please fill in all fields.";
    }
}
include "header.php";
?>
<section>
    <h2>Contact Us</h2>
    <?php if ($success): ?>
        <p class="success"><?php echo $success; ?></p>
    <?php elseif ($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>
    <form method="post" action="contact.php">
        <label>Name:</label>
        <input type="text" name="name" required>
        <label>Email:</label>
        <input type="email" name="email" required>
        <label>Message:</label>
        <textarea name="message" required></textarea>
        <button type="submit">Send</button>
    </form>
</section>
<?php include "footer.php"; ?>