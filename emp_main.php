<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("LOCATION:login.php");

    exit;
}  else {
    echo '<p align="right"> Welcome ' .$_SESSION["username"].'</p>';
?>
<?php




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
        $ids = get_ids();

    ?>
        <table>
            <tr>
                <th>  id  </th>
                <th>  product  </th>
                <th>  category  </th>
                <th>  price  </th>
                <th>  stock  </th>
                <th>  threshold  </th>
                <th>  status  </th>
                <th>    </th>
            </tr>
    <?php
        foreach($ids as $id){
            $product= get_productS($id);
            echo "<tr>";

            echo "<td>" . $product['product_id'] . "</td>";
            
            echo "<td>" . $product['name']  . "</td>";

            echo "<td>" . $product['category']  . "</td>";

            echo "<td>" . $product['price']  . "</td>";

            echo "<td>" . $product['stock_quantity']  . "</td>";

            echo "<td>" . $product['advised_threshold']  . "</td>";

            //echo "<td>" . $product['status']  . "</td>";
            if($product["status"]==0)
                echo "<td>" . "inactive". "</td>";
            else
                echo "<td>" . "active". "</td>";

            echo "<td><a href='?id=". $product['product_id'] . "'>select</a></td>";
            echo"</tr>";

        }

    ?>
    </table>


            



    
</main>

<?php
$selectedProduct = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $selectedProduct = get_products((int)$_GET['id']);
}
?>

<?php if ($selectedProduct): ?>
    <h3><?php echo htmlspecialchars($selectedProduct['name']); ?></h3>
    <div class="bottom-box" style="position: fixed; bottom: 0; left: 0; width: 100%; padding: 15px 20px; display: flex; gap: 20px;">
        <!-- Box 1 -->
        <div style="border: 1px solid #3d0641; padding: 10px; background: white;">
            
            <p>Price: $<?php echo htmlspecialchars($selectedProduct['price']); ?></p>
            New Price: <input type="text" name="price"><br>
            <input type="submit" name="Change_Price" value="Change Price"> <br>
            <form method="post" action = 'update_products($selectedProduct['product_id'],$price])' style="text-align: right">
                <input type="submit" value="Change_Price" name="Change Price">
        </div>
        
        <!-- Box 2 -->
        <div style="border: 1px solid #ccc; padding: 10px; background: white;">
            <p>Current Stock: <?php echo htmlspecialchars($selectedProduct['stock_quantity']); ?></p>
            Restock: <input type="text" name="stock"><br>
            <input type="submit" name="Change_Stock" value="Change Stock"> <br>
            <form method="post" action = "update_products($selectedProduct['product_id'],$stock])" style="text-align: right">
                <input type="submit" value="Change_Stock" name="Change Stock">
            
        </div>
    </div>
<?php endif; ?>

</body>
</html>

<?php

if (isset($_POST["Change_Price"])) {
    update_products($price, $selectedProcuct);
    echo '<p align="right"> tis beubf dibe ' .$_SESSION["username"].'</p>';
}
if (isset($_POST["Change_Stock"])) {
    update_products($stock, $selectedProcuct);
}

?>