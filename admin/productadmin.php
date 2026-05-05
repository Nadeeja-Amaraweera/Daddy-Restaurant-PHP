<?php
include("../connection.php");
?>

<?php
$query = "SELECT * FROM product";
$result = mysqli_query($con, $query);
include("header.php");
?>
<style>
    th,
    td {
        border: 1px solid black;
        padding: 5px;
    }

    .imgs {
        width: 50px;
    }
    @media screen and (max-width:900px){
        table td:nth-child(1),
        table th:nth-child(1),
        table td:nth-child(2),
        table th:nth-child(2),
        table td:nth-child(5),
        table th:nth-child(5){
            display: none;
        }
    }
</style>

<table border="1">
    <tr>
        <th>PID</th>
        <th>UserId</th>
        <th>ProName</th>
        <th>Pdes</th>
        <th>Type</th>
        <th>Qty</th>
        <th>UnitPrice</th>
        <th>Date</th>
        <th>Image</th>
        <th>Option</th>
    </tr>
    <?php
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['UserId'];
    ?>
        <tr>
            <td><?php echo $row['PID'] ?></td>
            <td><?php echo $row['UserId'] ?></td>
            <td><?php echo $row['Pname'] ?></td>
            <td><?php echo $row['Pdesc'] ?></td>
            <td><?php echo $row['type'] ?></td>
            <td><?php echo $row['Qty'] ?></td>
            <td><?php echo $row['UnitPrice'] ?></td>
            <td><?php echo $row['Date'] ?></td>
            <td><img src="../img/<?php echo $row['Image'] ?>" alt="" class="imgs"></td>
            <td>
                <center>
                        <a href="deleteadminproduct.php?dpid=<?php echo $row['PID'] ?>" onclick="return confirm('Are you sure, you want to delete this product?');">Delete</a>
                    </center>
            </td>
        </tr>
    <?php }
    ?>
</table>
</body>

</html>