<?php
session_start();
include 'database.php'; // Include your database connection

$departure_city = $_POST['departure_city'];
$arrival_city = $_POST['arrival_city'];

// Step 1: Get airport IDs for the departure and arrival cities
$departure_airport_query = "SELECT airport_id FROM airports WHERE city = ?";
$arrival_airport_query = "SELECT airport_id FROM airports WHERE city = ?";

// Prepare and execute the departure airport query
$stmt1 = $conn->prepare($departure_airport_query);
$stmt1->bind_param("s", $departure_city);
$stmt1->execute();
$departure_result = $stmt1->get_result();
$departure_airport = $departure_result->fetch_assoc()['airport_id'] ?? null; // Get the airport ID

// Prepare and execute the arrival airport query
$stmt2 = $conn->prepare($arrival_airport_query);
$stmt2->bind_param("s", $arrival_city);
$stmt2->execute();
$arrival_result = $stmt2->get_result();
$arrival_airport = $arrival_result->fetch_assoc()['airport_id'] ?? null; // Get the airport ID

// Check if both airport IDs are found
if ($departure_airport && $arrival_airport) {
    // Step 2: Use airport IDs to search for flights
    $flight_query = "SELECT * FROM flights WHERE departure_airport_id = ? AND arrival_airport_id = ?";
    $stmt3 = $conn->prepare($flight_query);
    $stmt3->bind_param("ii", $departure_airport, $arrival_airport);
    $stmt3->execute();
    $result = $stmt3->get_result(); // Store results to display in HTML
} else {
    $result = null;
    echo "<p>One or both cities were not found in our airport database.</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MANSA AIR Home</title>
    <link rel="icon" href="resources/FAVICON.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@500&family=Kanit&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/search.css">
    <script src="js/main.js" defer></script>
</head>

<body>
    <header>
        <div class="navbar">

            <div class="logotx">
                <li><a class="logotx" href="index.php">MANSA AIR</a></li>
            </div>

            <div class="user-nav">
                <div class="userinfo">
                    <h class="username"> Welcome, 
                        <?php
                            // Check if the user is logged in or a guest
                            echo htmlspecialchars($_SESSION['user_name'] ?? 'Guest');
                        ?> !
                    </h>
                </div>

                <div class="nav">
                    <ul>
                        <li><a href="my_bookings.php">MY BOOKINGS</a></li>
                        <li><a href="destinations.php">DESTINATIONS</a></li>
                        <li><a href="blog.php">BLOG</a></li>
                        <li><a href="faqs.php">FAQs</a></li>
                        <li><a href="contact.php">CONTACT US</a></li>
                        <?php if (!isset($_SESSION['user_id'])): ?>
                            <!-- If user is not logged in, show Login link -->
                            <a href="login.html">LOGIN</a>
                        <?php else: ?>
                            <!-- If user is logged in, show Logout link -->
                            <a href="logout.php">LOG OUT</a>
                        <?php endif; ?>
                    </ul>
                    <div class="menu"><i class="fa-solid fa-bars"></i></div>
                </div>
            </div>


            <div class="dropdown-menu">
                <ul>
                    <li><a href="my_bookings.php">MY BOOKINGS</a></li>
                    <li><a href="destinations.php">DESTINATIONS</a></li>
                    <li><a href="blog.php">BLOG</a></li>
                    <li><a href="faqs.php">FAQs</a></li>
                    <li><a href="contact.php">CONTACT US</a></li>
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <!-- If user is not logged in, show Login link -->
                        <a href="login.html" class="highlight">LOGIN</a>
                    <?php else: ?>
                        <!-- If user is logged in, show Logout link -->
                        <a href="logout.php" class="highlight">LOG OUT</a>
                    <?php endif; ?>
                </ul>
            </div>



        </div>
    </header>

    <div class="placeholder"></div>

    <div class="search-results">
        <h1>Search Results</h1>
        <?php if ($result && $result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Flight ID</th>
                        <th>Departure Time</th>
                        <th>Arrival Time</th>
                        <th>Duration</th>
                        <th>Price</th>
                        <th>Book</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($flight = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($flight['flight_id']); ?></td>
                            <td><?php echo htmlspecialchars($flight['departure_time']); ?></td>
                            <td><?php echo htmlspecialchars($flight['arrival_time']); ?></td>
                            <td><?php echo htmlspecialchars($flight['flight_duration']); ?></td>
                            <td><?php echo htmlspecialchars($flight['price']); ?></td>
                            <td>
                                <form action="booking.php" method="POST">
                                    <input type="hidden" name="flight_id" value="<?php echo $flight['flight_id']; ?>">
                                    <button type="submit">Book Now</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No flights found for the selected route. Please try a different search.</p>
        <?php endif; ?>
    </div>
    <div class="reviews-cont">
            <div class="reviews" id="reviewsSection">
                <div class="reviews-wrapper" id="reviewsWrapper">
                    <div class="review active">
                        <p class="review-content">"I had an excellent experience booking my flight through this website! The interface was user-friendly, and I found the best deals in just a few minutes. The confirmation email was prompt, and all the details were clear. Highly recommend!"</p>
                        <p class="review-author">— Snoop D.</p>
                    </div>
                    <div class="review">
                        <p class="review-content">"Great service overall! I appreciated the variety of filters when searching for flights. It made it easy to compare prices and find the perfect flight for my trip. The only downside was a slight delay in customer service response when I had a question, but they were helpful once I reached them."</p>
                        <p class="review-author">— James T.</p>
                    </div>
                    <div class="review">
                        <p class="review-content">"The booking process was straightforward, but I encountered some issues with changing my flight later on. The support team was helpful but took a while to resolve my issue. Overall, it's a good site, just be prepared for potential wait times."</p>
                        <p class="review-author">- Big Smoke</p>
                    </div>
                    <div class="review">
                        <p class="review-content">"I would Highly recommend!"</p>
                        <p class="review-author">- Em</p>
                    </div>
                    <div class="review">
                        <p class="review-content">"I've used this flight website multiple times, and I’m always impressed! The prices are competitive, and I love the added bonus of loyalty points. I recently used my points to get a discount on my next flight. Definitely my go-to site for booking flights!"</p>
                        <p class="review-author">— Michael B.</p>
                    </div>
                </div>
            </div>
        </div>
</body>

        <footer class="footer">
            <div class="section__container footer__container">
              <div class="footer__col">
                <h3>MANSA AIR</h3>
                <p>
                Mansa Air: Where Excellence Takes Flight.
                With a steadfast dedication to customer satisfaction and a passion for air travel,
                Mansa Air delivers exceptional service and seamless journeys.
                </p>
              </div>
              <div class="footer__col">
                <h4>INFORMATION</h4>
                <li><a class="flink" href="index.php">Home</a></li>
                <li><a class="flink" href="faqs.php">FAQs</a></li>
                <li><a class="flink" href="destinations.php">Destinations</a></li>
              </div>
            </div>
            
            <div class="Copyright-cont">
                <div class="Copyright">
                    <p>Copyright © 2024 All rights reserved.</p>
                </div>
            </div>
        </footer>
</html>
