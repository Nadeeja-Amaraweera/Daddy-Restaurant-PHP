<?php
include("connection.php");


if (isset($_REQUEST["register"])) {
    $userid = random_int(0, 100000);
    $name = $_REQUEST["name"];
    $email = $_REQUEST["email"];
    $password = $_REQUEST["password"];
    $cpassword = $_REQUEST["cpassword"];
    $type = $_REQUEST["type"];

    $imagename = $_FILES['image1']['name'];
    $tmpimage = $_FILES['image1']['tmp_name'];
    $folder = '/opt/lampp/htdocs/Daddy Resturant/img/';

    
    $pattern = '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/';


    $pattern2='/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/';


    

    if ($name=='') {
        header("location:index.php?error=invalidname");
        exit();
    }
    else if (!preg_match($pattern,$email)) {
        header("location:index.php?error=emailmatch");
        exit();
    }
    else if ($email=='') {
        header("location:index.php?error=invalidemail");
        exit();
    }
    else if ($password=='') {
        header("location:index.php?error=inavaliedpassword");
        exit();
    }
    else if (!preg_match($pattern2,$password)) {
        header("location:index.php?error=passwordmatch");
        exit();
    }
    else if ($password != $cpassword) {
        header("location:index.php?error=incorrectcpassword");
        exit();
    }
    
    $querry9="SELECT * FROM users WHERE Name='$name' OR Email='$email'";
    $result9=mysqli_query($con,$querry9);

    if (mysqli_num_rows($result9)>0) {
        header("location:index.php?error=userhave");
        exit();
    } else {

    move_uploaded_file($tmpimage,$folder.$imagename);

    $querry = "INSERT INTO users (UserId,Name,Email,Password,Image,Type) VALUES ('$userid','$name','$email','$password','$imagename','$type')";
    $result = mysqli_query($con, $querry);
}
    if ($result) {
        header("location:index.php");
    }
}
