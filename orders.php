<!DOCTYPE html>
<?php
session_start();
require "db.php";
?>

<html>
    <head>
        <link rel="stylesheet" href="assets/css/styles.css">
    </head>
    <body>
        <header>
            <span class = "spacer"></span>
            <h1>H&K Online Store</h1>
            <div class="header-right">
               <div class="logout">
                <?php echo '<p class="welcome"> Welcome ' .$_SESSION["username"].'</p>'; ?>
                <form class="btns" method="post" action = "cust_main.php" >
                    <input type="submit" value="logout" name="logout">
                    <input type="submit" value="change password" name="change_pass">
                </form> 
                </div>
                <div class="line">|</div>
                <form method="post" action = "cust_main.php" class="back">
                    <input type="submit" value="back" name="back">
                </form>
                <div class="line">|</div>
                <form method="post" action = "cust_main.php" class="cart">
                        <input class="cart-btn" type="submit" value="cart" name="cart">
                </form>
            </div>
        </header>
        <main>
            <div class="orders-container">
            <h2>Order History:</h2>
            <?php
                $orders = get_orders($_SESSION['customer_id']);
                if ($orders != []) {
                    foreach ($orders as $order) {
                        ?>
                        <table class="order-table">
                            <tr class="table-header">
                                <th class="pad-head">Order #<?php echo $order['order_id']?>:</th>
                                <td class="pad-head"><?php echo $order['order_date']?></td>
                                <td class="pad-head"><?php echo $order['order_status']?></td>
                                <td class="pad-head">$<?php echo $order['total_order_dollars']?></td>
                            </tr>
                            <tr>
                                <td colspan="4" class="product-container">
                                    <table class="product-table">
                                        <tr class="table-header">
                                            <th class="pad-head">Product #</th>
                                            <th class="pad-head">Name</th>
                                            <th class="pad-head">Price</th>
                                            <th class="pad-head">Quantity</th>
                                        </tr>
                                        <?php
                                        $products = get_ordered_products($order['order_id']);
                                        if ($products != []) {
                                            foreach($products as $product) {
                                            ?>
                                            <tr class="product-data">
                                                <td><?php echo $product['product_id']?></td>
                                                <td><?php echo $product['name']?></td>
                                                <td><?php echo $product['price']?></td>
                                                <td><?php echo $product['quantity']?></td>
                                            </tr>
                                            <?php
                                            }
                                        }
                                        ?>
                                    </table>
                                </td>
                            </tr>
                        </table>
                        <?php
                    }
                } else {
                    echo 'No orders yet';
                }
            ?>
            </div>
        </main>
    </body>
</html>