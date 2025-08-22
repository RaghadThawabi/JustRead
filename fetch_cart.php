<?php
session_start();

$db = new mysqli('localhost', 'root', '', 'justread');

if ($db->connect_error) {
    die(json_encode(['success' => false, 'error' => 'Database connection failed']));
}

if (isset($_SESSION['userID'])) {
    $userID = $_SESSION['userID'];

    $stmt = $db->prepare("
        SELECT c.productId, c.productName, c.qnt, c.price, c.totPrice, p.image_url 
        FROM cart c 
        JOIN products p ON c.productId = p.product_id
        WHERE c.userId = ?
    ");
    $stmt->bind_param("i", $userID);
    $stmt->execute();
    $result = $stmt->get_result();

    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }

    echo json_encode(['success' => true, 'items' => $items]);
} else {
    echo json_encode(['success' => false, 'error' => 'User not logged in']);
}

$db->close();
?>
