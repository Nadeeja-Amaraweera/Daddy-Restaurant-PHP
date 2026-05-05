<?php
include("../connection.php");
?>

<?php
$query = "SELECT * FROM ordertable";
$result = mysqli_query($con, $query);
include("header.php");
?>
<style>
    th,
    td {
        border: 1px solid black;
        padding: 5px;
    }
</style>

<table border="1">
    <tr>
        <th>Order Id</th>
        <th>User Id</th>
        <th>Product Id</th>
        <th>Quantity</th>
        <th>Order Date</th>
    </tr>
    <?php
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['UserId'];
    ?>
        <tr>
            
            <td><?php echo $row['Orderid'] ?></td>
            <td><?php echo $row['UserId'] ?></td>
            <td><?php echo $row['PID'] ?></td>
            <td><?php echo $row['Qty'] ?></td>
            <td><?php echo $row['OrderDate'] ?></td>
            
        </tr>
    <?php }
    ?>
</table>
</body>

</html>