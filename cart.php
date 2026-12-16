<?php
session_start();
require 'db.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in_cart = get_cart($_SESSION['customer_id']);
    if (!empty($in_cart)) {
        foreach ($in_cart as $items) {
            $product_id = $items["product_id"];
            $product_q = $items["quantity"];

            if (isset($_POST['increase_' . $product_id])) {
                add_to_cart($_SESSION['customer_id'], $product_id);
                header("Location: cart.php");
                exit();
            }
            if (isset($_POST['decrease_' . $product_id])) {
                remove_from_cart($_SESSION['customer_id'], $product_id);
                header("Location: cart.php");
                exit();
            }
            if (isset($_POST['remove_' . $product_id])) {
                for ($i = $product_q; $i > 0; $i--) {
                    remove_from_cart($_SESSION['customer_id'], $product_id);
                }
                header("Location: cart.php");
                exit();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="assets/css/styles.css">
    </head>
    <body>
        <header>
            <h1>H&K Online Store</h1>
            <div class="header-right">
                <div class="logout">
                    <?php echo '<p class="welcome"> Welcome ' . $_SESSION["username"] . '</p>'; ?>
                    <form class="btns" method="post" action="cust_main.php">
                        <input type="submit" value="logout" name="logout">
                        <input type="submit" value="change password" name="change_pass">
                    </form> 
                </div>
                <div class="line">|</div>
                <form method="post" action="orders.php" class="orders">
                    <input type="submit" value="orders" name="orders">
                </form> 
                <div class="line">|</div>
                <form method="post" action="cust_main.php" class="back">
                    <input type="submit" value="back" name="back">
                </form>
            </div>
        </header>

        <main>
            <?php
           
            if (isset($_POST['checkout'])) {
                $result = order($_SESSION['customer_id']);
                if (!empty($result['order_id'])) {
                    echo "<p>Order placed! Order #" . $result['order_id'] . "</p>";
                } elseif (!empty($result['out_of_stock'])) {
                    echo "<p>Sorry, Product #" . $result['out_of_stock'] . " does not have enough stock.</p>";
                }
            }
            ?>
            <table class="product-table">
                <tr class="table-header">
                    <th class="pad-head">Product #</th>
                    <th class="pad-head">Name</th>
                    <th class="pad-head">Price</th>
                    <th class="pad-head">Quantity</th>
                    <th class="pad-head">Remove</th>
                </tr>
                <?php
                
                $in_cart = get_cart($_SESSION['customer_id']);
                if (!empty($in_cart)) {
                    foreach ($in_cart as $items) {
                        $product_id = $items["product_id"];
                        $product_q = $items["quantity"];
                        $product = get_products($product_id);
                        ?>
                        <tr class="product-data">
                            <td><?php echo $product['product_id']; ?></td>
                            <td><?php echo $product['name']; ?></td>
                            <td><?php echo $product['price']; ?></td>
                            <td>
                                <?php echo $product_q; ?>
                                <form method="post">
                                    <input type="submit" name="increase_<?php echo $product['product_id']; ?>" value="^">
                                    <input type="submit" name="decrease_<?php echo $product['product_id']; ?>" value="v">
                                </form>
                            </td>
                            <td>
                                <form method="post">
                                    <input type="submit" name="remove_<?php echo $product['product_id']; ?>" value="remove">
                                </form>
                            </td>
                        </tr>
                        <?php
                    }
                }
                ?>
            </table>
            <form method="post">
                <input type="submit" name="checkout" value="Checkout">
            </form>
        </main>
    </body>
</html>
