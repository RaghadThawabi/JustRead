<header class="header">
    <div class="wrapper1">
        <nav class="content" id="nav-header">
            <input type="checkbox" id="check">
            <label for="check" class="checkbtn">
                <i class="fa fa-bars"></i>
            </label>
            <label onclick="window.location.href='Home.php'" class="logo">
                <img src="images/weblogo.png" width="70px" height="56px" alt="Logo" class="logo-img">
                JustReaD
            </label>
            <ul id="menuul">
                <li class="li_in_menu"><a class="first" href="Home.php">Home</a></li>

                <?php if (isset($_SESSION['isManager']) && $_SESSION['isManager'] == 1): ?>
                    <li class="li_in_menu"><a href="addProduct.php">Admin</a></li>
                <?php endif; ?>

                <li class="li_in_menu"><a href="ProductsPage.php">Products</a></li>
                <li class="li_in_menu"><a href="Home.php#aboutUslevel">About</a></li>
                <li class="li_in_menu"><a href="Contact.php">Contact</a></li>
                <li class="li_in_menu"><a href="Cart.php"><i class="fa-solid fa-cart-shopping"></i></a></li>
                <li class="li_in_menu"><a href="loginPage.php"><i class="fas fa-user"></i></a></li>
                <li class="li_in_menu"><a href="signOut.php"><i class="fas fa-sign-in-alt"></i></a></li>
            </ul>
        </nav>
    </div>
</header>
