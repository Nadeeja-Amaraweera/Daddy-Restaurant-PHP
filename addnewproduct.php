<?php

include("header.php");

if (isset($_GET["uid"])) {
    $uid = $_GET["uid"];
}
?>
<style>
    @media screen and (max-width:900px) {

        table td:nth-child(1),
        table th:nth-child(1),
        table td:nth-child(3),
        table th:nth-child(3),
        table td:nth-child(5),
        table th:nth-child(5),
        table td:nth-child(7),
        table th:nth-child(7) {
            display: none;
        }
    }
</style>
<div class="container mt-5">

    <a href="addnewproductform.php?uid=<?php echo $uid ?>" style="text-decoration:none;color:white"><button type="button" class="btn btn-primary text-white mb-3">Add</button></a>
    <table class="table table-dark table-striped table-hover" style="width: 100%;">
        <tr>
            <th>PNO</th>
            <th>Name</th>
            <th>Description</th>
            <th>Unitprice</th>
            <th>Type</th>
            <th>Qty</th>
            <th>Date</th>
            <th>Image</th>
            <th>Option</th>
        </tr>

        <?php
        $querry = "SELECT * FROM product WHERE UserId='$uid'";
        $result = mysqli_query($con, $querry);
        while ($row = mysqli_fetch_array($result)) { ?>

            <tr>
                <td><?php echo $row['PID'] ?></td>
                <td><?php echo $row['Pname'] ?></td>
                <td><?php echo $row['Pdesc'] ?></td>
                <td><?php echo $row['UnitPrice'] ?></td>
                <td><?php echo $row['type'] ?></td>
                <td><?php echo $row['Qty'] ?></td>
                <td><?php echo $row['Date'] ?></td>
                <td>
                    <img src="img/<?php echo $row['Image'] ?>" alt="" class="tdimage">
                </td>
                <td><a href="updateproduct.php?updid=<?php echo $row['PID'] ?>">Update</a>
                
                    <center>
                        <a href="delelteproduct.php?delpid=<?php echo $row['PID'] ?>" onclick="return confirm('Are you sure, you want to delete this product?');">Delete</a>
                    </center>

                </td>

            </tr>

        <?php }  ?>

    </table>

</div>