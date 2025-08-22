<?php
session_start();

$db = new mysqli('localhost', 'root', '', 'justread');

if ($db->connect_error) {
    die(json_encode(['success' => false, 'error' => 'Database connection failed']));
}

if (!isset($_SESSION['userID'])) {
    die(json_encode(['success' => false, 'error' => 'User not logged in']));
}

$userid = $_SESSION['userID'];

// Retrieve form data
$firstname = $_POST['name1'] ?? '';
$lastname = $_POST['name2'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$msg = $_POST['message'] ?? '';

// Prepare SQL statement
$stmt = $db->prepare("INSERT INTO feedback (first_name, last_name, rEmail, rPhone, rMsg, user_id) VALUES (?, ?, ?, ?, ?, ?)");
if (!$stmt) {
    die(json_encode(['success' => false, 'error' => 'Failed to prepare SQL statement']));
}

$stmt->bind_param("sssssi", $firstname, $lastname, $email, $phone, $msg, $userid);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to insert feedback']);
}

$stmt->close();
$db->close();
?>
