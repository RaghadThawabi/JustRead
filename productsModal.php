
<?php

$db = new mysqli('localhost', 'root', '', 'justread');

if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

$productId = isset($_GET['productId']) ? intval($_GET['productId']) : 0;

if ($productId > 0) {
    $stmt = $db->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $productId);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();

        echo json_encode($product);
    } else {
        echo json_encode(["error" => "No product found"]);
    }

    $stmt->close();
} else {
    echo json_encode(["error" => "Invalid productId"]);
}

$db->close();
?>


