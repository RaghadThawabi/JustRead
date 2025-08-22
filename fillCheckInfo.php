<?php
session_start();

$db = new mysqli('localhost', 'root', '', 'justread');

if ($db->connect_error) {
    die(json_encode(['success' => false, 'error' => 'Database connection failed']));
}

if (!isset($_SESSION['userID'])) {
    die(json_encode(['success' => false, 'error' => 'User not logged in']));
}

// Retrieve form data
$fullName = $_POST['firstname'] ?? '';
$address = $_POST['address'] ?? '';
$city = $_POST['city'] ?? '';
$zip = $_POST['zip'] ?? '';
$cardName = $_POST['cardname'] ?? '';
$cardNumber = $_POST['cardnumber'] ?? '';
$expMonth = $_POST['expmonth'] ?? '';
$expYear = $_POST['expyear'] ?? '';
$cvv = $_POST['cvv'] ?? '';

// Prepare SQL statement
$stmt = $db->prepare("UPDATE users SET uFullName = ?, uAddress = ?, uCity = ?, uZip = ?, uCardName = ?, uCardNo = ?, uExpM = ?, uExpY = ?, uCvv = ? WHERE userID = ?");
$stmt->bind_param('sssssssssi', $fullName, $address, $city, $zip, $cardName, $cardNumber, $expMonth, $expYear, $cvv, $_SESSION['userID']);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to update user information']);
}

$stmt->close();
$db->close();
?>
