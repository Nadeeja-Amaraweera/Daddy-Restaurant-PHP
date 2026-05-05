<?php
include("../connection.php");
?>

<?php
$query = "SELECT * FROM orderhistory";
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
        <th>UserId</th>
        <th>Total Price</th>
        <th>Date</th>
    </tr>
    <?php
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['UserId'];
    ?>
        <tr>
            
            <td><?php echo $row['UserId'] ?></td>
            <td><?php echo $row['Totalprice'] ?></td>
            <td><?php echo $row['Date'] ?></td>
            
        </tr>
    <?php }
    ?>
</table>
</body>

</html>