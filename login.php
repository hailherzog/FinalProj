<?php
require "db.php"; 
session_start();

if (isset($_POST["login"])) {
    if (authenticate($_POST["username"], $_POST["password"]) ==1) { 
        $_SESSION["username"] = $_POST["username"];
        session_start();
        header("LOCATION:main.php");
        exit;
    } else {
        echo "<p style='color:red'>incorrect username and password</p>";
    }
}

if (isset($_POST["newCustomer"])) {
    header("LOCATION:new_cust.php");
}

?>
<html>
    <head>
        <title>Login</title>
    </head>
    <body>
        <form method="post" action="login.php">
            <fieldset>
                <legand> Login or Create New Account: </legand><br>
                username: <input type="text" name="username"><br>
                password: <input type="password" name="password"><br>
                <input type="submit" name="login" value="Login"> <br>
                <input type="submit" name="newCustomer" value="New Account"> 
            </fieldset>
        </form>
    </body>
</html>