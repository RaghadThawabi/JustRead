<?php

session_start();
//include "securitySession.php"

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Title</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/ProductInfoStyle.css">
    <link type="text/css" rel="stylesheet" href="styles/headerFooter.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="icon" href="imgs/weblogo.png" type="image/x-icon">
    <script src="scripts/productsinfo.js"></script>
    <script src="scripts/productsjs.js"></script>



</head>
<body>

<?php
include "header.php";
?>


<form action="" method="post"><!--put here the php page for buy now-->
    <div class="container2">
        <div class="imgs2">
            <!--slides-->
            <section class="slidesOfImages">
                <div class="slides">
                    <div class="slide">
                        <img id="img11" src="imgs/q3.jpg" alt="Image 1">
                        <div class="overlay">
                            <div class="text">

                            </div>
                        </div>
                    </div>
                    <div class="slide">
                        <img id="img22" src="imgs/atomic3.jpg" alt="Image 2">
                        <div class="overlay">
                            <div class="text">

                            </div>
                        </div>
                    </div>
                    <div class="slide">
                        <img id="img33" src="imgs/atomic2.jpg" alt="Image 3">
                        <div class="overlay">
                            <div class="text">

                            </div>
                        </div>
                    </div>
                </div>

            </section>
            <!--end slides-->

<!--            <img src="imgs/q2.jpg" alt="" id="img1">-->
<!--            <img src="imgs/thumbnail1.jpg" alt="" id="img2" onclick="changeImage(this)">-->
<!--            <img src="imgs/thumbnail2.jpg" alt="" id="img3" onclick="changeImage(this)">-->
<!--            <img src="imgs/thumbnail3.jpg" alt="" id="img4" onclick="changeImage(this)">-->
        </div>
        <div class="info">
            <h1 style="color: #333D29;" id="productName">Custom Product Name</h1>
            <div class="rate">
                <i class="fa fa-star checked"></i>
                <i class="fa fa-star checked"></i>
                <i class="fa fa-star checked"></i>
                <i class="fa fa-star checked"></i>
                <i class="fa fa-star checked"></i>
            </div>
            <h1 style="color: #9B8059;" id="productPrice">$8.99</h1>
            <p style="color: #333D29; font-size: 20px;" id="productDescription">Reading is a journey through the imagination and intellect, where each page opens a new world of ideas and emotions. It allows you to explore diverse perspectives and deepen understanding. Through books, you engage with characters, stories, and knowledge, enriching your life and broadening your horizons.
                Reading transforms moments of solitude into adventures of the mind.</p>

            <div class="myColors">
                <h2 style="color: #9B8059;">Page Color</h2>
                <span id="s1" onclick="removeAllBorder(); border(this)" style="background-color: #FFFFFF;"></span>
                <span id="s2" onclick="removeAllBorder(); border(this)" style="background-color: black;"></span>
                <span id="s4" onclick="removeAllBorder(); border(this)" style="background-color: #9B8059;"></span>
                <span id="s5" onclick="removeAllBorder(); border(this)" style="background-color: #B6AD90;"></span>
                <span id="s3" onclick="removeAllBorder(); border(this)" style="background-color: #B6AD90;"></span>

            </div>

            <div class="qty">
                <h2 style="color: #9B8059;">Quantity</h2>
                <span id="btn+" onclick="changeQty(this.id)">+</span>
                <span id="number">1</span>
                <span id="btn-" onclick="changeQty(this.id)">-</span>
            </div>

            <a style="color: #B6AD90" href="#"> <i class="fa fa-heart"></i></a>
            <input  onclick="addfrominfopage()" type="button" value="Add to Cart" id="btn1">
            <input   type="submit" value="Buy it Now" id="btn2">
        </div>
    </div>
</form>



<!--policy-->
<ul class="tab-menu">
    <li><a id="anchorShop" href="javascript:void(0)" onclick="shoppingInfo(this.id)" class="active-tab">Description</a></li>
    <li><a id="anchorQ" href="javascript:void(0)" onclick="shoppingInfo(this.id)">Quantity Details</a></li>
</ul>

<div id="shoppingInfo">
    <h2>Description</h2>
    <p id="des"> A book description is a brief overview of the plot, main characters, and themes of the story. It’s an important tool that helps in book promotion and sales. Many times, book descriptions also include information about the author. This helps
        to build credibility and establish a connection with the reader. </p>
</div>

<div id="quantitydetails" style="display:none;">
    <h2 id="q">in our storehouse :</h2>
    <p>quantity:</p>
    <p id="quantity">14</p>
    <p>product id:</p>
    <p id="proid">id</p>

</div>


<?php
include "footer.php";
?>
</body>
</html>