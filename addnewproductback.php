<?php
include("connection.php");

if (isset($_POST["submit"])) {
    $uid = trim($_POST["uid"]);
    $pname = trim($_POST["pname"]);
    $pdes = trim($_POST["pdes"]);
    $pprice = trim($_POST["pprice"]);
    $ptype = trim($_POST["ptype"]);
    $pdate = $_POST["pdate"];
    $pqty = $_POST["pqty"];

    if ($pqty < 5 || $pqty > 10) {
        echo "Invalid quantity. please enter 5 to 10 quantity only.";
        exit();
    }
    if ($pqty > 10) {
        echo "Invalid quantity. please enter 5 to 10 quantity only.";
        exit();
    }


    $imagename = $_FILES["image2"]["name"];
    $tmpname = $_FILES["image2"]["tmp_name"];

    $folder = "/opt/lampp/htdocs/Daddy Resturant/img/";

    $upload = move_uploaded_file($tmpname, $folder . $imagename);

    if (!$upload) {
        echo "Failed to upload image. Check folder permissions.";
        // optionally, exit();
    }

    $pid = "P" . random_int(0, 10000);

    $querry = "INSERT INTO product (PID,UserId,Pname,Pdesc,type,Qty,UnitPrice,Date,Image) VALUES ('$pid','$uid','$pname','$pdes','$ptype','$pqty','$pprice','$pdate','$imagename')";
    $result = mysqli_query($con, $querry);

    header("location:addnewproduct.php");
}
