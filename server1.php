<?php
if(!isset($_SESSION)){
    session_start();
}
$error = array();
// connect to database
$db = mysqli_connect('localhost', 'root', '', 'ia2025');

// if user clicked the button
if(isset($_POST['register'])){
    $firstname=mysqli_real_escape_string($db, $_POST['fName']);
    $lastname=mysqli_real_escape_string($db, $_POST['lName']);
    $email=mysqli_real_escape_string($db, $_POST['email']);
    $password1=mysqli_real_escape_string($db, $_POST['password']);
    $password2=mysqli_real_escape_string($db, $_POST['confirm']);
    
    if(empty($firstname)){
        array_push($error, "First name is required");
    }

    if(empty($lastname)){
        array_push($error, "Last name is required");
    }
    
    if(empty($email)){
        array_push($error, "Email is required");
    }
    if(empty($password1)){
        array_push($error, "Password is required");
    }
    if(empty($password2)){
        array_push($error, "Confirm password is required");
    }
    if($password1 != $password2){
        array_push($error, "Passwords do not match");
    }

    if(count($error) == 0){
        // insert into database
        $sql = "INSERT INTO user (f_name, 	l_name , email_1 , password_1	) VALUES ('$firstname', '$lastname', '$email', '$password1')";
        if (mysqli_query($db, $sql)) {
            echo "Registration successful!";
        } else {
            echo "Error: " . mysqli_error($db);
        }
    }
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($db, $_POST['fname']);
    $password = mysqli_real_escape_string($db, $_POST['password']);

    if (empty($username)) {
        array_push($error, "Username is required");
    }

    if (empty($password)) {
        array_push($error, "Password is required");
    }

    if (count($error) == 0) {
        $query = "SELECT * FROM user WHERE name='$username' AND password='$password'";
        $result = mysqli_query($db, $query);

        if (mysqli_num_rows($result) == 1) {
            $_SESSION['username'] = $username;
            $_SESSION['success'] = "Welcome you are logged in";
            header('Location: home.php');      
            exit(); 
        } else {
            array_push($error, "Incorrect username or password");      }
    }
}
// logout
if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['fname']);
    header('Location: login.php');
}


?>