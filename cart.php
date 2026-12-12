<!DOCTYPE html>
<?php
session_start();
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
            
        </main>
    </body>
</html>
