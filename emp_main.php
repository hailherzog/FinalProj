<?php
session_start();

if (isset($_POST["logout"])) {
    unset($_SESSION["username"]);
    unset($_SESSION["employee"]);
    session_destroy();
    header("Location: login.php");
    exit;
}

if (isset($_POST["change_pass"])) {
    header("Location: change_pass.php");
}

if (!isset($_SESSION["username"])) {
    header("LOCATION:login.php");

    exit;
}  
?>
<html>  
 <head>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<header>
    <h1>H&K Online Store</h1>
    <div class="header-right">
        <div class="logout">
            <?php echo '<p class="welcome"> Welcome ' .$_SESSION["username"].'</p>'; ?>
            <form class="btns" method="post" action = "cust_main.php" >
                <input type="submit" value="logout" name="logout">
                <input type="submit" value="change password" name="change_pass">
            </form> 
        </div>
    </div>
</header>


<h2 class="etitle">Select a product to change its price, restock it, or view it's history</h2>


    <?php
        require "db.php";
        $ids = get_ids();

    ?>
        <table class="etable">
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
    ?>
    <h3><?php echo htmlspecialchars($selectedProduct['name']); ?></h3>

    <!-- Box 1 -->
    <div style="border: 1px solid #3d0641; padding: 10px; background: white;">
        <form method="post" action="">
            <p>Price: $<?php echo htmlspecialchars($selectedProduct['price']); ?></p>
            New Price: <input type="text" name="price"><br><br>
            <div style="text-align: right;">
                <input type="submit" name="Change_Price" value="Change Price">
            </div>
        </form>
    </div>

    <!-- Box 2 -->
    <div style="border: 1px solid #3d0641; padding: 10px; background: white;">
        <form method="post" action="">
            <p>Current stock: <?php echo htmlspecialchars($selectedProduct['stock_quantity']); ?></p>
            Restock: <input type="text" name="stock"><br><br>
            <div style="text-align: right;">
                <input type="submit" name="Change_Stock" value="Change Stock">
            </div>
        </form>
    </div>
    <?php
}
?>

<?php
// Handle form submissions at the top or bottom of the page
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['Change_Price']) && isset($_POST['price'])) {
        $newPrice = $_POST['price'];
        if($newPrice != NULL)
            update_products($selectedProduct['product_id'], $newPrice);
            echo '<p align="right">Update done ' . htmlspecialchars($_SESSION['username']) . '</p>';
    }

    if (isset($_POST['Change_Stock']) && isset($_POST['stock'])) {
        $newStock = $_POST['stock'];
        if($newStock != NULL)
            update_stock($selectedProduct['product_id'], $newStock);
            echo '<p align="right">Update done ' . htmlspecialchars($_SESSION['username']) . '</p>';
    }
}
?>



