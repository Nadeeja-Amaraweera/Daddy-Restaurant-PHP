<?php 
session_start();
include("connection.php");
 $pid=$_REQUEST['pid'];
 $userid=$_SESSION['uid'];
 $orderid="O".random_int(0,10000);

    echo $pid ." ";
    echo $userid ." ";
    echo $orderid ." ";

    $getqty="SELECT * FROM product WHERE PID='$pid'";
    $getres=mysqli_query($con,$getqty);
    $rowqty=mysqli_fetch_assoc($getres);
    $oldqty=$rowqty["Qty"];

    echo $oldqty ." ";

    $query="SELECT * FROM ordertable WHERE UserId='$userid' AND PID='$pid'";
    $result=mysqli_query($con,$query);
    
    if (mysqli_num_rows($result)> 0) {
        
        $row=mysqli_fetch_assoc($result);
        $qty=$row['Qty']+1;
        $oid=$row['Orderid'];
        
        $querr4="UPDATE ordertable SET Qty=$qty WHERE PID='$pid'";
        $result4=mysqli_query($con,$querr4);

        $oldqty-=1;

        $querrup="UPDATE product SET Qty=$oldqty WHERE PID='$pid'";
        $resultup=mysqli_query($con,$querrup);
        header("location:production1.php?php?ok=insert");


    } else{
        $querry2="INSERT INTO ordertable(Orderid,UserId,PID) VALUES ('$orderid','$userid','$pid')";
        $result2=mysqli_query($con,$querry2);
        $oldqty-=1;
        
        $querr3="UPDATE product SET Qty=$oldqty WHERE PID='$pid'";
        $result3=mysqli_query($con,$querr3);
        header("location:production1.php?php?ok=insert");
    }

?>