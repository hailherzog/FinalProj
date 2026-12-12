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
echo '<p>Employee Main Page</p>';
echo '<p>Products</p>';
echo "<p>Select a product to change its price, restock it, or view it's history</p>";


?>
<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
}
</style>

<html>        
<body>

<?php
require "db.php";


if (!isset($_SESSION["username"])) {
    $ids = get_ids();
    $product = get_products($ids[0]['product_id']);


?>
    <table>
        <tr>
        <th>id</th>
        <th>product</th>
        <th>category</th>
        <th>price</th>
        <th>stock</th>
        <th>threshold</th>
        <th>status</th>
        <th> select </th>
        </tr>

<?php

    foreach ($product as $row) {

        echo "<tr>";

        echo "<td>" . $row[0] . "</td>";

        echo "<td>" . $row[1] . "</td>";

        echo "<td>" . $row[2] . "</td>";

        echo "<td>" . $row[3] . "</td>";

        echo "<td>" . $row[4] . "</td>";

        echo "<td>" . $row[5] . "</td>";

        echo "<td>" . $row[6] . "</td>";

        echo "<td>" . "select" . "</td>";
        echo"</tr>";
        }
        echo "</table>";
    }   
?>




    <div style=" display: flex; gap: 10px;">
    <form method="post" action="bankoperation.php">
         <input type="submit" name="transfer" value="transfer">
    </form>

    <form method="post" action="bankoperation.php">
        <input type="submit" name="accounts" value="accounts">
    </form>

</body>
</html>