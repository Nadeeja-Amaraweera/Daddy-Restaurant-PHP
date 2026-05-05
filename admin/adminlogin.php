<?php
    session_start();
    if(isset($_REQUEST['submit'])){
       $_SESSION['name']= $name=$_REQUEST['username'];
        $password=$_REQUEST['password'];
        if($name=='Nadeeja' && $password=='123'){
            header('location:index.php');
        }else {
            header('location:login.php?error=invalid');
        }

    }

?>