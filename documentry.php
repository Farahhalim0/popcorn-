<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="images/5df304d3-ab8b-49ff-86f2-20529fb2c17c.jpg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Abhaya+Libre:wght@400;500;600;700;800&family=Rancho&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/documentry.css">
    <title>Documentry</title>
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
    <hr color="#D72323" >
    <br>
    <h1 class="first">Documentry <span style=" color: #D72323;">Time</span> </h1>
        <div class="parent">
            <div class="child"> <img src="imgs/d1.jpg">
                <br> <br>
                <h2 class="name">Chernobyl 1986 </h2>
                <a class="View" href="details.html">View Details</a>
            </div>
            <div class="child"> <img src="imgs/d2.jpg">
                <br> <br>
                <h2 class="name">Messi’s World Cup </h2>
                <a class="View" href="details.html">View Details</a>
            </div>
            <div class="child"> <img src="imgs/d3.jpg">
                <br> <br>
                <h2 class="name">Blonde </h2>
                <a class="View" href="details.html">View Details</a>
            </div>
            <div class="child"> <img src="imgs/d4.jpg">
                <br> <br>
                <h2 class="name">1917</h2>
                <a class="View" href="details.html">View Details</a>
            </div>
        </div>
            <div class="parent">
                <div class="child"> <img src="imgs/d5.jpg">
                    <br> <br>
                    <h2 class="name">Schindlers List</h2>
                    <a class="View" href="details.html">View Details</a>
                </div>
                <div class="child"> <img src="imgs/d6.jpg">
                    <br> <br>
                    <h2 class="name">Hitler And The Nazis </h2>
                    <a class="View" href="details.html">View Details</a>
                </div>

                <div class="child"> <img src="imgs/d7.jpg">
                    <br> <br>
                    <h2 class="name">Secrets Of Saqqara Tomb </h2>
                    <a class="View" href="details.html">View Details</a>
                </div>
                <div class="child"> <img src="imgs/d8.jpg">
                    <br> <br>
                    <h2 class="name">Kingdom Of Heaven </h2>
                    <a class="View" href="details.html">View Details</a>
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