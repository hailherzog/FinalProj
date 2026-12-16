<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="assets/css/styles.css">
    </head>
    <body>
        <header>
            <h1>H&K Online Store</h1>
            <?php
                session_start();

                if (isset($_POST["logout"])) {
                    unset($_SESSION["username"]);
                    unset($_SESSION["customer_id"]);
                    session_destroy();
                    header("Location: login.php");
                    exit;
                }

                if (isset($_POST["cart"])) {
                    header("Location: cart.php");
                }

                if (isset($_POST["change_pass"])) {
                    header("Location: change_pass.php");
                }

                if (!isset($_SESSION["username"])) {
                    ?>
                    <div class="header-right">
                        <div class="logout"> 
                            <p> Login in for full functionality</p>
                            <form method="post" action = "cust_main.php">
                                <input type="submit" value="login" name="logout">
                            </form>
                        </div>
                    </div>
            <?php
                }  else {
            ?>
                <div class="header-right">
                    <div class="logout">
                        <?php echo '<p class="welcome"> Welcome ' .$_SESSION["username"].'</p>'; ?>
                        <form class="btns" method="post" action = "cust_main.php" >
                            <input type="submit" value="logout" name="logout">
                            <input type="submit" value="change password" name="change_pass">
                        </form> 
                    </div>
                    <div class="line">|</div>
                    <form method="post" action = "orders.php" class="orders">
                        <input type="submit" value="orders" name="orders">
                    </form> 
                    <div class="line">|</div>
                    <form method="post" action = "cust_main.php" class="cart">
                        <input class="cart-btn" type="submit" value="cart" name="cart">
                    </form>
                </div>  
            <?php

                }

            ?>
        </header>
        <main>
            <?php
            require "db.php";

            $checked = $_POST['selected_cats'] ?? [];

            /*
            if (isset($_POST['filter'])) {
                if (!empty($_POST['selected_cats'])) {
                    $checked = $_POST['selected_cats'];
                } else {
                    $checked = [];
                }
            }
            */

            ?>
            <form method="post" action="cust_main.php" class="filter">
                <p class="filter-id"><strong>Filters:</strong></p>
                <?php
                $categories = get_categories();
                foreach ($categories as $category) {
                    echo '<div class="cat">';
                        $is_checked = in_array($category, $checked) ? 'checked' : '';
                        echo '<input type="checkbox" name="selected_cats[]" value="'.$category.'" '.$is_checked.'>';
                        echo '<label>'.$category.'</label>';
                    echo '</div>';
                }
                ?>
                <input type="submit" value="Apply Filters" name="filter">
            </form> 

            <section  class="product-browse">
                <?php

                $ids = get_ids();
                
                foreach ($ids as $id) {
                    $product = get_products($id);
                    if ($product['status']){ 
                        if(in_array($product['category'], $checked) || $checked == []) {
                            ?>
                            <div class="product">
                                <?php
                                    echo '<img class="product-image" src = "'.$product['image'].'" alt="picture of a '. $product['description'].'">';
                                    echo '<p class="product-words"><strong>'.$product['name'].'</strong></p>';
                                    echo '<p class="product-words">'.$product['description'].'</p>';
                                    echo '<hr>';
                                    echo '<p class="product-words">'.$product['price'].'</p>';
                                    if (isset($_SESSION["username"])) {
                                        ?>
                                            <form class="cart-button" method="post" action="cust_main.php">
                                                <input type="submit" name="<?php echo($product['product_id'])?>add-cart" value="Add To Cart">
                                            </form>
                                        <?php
                                        if (isset($_POST[$product['product_id']."add-cart"])) {
                                            add_to_cart($_SESSION['customer_id'], $product['product_id']);
                                        }
                                    }
                                ?>
                            </div>
                            <?php
                        }
                    }
                }
                ?>
            </section>
        </main>
    </body>
</html>

