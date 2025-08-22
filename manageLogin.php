<?php

include "connect.php";

function login($email, $password){
    global $connection;
    connect();

    try {
        $qry ="SELECT * FROM `users` WHERE 1";
        $result = $connection->query($qry);
        if($connection and $result){
            $numRows = $result->num_rows;
            $success =0;

            for($i=0;$i<$numRows;$i++){
                $row = $result->fetch_object();
                if($row->uEmail == $email and $row->uPass == $password){
                    $success = 1;
                    break;
                }
            }
            if($success == 0){
                header("Location:loginPage.php");
            }else{
                $_SESSION['isUserLoggedIn'] = true;
                $_SESSION['userID'] = $row->userID;
                $_SESSION['isManager'] = $row->isManager; // Assuming the correct column name is 'isManager'
                header("Location: Home.php");
                exit();
            }
        }

    } catch (Exception $e) {
        echo $e->getMessage();
    } finally {
        $connection->close();
    }
}

function register($username, $email, $password){
    global $connection;
    connect();

    try {
        $qry = "INSERT INTO `users` (`userID`, `uName`, `uPass`, `uLevel`, 
                     `uFullName`, `uEmail`, `uAddress`, `uCity`, `uZip`, `uCardName`, 
                     `uCardNo`, `uExpM`, `uExpY`, `uCvv`, `isManager`) 
                      VALUES (next_user_id(), '$username', SHA1('$password'), '2', NULL, '$email',
                              NULL, NULL, NULL, NULL, NULL, 'June', '2026', NULL, '0')";

        if ($connection->query($qry) === TRUE) {
            header('Location:loginPage.php?success=registered');
            exit();
        } else {
            echo "Error: " . $qry . "<br>" . $connection->error;
        }

    } catch (Exception $e) {
        echo $e->getMessage();
    } finally {
        $connection->close();
    }
}

// Check if login form is submitted
if (isset($_POST['TxtuEmailLogin']) && isset($_POST['TxtuPassLogin'])) {
    if (!empty($_POST['TxtuEmailLogin']) && !empty($_POST['TxtuPassLogin'])) {
        $loginEmail = $_POST['TxtuEmailLogin'];
        $loginPass = sha1($_POST['TxtuPassLogin']);
        login($loginEmail, $loginPass);
    }
}
// Check if registration form is submitted
else if (isset($_POST['TxtuUsernameReg']) && isset($_POST['TxtuEmailReg']) && isset($_POST['TxtuPassReg'])) {
    if (!empty($_POST['TxtuUsernameReg']) && !empty($_POST['TxtuEmailReg']) && !empty($_POST['TxtuPassReg'])) {
        $regUsername = $_POST['TxtuUsernameReg'];
        $regEmail = $_POST['TxtuEmailReg'];
        $regPassword = $_POST['TxtuPassReg'];
        register($regUsername, $regEmail, $regPassword);
    }
}

// Add to Cart Function
function addToCart($productId) {
    if (!isset($_SESSION['isUserLoggedIn']) || $_SESSION['isUserLoggedIn'] !== true) {
        echo "You need to log in to add items to the cart.";
        return;
    }

    // Proceed with adding to cart logic...
}


