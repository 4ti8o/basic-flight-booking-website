<?php
session_start(); // Start session for user management
include('database.php'); // Include the database connection

// Ensure the request is POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.html"); // Redirect if not a POST request
    exit;
}

$username = trim($_POST['username'] ?? ''); // Basic sanitization
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Basic input validation
if (empty($username) || empty($email) || empty($password)) {
    echo "<script>alert('All fields are required!'); window.location.href = 'register.html';</script>";
    exit;
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Invalid email format!'); window.location.href = 'register.html';</script>";
    exit;
}

// Check if email already exists
$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Email already exists
    echo "<script>alert('An account already exists for this email!'); window.location.href = 'register.html';</script>";
    exit;
}

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert new user into the database
$sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $email, $hashed_password);

if ($stmt->execute()) {
    // Get the newly inserted user's ID
    $user_id = $conn->insert_id;

    // Set session variables
    $_SESSION['user_id'] = $user_id;
    $_SESSION['user_name'] = $username;

    // Redirect to index.php
    header("Location: index.php");
    exit;
} else {
    echo "<script>alert('Error: " . $conn->error . "'); window.location.href = 'register.html';</script>";
    exit;
}

// Close statement and connection (optional, depending on your database.php)
$stmt->close();
$conn->close();
?>