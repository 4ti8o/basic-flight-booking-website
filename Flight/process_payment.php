<?php 
session_start();
header('Content-Type: application/json');

// Include the database connection file
require_once 'database.php';

// Retrieve user_id from session (if logged in)
$user_id = $_SESSION['user_id'] ?? null; // Ensure user_id exists in session
$flight_id = $_POST['flight_id'] ?? null; // Flight ID passed from the form
$passenger_id = $_POST['passenger_id'] ?? null; // Passenger ID (optional)
$promo_code = $_POST['promo_code'] ?? null; // Promo code, if applicable
$total_price = $_POST['total_price'] ?? '0.00'; // Total price from the form
$contact_name = $_POST['contact_name'] ?? ''; // Contact name from the form
$contact_email = $_POST['contact_email'] ?? ''; // Contact email from the form
$passenger_count = $_POST['passenger_count'] ?? 1; // Default to 1 passenger if not provided
$booking_reference = $_POST['booking_reference'] ?? 'BOOK' . time() . rand(1000, 9999); // Generate unique booking reference

// Basic validation
if (empty($user_id) || empty($flight_id) || empty($contact_name) || empty($contact_email)) {
    echo json_encode(['success' => false, 'message' => 'Missing required details']);
    exit();
}

// Check if passenger_id exists in the passengers table (if provided)
if ($passenger_id !== null) {
    $check_passenger_sql = "SELECT COUNT(*) FROM passengers WHERE passenger_id = $passenger_id";
    $result = $conn->query($check_passenger_sql);
    $row = $result->fetch_row();
    $count = $row[0];

    if ($count == 0) {
        echo json_encode(['success' => false, 'message' => 'Passenger ID does not exist']);
        exit();
    }
} else {
    // If passenger_id is not provided, insert a new passenger (without passenger_type)
    $insert_passenger_sql = "INSERT INTO passengers (flight_id, number_of_passengers, name, email) 
                             VALUES ($flight_id, $passenger_count, '$contact_name', '$contact_email')";

    if ($conn->query($insert_passenger_sql)) {
        $passenger_id = $conn->insert_id; // Get the inserted passenger_id
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to insert new passenger.']);
        exit();
    }
}

// Prepare the SQL query to insert the booking details into the database
$sql = "INSERT INTO bookings (user_id, flight_id, passenger_id, promo_code, total_price, booking_date, contact_name, contact_email, passenger_count, booking_reference)
        VALUES ($user_id, $flight_id, $passenger_id, '$promo_code', $total_price, NOW(), '$contact_name', '$contact_email', $passenger_count, '$booking_reference')";

// Execute the statement and check for errors
if ($conn->query($sql)) {
    // Redirect to the confirmation page with the booking reference
    header('Location: confirmation.php?booking_reference=' . $booking_reference);
    exit();
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to process booking.']);
}

// Close the connection
$conn->close();
?>
