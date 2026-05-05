<?php 
include("connection.php");
session_start();

if (isset($_REQUEST['bregister'])) {
    $uid=$_SESSION['uid'];
    $bname=$_REQUEST['bname'];
    $bemail=$_REQUEST['bemail'];
    $bdate=$_REQUEST['bdate'];
    $_SESSION['bid']=$bregid=$_REQUEST['bregid'];

    $bimagename = $_FILES['blogo']['name'];
    $btmpimage = $_FILES['blogo']['tmp_name'];
    $folder = '/opt/lampp/htdocs/Daddy Resturant/logo/';

    $bfname = $_FILES['bfile']['name'];
    $btmpf = $_FILES['bfile']['tmp_name'];
    $folderf = '/opt/lampp/htdocs/Daddy Resturant/file/';

    move_uploaded_file($btmpf,$folderf.$bfname);
    move_uploaded_file($btmpimage,$folder.$bimagename);

    $querry="INSERT INTO business (UserId,Bname,Bdate,Bemail,BregId,Blogo,Bfile) VALUES ('$uid','$bname','$bdate','$bemail','$bregid','$bimagename','$bfname')";

    // $querry="INSERT INTO business (UserId,Bname,Bdate,Bemail,BregId,Bfile,Blogo) VALUES ('$uid','$bname','$bdate','$bemail','$bregid','$bfname','$bimagename')";
    
    
    $result=mysqli_query($con,$querry);
    if ($result) {
        // header("location:index.php");
        echo "<script>window.location.href='index.php'</script>";

    }
}
?>