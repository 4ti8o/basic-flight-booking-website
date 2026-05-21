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
        <link rel="stylesheet" href="css/blog.css">
        <link rel="stylesheet" href="css/index.css">
        <link rel="stylesheet" href="css/main.css">
        <script src="js/main.js" defer></script>
        <script src="js/blog.js" defer></script>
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
                            <li><a class="hlight" href="blog.php">BLOG</a></li>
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
                        <li><a class="hlight" href="blog.php">BLOG</a></li>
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

        
        <main>
            <div class="blog-container"><br><br><br>
                <h1>Travel Blog</h1>
                
                <!-- Blog Post -->
                <div class="blog-post">
                    <h2>Amazing Mountain Destinations</h2>
                    <p>Discover some of the most breathtaking mountain landscapes that you need to visit on your next adventure.</p>
                    <button onclick="window.location.href='#'">Read More</button>
                </div>

                <div class="blog-post">
                    <h2>Top 10 Beach Destinations for Relaxation</h2>
                    <p>Escape to these top beach destinations where you can unwind, enjoy the sun, and experience nature's beauty.</p>
                    <button onclick="window.location.href='#'">Read More</button>
                </div>

                <div class="blog-post">
                    <h2>Ultimate Guide to Desert Adventures</h2>
                    <p>From safaris to sand dunes, our guide to desert adventures has everything you need for an unforgettable experience.</p>
                    <button onclick="window.location.href='#'">Read More</button>
                </div>

            </div>
                                
            <!--cards-->

            <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet">
            <section class="hero-section">
                <div class="card-grid">
                    <a class="card" href="#">
                    <div class="card__background" style="background-image: url(https://plus.unsplash.com/premium_photo-1661964149725-fbf14eabd38c?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D)"></div>
                    <div class="card__content">
                        <p class="card__category">TRENDING</p>
                        <h3 class="card__heading">VISIT GREECE</h3>
                    </div>
                    </a>
                    <a class="card" href="#">
                    <div class="card__background" style="background-image: url(https://media.cnn.com/api/v1/images/stellar/prod/180508141316-02-amazing-places-africa-table-mountain.jpg?q=w_1110,c_fill/f_webp)"></div>
                    <div class="card__content">
                        <p class="card__category">POPULAR</p>
                        <h3 class="card__heading">VISIT TANZANIA</h3>
                    </div>
                    </a>
                    <a class="card" href="#">
                    <div class="card__background" style="background-image: url(https://i0.wp.com/brookebeyond.com/wp-content/uploads/2017/10/IMG_2166.jpg?resize=1024%2C768&ssl=1)"></div>
                    <div class="card__content">
                        <p class="card__category">POPULAR</p>
                        <h3 class="card__heading">VISIT ZAMBIA</h3>
                    </div>
                    </li>
                    <a class="card" href="#">
                    <div class="card__background" style="background-image: url(https://images.unsplash.com/photo-1730653784025-2266f3baa0f8?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D)"></div>
                    <div class="card__content">
                        <p class="card__category">POPULAR</p>
                        <h3 class="card__heading">The UNITED KINGDOM</h3>
                    </div>
                    </a>
                <div>
            </section>

            <!--reviews-->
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

