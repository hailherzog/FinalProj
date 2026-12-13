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
                    <?php echo '<p> Welcome ' .$_SESSION["username"].'</p>'; ?>
                    <form method="post" action = "cust_main.php">
                        <input type="submit" value="logout" name="logout">
                    </form> 
                </div>

                <form method="post" action = "cust_main.php" class="orders">
                    <input type="submit" value="orders" name="orders">
                </form> 

                <form method="post" action = "cust_main.php" class="back">
                    <input type="submit" value="back" name="back">
                </form>
            </div>
        </header>
        <main>
            <h2>Order History</h2>
            <?php
                $orders = get_orders($_SESSION['customer_id']);
                if ($orders != []) {
                    foreach ($orders as $order) {
                        ?>
                        <table class="order-table">
                            <tr>
                                <th>Order #<?php echo $order['order_id']?></th>
                                <th><?php echo $order['order_date']?></th>
                                <th><?php echo $order['order_status']?></th>
                                <th>$<?php echo $order['total_order_dollars']?></th>
                            </tr>
                            <tr>
                                <td>
                                    <table class="product-table">
                                        <tr>
                                            <th>Product #</th>
                                            <th>Name</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                        </tr>
                                        <?php
                                        $products = get_ordered_products($order['order_id']);
                                        if ($products != []) {
                                            foreach($products as $product) {
                                            ?>
                                            <tr>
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
        </main>
    </body>
</html>