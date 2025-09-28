<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rancho&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/details.css">
    <title>Document</title>
</head>

<body>

    <!-- navbar ----------------------------------------------------------------- -->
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
    <!-- main ----------------------------------------------------------------- -->

    <div class="main">
        <i class="fas fa-bars" onclick="ShowMenu()"></i>
        <div class="mainp">
            <div class="title"><img src="imgs/Free_Guy-removebg-preview.png" alt=""></div>

            <div class="summary">
                <h3>Summary</h3>
                <p>When Guy, a bank teller, learns that he is a non-player character in a bloodthirsty, open-world video
                    game,
                    he goes on to become the hero of the story and takes the responsibility of saving the world.
                </p>
            </div>


            <div class="crew">
                <p><span>Director:</span> Shawn Levy <br>
                    <span>Stars:</span> Ryan Renolds . Jodie Comer . Taika Waititi <br>
                    <span>Gener:</span> Action . Comedy <br>
                </p>
            </div>

            <div class="btn">
                <a href="watching.html" id="btn1"><i class="fa-solid fa-play"></i> <span class="btm"
                        style="color: white;">Watch Now</span></a>
                <a href="https://www.youtube.com/watch?v=X2m-08cOAbc" target="_blank" id="btn2"><i
                        class="fa-solid fa-play"></i> <span class="btm" style="color: white;">Play Trailer</span></a>
            </div>
        </div>
    </div>

    <div class="details"></div>

    <!-- recommendation ----------------------------------------------------------------- -->

    <div class="recTitle">
        <hr class="before">
        <h1 class="first"><span style=" color: #D72323;">Recommendation</span> </h1>
        <hr class="after">
    </div>
    <div class="parent">
        <div class="child"> <img src="imgs/hangover.jpg">
            <br> <br>
            <h2 class="name">The Hangover </h2>
            <a class="View" href="details.html">View Details</a>
        </div>
        <div class="child"> <img src="imgs/daddys.jpg">
            <br> <br>
            <h2 class="name">daddy's home </h2>
            <a class="View" href="details.html">View Details</a>
        </div>
        <div class="child"> <img src="imgs/comedy 1.jpg">
            <br> <br>
            <h2 class="name">wonka </h2>
            <a class="View" href="details.html">View Details</a>
        </div>
        <div class="child"> <img src="imgs/action1.jpg">
            <br> <br>
            <h2 class="name">furiosa </h2>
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