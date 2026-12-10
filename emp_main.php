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






$user = $_SESSION["username"];
echo '<h>Employee Main Page</h>';
echo '<p>Products</p>';
echo '<p>Select a product to change it's price, restock it, or view it's history</p>';

?>


<html>
    
        
<body>

    <div style=" display: flex; gap: 10px;">
    <form method="post" action="bankoperation.php">
         <input type="submit" name="transfer" value="transfer">
    </form>

    <form method="post" action="bankoperation.php">
        <input type="submit" name="accounts" value="accounts">
    </form>

</body>
</html>