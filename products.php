<?php
session_start();

try {
    $db = new mysqli('localhost', 'root', '', 'justread');
    $sql = "SELECT * FROM products";
    $Products2 = array();
    $result = $db->query($sql);
    while($row = $result->fetch_object()){
        $Products2[] = $row;
    }

    $db->close();
    header('Content-Type: application/json');
    echo json_encode($Products2);
    exit();
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
    exit();
}
?>


