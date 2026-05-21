<?php
session_start(); // Start session to access session variables

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>MANSA AIR Home</title>
        <link rel="icon" href="resources/FAVICON.png" type="image/x-icon">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@500&family=Kanit&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="css/faqs.css">
        <link rel="stylesheet" href="css/index.css">
        <link rel="stylesheet" href="css/main.css">
        <script src="js/main.js" defer></script>
        <script src="js/faqs.js" defer></script>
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
                            <li><a class="hlight" href="faqs.php">FAQs</a></li>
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
                        <li><a class="hlight" href="faqs.php">FAQs</a></li>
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

        
        <main>
            <div class="faq-container"><br><br><br>
                <h1>Frequently Asked Questions</h1>

                <div class="faq-item">
                    <h3>What is the cancellation policy?</h3>
                    <p>Our cancellation policy allows you to cancel your booking up to 24 hours before departure for a full refund. After this period, cancellations may incur a fee or be non-refundable depending on the fare type and destination. Please review the terms for your specific booking at checkout.</p>
                </div>

                <div class="faq-item">
                    <h3>How do I book a trip?</h3>
                    <p>Booking a trip is easy! Visit our Booking page, enter your travel dates and preferred destination, select a flight, and provide the necessary passenger details. Once your payment is confirmed, you'll receive a booking confirmation via email with your trip details.</p>
                </div>

                <div class="faq-item">
                    <h3>Are there any discounts available?</h3>
                    <p>Yes, we offer seasonal discounts, early bird specials, and promotions for select destinations. Additionally, registered users may receive exclusive discount codes via email. Be sure to sign up for our newsletter to stay informed of any upcoming deals!</p>
                </div>

                <div class="faq-item">
                    <h3>Can I change my booking after it's confirmed?</h3>
                    <p>Yes, you can change your booking by logging into your account and selecting "Manage My Booking." Changes to dates, destinations, and passenger details may incur a fee, depending on the airline's policy. Please note that some fares may have restrictions on modifications.</p>
                </div>

                <div class="faq-item">
                    <h3>What payment methods are accepted?</h3>
                    <p>We accept a variety of payment methods, including major credit and debit cards (Visa, MasterCard, American Express), PayPal, and certain regional payment options. All transactions are secure and encrypted for your safety.</p>
                </div>

                <div class="faq-item">
                    <h3>How will I receive my booking confirmation?</h3>
                    <p>Once your booking is confirmed, you will receive an email with your booking reference number and itinerary details. You can also view and download your booking confirmation from the "My Bookings" page when logged into your account.</p>
                </div>

                <div class="faq-item">
                    <h3>What should I do if I didn’t receive a booking confirmation email?</h3>
                    <p>If you haven't received a booking confirmation email within a few hours, please check your spam or junk folder. If it’s still missing, contact our support team, who will assist you in retrieving your booking details.</p>
                </div>

                <div class="faq-item">
                    <h3>Is travel insurance included in my booking?</h3>
                    <p>Travel insurance is not included by default, but we recommend adding it to cover potential unforeseen circumstances. You can add travel insurance at the time of booking or contact our support team to include it afterward.</p>
                </div>

                <div class="faq-item">
                    <h3>What COVID-19 safety measures are in place?</h3>
                    <p>We adhere to strict COVID-19 protocols to ensure your safety, including mandatory mask-wearing, regular sanitation, and reduced contact check-ins. We also work with airlines and hotels that follow health guidelines to provide a safe travel experience.</p>
                </div>

                <div class="faq-item">
                    <h3>How can I contact customer support?</h3>
                    <p>You can contact our customer support team via the Contact Us page, which provides a form for inquiries or issues. We aim to respond within 24 hours. You can also reach us through live chat or by phone during business hours.</p>
                </div>

            </div>
                                    
        </main>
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

            
    </body>

</html>

