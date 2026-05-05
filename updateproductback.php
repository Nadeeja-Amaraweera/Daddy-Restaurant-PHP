<?php 
include("connection.php");
session_start();
$uid=$_SESSION['uid'];
$pid=$_SESSION['pid'];

if(isset($_REQUEST['update'])){
    $pname=$_REQUEST['pname'];
    $pdes=$_REQUEST['pdes'];
    $pprice=$_REQUEST['pprice'];
    $ptype=$_REQUEST['ptype'];
    $pqty=$_REQUEST['pqty'];



    $querry="UPDATE product SET Pname='$pname',Pdesc='$pdes',type='$ptype',Qty='$pqty',UnitPrice='$pprice' WHERE PID='$pid' AND UserId='$uid'";
    $result=mysqli_query($con,$querry);
    if ($result) {
        header("location:addnewproduct.php");
    }

    //update image

    $updatelogo=$_FILES['image2']['name'];
   $updatelogotemp_name=$_FILES['image2']['tmp_name'];
   $folder = '/opt/lampp/htdocs/Daddy Resturant/img/'.$updatelogo;

   if (!empty($updatelogo)) {
    
    $querryup="UPDATE product SET Image='$updatelogo' WHERE UserId='$uid' AND PID='$pid'";
    $result1=mysqli_query($con,$querryup);
    if ($result1) {
       move_uploaded_file($updatelogotemp_name,$folder);
       header("location:addnewproduct.php");
    }

   }
    
}
?>