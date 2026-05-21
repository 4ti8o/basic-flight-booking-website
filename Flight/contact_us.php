<?php
session_start();
include 'database.php'; // Include the database connection

$showPopup = false; // Initialize a variable to control the popup display

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    // Prepare and execute the SQL statement to insert the message into the database
    $stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);

    if ($stmt->execute()) {
        $showPopup = true; // Set the flag to true on successful insertion
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - MANSA AIR</title>
    <link rel="stylesheet" href="css/contact.css">
    <link rel="stylesheet" href="css/index.css">
</head>
<body>
    <script>
        <?php if ($showPopup): ?>
            // Show a success message in a popup
            alert("Thank you! Your message has been received.");
            // Redirect to index.php after the popup
            window.location.href = "index.php";
        <?php endif; ?>
    </script>
</body>
</html>
