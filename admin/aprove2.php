<?php
include("../connection.php");
    $app=$_GET['ap'];
    $uid=$_GET['id'];

    echo $app;
    echo $uid;
    if($app== 'no'){
        $app= 1;
    }else{
        $app= 0;
    }

    $query="UPDATE business set Approve=$app WHERE UserId='$uid'";
    $result=mysqli_query($con,$query);
    if($result){
        header('location:suplyerregistration.php');
    }

?>