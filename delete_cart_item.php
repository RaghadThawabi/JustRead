

<?php
session_start();

$db = new mysqli('localhost', 'root', '', 'justread');

if ($db->connect_error) {
    die(json_encode(['success' => false, 'error' => 'Database connection failed']));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $productId = $data['productId'];

    if (isset($_SESSION['userID'])) {
        $userID = $_SESSION['userID'];

        $db->begin_transaction();

        try {
            $stmt = $db->prepare("SELECT qnt FROM cart WHERE userId = ? AND productId = ?");
            $stmt->bind_param("ii", $userID, $productId);
            $stmt->execute();
            $stmt->bind_result($quantity);
            $stmt->fetch();
            $stmt->close();

            $stmt = $db->prepare("DELETE FROM cart WHERE userId = ? AND productId = ?");
            $stmt->bind_param("ii", $userID, $productId);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                // Update stock quantity
                if ($quantity > 0) {
                    $stmt = $db->prepare("UPDATE products SET stock_quantity = stock_quantity + ? WHERE product_id = ?");
                    $stmt->bind_param("ii", $quantity, $productId);
                    $stmt->execute();
                    $stmt->close();
                }
                $db->commit();
                echo json_encode(['success' => true]);
            } else {
                $db->rollback();
                echo json_encode(['success' => false, 'error' => 'Item not found']);
            }
        } catch (Exception $e) {
            $db->rollback();
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }

        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'error' => 'User not logged in']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}

$db->close();
?>
