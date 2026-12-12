<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="assets/css/styles.css">
    </head>
    <body>
        <header>
            <span class = "spacer"></span>
            <h1>H&K Online Store</h1>
            <?php
                session_start();

                if (isset($_POST["logout"])) {
                    unset($_SESSION["username"]);
                    session_destroy();
                    header("Location: login.php");
                    exit;
                }

                if (!isset($_SESSION["username"])) {
                    echo '<p align="right"> Login in for full functionality</p>';
                    ?>
                    <form method="post" action = "cust_main.php" class="logout">
                        <input type="submit" value="login" name="logout">
                    </form> 
            <?php
                }  else {
            ?>
                    <div class="logout">

                        <?php echo '<p> Welcome ' .$_SESSION["username"].'</p>'; ?>
                        <form method="post" action = "cust_main.php">
                            <input type="submit" value="logout" name="logout">
                        </form> 
                    

                        <form method="post" action = "cust_main.php" class="cart">
                            <input type="submit" value="cart" name="cart">
                        </form> 
                    </div>
                    
            <?php

                }

            ?>
        </header>
        <main class="product-browse">
            <?php
                require "db.php";
                $ids = get_ids();

                foreach ($ids as $id) {
                    $product = get_products($id);
                    if ($product['status']){ 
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
                                        <form class="cart-button">
                                            <input type="submit" name="cart" value="Add To Cart">
                                        </form>
                                    <?php
                                }
                            ?>
                        </div>
                        <?php
                    }
                }
            ?>
        </main>
    </body>
</html>

