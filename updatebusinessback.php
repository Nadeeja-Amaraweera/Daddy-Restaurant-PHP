<?php 
include("connection.php");
session_start();
$upid=$_SESSION["uid"];

if (isset($_REQUEST["update"])) {
    $bname=$_REQUEST['bname'];
    $bemail=$_REQUEST['bemail'];
    $bdate=$_REQUEST['bdate'];
    
    $bfile=$_REQUEST['bfile'];
   

    $querry="UPDATE business SET Bname='$bname',Bemail='$bemail',Bdate='$bdate' WHERE UserId='$upid'";
    $result=mysqli_query($con,$querry);
    if ($result) {
        header("location:updatebusinessform.php");
    }
    //update Logo

    $updatelogo=$_FILES['blogo']['name'];
   $updatelogotemp_name=$_FILES['blogo']['tmp_name'];
   $folder = '/opt/lampp/htdocs/Daddy Resturant/logo/'.$updatelogo;

   if (!empty($updatelogo)) {
    
    $querryup="UPDATE business SET Blogo='$updatelogo' WHERE UserId='$upid'";
    $result1=mysqli_query($con,$querryup);
    if ($result1) {
       move_uploaded_file($updatelogotemp_name,$folder);
       header("location:updatebusinessform.php");
    }

   }

   //Update File

   $updatefile=$_FILES['bfile']['name'];
   $updatefiletemp_name=$_FILES['bfile']['tmp_name'];
   $folder = '/opt/lampp/htdocs/Daddy Resturant/file/'.$updatefile;

   if (!empty($updatefile)) {
    
    $querryfile="UPDATE business SET Bfile='$updatefile' WHERE UserId='$upid'";
    $result2=mysqli_query($con,$querryfile);
    if ($result2) {
       move_uploaded_file($updatefiletemp_name,$folder);
       header("location:updatebusinessform.php");
    }

   }

}

?> 
