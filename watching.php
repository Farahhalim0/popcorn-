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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="css/watching.css">
    <title>Enjoy Watching</title>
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
    <div class="maintext">
        <h1>Enjoy Watching!</h1>
    </div>
    <div class="screen">
        <p><iframe src="https://www.youtube.com/embed/X2m-08cOAbc" title="" frameBorder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowFullScreen><br>Powered by <a href="https://youtubeembedcode.com">youtube embed code</a> and <a
                    href="https://yatzyregler.com/fi/">yatzy taulukko</a></iframe></p>
    </div>
    <div class="movie_n">
        <h1>Free Guy</h1>
    </div>
    <div class="view_more">
        <h1>View <span style="color: #D72323;">More</span></h1>

        <div class="row">
            <div class="card">
                <img src="imgs/action1.jpg" alt="">
                <h4>Furiosa</h4>
                <a href="details.html">view Details</a>
            </div>
            <div class="card">
                <img src="imgs/luca.jpeg" alt="">
                <h4>LUCA</h4>
                <a href="details.html">view Details</a>
            </div>
            <div class="card">
                <img src="imgs/coco.jpg" alt="">
                <h4>COCO</h4>
                <a href="details.html">view Details</a>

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