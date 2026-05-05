<?php
include("../connection.php");

?>

<?php
    $query="SELECT * FROM users WHERE Type='Suplier'";
    $result=mysqli_query($con,$query);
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
            <th>Name</th>
            <th>Email</th>
            <th>Aproved</th>
            <th>Option</th>


        </tr>
        <?php
         while($row=mysqli_fetch_assoc($result)){
            $id=$row['UserId'];
           
            ?>
            <tr>
               
                <td><?php echo $row['UserId']?></td>
                <td><?php echo $row['Name']?></td>
                <td><?php echo $row['Email']?></td>
                
                <td><?php if($row['Approve']==0){ ?>
                    <a href="aprove.php?id=<?php echo $id;?>&&ap=no">No</a>
                        <?php }else{ ?>
                            <a href="aprove.php?id=<?php echo $id;?>&&ap=yes">Yes</a>
                    <?php } ?>
                </td>
                <td><a href="deleteMainSupplier.php?dsuid=<?php echo $row['UserId'] ?>">Delete</a></td>

            </tr>
        <?php }
        ?>
    </table>
</body>
</html>