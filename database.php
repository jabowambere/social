<?php
session_start();
$server="localhost";
$username="root";
$password="";
$database="social";
$connection=mysqli_connect($server,  $username, $password, $database,);
if(isset($_POST['register'])){
    $Email=$_POST['email'];
    $Pass=$_POST['pass'];
    $Password=password_hash($Pass, PASSWORD_DEFAULT);
    $query="INSERT INTO users (username, passwords)VALUES('$Email','$Password')";
    mysqli_query($connection, $query);
    header("location:login.php?mess='Registered Successfully'");
}
if (isset($_POST['login'])) {
    $Email = $_POST['email'];
    $Pass = $_POST['pass'];

    $q = "SELECT * FROM users WHERE username = '$Email'";
    $result = mysqli_query($connection, $q);

    // Step 1: Check if the query ran successfully
    if (!$result) {
        die("Query failed: " . mysqli_error($connection));
    }

    // Step 2: Check if a user was actually found
    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Step 3: Verify the password
        if (password_verify($Pass, $user['passwords'])) {
            session_start();
            $_SESSION['id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['passwords'] = $user['passwords']; // not recommended to store password hash in session

            header("Location: user.php");
            exit();
        } else {
            header("Location: login.php?message='Incorrect password'");
            exit();
        }
    } else {
        header("Location: login.php?message='User not found'");
        exit();
    }
}
if(isset($_POST["submit"])){
    $userID=$_POST["user_id"];
    $title=$_POST["title"];
    $content=$_POST["content"];
    $query="INSERT  INTO posts(user_id, title, content)VALUES('$userID', '$title', '$content')";
    mysqli_query($connection, $query);
    header("location:user.php");
}


$connection = mysqli_connect("localhost", "root", "", "social");
if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST["post"])) {

    $userid  = $_SESSION['id'];
    $postid  = mysqli_real_escape_string($connection, $_POST["post_id"]);
    $comment = mysqli_real_escape_string($connection, $_POST["comment"]);    
        $query = "INSERT INTO comments (user_id, post_id, comment) 
                  VALUES ('$userid', '$postid', '$comment')";
        if (mysqli_query($connection, $query)) {
            header("Location: read-more.php?id=" . $postid);
            exit;
        } else {
            echo "Database error: " . mysqli_error($connection);
        }
}
?>
