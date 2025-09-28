<html>

<head>
    <title> Categories Page </title>
    <link rel="stylesheet" href="css/categories.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Abhaya+Libre:wght@400;500;600;700;800&family=Rancho&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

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

    <h1 class="first"> <span style=" color: #D72323;">Movies</span> </h1>
    <div class="parent">
        <div class="child"> <img src="imgs/rabelmoon.jpeg">
            <br> <br>
            <h2 class="name">Rebel Moon </h2>
            <a class="View" href="details.html">View </a>
        </div>
        <div class="child"> <img src="imgs/comedy 1.jpg">
            <br> <br>
            <h2 class="name">Wonka </h2>
            <a class="View" href="details.html">View </a>
        </div>
        <div class="child3"> <img src="imgs/thehurtlocker.jpeg">
            <br> <br>
            <h2 class="name">The Hurt Locker </h2>
            <a class="View" href="details.html">View </a>
        </div>
        <div class="tap"> <img src="imgs/hangover.jpg">
            <br> <br>

            <a class="tx" href="movies.html">Tap To See More </a>
        </div>

    </div>
    <h1 class="red">Series <span style=" color: #D72323;"></span> </h1>
    <div class="parent">
        <div class="child"> <img src="imgs/bb.jpg">
            <br> <br>
            <h2 class="name">Breaking Bad </h2>
            <a class="View" href="details.html">View </a>
        </div>
        <div class="child"> <img src="imgs/you.jpg">
            <br> <br>
            <h2 class="name">YOU </h2>
            <a class="View" href="details.html">View </a>
        </div>
        <div class="child3"> <img src="imgs/dark.jpg">
            <br> <br>
            <h2 class="name">Dark</h2>
            <a class="View" href="details.html">View </a>
        </div>
        <div class="tap"> <img src="imgs/st.jpg">
            <br> <br>
            <h2 class="name"> </h2>
            <a class="tx" href="series.HTML">Tap To See More </a>
        </div>

    </div>
    <h1 class="first"><span style=" color: #D72323;">Cartoon</span> </h1>
    <div class="parent">
        <div class="child"> <img src="imgs/luca.jpeg">
            <br> <br>
            <h2 class="name">LUCA </h2>
            <a class="View" href="details.html">View </a>
        </div>
        <div class="child"> <img src="imgs/insideout2.jpeg">
            <br> <br>
            <h2 class="name">Inside Out 2 </h2>
            <a class="View" href="details.html">View </a>
        </div>
        <div class="child3"> <img src="imgs/Encano.jpeg">
            <br> <br>
            <h2 class="name">ENCANTO </h2>
            <a class="View" href="details.html">View </a>
        </div>
        <div class="tap"> <img src="imgs/CoCo.jpeg">

            <a class="tx" href="cartoons.html">Tap To See More </a>
        </div>

    </div>
    <h1 class="red">Documentary <span style=" color: #D72323;"></span> </h1>
    <div class="parent">

        <div class="child"> <img src="imgs/d2.jpg">
            <br> <br>
            <h2 class="name">Messi’s World Cup</h2>
            <a class="View" href="details.html">View </a>
        </div>
        <div class="child"> <img src="imgs/1917.jpeg">
            <br> <br>
            <h2 class="name">1917 </h2>
            <a class="View" href="details.html">View </a>
        </div>
        <div class="child3"> <img src="imgs/chernobyl.jpeg">
            <br> <br>
            <h2 class="name">Chernobyl </h2>
            <a class="View" href="details.html">View </a>
        </div>
        <div class="tap"> <img src="imgs/d6.jpg">
            <br> <br>
            <h2 class="name"> </h2>
            <a class="tx" href="documentry.html">Tap To See More </a>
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