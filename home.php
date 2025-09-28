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
    <link rel="stylesheet" href="css/home.css">
    <title>Popcorn</title>
    <style>
     .google {
    background-color: white;
    color: #D72323;
    border: 2px solid #D72323;
    padding: 10px 20px;
    margin-left:650px ;
    font-size: 16px;
    font-weight: bold;
    border-radius: 8px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    transition: background-color 0.3s ease;
}

.google:hover {
    background-color: #d72323;
    color: white;
}
</style>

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
                    <li><a href="login.php">Login</a></li>
                    <li><a href="signup.php">Sign Up</a></li>
                    <li><a href="cartoons.php">Category</a></li>
                    <li><a href="payment.php">Subscribe</a></li>
                </ul>

            </div>

        </div>
        
    </nav>
    <div class="aboutus">
        <i class="fas fa-bars" onclick="ShowMenu()"></i>
        <div class="title_logo">
            <img src="imgs/logo2.png" alt="Pocrorn">
        </div>
        <div class="title">
            <h2>Popcorn</h2>
        </div>
        <div class="aboutus_text">
            <p>Popcorn is a premier destination for movie lovers <br>
                of all kinds. Whether you're a casual moviegoer or<br>
                a hardcore cinephile, Popcorn offers an <br>
                unparalleled experience to feed your passion for <br> the silver screen.</p>
        </div>
    </div>
           
    <hr color="#D72323">
    <div class="latestm">
        <h2>Latest <span style="color:#D72323 ;"> Movies</span></h2>
        <div class="row">
            <div class="card">
                <img src="imgs/action1.jpg" alt="">
                <h4>Furiosa</h4>
                <a href="details.html">view</a>
                <div class="rating"><i class="fa-solid fa-star" style="color: #d72323;"></i>
                    <p>7.5</p>
                </div>

            </div>
            <div class="card">
                <img src="imgs/comedy 1.jpg" alt="">
                <h4>Wonka</h4>
                <a href="details.html">view</a>
                <div class="rating"> <i class="fa-solid fa-star" style="color: #d72323;"></i>
                    <p>8.5</p>
                </div>

            </div>
            <div class="card">
                <img src="imgs/luca.jpeg" alt="">
                <h4>LUCA</h4>
                <a href="details.html">view</a>
                <div class="rating"> <i class="fa-solid fa-star" style="color: #d72323;"></i>
                    <p>7</p>
                </div>

            </div>
            <div class="card">
                <img src="imgs/comedy 2.jpg" alt="">
                <h4>Free Guy</h4>
                <a href="details.html">view</a>
                <div class="rating"> <i class="fa-solid fa-star" style="color: #d72323;"></i>
                    <p>6.5</p>
                </div>
            </div>
        </div>
        <div class="view_btn">
            <a href="categories.html">View All</a>
        </div>
    </div>
    <div class="subscribe">
        <div class="subnow">
            <h2><span style="color: #d72323;">Subscribe</span> Now!</h2>
        </div>
        <div class="row2">
            <div class="subcard1">
                <h3>Regular</h3>
                <p class="subtitle">Monthly Price</p>
                <p class="data">6oEGP</p>
                <p class="subtitle">Video And Sound Quality</p>
                <p class="data">Good</p>
                <p class="subtitle">Resolution</p>
                <p class="data">720p(HD)</p>
                <p class="subtitle">Download Devices</p>
                <p class="data">1</p>
                <div class="sub_btn"><a href="payment.html">Subscribe</a></div>
            </div>
            <div class="subcards">
                <h2>Special</h2>
                <p class="subtitle">Monthly Price</p>
                <p class="data">150EGP</p>
                <p class="subtitle">Video And Sound Quality</p>
                <p class="data">Best</p>
                <p class="subtitle">Resolution</p>
                <p class="data">4K(Ultra HD)</p>
                <p class="subtitle">Download Devices</p>
                <p class="data">3</p>
                <div class="sub_btn"><a href="payment.html">Subscribe</a></div>
            </div>
            <div class="subcard2">
                <h3>Standerd</h3>
                <p class="subtitle">Monthly Price</p>
                <p class="data">100EGP</p>
                <p class="subtitle">Video And Sound Quality</p>
                <p class="data">Great</p>
                <p class="subtitle">Resolution</p>
                <p class="data">1080p(Full HD)</p>
                <p class="subtitle">Download Devices</p>
                <p class="data">2</p>
                <div class="sub_btn"><a href="payment.html">Subscribe</a></div>
            </div>
        </div>
</div>     
<form action="login.php" method="get">
    <button type="submit" class="google" name="logout">
        <i class="fab fa-google" style="color: #D72323; position: relative; left: -15px;"></i>Logout
    </button>
</form>

          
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