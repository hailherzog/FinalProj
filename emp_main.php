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

            echo "<td>" . "select" . "</td>";
            echo"</tr>";

        }

    ?>



            



    

</body>
<main>
    

<div class="Update Product">
    <?php
        echo'<p> product </p>';
        
    ?>
</div>
   



</main>
</html>