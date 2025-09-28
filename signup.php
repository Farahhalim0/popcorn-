<?php include ('server1.php')?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Abhaya+Libre:wght@400;500;600;700;800&family=Rancho&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="css/signup.css">
    <title>Sign Up</title>
</head>
<body>
    <nav>
        <div class="navs" id="links">
            <i class="fas fa-times" onclick="HideMenu()"></i>
            <div class="logo">
                <div class="logo-container">
                    <img src="imgs/logo.png" alt="Popcorn Logo" height="60px">
                </div>
                <a href="home.html">Pocrorn</a>
            </div>
            <div class="navi">
                <ul>
                    <li><a href="login.html">Login</a></li>
                    <li><a href="signup.html">Sign Up</a></li>
                    <li><a href="categories.html">Category</a></li>
                    <li><a href="payment.html">Subscribe</a></li>
                </ul>

            </div>

        </div>
     <i class="fas fa-bars" onclick="ShowMenu()"></i>
        
    </nav>
    <div class="sign-up-image">
        <img src="imgs/signbg.png" height="100%" width="100%">
    </div>
    
    <div class="signup_form">
        
        <h1>Sign Up</h1>
        <form action="login.php" method="post" >
            
            <input class="Name1" type="text" Name="fName" id="Name1" placeholder="   First Name" require>
                <input class="Name2" type="text" Name="lName" id="Name2" placeholder="   Last Name"require >
                <br>
                <input class="Email" type="email" Name="email" id="email" placeholder="  @ Email"require >
                <br>
                <input class="Password" type="password" Name="password" id="password" placeholder="  Password" require>
                <br>
                <input class="ConfirmPassword" type="password" Name="confirm" id="Confirm" placeholder="  Confirm password" require>
                <br>
                <br>
                <p class="privacy"><span><input type="checkbox"></span> I've read and agree to the terms of service and
                    privacy policy</p>
                <button type="submit" name="register" class="signup-but">Sign Up</button>
                <p class="OR">OR</p>
                <button type="button" class="google-but" ><i class="fab fa-google" style="color: #D72323;position: relative;left: -15px;"></i>Sign Up with Google</button>
                <p class="Login">Already have an account? <span><a href="login.html">Login</a></span></p>
        </form>
    </div>
    <script>
        var navLinks = document.getElementById("links");
        function ShowMenu() {
            navLinks.style.right = "0";
        }
        function HideMenu() {
            navLinks.style.right = "-220px";
        }
       
    </script>
</body>
</html>