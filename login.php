<?php
require "db.php"; 
session_start();

if (isset($_POST["employee"])) {
    $_SESSION["employee"] = TRUE;
    echo 'checking employee';
}

if (isset($_POST["login"])) {
    if (authenticate($_POST["username"], $_POST["password"])) { 
        $_SESSION["username"] = $_POST["username"];
        if ($_SESSION["employee"]) {
            if (get_flag($_SESSION["username"]) == 1) {
                header("LOCATION:change_pass.php");
            } else {
                header("LOCATION:emp_main.php");
            }
        } else {
            header("LOCATION:cust_main.php");
            $_SESSION["customer_id"] = get_cust_id($_POST["username"]);
        }
       
        exit;
    } else {
        echo "<p style='color:red'>incorrect username and password</p>";
    }
}

if (isset($_POST["newCustomer"])) {
    header("LOCATION:new_cust.php");
}

if (isset($_POST["guest"])) {
    header("LOCATION:cust_main.php");
}

?>
<html>
    <head>
        <title>Login</title>
    </head>
    <body>
        <form method="post" action="login.php">
            <fieldset style="background-color: Thistle">
                <legend> Login or Create New Account: </legend>
                Check if you are an employee: <input type="checkbox" name="employee"><br> 
                username: <input type="text" name="username"><br>
                password: <input type="password" name="password"><br>
                <input type="submit" name="login" value="Login"> <br>
                <input type="submit" name="guest" value="Continue as Guest"> <br>
                <input type="submit" name="newCustomer" value="New Account"> 
            </fieldset>
        </form>
    </body>
</html>