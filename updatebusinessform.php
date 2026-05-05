<?php
include("header.php");
$uid=$_SESSION['uid'];
$querry="SELECT * FROM business WHERE UserId='$uid'";

if($result=mysqli_query($con,$querry)) {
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

<form action="updatebusinessback.php" method="post" enctype="multipart/form-data" class="container mt-5" style="width: 50%; background-color:black; border:1px solid white; padding:5%; border-radius:30px; height:auto">
    
    
    <div class="mb-2">
        
    <h1>Update Business</h1>
    </div>

    <div class="mb-2" >
        <img src="img/<?php echo $row['Blogo'] ?>" alt="" width="200px">
    </div>

    <div class="mb-2">
        <label for="bname" style="float: left;">Business Name</label>
        <input type="text" name="bname" style="width: 100%;padding: 5px;border-radius:10px;border:none" value="<?php echo $row['Bname'] ?>" required>
    </div>

    <div class="mb-2">
        <label for="bemail" style="float: left;">Business Email</label>
        <input type="email" name="bemail" style="width: 100%;padding: 5px;border-radius:10px;border:none" value="<?php echo $row['Bemail'] ?>" required>
    </div>

    <div class="mb-2">
        <label for="bdate" style="float: left;">Business Date</label>
        <input type="date" name="bdate" style="width: 100%;padding: 5px;border-radius:10px;border:none" value="<?php echo $row['Bdate'] ?>" required>
    </div>

    <div class="mb-2">
        <label for="blogo" style="float: left;">Logo</label>
        <input type="file" name="blogo" accept="image/jpg, image/jpeg,image/png" style="width: 100%;padding: 5px;border-radius:10px;border:none">
    </div>

    <div class="mb-2">
        <label for="bfile" style="float: left;">File</label>
        <input type="file" name="bfile" accept="application/pdf" style="width: 100%;padding: 5px;border-radius:10px;border:none">
    </div>
    

    <input type="submit" value="Update" name="update" class="submitbtn">
</form>
<?php 
include("footer.php");
?>