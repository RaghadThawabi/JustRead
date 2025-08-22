<?php
session_start();
//include "securitySession.php"
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link type="text/css" rel="stylesheet" href="styles/HomeSlides.css" >
    <link type="text/css" rel="stylesheet" href="styles/HomeCards.css" >
    <link type="text/css" rel="stylesheet" href="styles/AboutUs.css" >

    <link
            rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
    />

    <!-- Raghad -->

    <link rel="stylesheet" href="styles/headerFooter.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="icon" href="images/weblogo.png" type="image/x-icon">
    <!--
        <script src="cart.js"></script>
    -->


</head>

<body>

<?php
include "header.php";
?>
<!-- Your main content goes here -->

<!-- cursor -->
<div class="cursor-circle"></div>

<!-- Slider Pannel -->

<div class ="slide-container">
    <div class="slides" >
        <img src="images/imgHome1.jpg" class="active">
        <img src="images/imgHome2.jpg">
        <img src="images/imgHome3.jpg" >
    </div>

    <div class="buttons">
        <span class="next">&#10095</span>
        <span class="prev">&#10094</span>
    </div>

    <div class="dotsContainer">
        <div class="dot active" attr='0' onclick="switchImage(this)"></div>
        <div class="dot" attr='1' onclick="switchImage(this)"></div>
        <div class="dot" attr='2' onclick="switchImage(this)"></div>
    </div>

</div>
<script type="text/javascript" src="scripts/HomeSlides.js"></script>

<!-- New books featured -->
<header class="head"><h1> New Books </h1></header>
<div class="book-container swiper">

    <div class="slider-wrapper">
        <div class="card-list swiper-wrapper">

            <div class="card-item swiper-slide ">
                <img src="images/book1.jpg" alt="Book Image" class="book-image">
                <p class="book-type">(Fiction)</p>
                <h2 class="book-name">Book1</h2>
                <h3 class ="book-description">Ut metus. Maecenas dapibus nibh eu est. Proin faucibus pharetra nibh</h3>
                <button class="message-button">Shop Now</button>
            </div>

            <div class="card-item swiper-slide">
                <img src="images/book2.jpg" alt="Book Image" class="book-image">
                <p class="book-type">(Science)</p>
                <h2 class="book-name">Book2</h2>
                <h3 class ="book-description">Ut metus. Maecenas dapibus nibh eu est. Proin faucibus pharetra nibh</h3>
                <button class="message-button">Shop Now</button>
            </div>

            <div class="card-item swiper-slide">
                <img src="images/book3.jpg" alt="Book Image" class="book-image">
                <p class="book-type">(Fiction)</p>
                <h2 class="book-name">Book3</h2>
                <h3 class ="book-description">Ut metus. Maecenas dapibus nibh eu est. Proin faucibus pharetra nibh</h3>
                <button class="message-button">Shop Now</button>
            </div>

            <div class="card-item swiper-slide">
                <img src="images/book4.jpg" alt="Book Image" class="book-image">
                <p class="book-type">(Fiction)</p>
                <h2 class="book-name">Book4</h2>
                <h3 class ="book-description">Ut metus. Maecenas dapibus nibh eu est. Proin faucibus pharetra nibh</h3>
                <button class="message-button">Shop Now</button>
            </div>

            <div class="card-item swiper-slide">
                <img src="images/book5.jpg" alt="Book Image" class="book-image">
                <p class="book-type">(Fiction)</p>
                <h2 class="book-name">Book5</h2>
                <h3 class ="book-description">Ut metus. Maecenas dapibus nibh eu est. Proin faucibus pharetra nibh</h3>
                <button class="message-button">Shop Now</button>
            </div>

            <div class="card-item swiper-slide">
                <img src="images/book6.jpg" alt="Book Image" class="book-image">
                <p class="book-type">(Fiction)</p>
                <h2 class="book-name">Book6</h2>
                <h3 class ="book-description">Ut metus. Maecenas dapibus nibh eu est. Proin faucibus pharetra nibh</h3>
                <button class="message-button">Shop Now</button>
            </div>

        </div>

        <div class="swiper-pagination"></div>
        <div class="swiper-slide-button swiper-button-prev"></div>
        <div class="swiper-slide-button swiper-button-next"></div>

    </div>
</div>

<!-- Linking swiperJS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src ="scripts/HomeCards.js"></script>

<!-- About us -->
<p id="aboutUslevel" ></p>
<header class="head"><h1 > ABOUT US </h1></header>
<div class="aboutUs-container">
    <section class="topSection">

        <div class="row">
            <div class="col">
                <h3 class="page-subheading">Our Story</h3>
                <div class="cms-box">
                    <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Suspendisse et justo. Praesent mattis commyolk augue. Aliquam ornare hendrerit augue. Cras tellus. In pulvinar lectus a est. Lorem ipsum dolor sit amet.</p>
                    <p><dfn>“ Duis dictum, neque at hendrerit euismod, elit nulla mattis mi, vel auctor sem dolor nec nisl. Etiam hendrerit arcu pretium, aliquet nulla eu, placerat ipsum. Nullam suscipit nulla a sapien gravida euismod. Fusce quis ligula quis dui aliquam posuere vel sed lectus. Duis dictum, neque at hendrerit euismod, elit nulla mattis mi”</dfn></p>
                    <p>Etiam nulla nunc, aliquet vel metus nec, scelerisque tempus enim. Sed eget blandit lectus. Donec facilisis ornare turpis id pretium. Maecenas scelerisque interdum dolor in vestibulum. Proin euismod dui purus, non lacinia ligula luctus aIn volutpat cursus quam, a blandit neque accumsan vitae. Maecenas scelerisque interdum dolor in vestibulum.</p>
                </div>
            </div>

            <div class="col">
                <div>
                    <img class="auImg" src="images/AboutUsImg.jpg" alt="cms-img">
                </div>
            </div>
        </div>

        <div class="feature-container">
            <h3 class="page-subheading">Our Features</h3>
            <div class="static_content">
                <div class="row">
                    <div class="col2">
                        <div class="homeIcon">
                            <box-icon name='headphone' color='#59993f' ></box-icon>
                            <div class="content_text">
                                <h3><a href="#">ONLINE SUPPORT 24/7</a></h3>
                                <p>Lorem ipsum dolor sit amet</p>
                            </div>
                        </div>
                    </div>

                    <div class="col2">
                        <div class="homeIcon">
                            <box-icon name='truck' type='solid' color='#59993f' ></box-icon>
                            <div class="content_text">
                                <h3><a href="#">FREE SHIPPING & RETURN</a></h3>
                                <p>Free shipping on all orders</p>
                            </div>
                        </div>
                    </div>

                    <div class="col2">
                        <div class="homeIcon">
                            <box-icon name='credit-card' color='#59993f' ></box-icon>
                            <div class="content_text">
                                <h3><a href="#">MONEY BACK GUARANTEE</a></h3>
                                <p>100% money back guarantee</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>

    </section>

    <section class="bottomSection">

        <h3 class="page-subheading">Meet Our Team</h3>
        <div class="team-container">
            <div class="team-flex">

                <div class="team-card">
                    <img class="teamImg" src="images/team4.png">
                    <h1>RAGHAD THAWABI</h1>
                    <p>CEO & Co-Founder</p>
                </div>

                <div class="team-card">
                    <img class="teamImg" src="images/team1.jpg">
                    <h1>HALA HABASH</h1>
                    <p>Designer</p>
                </div>

                <div class="team-card">
                    <img class="teamImg" src="images/team2.jpg">
                    <h1>MARIANE SMITH</h1>
                    <p>Customer Care</p>
                </div>

                <div class="team-card">
                    <img class="teamImg" src="images/team3.jpg">
                    <h1>ROKAN TECH</h1>
                    <p>Developer</p>
                </div>

            </div>
        </div>

    </section>


</div>

<?php
include("footer.php");
?>

</body>
</html>