<?php
// Database connection
include "connect.php";
connect();
//include "securitySession.php";

global $connection;

// Close connection

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Categories</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/Products.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="icon" href="imgs/weblogo.png" type="image/x-icon">
    <script src="scripts/productsjs.js"></script>
    <script src="scripts/cartScripts.js"></script>


    <style>

    </style>
</head>
<body>
<?php
include("header.php");
?>

<!--header end-->
<!-- Category Bar -->
<div class="category-bar">
    <a id="toggleButton" href="#grid0" onclick="showall()"><i class="fas fa-book-open"></i> All Books</a>
    <a href="#grid2" onclick="showNovels()"><i class="fas fa-book"></i>Novels</a>
    <a href="#grid1" onclick="showSelfHelp()"><i class="fas fa-heart"></i> Self-Help</a>
    <a href="#grid3" onclick="showchild()"><i class="fas fa-child"></i> Children's</a>
    <a href="#grid4" onclick="showhistory()"><i class="fas fa-history"></i> History</a>
    <a href="#grid5"  onclick="showCooking()"><i class="fas fa-utensils"></i>Cookbooks</a>
</div>

<!--category end-->

<!--slides-->
<section class="slidesOfImages">
    <div class="slides">
        <div class="slide">
            <img src="imgs/read.jpg" alt="Image 1">
            <div class="overlay">
                <div class="text">
                    <h2>Explore the World of Books</h2>
                    <p>Discover a variety of genres and titles to suit every reader's taste.</p>
                </div>
            </div>
        </div>
        <div class="slide">
            <img src="imgs/read2.jpg" alt="Image 2">
            <div class="overlay">
                <div class="text">
                    <h2>Uncover New Adventures</h2>
                    <p>Find your next great read among our curated selection.</p>
                </div>
            </div>
        </div>
        <div class="slide">
            <img src="imgs/bookdisk.jpg" alt="Image 3">
            <div class="overlay">
                <div class="text">
                    <h2>Books for Every Occasion</h2>
                    <p>From Novels to All , explore books that fit any mood or event.</p>
                </div>
            </div>
        </div>
    </div>
    <a class="prev" onclick="changeSlide(-1)">&#10094;</a>
    <a class="next" onclick="changeSlide(1)">&#10095;</a>
</section>

<!--end slides-->

            <h2 style="padding-right: 5px" id="h2head">welcome to the magic of reading </h2>
<div id="sorting combo" style="visibility: visible">    <label><b style="color:#414833;">Sort By:</b></label>
    <select name="sort" id="sortOptions" onchange="sortProducts()">
        <option value="recommended">Recommended</option>
        <option value="price high to low">Price High to Low</option>
        <option value="price low to high">Price Low to High</option>
    </select></div>
<script>
    function addToCart(productId, quantity) {
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "cart.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

        xhr.onload = function() {
            if (xhr.status === 200) {
                var responseText = xhr.responseText;
                if (responseText.startsWith("success:")) {
                    alert(responseText.replace("success:", "").trim());
                } else if (responseText.startsWith("error:")) {
                    alert(responseText.replace("error:", "").trim());
                } else {
                    alert("Unexpected response: " + responseText);
                }
            } else {
                alert("Failed to add product to cart. Status: " + xhr.status);
            }
        };

        var data = "product_id=" + encodeURIComponent(productId) + "&qnt=" + encodeURIComponent(quantity);
        xhr.send(data);
    }
</script>

<section  class="all-books-section" id="grid0" >

    <div class="books-grid" id="grid1">


        <?php
        $gridCatId=1;
        // Prepare and execute the query
        $sql = "SELECT * FROM `products` WHERE `gridCat_id` = ?";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("i", $gridCatId); // Assuming $gridCatId is defined elsewhere
        $gridCatId = 1; // Example value
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if there are results
        if ($result->num_rows > 0) {
            // Output data of each row
            while ($row = $result->fetch_assoc()) {
                $imgUrl = htmlspecialchars($row["image_url"]);
                $imgHover = htmlspecialchars($row["img-2"]);
                $name = htmlspecialchars($row["name"]);
                $description = htmlspecialchars($row["description"]);
                $price = htmlspecialchars($row["price"]);

                ?>
                <div class="book-item" data-price="<?php echo $price; ?>" id="pro+<?php echo $row['product_id']?>">
                    <img
                            onmouseover="this.src='<?php echo $imgHover; ?>'"
                            onmouseleave="this.src='<?php echo $imgUrl; ?>'"
                            id="img1"
                            class="specialImg"
                            src="<?php echo $imgUrl; ?>"
                            alt="Book 1"
                    >
                    <h3><?php echo $name; ?></h3>
                    <p><?php echo $description; ?></p>
                    <h5>$<?php echo $price; ?></h5>
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    <i class="fas fa-star"></i><i class="fas fa-star"></i>
                    <br>
                    <a href="#">
                        <button class="fav" style="width: 20px; background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;">
                            <i style="color: #B6AD90" class="fas fa-heart"></i>
                        </button>
                    </a>
                    <button
                            class="prod-butt"
                            onclick="openmodal1(Number(<?php echo $row['product_id']?>));"
                            style="background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;"
                    >
                        Details
                    </button>
                    <a href="ProductInfoPage.php?productId=<?php echo$row['product_id']?>">
                        <button
                                class="todetails"
                                style="width: 20px; background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;"
                        >
                            <i class="fas fa-info"></i>
                        </button>
                    </a>
                    <button
                            onclick="addittionToCart(Number(<?php echo $row['product_id']?>));"
                            style="background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;"
                    >
                        Add to Cart
                    </button>
                </div>
                <?php
            }
        } else {
            echo "0 results";
        }
        // Close the statement and connection
        $stmt->close();

        ?>

        </div><!-- Hala1 -->
        <div class="books-grid" id="grid2" >

            <?php
            $gridCatId=2;
            // Prepare and execute the query
            $sql = "SELECT * FROM `products` WHERE `gridCat_id` = ?";
            $stmt = $connection->prepare($sql);
            $stmt->bind_param("i", $gridCatId); // Assuming $gridCatId is defined elsewhere
            $gridCatId = 2; // Example value
            $stmt->execute();
            $result = $stmt->get_result();

            // Check if there are results
            if ($result->num_rows > 0) {
                // Output data of each row
                while ($row = $result->fetch_assoc()) {
                    $imgUrl = htmlspecialchars($row["image_url"]);
                    $imgHover = htmlspecialchars($row["img-2"]);
                    $name = htmlspecialchars($row["name"]);
                    $description = htmlspecialchars($row["description"]);
                    $price = htmlspecialchars($row["price"]);

                    ?>
                    <div class="book-item" data-price="<?php echo $price; ?>" id="pro+<?php echo $row['product_id']?>">
                        <img
                                onmouseover="this.src='<?php echo $imgHover; ?>'"
                                onmouseleave="this.src='<?php echo $imgUrl; ?>'"
                                id="img1"
                                class="specialImg"
                                src="<?php echo $imgUrl; ?>"
                                alt="Book 1"
                        >
                        <h3><?php echo $name; ?></h3>
                        <p><?php echo $description; ?></p>
                        <h5>$<?php echo $price; ?></h5>
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <br>
                        <a href="#">
                            <button class="fav" style="width: 20px; background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;">
                                <i style="color: #B6AD90" class="fas fa-heart"></i>
                            </button>
                        </a>
                        <button
                                class="prod-butt"
                                onclick="openmodal1(Number(<?php echo $row['product_id']?>));"
                                style="background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;"
                        >
                            Details
                        </button>
                        <a href="ProductInfoPage.php?productId=<?php echo$row['product_id']?>">
                            <button
                                    class="todetails"
                                    style="width: 20px; background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;"
                            >
                                <i class="fas fa-info"></i>
                            </button>
                        </a>
                        <button
                                onclick="addittionToCart(Number(<?php echo $row['product_id']?>));"
                                style="background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;"
                        >
                            Add to Cart
                        </button>
                    </div>
                    <?php
                }
            } else {
                echo "0 results";
            }
            // Close the statement and connection
            $stmt->close();

            ?>

        <!-- Add more book items as needed -->
        </div>
    <div class="books-grid" id="grid3" >
        <?php
        $gridCatId=3;
        // Prepare and execute the query
        $sql = "SELECT * FROM `products` WHERE `gridCat_id` = ?";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("i", $gridCatId); // Assuming $gridCatId is defined elsewhere
        $gridCatId = 3; // Example value
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if there are results
        if ($result->num_rows > 0) {
            // Output data of each row
            while ($row = $result->fetch_assoc()) {
                $imgUrl = htmlspecialchars($row["image_url"]);
                $imgHover = htmlspecialchars($row["img-2"]);
                $name = htmlspecialchars($row["name"]);
                $description = htmlspecialchars($row["description"]);
                $price = htmlspecialchars($row["price"]);

                ?>
                <div class="book-item" data-price="<?php echo $price; ?>" id="pro+<?php echo $row['product_id']?>">
                    <img
                            onmouseover="this.src='<?php echo $imgHover; ?>'"
                            onmouseleave="this.src='<?php echo $imgUrl; ?>'"
                            id="img1"
                            class="specialImg"
                            src="<?php echo $imgUrl; ?>"
                            alt="Book 1"
                    >
                    <h3><?php echo $name; ?></h3>
                    <p><?php echo $description; ?></p>
                    <h5>$<?php echo $price; ?></h5>
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    <i class="fas fa-star"></i><i class="fas fa-star"></i>
                    <br>
                    <a href="#">
                        <button class="fav" style="width: 20px; background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;">
                            <i style="color: #B6AD90" class="fas fa-heart"></i>
                        </button>
                    </a>
                    <button
                            class="prod-butt"
                            onclick="openmodal1(Number(<?php echo $row['product_id']?>));"
                            style="background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;"
                    >
                        Details
                    </button>
                    <a href="ProductInfoPage.php?productId=<?php echo$row['product_id']?>">
                        <button
                                class="todetails"
                                style="width: 20px; background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;"
                        >
                            <i class="fas fa-info"></i>
                        </button>
                    </a>
                    <button
                            onclick="addittionToCart(Number(<?php echo $row['product_id']?>));"
                            style="background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;"
                    >
                        Add to Cart
                    </button>
                </div>
                <?php
            }
        } else {
            echo "0 results";
        }
        // Close the statement and connection
        $stmt->close();

        ?>

    </div>
    <div class="books-grid" id="grid4">

        <?php
        $gridCatId=4;
        // Prepare and execute the query
        $sql = "SELECT * FROM `products` WHERE `gridCat_id` = ?";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("i", $gridCatId); // Assuming $gridCatId is defined elsewhere
        $gridCatId = 4; // Example value
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if there are results
        if ($result->num_rows > 0) {
            // Output data of each row
            while ($row = $result->fetch_assoc()) {
                $imgUrl = htmlspecialchars($row["image_url"]);
                $imgHover = htmlspecialchars($row["img-2"]);
                $name = htmlspecialchars($row["name"]);
                $description = htmlspecialchars($row["description"]);
                $price = htmlspecialchars($row["price"]);

                ?>
                <div class="book-item" data-price="<?php echo $price; ?>" id="pro+<?php echo $row['product_id']?>">
                    <img
                            onmouseover="this.src='<?php echo $imgHover; ?>'"
                            onmouseleave="this.src='<?php echo $imgUrl; ?>'"
                            id="img1"
                            class="specialImg"
                            src="<?php echo $imgUrl; ?>"
                            alt="Book 1"
                    >
                    <h3><?php echo $name; ?></h3>
                    <p><?php echo $description; ?></p>
                    <h5>$<?php echo $price; ?></h5>
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    <i class="fas fa-star"></i><i class="fas fa-star"></i>
                    <br>
                    <a href="#">
                        <button class="fav" style="width: 20px; background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;">
                            <i style="color: #B6AD90" class="fas fa-heart"></i>
                        </button>
                    </a>
                    <button
                            class="prod-butt"
                            onclick="openmodal1(Number(<?php echo $row['product_id']?>));"
                            style="background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;"
                    >
                        Details
                    </button>
                    <a href="ProductInfoPage.php?productId=<?php echo$row['product_id']?>">
                        <button
                                class="todetails"
                                style="width: 20px; background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;"
                        >
                            <i class="fas fa-info"></i>
                        </button>
                    </a>
                    <button
                            onclick="addittionToCart(Number(<?php echo $row['product_id']?>));"
                            style="background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;"
                    >
                        Add to Cart
                    </button>
                </div>
                <?php
            }
        } else {
            echo "0 results";
        }
        // Close the statement and connection
        $stmt->close();

        ?>

    </div>
<!--new grid for cooking book-->
    <div class="books-grid" id="grid5"  >

        <?php
        $gridCatId=5;
        // Prepare and execute the query
        $sql = "SELECT * FROM `products` WHERE `gridCat_id` = ?";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("i", $gridCatId); // Assuming $gridCatId is defined elsewhere
        $gridCatId = 5; // Example value
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if there are results
        if ($result->num_rows > 0) {
            // Output data of each row
            while ($row = $result->fetch_assoc()) {
                $imgUrl = htmlspecialchars($row["image_url"]);
                $imgHover = htmlspecialchars($row["img-2"]);
                $name = htmlspecialchars($row["name"]);
                $description = htmlspecialchars($row["description"]);
                $price = htmlspecialchars($row["price"]);

                ?>
                <div class="book-item" data-price="<?php echo $price; ?>" id="pro+<?php echo $row['product_id']?>">
                    <img
                            onmouseover="this.src='<?php echo $imgHover; ?>'"
                            onmouseleave="this.src='<?php echo $imgUrl; ?>'"
                            id="img1"
                            class="specialImg"
                            src="<?php echo $imgUrl; ?>"
                            alt="Book 1"
                    >
                    <h3><?php echo $name; ?></h3>
                    <p><?php echo $description; ?></p>
                    <h5>$<?php echo $price; ?></h5>
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    <i class="fas fa-star"></i><i class="fas fa-star"></i>
                    <br>
                    <a href="#">
                        <button class="fav" style="width: 20px; background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;">
                            <i style="color: #B6AD90" class="fas fa-heart"></i>
                        </button>
                    </a>
                    <button
                            class="prod-butt"
                            onclick="openmodal1(Number(<?php echo $row['product_id']?>));"
                            style="background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;"
                    >
                        Details
                    </button>
                    <a href="ProductInfoPage.php?productId=<?php echo$row['product_id']?>">
                        <button
                                class="todetails"
                                style="width: 20px; background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;"
                        >
                            <i class="fas fa-info"></i>
                        </button>
                    </a>
                    <button
                            onclick="addittionToCart(Number(<?php echo $row['product_id']?>));"
                            style="background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;"
                    >
                        Add to Cart
                    </button>
                </div>
                <?php
            }
        } else {
            echo "0 results";
        }
        // Close the statement and connection
        $stmt->close();

        ?>


    </div>

    <div class="books-grid" id="grid6">

        <?php
        $gridCatId=6;
        // Prepare and execute the query
        $sql = "SELECT * FROM `products` WHERE `gridCat_id` = ?";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("i", $gridCatId); // Assuming $gridCatId is defined elsewhere
        $gridCatId = 6; // Example value
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if there are results
        if ($result->num_rows > 0) {
            // Output data of each row
            while ($row = $result->fetch_assoc()) {
                $imgUrl = htmlspecialchars($row["image_url"]);
                $imgHover = htmlspecialchars($row["img-2"]);
                $name = htmlspecialchars($row["name"]);
                $description = htmlspecialchars($row["description"]);
                $price = htmlspecialchars($row["price"]);

                ?>
                <div class="book-item" data-price="<?php echo $price; ?>" id="pro+<?php echo $row['product_id']?>">
                    <img
                            onmouseover="this.src='<?php echo $imgHover; ?>'"
                            onmouseleave="this.src='<?php echo $imgUrl; ?>'"
                            id="img1"
                            class="specialImg"
                            src="<?php echo $imgUrl; ?>"
                            alt="Book 1"
                    >
                    <h3><?php echo $name; ?></h3>
                    <p><?php echo $description; ?></p>
                    <h5>$<?php echo $price; ?></h5>
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    <i class="fas fa-star"></i><i class="fas fa-star"></i>
                    <br>
                    <a href="#">
                        <button class="fav" style="width: 20px; background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;">
                            <i style="color: #B6AD90" class="fas fa-heart"></i>
                        </button>
                    </a>
                    <button
                            class="prod-butt"
                            onclick="openmodal1(Number(<?php echo $row['product_id']?>));"
                            style="background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;"
                    >
                        Details
                    </button>
                    <a href="ProductInfoPage.php?productId=<?php echo$row['product_id']?>">
                        <button
                                class="todetails"
                                style="width: 20px; background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;"
                        >
                            <i class="fas fa-info"></i>
                        </button>
                    </a>
                    <button
                            onclick="addittionToCart(Number(<?php echo $row['product_id']?>));"
                            style="background-color: #656D4A; box-shadow: #9B8059 2px 2px 2px;"
                    >
                        Add to Cart
                    </button>
                </div>
                <?php
            }
        } else {
            echo "0 results";
        }
        // Close the statement and connection
        $stmt->close();
        $connection->close();
        ?>
    </div>


    <!--    </div>-->
</section>

<!--pop up window for details about books-->
<div id="infoModal" class="modal">
    <div class="modal-content">

        <span  onclick="closeModal()" class="close">&times;</span>
        <h2 id="infoproductpopup">More Information</h2>
        <div id="popupunfo">
            <img id="modelimg" src="imgs/q1.jpg" alt="">
        <p>Here is some little information about the selected item.</p>
        <p>price:</p>
        <p>10.99</p>
</div>
        <button  id="moreDetailsButton" style="background-color: #656D4A; color: #e1dbc2; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;"
              >
            More Details
        </button>

        <button onclick="document.getElementById('infoModal').style.display='none'" style="background-color: #9B8059">Continue Shopping</button>


    </div>
</div>
<!--for more details button on the pop-up modal-->
<script>
    document.getElementById('moreDetailsButton').addEventListener('click', function() {
        if (currentProductId !== null) {
            // go to the info page of this product
            window.location.href = `ProductInfoPage.php?productId=${currentProductId}`;
        } else {
            console.error('No productId available for More Details button.');
        }
    });
</script>
<!--end pop up window-->



<!--end of product -->
<?php
include "footer.php";
$connection->close();
?>

</body>
</html>
