<?php
session_start();

$db = new mysqli('localhost', 'root', '', 'justread');

if ($db->connect_error) {
    die(json_encode(['success' => false, 'error' => 'Database connection failed']));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $productId = $data['productId'];
    $quantity = $data['quantity'];

    if (isset($_SESSION['userID'])) {
        $userID = $_SESSION['userID'];

        $stmt = $db->prepare("SELECT name, price,image_url FROM products WHERE product_id = ?");
        $stmt->bind_param("i", $productId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $productName = $row['name'];
            $price = $row['price'];
            $imgUrl = $row['image_url'];
            $totalPrice = $price * $quantity;

            $stmt = $db->prepare("INSERT INTO cart (userId, productId, productName, qnt, price, totPrice) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iisiid", $userID, $productId, $productName, $quantity, $price, $totalPrice);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false]);
            }
        } else {
            echo json_encode(['success' => false]);
        }

        $stmt->close();
    } else {
        echo json_encode(['success' => false]);
    }
} else {
    echo json_encode(['success' => false]);
}

$db->close();
?>
