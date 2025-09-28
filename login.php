<!-- <?php include ('server1.php')?>  -->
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

    <title>Login Page</title>

    <link rel="stylesheet" href="css/login.css">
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
    <div class="container">
        <div class="login-form">

            
            <h1>Welcome to Popcorn! Enjoy watching the <br> best movies and series in high quality</h1>
            <form action="home.php" method="post">

                <div class="input-group">
                    <label for="username" name="un" require>Username</label>
                    <input type="text" id="username" name="username" placeholder="Username" required>
                </div>
                <br>
                <div class="input-group">
                    <label for="password"name="pas1">Password</label require>
                    <input type="password" id="password" name="password" placeholder="Password" required>
                </div>

               
                  <p> <span><input type="checkbox"></span> Save username and password for future login</p>
               
                

                <button type="submit" class="login-button" name="login">Login</button>

               

              

            </form>
            <div class="signup">
            <p>Don't have an account? <a href="signup.html">Sign Up</a></p>
             </div>
        </div>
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