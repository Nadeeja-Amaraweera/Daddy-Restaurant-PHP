<?php 

session_start();

$oid=$_REQUEST['oid'];
$uid=$_SESSION['uid'];

include("connection.php");

$querry="SELECT * FROM ordertable WHERE Orderid='$oid'";
$result=mysqli_query($con,$querry);
if (mysqli_num_rows($result) > 0) {
    if($row=mysqli_fetch_array($result)){
        $pid= $row["PID"];
        $orderqty= $row["Qty"];
        
        $querrydel="DELETE FROM ordertable WHERE Orderid='$oid'";
        $resultdel=mysqli_query($con,$querrydel);

        $querrypid="SELECT * FROM product WHERE PID ='$pid'";
        $resultpid=mysqli_query($con,$querrypid);
        $row1=mysqli_fetch_assoc($resultpid);

        $proqty=$row1['Qty'];

        $updateqty=$proqty+$orderqty;

        $querryup="UPDATE product SET Qty='$updateqty' WHERE PID='$pid'";
        $resultup=mysqli_query($con,$querryup);
    }
    
}
header("location:production1.php");
?>