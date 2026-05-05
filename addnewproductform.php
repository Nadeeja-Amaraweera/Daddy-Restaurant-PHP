<?php
include("header.php");
if (isset($_GET["uid"])) {
    $uid = $_GET["uid"];
}
?>
<style>
    .submitbtn {
        padding: 10px;
        border: none;
        border-radius: 15px;
        background-color: antiquewhite;
        color: black;
        box-shadow: 2px 2px 2px black;
        transition: 0.2s;
    }

    .submitbtn:hover {
        box-shadow: 0 0 0;
    }

    form {
        min-width: fit-content;
    }
</style>

<form action="addnewproductback.php" method="post" enctype="multipart/form-data" class="container mt-5" style="width: 50%;background-color:black;border:1px solid white;padding:5%;border-radius:30px;height:auto">
    <input type="hidden" value="<?php echo $uid ?>" name="uid">

    <div class="mb-2">

        <h1>Add Product</h1>
    </div>

    <div class="mb-2">
        <label for="pname" style="float: left;">Production Name</label>
        <input type="text" name="pname" style="width: 100%;padding: 5px;border-radius:10px;border:none" required>
    </div>

    <div class="mb-2">
        <label for="pdes" style="float: left;">Production Description</label>
        <input type="text" name="pdes" style="width: 100%;padding: 5px;border-radius:10px;border:none" required>
    </div>

    <div class="mb-2">
        <label for="pprice" style="float: left;">Production Unitprice</label>
        <input type="number" name="pprice" style="width: 100%;padding: 5px;border-radius:10px;border:none" required>
    </div>


    <div class="mb-2">
        <label for="ptype" style="float: left;">Production Type</label>
        <select name="ptype" id="" class="form-select" style="width: 100%;padding: 5px;border-radius:10px;border:none" required>
            <option value="Pastry">Pastry Items</option>
            <option value="Cake">Cake Items</option>
            <option value="Bread">Bread Items</option>
            <option value="Pizza">Pizza Items</option>
        </select>
    </div>

    <div class="mb-2">
        <label for="pqty" style="float: left;">Quantity</label>
        <input type="number" name="pqty" style="width: 100%;padding: 5px;border-radius:10px;border:none" required>
    </div>

    <div class="mb-2">
        <label for="pdate" style="float: left;">Date</label>
        <input type="date" name="pdate" style="width: 100%;padding: 5px;border-radius:10px;border:none" required>
    </div>

    <div class="mb-2">
        <label for="pprice" style="float: left;">Image</label>
        <input type="file" name="image2" style="width: 100%;padding: 5px;border-radius:10px;border:none" required>
    </div>


    <input type="submit" value="submit" name="submit" class="submitbtn">
</form>