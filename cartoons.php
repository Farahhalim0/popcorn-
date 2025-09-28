<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cartoon.css">
    <link rel="icon" href="images/5df304d3-ab8b-49ff-86f2-20529fb2c17c.jpg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Abhaya+Libre:wght@400;500;600;700;800&family=Rancho&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/cartoons.css">
    <title>Cartoon</title>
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
        
    </nav>
    <div class="mainimage">
       <i class="fas fa-bars" onclick="ShowMenu()"></i>
       
    </div>
    <hr color="#D72323">
    <br>
    <h1 class="first">Cartoon <span style=" color: #D72323;">Time</span> </h1>
    <div class="parent">
        <div class="child"> <img src="imgs/luca.jpeg">
            <br> <br>
            <h2 class="name">LUCA </h2>
            <a class="View" href="details.html">View Details</a>
        </div>
        <div class="child"> <img src="imgs/image_0276007d.jpeg">
            <br> <br>
            <h2 class="name">Inside Out 2 </h2>
            <a class="View" href="details.html">View Details</a>
        </div>
        <div class="child"> <img src="imgs/coco.jpg">
            <br> <br>
            <h2 class="name">COCO</h2>
            <a class="View" href="details.html">View Details</a>
        </div>
        <div class="child"> <img src="imgs/p_dumbo_19753_7f6610fc.jpeg">
            <br> <br>
            <h2 class="name">DUMBO </h2>
            <a class="View" href="details.html">View Details</a>
        </div>
    </div>

    <div class="parent">
        <div class="child"> <img src="imgs/image_b97b56f3.jpeg">
            <br> <br>
            <h2 class="name">Black Widow</h2>
            <a class="View" href="details.html">View Details</a>
        </div>
        <div class="child"> <img src="imgs/image_adf151ff.jpeg">
            <br> <br>
            <h2 class="name">ENCANTO</h2>
            <a class="View" href="details.html">View Details</a>
        </div>
        <div class="child"> <img src="imgs/p_blackpanther_19754_4ac13f07.jpeg">
            <br> <br>
            <h2 class="name">Black Panther </h2>
            <a class="View" href="details.html">View Details</a>
        </div>
        <div class="child"> <img src="imgs/p_captainmarvel_19755_3a1675ee.jpeg">
            <br> <br>
            <h2 class="name">Captain Marvel </h2>
            <a class="View" href="details.html">View Details</a>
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