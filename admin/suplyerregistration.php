<?php
include("../connection.php");

?>

<?php
    $query="SELECT * FROM business";
    $result=mysqli_query($con,$query);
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
        table td:nth-child(3),
        table th:nth-child(3),
        table td:nth-child(5),
        table th:nth-child(5){
            display: none;
        }
    }
</style>
    <table border="1">
        <tr>
            <th>UserId</th>
            <th>BName</th>
            <th>BEmail</th>
            <th>Bdate</th>
            <th>BregId</th>
            <th>Bfile</th>
            <th>BfileImg</th>

            <th>Blogo</th>
            <th>Aproved</th>
            <th>Option</th>

        </tr>
        <?php
         while($row=mysqli_fetch_assoc($result)){
            $id=$row['UserId'];
            ?>
            <tr>
               
                <td><?php echo $row['UserId']?></td>
                <td><?php echo $row['Bname']?></td>
                <td><?php echo $row['Bemail']?></td>
                <td><?php echo $row['Bdate']?></td>
                <td><?php echo $row['BregId']?></td>
                <td><?php   echo '<a href=../file/'.$row['Bfile'].' target="abc">file<a>'?></td>
                <td><img src="../file/<?php echo $row['BfileImg'] ?>" alt="" style="width: 50px;"></td>

                <td><img src="../logo/<?php echo $row['Blogo'] ?>" alt="" style="width: 50px;"></td>
                <td><?php if($row['Approve']==0){ ?>
                    <a href="aprove2.php?id=<?php echo $id;?>&&ap=no">No</a>
                        <?php }else{ ?>
                            <a href="aprove2.php?id=<?php echo $id;?>&&ap=yes">Yes</a>
                    <?php } ?>
                    
                </td>
                <td><a href="deletesupplier.php?dsuid=<?php echo $row['UserId'] ?>">Remove</a></td>
            </tr>
        <?php }
        ?>
    </table>
    <iframe src="" frameborder="1" name="abc" width="100%" height="800px"></iframe>
</body>
</html>