<?php
session_start();
include 'database.php';

// Check if booking details are available in session
if (!isset($_SESSION['booking_details'])) {
    header("Location: booking.php"); // Redirect to booking if no details
    exit();
}

// Retrieve booking details from session
$booking_details = $_SESSION['booking_details'];
$flight_id = $booking_details['flight_id'];
$flight_class = $booking_details['flight_class'];
$contact_name = $booking_details['contact_name'];
$contact_email = $booking_details['contact_email'];
$passenger_count = $booking_details['passenger_count'];
$total_price = $booking_details['total_price'];
$promo_code = $booking_details['promo_code'];

// Generate a unique booking reference
$booking_reference = uniqid('BOOK-'); // Generates a unique reference starting with 'BOOK-'

// Optionally display the booking details to the user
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
    <link rel="stylesheet" href="css/payment.css">
    <script src="js/main.js" defer></script>
    <script src="js/payment.js" defer></script>
</head>

<body>
    <header>
        <div class="navbar">

            <div class="logo">
                <li><a class="logo" href="index.php">MANSA AIR</a></li>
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
    <div class="deets"><br><br><br><br>
        <!-- Display booking details -->
        <div class="bkdeets"><h3>Booking Details</h3><br></div>
        <p><strong>Flight ID:</strong> <?php echo htmlspecialchars($booking_details['flight_id']); ?></p>
        <p><strong>Flight Class:</strong> <?php echo htmlspecialchars($booking_details['flight_class']); ?></p>
        <p><strong>Contact Name:</strong> <?php echo htmlspecialchars($booking_details['contact_name']); ?></p>
        <p><strong>Contact Email:</strong> <?php echo htmlspecialchars($booking_details['contact_email']); ?></p>
        <p><strong>Passenger Count:</strong> <?php echo htmlspecialchars($booking_details['passenger_count']); ?></p>
        <p><strong>Total Price:</strong> $<?php echo number_format($booking_details['total_price'], 2); ?></p>
    </div>

    <div class="container">
        <div class="card">
            <div class="inner-box" id="card">
                <div class="card-front">
                    <h2>Enter Payment Details</h2>
                    <!-- Payment form -->
                    <form action="process_payment.php" method="POST" id="paymentForm">
                        <input type="text" name="card_name" class="input-box" placeholder="Card Holder's Name" required>
                        <input type="text" name="card_number" class="input-box" placeholder="Card Number" maxlength="16" pattern="\d{16}" required>
                        <input type="text" name="expiry_date" class="input-box" placeholder="Expiry Date (MM/YY)" pattern="^(0[1-9]|1[0-2])\/\d{2}$" required>
                        <input type="text" name="cvv" class="input-box" placeholder="CVV" maxlength="3" pattern="\d{3}" required>
                        <label for="payment_method">Payment Method:</label>
                        <select id="payment_method" name="payment_method" required>
                            <option value="credit_card">Credit Card</option>
                            <option value="debit_card">Debit Card</option>
                        </select>
                        
                        <!-- Hidden fields to pass booking details -->
                        <input type="hidden" name="flight_id" value="<?php echo htmlspecialchars($booking_details['flight_id']); ?>">
                        <input type="hidden" name="contact_name" value="<?php echo htmlspecialchars($booking_details['contact_name']); ?>">
                        <input type="hidden" name="contact_email" value="<?php echo htmlspecialchars($booking_details['contact_email']); ?>">
                        <input type="hidden" name="passenger_count" value="<?php echo htmlspecialchars($booking_details['passenger_count']); ?>">
                        <input type="hidden" name="total_price" value="<?php echo htmlspecialchars($booking_details['total_price']); ?>">
                        <input type="hidden" name="booking_reference" value="<?php echo htmlspecialchars($booking_reference); ?>"> <!-- Include booking reference -->
                        
                        <!-- Pay Now button to submit form -->
                        <button type="submit" class="btn">Pay Now</button>
                    </form>
                </div>
            </div>
        </div>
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
</body>

        
</html>
