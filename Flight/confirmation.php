<?php
session_start();
require_once 'database.php';

$booking_reference = $_GET['booking_reference'] ?? null;

if (!$booking_reference) {
    echo 'Booking reference not found!';
    exit();
}

// Fetch booking details based on booking_reference
$sql = "SELECT b.booking_id, b.booking_reference, b.total_price, b.booking_date, 
               b.contact_name, b.contact_email, b.passenger_count, f.departure_time, f.arrival_time,
               f.flight_id, a1.city AS departure_city, a2.city AS arrival_city, 
               a1.city_code AS departure_city_code, a2.city_code AS arrival_city_code
        FROM bookings b
        JOIN flights f ON b.flight_id = f.flight_id
        JOIN airports a1 ON f.departure_airport_id = a1.airport_id
        JOIN airports a2 ON f.arrival_airport_id = a2.airport_id
        WHERE b.booking_reference = '$booking_reference'";

$result = $conn->query($sql);
$booking = $result->fetch_assoc();

if (!$booking) {
    echo 'Booking not found!';
    exit();
}

// Generate random gate number and seat number
$gate_number = rand(1, 10);
$seat_number = rand(1, 30); // Assuming 30 is the max seat number per row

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
    <link rel="stylesheet" href="css/confirmation.css">
    <script src="js/main.js" defer></script>
    <script src="js/confrimation.js" defer></script>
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
        <div class="ticket-container">
            <div class="ticket-container">
            
                <div class="ticket airline">
                    <div class="top">
                        <h1>REF: <strong><?php echo htmlspecialchars($booking['booking_reference']); ?></strong></h1>
                        <div class="big">
                            <p class="from"><?php echo htmlspecialchars($booking['departure_city_code']); ?></p>
                            <p class="to"><i class="fas fa-arrow-right"></i><?php echo htmlspecialchars($booking['arrival_city_code']); ?></p>
                        </div>
                        <div class="top--side">
                            <i class="fas fa-plane"></i>
                            <p><?php echo htmlspecialchars($booking['departure_city']); ?></p>
                            <p><?php echo htmlspecialchars($booking['arrival_city']); ?></p>
                        </div>
                    </div>
                    <div class="bottom">
                        <div class="column">
                            <div class="row row-1">
                                <p><span>Flight: </span><?php echo htmlspecialchars($booking['flight_id']); ?></p>
                                <p class="row--right"><span>Gate</span><?php echo $gate_number; ?></p>
                            </div>
                            <div class="row row-2">
                                <p class="row--center"><span>Departs</span><?php echo htmlspecialchars($booking['departure_time']); ?></p>
                                <p class="row--right"><span>Arrives</span><?php echo htmlspecialchars($booking['arrival_time']); ?></p>
                            </div>
                            <div class="row row-3">
                                <p><span>Passenger</span><?php echo htmlspecialchars($booking['contact_name']); ?></p>
                                <p class="row--center"><span>Seat</span><?php echo $seat_number; ?></p>
                                <p class="row--right"><span>Group</span>3</p>
                            </div>
                        </div>
                        <div class="bar--code"></div>
                    </div>
                </div>
            
            </div>
        </div>
        <div class="my-bookings-container">
            <a href="my_bookings.php" class="my-bookings-link">My Bookings</a>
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
