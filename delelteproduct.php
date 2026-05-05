<?php 
include("connection.php");

$pidnew=$_REQUEST['delpid'];

$querry="DELETE FROM product WHERE PID='$pidnew'";
$result=mysqli_query($con,$querry);

if ($result) {
    header("location:addnewproduct.php");
}

?>
