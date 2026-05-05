<?php
include("header.php");
$_SESSION['pid']=$pidnew=$_REQUEST['updid'];
$querry="SELECT * FROM product WHERE PID='$pidnew'";

if($result=mysqli_query($con,$querry)){
        $row=mysqli_fetch_assoc($result);
}

?>
<style>
    .submitbtn{
        padding: 10px;
        border: none;
        border-radius: 15px;
        background-color:antiquewhite;
        color: black;
        box-shadow: 2px 2px 2px black;
        transition: 0.2s;
    }
    .submitbtn:hover{
        box-shadow: 0 0 0  ;
    }
    form{
        min-width: fit-content;
    }
</style>

<form action="updateproductback.php" method="post" enctype="multipart/form-data" class="container mt-5" style="width: 50%; background-color:black; border:1px solid white; padding:5%; border-radius:30px; height:auto">
    
    
    <div class="mb-2">
        
    <h1>Update Product</h1>
    </div>

    <div class="mb-2" >
        <img src="img/<?php echo $row['Image'] ?>" alt="" width="200px">
    </div>

    <div class="mb-2">
        <label for="pname" style="float: left;">Production Name</label>
        <input type="text" name="pname" style="width: 100%;padding: 5px;border-radius:10px;border:none" value="<?php echo $row['Pname'] ?>" required>
    </div>

    <div class="mb-2">
        <label for="pdes" style="float: left;">Production Description</label>
        <input type="text" name="pdes" style="width: 100%;padding: 5px;border-radius:10px;border:none" value="<?php echo $row['Pdesc'] ?>" required>
    </div>

    <div class="mb-2">
        <label for="pprice" style="float: left;">Production Unitprice</label>
        <input type="number" name="pprice" style="width: 100%;padding: 5px;border-radius:10px;border:none" value="<?php echo $row['UnitPrice'] ?>" required>
    </div>


    <div class="mb-2">
        <label for="ptype" style="float: left;">Production Type</label>
        <select name="ptype" id="" class="form-select" style="width: 100%;padding: 5px;border-radius:10px;border:none" value="<?php echo $row['type'] ?>" required>
            <option value="Pastry">Pastry Items</option>
            <option value="Cake">Cake Items</option>
            <option value="Bread">Bread Items</option>
            <option value="Pizza">Pizza Items</option>
        </select>
    </div>

    <div class="mb-2">
        <label for="pqty" style="float: left;">Quantity</label>
        <input type="number" name="pqty" style="width: 100%;padding: 5px;border-radius:10px;border:none" value="<?php echo $row['Qty'] ?>" required>
    </div>

    <div class="mb-2">
        <label for="pprice" style="float: left;">Image</label>
        <input type="file" name="image2" style="width: 100%;padding: 5px;border-radius:10px;border:none">
    </div>
    

    <input type="submit" value="Update" name="update" class="submitbtn">
</form>
<?php 
include("footer.php");
?>