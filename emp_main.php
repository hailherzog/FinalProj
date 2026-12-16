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
<main>
<style>
    table,th, td {
        border: 2px purple solid;
    }
    main {
        padding: 20px;
    }
</style>

<h2 class="etitle">Select a product to change its price, restock it, or view it's history</h2>


   <?php
require "db.php";

$ids = get_ids();

$selectedProduct = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $selectedProduct = get_products((int)$_GET['id']);
}

/* Handle Form Submission */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $selectedProduct) {

    if (isset($_POST['Change_Price']) && !empty($_POST['price'])) {

        $newPrice = $_POST['price'];

        update_products(
            $selectedProduct['product_id'],
            $newPrice
        );

        header("Location: " . $_SERVER['PHP_SELF']
            . "?id=" . $selectedProduct['product_id']);
        exit();
    }

    if (isset($_POST['Change_Stock']) && !empty($_POST['stock'])) {

        $newStock = $_POST['stock'];

        update_stock(
            $selectedProduct['product_id'],
            $newStock
        );

        header("Location: " . $_SERVER['PHP_SELF']
            . "?id=" . $selectedProduct['product_id']);
        exit();
    }
}
?>

<table class="etable">
    <tr>
        <th>id</th>
        <th>product</th>
        <th>category</th>
        <th>price</th>
        <th>stock</th>
        <th>threshold</th>
        <th>status</th>
        <th></th>
    </tr>

<?php
foreach ($ids as $id) {

    $product = get_productS($id);

    echo "<tr>";

    echo "<td>{$product['product_id']}</td>";
    echo "<td>{$product['name']}</td>";
    echo "<td>{$product['category']}</td>";
    echo "<td>{$product['price']}</td>";
    echo "<td>{$product['stock_quantity']}</td>";
    echo "<td>{$product['advised_threshold']}</td>";

    if ($product['status'] == 0)
        echo "<td>inactive</td>";
    else
        echo "<td>active</td>";

    echo "<td><a href='?id={$product['product_id']}'>select</a></td>";
    echo "</tr>";
}
?>
</table>

<?php
if ($selectedProduct) {
?>

    <br><br>

    <h3>
        <?php echo htmlspecialchars($selectedProduct['name']); ?>
    </h3>

    <!-- PRICE BOX -->

    <div style="border:1px solid #3d0641;padding:10px;background:white;">
        <form method="post">
            <p>
                Price:
                $<?php echo htmlspecialchars($selectedProduct['price']); ?>
            </p>

            New Price:
            <input type="text" name="price">

            <br><br>

            <div style="text-align:right;">
                <input type="submit"
                       name="Change_Price"
                       value="Change Price">
            </div>
        </form>
    </div>

    <br>

    <!-- STOCK BOX -->

    <div style="border:1px solid #3d0641;padding:10px;background:white;">
        <form method="post">
            <p>
                Current Stock:
                <?php echo htmlspecialchars($selectedProduct['stock_quantity']); ?>
            </p>

            Restock:
            <input type="text" name="stock">

            <br><br>

            <div style="text-align:right;">
                <input type="submit"
                       name="Change_Stock"
                       value="Change Stock">
            </div>
        </form>
    </div>

    <br><br>

    <?php
    $hist = get_hist_ids($selectedProduct['product_id']);
    ?>

    <table class="table">
        <tr>
            <th>History ID</th>
            <th>What Changed</th>
            <th>Old Price</th>
            <th>New Price</th>
            <th>Changed Price</th>
            <th>Old Stock</th>
            <th>New Stock</th>
        </tr>

        <?php
        foreach ($hist as $hi) {

            $history = get_product_history($hi);

            echo "<tr>";

            echo "<td>{$history['history_id']}</td>";
            echo "<td>{$history['action_preformed']}</td>";
            echo "<td>{$history['old_price']}</td>";
            echo "<td>{$history['new_price']}</td>";

            if ($history['old_price'] != 0) {

                $percentChange =
                    (($history['new_price']
                    - $history['old_price'])
                    / $history['old_price']) * 100;

                echo "<td>" .
                        round($percentChange, 2)
                        . "%</td>";
            }
            else {
                echo "<td>N/A</td>";
            }

            echo "<td>{$history['old_stock']}</td>";
            echo "<td>{$history['new_stock']}</td>";

            echo "</tr>";
        }
        ?>

    </table>

<?php
}
?>
</main>
</body>
</html>


