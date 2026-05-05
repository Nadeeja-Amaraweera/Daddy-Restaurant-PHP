<?php 
session_start( );
include("../connection.php");

$id=$_REQUEST['dsuid'];

$query="DELETE FROM business WHERE UserId='$id'";
$result=mysqli_query($con,$query);

if ($result) {
    header("location:suplyerregistration.php");
}

?>