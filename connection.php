<!-- <?php 
    // $dbServer="nadeejabakehouse1.nvtibaddegama.tech";
    // $dbUser="nvtibad1_nadeeja";
    // $dbPassword= "5*%J4&TWuo+!";
    // $dbName = "nvtibad1_nadeejasbakehouse";

    // $con=mysqli_connect($dbServer, $dbUser, $dbPassword, $dbName);
    // if (!$con){
    //     die(mysqli_connect_error());
    // }
    ?> -->

    <?php 
        $dbServer="localhost";
        $dbUser="root";
        $dbPassword= "";
        $dbName = "daddyresturant";
    
        $con=mysqli_connect($dbServer, $dbUser, $dbPassword, $dbName);
        if (!$con){
            die(mysqli_connect_error());
        }
    ?>
    
    
    <!-- 5*%J4&TWuo+! -->