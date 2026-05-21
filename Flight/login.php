<?php
session_start(); // Start session for user management
include('database.php'); // Include the database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Query to check if the user exists in the database
    $sql = "SELECT id, username, email, password FROM users WHERE email = ?"; // Updated column name to 'username'
    $stmt = $conn->prepare($sql); // Prepare the statement
    $stmt->bind_param("s", $email); // Bind the email parameter to the query
    $stmt->execute(); // Execute the query
    $result = $stmt->get_result(); // Get the result of the query

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc(); // Fetch user details

        // Verify password (assuming password is hashed)
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id']; // Set session variable
            $_SESSION['user_name'] = $user['username']; // Set username
            header("Location: index.php"); // Redirect to the dashboard
            exit;
        } else {
            echo "Incorrect password!";
        }
    } else {
        echo "No user found with that email!";
    }
}
?>

<!-- Your HTML Form for Login -->
