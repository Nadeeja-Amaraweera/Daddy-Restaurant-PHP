<?php
session_start();
include("connection.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Strat Boostrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
        integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
        integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF"
        crossorigin="anonymous"></script>

    <!-- End Boostrap -->
</head>
<style>
    body {
        background-color: black;
    }

    * {
        padding: 0;
        margin: 0;
        box-sizing: border-box;
    }

    header {
        text-align: center;
    }

    .container {
        height: auto;
        background-color: black;
        color: white;
        text-align: center;
    }

    .navimage {
        width: 50px;
        border-radius: 50%;
    }

    .userupadteimg {
        width: 100px;
    }

    .headerimg {
        width: 100%;
    }

    .tdimage {
        width: 50px;
    }

    #deleteitem {
        position: absolute;
        text-decoration: none;
        top: -20px;
        right: -8px;
        color: red;
        font-weight: bolder;
    }

    .cartbtn {
        width: 100%;
        padding: 10px;
        color: white;
        background-color: blue;
        border: none;
        border-radius: 5px;
        margin-bottom: 5px;
        transition: 0.5s;
    }

    .cartbtn:hover {
        width: 100%;
        padding: 10px;
        color: white;
        background-color: darkblue;
        border: none;
        border-radius: 5px;
        margin-bottom: 5px;

    }
</style>

<body>


    <header>
        <img src="img/canva banner.png" alt="" class="headerimg">
    </header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Home</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#location">Contact us</a>
                    </li>
                    <?php
                    if (isset($_SESSION["uid"])) { ?>
                        <li class="nav-item">
                            <a class="nav-link" href="production1.php">Production</a>
                        </li>
                    <?php } else { ?>
                        <li class="nav-item">
                            <a class="nav-link" href="production.php">Production</a>
                        </li>
                    <?php }
                    ?>

                </ul>
                <?php
                $totalitem = 0;
                if (isset($_SESSION["uid"])) {
                    $uid = $_SESSION["uid"];

                    $querry = "SELECT * FROM ordertable WHERE UserId='$uid'";
                    $result = mysqli_query($con, $querry);
                    while ($row = mysqli_fetch_assoc($result)) {
                        $totalitem += $row["Qty"];
                    }
                ?>
                    <ul class="navbar-nav me-end mb-2 mb-lg-0">
                        <li class="nav-item" id="navimagefull">
                            <img src="img/<?php echo $_SESSION["image"] ?>" alt="" class="navimage">
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="modal" data-bs-target="#businessupdate" aria-current="page"
                                href="#"><?php echo $_SESSION["name"] ?></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" aria-current="page" href="#"><?php echo $_SESSION["type"] ?></a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" aria-current="page" href="cart.php" data-bs-toggle="offcanvas"
                                data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">Cart:
                                <?php echo $totalitem ?></a>
                        </li>

                        <!-- <li class="nav-item">
                            <a class="nav-link" aria-current="page" href="production1.php">Production</a>
                        </li> -->


                        <!-- Bussiness Registation Form -->
                        <?php
                        $uid = $_SESSION["uid"];
                        $querry7 = "SELECT * FROM business WHERE UserId='$uid'";
                        $result7 = mysqli_query($con, $querry7);
                        if (mysqli_num_rows($result7) > 0) {
                            $row7 = mysqli_fetch_assoc($result7);
                        ?>

                            <?php if ($row7['Approve'] == 1) {
                            ?>

                                <li class="nav-item">
                                    <a class="nav-link" href="updatebusinessform.php?upid=<?php echo $uid ?>">Update</a>
                                </li>
                            <?php } ?>

                        <?php } else if (($_SESSION["type"] == "Suplier")) { ?>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="modal" data-bs-target="#businessregister"
                                    aria-current="page" href="#">Register</a>
                            </li>


                        <?php } ?>
                        <!-- <?php
                                if (($_SESSION["type"] == "Suplier")) { ?>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="modal" data-bs-target="#businessregister" aria-current="page" href="#">Business</a>
                            </li>
                        <?php } ?> -->


                        <!-- Approw nam-->
                        <?php
                        $querry6 = "SELECT * FROM business WHERE UserId='$uid'";
                        $result6 = mysqli_query($con, $querry6);
                        if (mysqli_num_rows($result6) > 0) {
                            $row1 = mysqli_fetch_assoc($result6);

                            if (($_SESSION["type"] == "Suplier") && ($row1["Approve"] == 1)) { ?>

                                <li class="nav-item">
                                    <a class="nav-link" data-bs-target="#addproduct" aria-current="page"
                                        href="addnewproduct.php?uid=<?php echo $uid ?>">Add Product</a>
                                </li>

                        <?php }
                        } ?>

                        <li class="nav-item">
                            <a class="nav-link" aria-current="page" href="logout.php">Log Out</a>
                        </li>
                    </ul>

                    <div class="offcanvas offcanvas-end text-white bg-secondary" tabindex="-1" id="offcanvasRight"
                        aria-labelledby="offcanvasRightLabel">
                        <div class="offcanvas-header">
                            <h5 id="offcanvasRightLabel">Cart</h5>
                            <button type="button" class="btn-close text-close btn btn-danger" data-bs-dismiss="offcanvas"
                                aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body text-white bg-dark">

                            <?php
                            $total = 0;
                            $querry1 = "SELECT * FROM ordertable WHERE ordertable.UserId='$uid'";
                            $result1 = mysqli_query($con, $querry1);
                            while ($row1 = mysqli_fetch_assoc($result1)) {
                                $pid = $row1['PID'];
                                $oid = $row1['Orderid'];

                                $querr2 = "SELECT * FROM product WHERE PID='$pid'";
                                $result2 = mysqli_query($con, $querr2);
                                while ($row2 = mysqli_fetch_assoc($result2)) {
                            ?>

                                    <div style="position:relative">

                                        <div class="myclose">
                                            <a href="delete_item.php?oid=<?php echo $oid ?>" id="deleteitem">X</a>
                                        </div>

                                        <div class="row">

                                            <div class="col-8 pe-2">

                                                <!-- <h5><?php echo $row1['PID'] ?></h5>
                                                <h6><?php echo $row1['Orderid'] ?></h6> -->

                                                <h5>Product: <?php echo $row2['Pname'] ?></h5>
                                                <b>LKR <?php echo $row2['UnitPrice']; ?> * Quantity <?php echo $row1['Qty'] ?></b>
                                            </div>

                                            <div class="col-4 pe-2">

                                                <div style="height:100px; width: 100px; overflow:hidden;">
                                                    <img style="width: 100%;" src="img/<?php echo $row2['Image'] ?>" alt="">
                                                </div>

                                            </div>

                                            <b>Total: <?php echo $row2['UnitPrice'] * $row1['Qty'] ?></b>
                                            <?php $total += ($row2['UnitPrice'] * $row1['Qty']) ?>
                                            <hr>

                                        </div>

                                    </div>
                            <?php }
                            } ?>

                            <h4>Grand Total: <?php echo $total ?></h4>
                            <a href="delete_order.php?uid=<?php echo $uid ?>&&tot=<?php echo $total ?>"><button
                                    class="cartbtn">Buy Now</button></a>
                            <?php $_SESSION['total'] = $total ?>
                            <a href="PayHere/"><button class="cartbtn">Pay Here</button></a>
                        </div>
                    </div>

                <?php } else { ?>
                    <ul class="navbar-nav me-end mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" aria-current="page" href="#">User</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="modal" data-bs-target="#loginmodel">Login</a>
                        </li>
                    </ul>

                <?php } ?>

            </div>
        </div>
    </nav>




    <!-- login Model -->
    <div class="modal fade" id="loginmodel" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content text-white bg-dark">
                <div class="modal-header bg-secondary">
                    <h5 class="modal-title" id="exampleModalLabel">Login</h5>
                    <button type="button" class="btn-close btn btn-danger" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Login Form -->
                    <form action="loginbackend.php" method="post">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="exampleInputEmail1" name="name" required
                                oninvalid="this.setCustomValidity('Enter Name')" oninput="this.setCustomValidity('')">
                        </div>

                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Password</label>
                            <input type="password" class="form-control" id="exampleInputPassword1" name="password"
                                required oninvalid="this.setCustomValidity('Enter Password')"
                                oninput="this.setCustomValidity('')">
                        </div>
                        <!-- Error Massage Display -->

                        <button type="submit" name="login" class="btn btn-primary">Login</button>

                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal" data-bs-toggle="modal"
                        data-bs-target="#registermodel">Register</button>
                    <!-- <a href="register.php">Register</a> -->
                </div>

            </div>
        </div>
    </div>



    <!-- registation modal -->
    <div class="modal fade" id="registermodel" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content text-white bg-dark">
                <div class="modal-header bg-secondary">
                    <h5 class="modal-title" id="exampleModalLabel">Register</h5>
                    <button type="button" class="btn-close btn btn-danger" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Registation Form -->
                    <form action="registerbackend.php" method="post" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label for="exampleInput" class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" id="exampleInput" required
                                oninvalid="this.setCustomValidity('Enter Name')" oninput="this.setCustomValidity('')">
                        </div>

                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Email address</label>
                            <input type="email" name="email" class="form-control" id="exampleInputEmail1"
                                aria-describedby="emailHelp" required oninvalid="this.setCustomValidity('Enter Email')"
                                oninput="this.setCustomValidity('')">
                        </div>

                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" id="exampleInputPassword1"
                                required oninvalid="this.setCustomValidity('Enter Password')"
                                oninput="this.setCustomValidity('')">
                        </div>

                        <div class="mb-3">
                            <label for="exampleInputPassword2" class="form-label">Confirm Password</label>
                            <input type="password" name="cpassword" class="form-control" id="exampleInputPassword2">
                        </div>

                        <div class="mb-3">
                            <input type="file" name="image1" accept="image/jpg, image/jpeg,image/png" required
                                oninvalid="this.setCustomValidity('Select Image')" oninput="this.setCustomValidity('')">
                        </div>

                        <div class="mb-3">
                            <label for="" class="form-label">Client&nbsp;</label><input type="radio" name="type"
                                value="Client" checked>
                            <label for="" class="form-label">Suplier&nbsp;</label><input type="radio" name="type"
                                value="Suplier">
                        </div>

                        <button type="submit" name="register" class="btn btn-primary">Submit</button>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!--Business registation modal -->
    <div class="modal fade" id="businessregister" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content text-white bg-dark">
                <div class="modal-header bg-secondary">
                    <h5 class="modal-title" id="exampleModalLabel">Business Register</h5>
                    <button type="button" class="btn-close btn btn-danger" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!--Business Registation Form -->
                    <form action="businessregister.php" method="post" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label for="exampleInputName" class="form-label">Business Name</label>
                            <input type="text" name="bname" class="form-control" id="exampleInputName">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputID" class="form-label">Business ID</label>
                            <input type="text" name="bregid" class="form-control" id="exampleInputID">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Business Email</label>
                            <input type="email" name="bemail" class="form-control" id="exampleInputEmail1"
                                aria-describedby="emailHelp">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Start Date</label>
                            <input type="date" name="bdate" class="form-control" id="exampleInputPassword1">
                        </div>

                        <div class="mb-3">
                            <label for="" class="form-label">Logo</label><br>
                            <input type="file" name="blogo" accept="image/jpg, image/jpeg,image/png">
                        </div>

                        <div class="mb-3">
                            <label for="" class="form-label">Info</label><br>
                            <input type="file" name="bfile" accept="application/pdf">
                        </div>

                        <button type="submit" name="bregister" class="btn btn-primary">Register</button>

                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <!--user update modal -->
    <div class="modal fade" id="businessupdate" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content text-white bg-dark">
                <div class="modal-header bg-secondary">
                    <h5 class="modal-title" id="exampleModalLabel">User Update</h5>
                    <button type="button" class="btn-close btn btn-danger" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!--user update Form -->
                    <form action="updateUser.php" method="post" enctype="multipart/form-data">
                        <?php
                        include('connection.php');
                        $uid = $_SESSION["uid"];
                        $querry = "SELECT * FROM users WHERE UserId='$uid'";
                        $result = mysqli_query($con, $querry);
                        if ($result) {
                            $row1 = mysqli_fetch_assoc($result);
                        }
                        ?>
                        <div class="mb-3">
                            <img src="img/<?php echo $row1['Image'] ?>" alt="" class="userupadteimg">

                        </div>

                        <div class="mb-3">
                            <label for="exampleInput" class="form-label">Name</label>
                            <input type="text" name="bname" value="<?php echo $row1['Name'] ?>" class="form-control"
                                id="exampleInput">
                        </div>

                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Email</label>
                            <input type="email" name="bemail" value="<?php echo $row1['Email'] ?>" class="form-control"
                                id="exampleInputEmail1" aria-describedby="emailHelp">
                        </div>

                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" id="exampleInputPassword1"
                                required oninvalid="this.setCustomValidity('Enter Password')"
                                oninput="this.setCustomValidity('')">
                        </div>

                        <div class="mb-3">
                            <input type="file" name="blogo" accept="image/jpg, image/jpeg,image/png">
                        </div>

                        <button type="submit" name="bregister" class="btn btn-primary">Update Profile</button>

                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>



    <div class="container">