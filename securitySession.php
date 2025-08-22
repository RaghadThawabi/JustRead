<?php

if(isset($_SESSION['isUserLoggedIn'])) {
    if ($_SESSION['isUserLoggedIn'] != true) {
        header('Location:loginPage.php');
        die();
    }
}else {
    header('Location:loginPage.php');
    die();
}
