<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("LOCATION:login.php");

    exit;
}  else {
    echo '<p align="right"> Welcome ' .$_SESSION["username"].'</p>';
?>
    
    
    <form method="post" action = "login.php" style="text-align: right">
        <input type="submit" value="logout" name="logout">
    </p>
    </form> 
<?php

}