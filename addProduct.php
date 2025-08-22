<?php

include 'connect.php'; // Include your database connection file
include "securitySession.php";
connect();

if (isset($_POST['add-btn'])) {
    // Retrieve form data
    $productName = $_POST['product-name'];
    $description = $_POST['description'];
    $price = $_POST['product-price'];
    $gridCatId = $_POST['product-gridCat'];
    $quantity = $_POST['product-quantity'];

    // Handling image uploads
    $img1 = $_FILES['imageUrl']['name'];
    $img2 = $_FILES['img2']['name'];
    $img3 = $_FILES['img3']['name'];
//    $imageFolder = 'images/'.$img1;
    $target_dir = "uploaded_images/";
    $target_file1 = $target_dir.basename($img1);
    $target_file2 = $target_dir.basename($img2);
    $target_file3 = $target_dir.basename($img3);

    // Insert product data into the database
    $sql = "INSERT INTO `products` (`product_id`, `name`, `description`, `price`, `gridCat_id`, `stock_quantity`, `image_url`, `img-2`, `img-3`) 
            VALUES (NULL,'$productName','$description','$price','$gridCatId','$quantity','$target_file1','$target_file2', '$target_file3')";

    global $connection;

    if (mysqli_query($connection, $sql)) {

        echo "<script>alert('Product added successfully!');</script>";
        // Move uploaded files to the target directory
        move_uploaded_file($_FILES['imageUrl']['tmp_name'], $target_file1);
        move_uploaded_file($_FILES['img2']['tmp_name'], $target_file2);
        move_uploaded_file($_FILES['img3']['tmp_name'], $target_file3);
    } else {
        echo "<script>alert('Error: " . mysqli_error($connection) . "');</script>";
    }
    // Close the database connection
    mysqli_close($connection);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>

    <link type="text/css"  rel="stylesheet" href="styles/headerFooter.css">
    <link type="text/css"  rel="stylesheet" href="styles/addProd.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="icon" href="images/weblogo.png" type="image/x-icon">

</head>
<body>

<?php
include 'header.php';
?>

<div class="big-wrapper">
    <div>
        <h1 style="color: #A68A64" class="texting">
            Add Product Page
        </h1>
    </div>
    <div>
        <h2 style="color: #A68A64" class="texting">
            Welcome Admin
        </h2>
    </div>
    <div class="wrapper" >

    <form action="" class="addProdForm"  method="post" enctype="multipart/form-data">

        <h3 style="color: #A68A64 ; background-color: #414833; padding: 15px " class="texting"> Enter Products' Full Information</h3>
           <input type="text" name="product-name" class="input-box" placeholder="Product Name" required>
            <textarea name="description" placeholder="Description" class="input-box" id="describArea" required></textarea>
            <input type="text" name="product-price" class="input-box" placeholder="Price" required>

        <span class="input-box">
            <label for="category" style="color: #fff" >Choose Grid Category:</label>
            <select name="product-gridCat" id="category"  required>
                <option value="2">Novels</option>
                <option value="1">Self-Help</option>
                <option value="3">Children's</option>
                <option value="4">History</option>
                <option value="5">Cookbooks</option>
                <option value="6">New</option>
            </select>
            <br><br>
        </span>

            <input type="number" name="product-quantity" min="0" max="50" class="input-box" placeholder="Quantity" required>

            <input type="file" name="imageUrl" class="input-box" placeholder="product image1" accept="image/*" required>
            <input type="file" name="img2" class="input-box" placeholder="product image2" accept="image/*" required>
            <input type="file" name="img3" class="input-box" placeholder="product image3" accept="image/*" required>
        <input type="submit" name="add-btn" value="Add Product" id="addBtn">


    </form>
        <div class="imageWrapper" >
            <img src="images/login2.jpg" alt="admin img">
        </div>
    </div>

</div>

<?php
include "footer.php";
?>

</body>
</html>