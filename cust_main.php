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
        <form method="post" action = "cust_main.php" style="text-align: right">
            <input type="submit" value="login" name="logout">
        </p>
        </form> 
<?php
    }  else {
        echo '<p align="right"> Welcome ' .$_SESSION["username"].'</p>';
?>
    <form method="post" action = "cust_main.php" style="text-align: right">
        <input type="submit" value="logout" name="logout">
    </p>
    </form> 
<?php

    }

?>