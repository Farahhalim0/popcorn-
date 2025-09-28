<!DOCTYPE html>
<html lang="en">

<head>
  <link rel="stylesheet" href="css/series.CSS">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="images/5df304d3-ab8b-49ff-86f2-20529fb2c17c.jpg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Abhaya+Libre:wght@400;500;600;700;800&family=Rancho&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <title>Series</title>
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

  <h1 class="first">Series <span style=" color: #D72323;">Time</span> </h1>
  <div class="parent">
    <div class="child"> <img src="imgs/bb.jpg">
      <br> <br>
      <h2 class="name">Breaking Bad </h2>
      <a class="View" href="details.html">view details</a>
    </div>
    <div class="child"> <img src="imgs/got.jpg">
      <br> <br>
      <h2 class="name">Game Of Thrones </h2>
      <a class="View" href="details.html">view details</a>
    </div>
    <div class="child"> <img src="imgs/sherlok.webp">
      <br> <br>
      <h2 class="name">Sherlock </h2>
      <a class="View" href="details.html">view details</a>
    </div>
    <div class="child"> <img src="imgs/better.jpg">
      <br> <br>
      <h2 class="name">Better Call Saul</h2>
      <a class="View" href="details.html">view details</a>
    </div>
  </div>
  <div class="parent">
    <div class="child"> <img src="imgs/the boys.webp">
      <br> <br>
      <h2 class="name">The Boys </h2>
      <a class="View" href="details.html">view details</a>
    </div>


    <div class="child"> <img src="imgs/you.jpg">
      <br> <br>
      <h2 class="name">You </h2>
      <a class="View" href="details.html">view details</a>
    </div>
    <div class="child"> <img src="imgs/dark.jpg">
      <br> <br>
      <h2 class="name">Dark </h2>
      <a class="View" href="details.html">view details</a>
    </div>
    <div class="child"> <img src="imgs/st.jpg">
      <br> <br>
      <h2 class="name">Stranger Things</h2>
      <a class="View" href="details.html">view details</a>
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