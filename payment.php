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
    <title>Payment Page</title>
    <link rel="stylesheet" href="css/payment.css">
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
    <div class="container">
        <div class="payment-form">
            <div class="Popcorn">
                <img src="imgs/paymenticon.png" height="50px" width="50px">
            </div>
            <h2>Payment</h2>
            <form action="#">
                <div class="row1">
                <div class="input-group">
            
                    <label for="first-name">First Name</label><br>
                    <input  class="name" type="text" id="first-name" name="first-name" placeholder="  Rawda" required >
                </div>

                <div class="input-group">
                    <label for="last-name">Last Name</label><br>
                    <input class="name" type="text" id="last-name" name="last-name" placeholder="  Magdy" required>
                </div>

                <div class="input-group">
                    <label for="email">Gmail</label><br>
                    <input type="email" id="email" name="email" placeholder="  Team4bestteam@gmail.com" required>
                </div>
                <div class="checks">
                <div class="input-check">
                    <input class="check1" type="checkbox" id="terms" name="terms" required>
                    <label for="terms">I agree to the <a href="#">terms & conditions</a></label>
                </div>

                <div class="input-check">
                    <input class="check2" type="checkbox" id="save-info" name="save-info">
                    <label for="save-info">Save payment information to my account for future purchases</label>
                </div>

                <p>Don't worry we will email you three days before your membership ends</p>
            </div>
            </div>
            <div class="row2">
                <div class="input-group">
                    <label for="card-number">Card Number</label><br>
                    <input type="text" id="card-number" name="card-number" placeholder="  0000 0000 0000 0000" required>
                </div>

                <div class="year">
                    <label for="expiry-year">Expiry Year</label><br>
                    <select id="expiry-year" name="expiry-year" required>

                        <option value=""> Year</option>
                       
                    </select>
                </div>

                <div class="month">
                    <label for="expiry-month">Expiry Month</label><br>
                    <select id="expiry-month" name="expiry-month" required>
                        <option value=""> Month</option>
                        
                    </select>
                </div>

                <div class="input-group">
                    <label for="cvc">CVC</label><br>
                    <input class="cvc" type="text" id="cvc" name="cvc" placeholder="  000" required>
                </div>

                <div class="input-group">
                    <label for="bank-otp">Bank OTP</label><br>
                    <input type="text" id="bank-otp" name="bank-otp" placeholder="  Enter OTP" required>
                </div>

               
                <button type="submit" class="btn">Subscribe</button>
            </div>
            </form>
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