<?php
include("connection.php");
include("header.php");
?>
<style>
  #bosstrapcard {
    transition: 0.2s;
  }

  #bosstrapcard:hover {
    transform: scale(1.02);
  }
  #cardimg{
    border-radius: 5px;
  }
  #bosstrapcard{
    border-radius: 12px;
  }
  #content_middle{
    margin: 0px;
  }
  #content_middle li{
    padding: 2px 10px;
    margin: 2px 0px;
    border-radius: 4px;
  }
  #card_title{
    margin: 0;
  }
  #card_body{
    padding: 0px;
  }
  #card_body h5{
    margin: 5px;
  }
  #card_body span{
    margin: 5px;
    background-color: white;
    padding: 2px 10px;
    border-radius: 5px;
  }
</style>
<div class="row justify-content-evenly mt-3">

  <?php
  $querry = "SELECT * FROM product";
  $result = mysqli_query($con, $querry);
  while ($row = mysqli_fetch_array($result)) { ?>

    <div class="card text-white bg-dark m-2" style="width: 18rem;color:black;" id="bosstrapcard">
      <img src="img/<?php echo $row['Image'] ?>" class="card-img-top mt-3" alt="..." id="cardimg">
      <div class="card-body">
        <h5 class="card-title" id="card_title"><?php echo $row['Pname'] ?></h5>
        <p class="card-text">Description: <?php echo $row['Pdesc'] ?></p>
      </div>
      <ul class="list-group list-group-flush" style="text-align: left;" id="content_middle">
        <li class="list-group-item" style="color:white;background-color:dimgray;"><?php echo $row['type'] ?></li>
        <li class="list-group-item" style="color:white;background-color:dimgray;">Quantity: <?php echo $row['Qty'] ?></li>
        <li class="list-group-item" style="color:white;background-color:dimgray;">Rs: <?php echo $row['UnitPrice'] ?></li>
      </ul>
      <div class="card-body" id="card_body">
        <h5>Stock Avaliable</h5>
        <?php
        if ($row['Qty'] == 0) {
        ?>
          <span style="color:red;">NO</span>
          <div class="card-body">
            <button class="btn btn-primary text-primary" disabled><a href="" class="text-decoration:none text-white">Another Links</a></button>
          </div>
        <?php } else { ?>
          <span style="color:green;">Yes</span>
          <div class="card-body">
            <button class="btn btn-primary text-primary"><a href="addtocardside.php?pid=<?php echo $row['PID'] ?>" class="text-decoration:none text-white" style="text-decoration: none;">Add Cart</a></button>
          </div>
        <?php } ?>
      </div>
    </div>
  <?php } ?>
</div>
<?php
include("footer.php");
?>