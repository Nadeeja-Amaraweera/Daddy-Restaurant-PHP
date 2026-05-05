<?php
include("connection.php");
session_start();
if (isset($_REQUEST["login"])) {
    $name = $_REQUEST["name"];
    $password = $_REQUEST["password"];

    $querry = "SELECT * FROM users WHERE Name='$name' AND Password='$password'";
    $result = mysqli_query($con, $querry);
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {

            if ($row['Password'] != $password) {
                header("location:index.php?error=invalidpass");
                exit();
            } else {
                echo $row['id'];
                $_SESSION['uid'] = $row['UserId'];
                $_SESSION['name'] = $row['Name'];
                $_SESSION['email'] = $row['Email'];
                $_SESSION['type'] = $row['Type'];
                $_SESSION['image'] = $row['Image'];
                $_SESSION['password'] = $row['Password'];
                $_SESSION['approve'] = $row['Approve'];

                header("location:index.php");
            }
        }
    } else {
        header("location:index.php?error=invalid3");
    }
}
