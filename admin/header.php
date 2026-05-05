<?php
 session_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
  <style>
    * {
      margin: 0;
      font-family: Arial, Helvetica, sans-serif;
      padding: 0;
      box-sizing: border-box;
    }

    .container {
      min-height: 80vh;
      background-color: white;
      display: block;
      margin: 20px auto;
      padding: 20px;
    }

    .topnav {
      overflow: hidden;
      background-color: #333;
    }

    .topnav a {
      float: left;
      color: #f2f2f2;
      text-align: center;
      padding: 14px 16px;
      text-decoration: none;
      font-size: 17px;
    }

    .topnav a:hover {
      background-color: #ddd;
      color: black;
    }

    .topnav a.active {
      background-color: #04AA6D;
      color: white;
    }

    form {
      width: 425px;
      margin: 0 auto;
      padding: 25px;
      box-shadow: 2px 2px 7px black;
      border-radius: 25px;

    }

    form input {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
    }

    input[type=submit] {
      background-color: blue;
      border: none;
      color: white;
      transition: 0.2s;
      box-shadow: 2px 2px 3px black;
    }

    input[type=submit]:hover {
      background-color: darkblue;
      border: none;
      color: white;
      box-shadow: 0 0 0 black;
    }
  </style>
</head>

<body>

  <!-- <div class="topnav">
  <a class="active" href="index.php">Home</a>
  
  <a href="#contact">Contact</a>
  <a href="#about">About</a>
  <?php
  if (isset($_SESSION['name'])) {
    $name = $_SESSION['name'];
    echo '<a href="suplyeraprove.php">Supplyer Aprove</a>';
    echo '<a href="suplyerregistration.php">Supplyer Registration Aprove</a>';
    echo '<a style="float:right" href="logout.php">Logout</a>';
    echo '<a style="float:right" href="logout.php">' . $name . '</a>';
  } else {
    $name = '';
    echo '<a style="float:right" href="login.php">login</a>';
  }
  ?>
  
</div> -->

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Admin</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNavDropdown">
        <ul class="navbar-nav">
          <?php
          if (isset($_SESSION['name'])) {
            $name = $_SESSION['name']; ?>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="#home">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="suplyeraprove.php">Supplyer Aprove</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="suplyerregistration.php">Supplyer Registration Aprove</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="productadmin.php">Product</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="orders.php">Income</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="orders1.php">Orders</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#"><?php echo $name ?></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="logout.php">Log Out</a>
            </li>
          <?php } else { ?>
            <li class="nav-item">
              <a class="nav-link" href="login.php">login</a>
            </li>

          <?php  } ?>
        </ul>
<!--
        <ul class="navbar-nav">
          
          
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="#home">Home</a>
            </li>
            
            <li class="nav-item">
              <a class="nav-link" href="logout.php">Log Out</a>
            </li>
          
            <li class="nav-item">
              <a class="nav-link" href="login.php">login</a>
            </li>

          
        </ul> -->
      </div>
    </div>
  </nav>

  <div class="container">