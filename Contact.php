<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Contact Us</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/Contact.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="icon" href="imgs/weblogo.png" type="image/x-icon">
</head>
<body>

<?php
include "header.php";
?>


<section>
    <div class="overlay"></div>
    <div class="welcome-text">
        Welcome to the magic of reading
    </div>
</section>
<div class="contact-form-container">
    <h1 style="color: #9B8059">Contact Us</h1>
    <form id="contact-form">
        <table>
            <tr>
                <td> <div class="form-group">
                    <label for="name1"  style="color: #9B8059">First Name:</label>
                    <input type="text" id="name1" name="name1" required placeholder="Your Name">
                </div></td>
                <td> <div class="form-group">
                    <label for="name2"  style="color: #9B8059">Last Name:</label>
                    <input type="text" id="name2" name="name2" required placeholder="Your Name">
                </div></td>
            </tr>
        </table>

<table>
    <tr>
        <td>
            <div class="form-group">
                <label for="email" style="color: #9B8059">Email:</label>
                <input type="email" id="email" name="email" required placeholder="raghad@gmail.com">
            </div>
        </td>
        <td> <div class="form-group">
            <label for="email" style="color: #9B8059">phone:</label>
            <input type="text" id="phone" name="phone" required placeholder="059*****">
        </div></td>
    </tr>
</table>

        <div class="form-group">
            <label for="message"  style="color: #9B8059">Message:</label>
            <textarea id="message" name="message" rows="4" required placeholder="whats in your mind"></textarea>
        </div>
        <button type="submit">Send Message</button>
    </form>
<!--    لما اكبس ع submit  بعمل js انه يظهرها-->
    <div id="loading" class="loading-overlay">
        <div class="spinner"></div>
        <p>Sending...</p>
    </div>
</div>
<script src="scripts/scripts.js"></script>


<script>
    document.getElementById('contact-form').addEventListener('submit', function (event) {
        event.preventDefault();

        const formData = new FormData(this);

        fetch('feedback.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('feedback sent successfully !!')
                    window.location.href = 'Home.php';
                } else {
                    alert('Failed to send message: ' + (data.error || 'Unknown error'));
                }
            })
            .catch(error => alert('Error: ' + error));
    });
</script>


<footer class="footer">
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
<!--                <p>Our Sites:</p>-->
<!--                <p>JustReaD Blog</p>-->
<!--                <p>JustReaD Kids</p>-->

            </div>
        </div>
        <div class="footer-logo">
            <img src="imgs/weblogo.png" alt="Logo">
            <h2>JustReaD</h2>
        </div>
        <div class="footer-right">
            <!-- Additional content can be placed here if needed -->
            <div class="footer-links">
                <table>
                    <tr>
                  <td>  <a href="Home.php">Home</a></td>
                    </tr>
                    <tr><td><P>---------------------------------------------------</P></td>
                    </tr>
                    <tr>
                        <td>  <a href="ProductsPage.php">Products</a></td>
                    </tr>
                    <tr>                        <td><P>---------------------------------------------------</P></td>
                    </tr>
                    <tr>
                        <td>  <a href="Home.php#aboutUslevel">About</a></td>
                    </tr>
                    <tr>                        <td><P>---------------------------------------------------</P></td>
                    </tr>
                    <tr>
                        <td>  <a href="Contact.html" >Contact</a></td>
                    </tr>
                    <tr>                        <td><P>---------------------------------------------------</P></td>
                    </tr>




                </table>
            </div>
<!--            <p>Our Sites:</p>-->
<!--            <p>JustReaD Blog</p>-->
<!--            <p>JustReaD Kids</p>-->

        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2024 JustReaD. All rights reserved.</p>
<!--        <p>Our Sites:</p>-->
<!--        <p>JustReaD Blog</p>-->
<!--        <p>JustReaD Kids</p>-->

    </div>
</footer>



</body>
</html>
