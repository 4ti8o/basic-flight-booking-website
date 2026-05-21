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
        <link rel="stylesheet" href="css/contact.css">
        <link rel="stylesheet" href="css/index.css">
        <link rel="stylesheet" href="css/main.css">
        <script src="js/main.js" defer></script>
        <script src="js/contact.js" defer></script>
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
                            <li><a class="hlight" href="contact.php">CONTACT US</a></li>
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
                        <li><a class="hlight" href="contact.php">CONTACT US</a></li>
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
            <div class="contact-container">
                <h1>Contact Us</h1>
                <form action="contact_us.php" method="POST">
                    <label for="name">Your Name:</label>
                    <input type="text" id="name" name="name" required>

                    <label for="email">Your Email:</label>
                    <input type="email" id="email" name="email" required>

                    <label for="message">Message:</label>
                    <textarea id="message" name="message" rows="5" required></textarea>

                    <button type="submit">Submit</button>
                </form>
            </div>
    </body>                          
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

