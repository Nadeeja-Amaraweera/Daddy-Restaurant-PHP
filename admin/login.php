<?php
include("header.php");
?>
<style>
    input{
        border-radius: 20px;
        padding: 10px;
    }
</style>

<form action="adminlogin.php" method="post">
    <input type="text" name="username" placeholder="Admin Name">
    <input type="password" name="password" placeholder="" password>
    <div style="color:red;font-size:20px;">
        <?php
        if (isset($_GET["error"])) {
            if ($_GET["error"] = 'invalid') {
                echo 'Invalid admin login';
            }
        }
        ?>
    </div>
    <input type="submit" name="submit">
</form>
</div>
</body>

</html>