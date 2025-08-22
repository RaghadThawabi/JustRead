<?php
//session_start();
//header('Content-Type: application/json');
//
//$db = new mysqli('localhost', 'root', '', 'justread');
//
//if ($db->connect_error) {
//    error_log("Database connection failed: " . $db->connect_error);
//    echo json_encode(['success' => false, 'error' => 'Database connection failed']);
//    exit;
//}
//
//if (isset($_SESSION['userID'])) {
//    $userID = $_SESSION['userID'];
//    $cartItems = json_decode(file_get_contents('php://input'), true)['cartItems'];
//
//    $db->begin_transaction();
//
//    try {
//        foreach ($cartItems as $item) {
//            $totPrice = $item['quantity'] * $item['price'];
//
//
//            $stmt = $db->prepare("UPDATE cart SET qnt = ?, totPrice = ?, orderId = 1 WHERE userId = ? AND productId = ?");
//            if (!$stmt) {
//                throw new Exception("Prepare failed for cart update: (" . $db->errno . ") " . $db->error);
//            }
//            $stmt->bind_param("idii", $item['quantity'], $totPrice, $userID, $item['productId']);
//            if (!$stmt->execute()) {
//                throw new Exception("Execute failed for cart update: (" . $stmt->errno . ") " . $stmt->error);
//            }
//            $stmt->close();
//
//            $stmt = $db->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE product_id = ?");
//            if (!$stmt) {
//                throw new Exception("Prepare failed for stock update: (" . $db->errno . ") " . $db->error);
//            }
//            $stmt->bind_param("ii", $item['quantity'], $item['productId']);
//            if (!$stmt->execute()) {
//                throw new Exception("Execute failed for stock update: (" . $stmt->errno . ") " . $stmt->error);
//            }
//            $stmt->close();
//        }
//
//        $db->commit();
//
//        $stmt = $db->prepare("SELECT uAddress FROM users WHERE userID = ?");
//        $stmt->bind_param("i", $userID);
//        $stmt->execute();
//        $stmt->bind_result($uAddress);
//        $stmt->fetch();
//        $stmt->close();
//
//        if (is_null($uAddress)) {
//            echo json_encode(['success' => true, 'redirect' => 'checkOut.html']);
//        } else {
//            echo json_encode(['success' => true, 'redirect' => 'Home.php']);
//        }
//    } catch (Exception $e) {
//        $db->rollback();
//        error_log("Checkout failed: " . $e->getMessage());
//        echo json_encode(['success' => false, 'error' => 'Checkout failed. Please try again.']);
//    }
//} else {
//    echo json_encode(['success' => false, 'error' => 'User not logged in']);
//}
//
//$db->close();
//?>


<?php
session_start();
header('Content-Type: application/json');

$db = new mysqli('localhost', 'root', '', 'justread');

if ($db->connect_error) {
    error_log("Database connection failed: " . $db->connect_error);
    echo json_encode(['success' => false, 'error' => 'Database connection failed']);
    exit;
}

if (isset($_SESSION['userID'])) {
    $userID = $_SESSION['userID'];
    $cartItems = json_decode(file_get_contents('php://input'), true)['cartItems'];

    $db->begin_transaction();

    try {
        $stmt = $db->prepare("SELECT COALESCE(MAX(order_id), 0) + 1 FROM orders WHERE user_id = ?");
        $stmt->bind_param("i", $userID);
        $stmt->execute();
        $stmt->bind_result($newOrderID);
        $stmt->fetch();
        $stmt->close();

        $totalAmountPrice = 0;

        foreach ($cartItems as $item) {
            $totPrice = $item['quantity'] * $item['price'];
            $totalAmountPrice += $totPrice;

            $stmt = $db->prepare("UPDATE cart SET qnt = ?, totPrice = ?, orderId = ? WHERE userId = ? AND productId = ?");
            if (!$stmt) {
                throw new Exception("Prepare failed for cart update: (" . $db->errno . ") " . $db->error);
            }
            $stmt->bind_param("idiii", $item['quantity'], $totPrice, $newOrderID, $userID, $item['productId']);
            if (!$stmt->execute()) {
                throw new Exception("Execute failed for cart update: (" . $stmt->errno . ") " . $stmt->error);
            }
            $stmt->close();

            $stmt = $db->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE product_id = ?");
            if (!$stmt) {
                throw new Exception("Prepare failed for stock update: (" . $db->errno . ") " . $db->error);
            }
            $stmt->bind_param("ii", $item['quantity'], $item['productId']);
            if (!$stmt->execute()) {
                throw new Exception("Execute failed for stock update: (" . $stmt->errno . ") " . $stmt->error);
            }
            $stmt->close();

            $stmt = $db->prepare("INSERT INTO orderItems (order_id, product_id, qty, price_per_item, total_proce) VALUES (?, ?, ?, ?, ?)");
            if (!$stmt) {
                throw new Exception("Prepare failed for orderItems insert: (" . $db->errno . ") " . $db->error);
            }
            $stmt->bind_param("iiids", $newOrderID, $item['productId'], $item['quantity'], $item['price'], $totPrice);
            if (!$stmt->execute()) {
                throw new Exception("Execute failed for orderItems insert: (" . $stmt->errno . ") " . $stmt->error);
            }
            $stmt->close();
        }

        $orderDate = date('Y-m-d H:i:s');

        $stmt = $db->prepare("INSERT INTO orders (order_id, user_id, order_date, total_amountPrice) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            throw new Exception("Prepare failed for orders insert: (" . $db->errno . ") " . $db->error);
        }
        $stmt->bind_param("iisd", $newOrderID, $userID, $orderDate, $totalAmountPrice);
        if (!$stmt->execute()) {
            throw new Exception("Execute failed for orders insert: (" . $stmt->errno . ") " . $stmt->error);
        }
        $stmt->close();

        $db->commit();

        $stmt = $db->prepare("SELECT uAddress FROM users WHERE userID = ?");
        $stmt->bind_param("i", $userID);
        $stmt->execute();
        $stmt->bind_result($uAddress);
        $stmt->fetch();
        $stmt->close();

        if (is_null($uAddress)) {
            echo json_encode(['success' => true, 'redirect' => 'checkOut.html']);
        } else {
            echo json_encode(['success' => true, 'redirect' => 'Home.php']);
        }
    } catch (Exception $e) {
        $db->rollback();
        error_log("Checkout failed: " . $e->getMessage());
        echo json_encode(['success' => false, 'error' => 'Checkout failed. Please try again.']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'User not logged in']);
}

$db->close();
?>

