<?php 
    include("connection.php");
    if (isset($_GET["uid"])) {
        $uid = $_GET["uid"];
        $total = $_GET["tot"];

        $querry="DELETE FROM ordertable WHERE UserId='$uid'";
        $result=mysqli_query($con,$querry);
        

        $querr2="INSERT INTO orderhistory (UserId,Totalprice) VALUES ('$uid','$total')";
        $result2=mysqli_query($con,$querr2);

        header("location:production1.php");

    }
?>