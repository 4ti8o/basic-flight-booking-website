<?php
session_start();
include 'database.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get POST data
    $flight_id = $_POST['flight_id'] ?? null;
    $flight_class = $_POST['flight_class'] ?? 'Economy';
    $promo_code = $_POST['promo_code'] ?? '';
    $contact_name = $_POST['contact_name'] ?? '';
    $contact_email = $_POST['contact_email'] ?? '';
    $passenger_count = $_POST['passenger_count'] ?? 1;

    // Ensure necessary fields are present
    if ($flight_id && $contact_name && $contact_email && $passenger_count > 0) {
        // Get flight details from the database
        $flight_query = "SELECT price FROM flights WHERE flight_id = ?";
        $stmt = $conn->prepare($flight_query);
        $stmt->bind_param("i", $flight_id);
        $stmt->execute();
        $flight_result = $stmt->get_result();
        $flight_data = $flight_result->fetch_assoc();

        if ($flight_data) {
            // Base price adjustments for flight class
            $base_price = $flight_data['price'];
            $price_multiplier = match ($flight_class) {
                'Business' => 1.5,
                'First Class' => 2,
                default => 1,
            };
            $total_price = $base_price * $price_multiplier * $passenger_count;

            // Promo code logic
            if ($promo_code) {
                $promo_query = "SELECT discount_percentage FROM promotions WHERE promo_code = ? AND NOW() BETWEEN start_date AND end_date";
                $stmt2 = $conn->prepare($promo_query);
                $stmt2->bind_param("s", $promo_code);
                $stmt2->execute();
                $promo_result = $stmt2->get_result();
                $promo_data = $promo_result->fetch_assoc();

                if ($promo_data) {
                    $discount_percentage = $promo_data['discount_percentage'];
                    $total_price -= ($total_price * ($discount_percentage / 100));
                } else {
                    $errors[] = "Invalid promo code.";
                }
            }

            // Store booking details in the session
            $_SESSION['booking_details'] = [
                'flight_id' => $flight_id,
                'flight_class' => $flight_class,
                'contact_name' => $contact_name,
                'contact_email' => $contact_email,
                'passenger_count' => $passenger_count,
                'total_price' => $total_price,
                'promo_code' => $promo_code
            ];

            // Debugging: Log the booking details stored in the session
            echo '<pre>';
            print_r($_SESSION['booking_details']);
            echo '</pre>';

            // Redirect to payment page
            header("Location: payment.php");
            exit();
        } else {
            $errors[] = "Flight not found.";
        }
    } else {
        $errors[] = "Invalid booking details. Please check the flight ID, passenger count, and contact information.";
    }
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
    <link rel="stylesheet" href="css/booking.css">
    <script src="js/main.js" defer></script>
    <script src="js/booking.js" defer></script>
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


    <!-- PAGE CONTENT STARTS HERE -->

    <main>
        <div class="container">
            <h1>Book Your Flight</h1>

            <!-- Display Errors -->
            <?php if ($errors): ?>
                <div class="error-messages">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Booking Form -->
            <form action="" method="POST">
                <input type="hidden" name="flight_id" value="<?php echo $_POST['flight_id']; ?>">

                <h3>Flight Details</h3>
                <p><strong>Flight ID:</strong> <?php echo $_POST['flight_id']; ?></p>

                <label for="flight_class">Choose Class:</label>
                <select name="flight_class" required>
                    <option value="Economy">Economy</option>
                    <option value="Business">Business</option>
                    <option value="First Class">First Class</option>
                </select><br><br>

                <label for="promo_code">Promo Code (Optional):</label>
                <input type="text" name="promo_code"><br><br>

                <h3>Contact Information</h3>
                <label for="contact_name">Full Name:</label>
                <input type="text" name="contact_name" required><br><br>

                <label for="contact_email">Email Address:</label>
                <input type="email" name="contact_email" required><br><br>

                <h3>Passenger Information</h3>
                <label for="passenger_count">Number of Passengers:</label>
                <input type="number" name="passenger_count" value="1" min="1" required><br><br>

                <button type="submit">Book Now</button>
            </form>
        </div>
    </main>   

        
    <!-- PAGE CONTENT ENDS HERE -->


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
              <div class="Copyright-cont">
                <div class="Copyright">
                    <p>Copyright © 2024 All rights reserved.</p>
                </div>
            </div>
        </footer>
</html>
