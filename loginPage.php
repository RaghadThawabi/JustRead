<?php
include 'manageLogin.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <link rel="stylesheet" href="styles/login.css">

    <title>Login</title>

    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<!--
    <script src="https://unpkg.com/ionicons@4.5.10-0/dist/ionicons.js"></script>
-->


    <script type="module" src="https://unpkg.com/ionicons@4.5.10-0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule="" src="https://unpkg.com/ionicons@4.5.10-0/dist/ionicons/ionicons.js"></script>

    <link rel="stylesheet" href="styles/headerFooter.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="icon" href="images/weblogo.png" type="image/x-icon">


</head>
<body>


<!--<header>
    <button class="btnLogin-popup">Login</button>
</header>-->

<header class="header" id="loginHeader">
<?php
include 'header.php';
?>

    <!-- Your main content goes here -->
</div>

</header>

<div class="wrapper">

    <div class ="form-box login">
    <form action="loginPage.php" method="post">
        <h1>Login</h1>
        <div class ="input-box">
            <input type="email" placeholder="Email" name="TxtuEmailLogin" required >
            <i class='bx bx-envelope' style='color:rgba(255,255,255,0.92)' ></i>
        </div>

        <div class ="input-box">
            <input type="password" placeholder="Password" name="TxtuPassLogin" required >
            <i class='bx bx-lock'></i>
        </div>

        <div class ="remember-forgot">
            <label><input type="checkbox"> Remember me </label>
            <a href="#">  Forget Password?</a>
        </div>

        <button type="submit" class="button">Login</button>
        <div class ="login-register">
            <p>Don't have an account?
                <a href="#" class ="register-link">Register</a> </p>

        </div>

    </form>
    </div>

    <div class="form-box register">
    <h1>Registration</h1>
    <form action="loginPage.php" method="post"  >
        <div class="input-box">
            <span class="icon">
                <ion-icon name="contacts"></ion-icon>            </span>
            <input type="text" name="TxtuUsernameReg" required>
            <label>Username</label>
        </div>

        <div class="input-box">
            <span class="icon">
                <ion-icon name="mail"></ion-icon>
            </span>
            <input type="taxt" name="TxtuEmailReg" required>
            <label class>Email</label>
        </div>

        <div class="input-box">
            <span class="icon">
                <ion-icon name="lock"></ion-icon>
            </span>
            <input type="password" name="TxtuPassReg" required>
            <label>Password</label>
        </div>

        <div class="remember-forgot">
            <label><input type="checkbox">
                I agree to the terms and conditions</label>

        </div>
        <button type="submit" class="button">Register</button>
        <div class="login-register">
            <p>Already have an account?
                <a href="#" class="login-link">login</a>
            </p>
        </div>
        </form>
    </div>
</div>
<script src="scripts/login.js" ></script>

<!-- Footer -->
<footer class="footer" id="loginFooter">
    <div class="footer-content">
        <div class="footer-left">
            <div class="footer-info">
                <div class="footer-social">
                    <a href="https://www.facebook.com/" class="social-icon" target="_blank"><i class="fa-brands fa-facebook"></i></a>
                    <a href="https://x.com/" class="social-icon" target="_blank"><i class="fa-brands fa-twitter"></i></a>
                    <a href="https://www.instagram.com/" target="_blank" class="social-icon"><i class="fa-brands fa-instagram"></i></a>
                </div>
                <div class="footer-contact">
                    <p><strong>Contact Us:</strong></p>
                    <p>Email: justRead@gmail.com</p>
                    <p>Phone: +123 456 7890</p>
                    <p>Address: 123 Book_Lane, Nablus, BK 45678</p>
                </div>
            </div>
        </div>
        <div class="footer-logo">
            <img src="images/weblogo.png" alt="Logo">
            <h2>JustReaD</h2>
        </div>
        <div class="footer-right">
            <div class="footer-links">
                <table>
                    <tr><td><a href="#">Home</a></td></tr>
                    <tr><td><p>---------------------------------------------------</p></td></tr>
                    <tr><td><a href="#">Products</a></td></tr>
                    <tr><td><p>---------------------------------------------------</p></td></tr>
                    <tr><td><a href="#">About</a></td></tr>
                    <tr><td><p>---------------------------------------------------</p></td></tr>
                    <tr><td><a href="Contact.php">Contact</a></td></tr>
                    <tr><td><p>---------------------------------------------------</p></td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2024 JustReaD. All rights reserved.</p>
    </div>
</footer>

</body>

</html>