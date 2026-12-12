<?php
require "db.php"; 
session_start();

if (isset($_POST["register"])) {
    if (unique_user($_POST["username"]) == 1) {
        create_cust($_POST["first"], $_POST["last"], $_POST["email"], $_POST["address"], $_POST["username"], $_POST["password"]);
        $_SESSION["username"] = $_POST["username"];
        $_SESSION["customer_id"] = get_cust_id($_POST["username"]);
        header("LOCATION:cust_main.php");
        exit;
    }
}

if (isset($_POST["cancel"])) {
    header("LOCATION:login.php");
}
?>

<html>
    <head>
        <link rel="stylesheet" href="assets/css/styles.css">
    </head>
    <body>
        <form method="post" action="new_cust.php">
            <fieldset style="display: grid; grid-template-columns: max-content 1fr; gap: 12px 16px; max-width: 400px; align-items: center; background-color: Thistle">
                <legend>Fill In Registration Information: </legend>
                <label for="first">First Name:</label>
                <input type="text" name="first" required>

                <label for="last">Last Name:</label>
                <input type="text" name="last" required>

                <label for="email">Email:</label>
                <input type="text" name="email" required>

                <label for="address">Shipping Address:</label>
                <input type="text" name="address" required>

                <label for="username">Username:</label>
                <input type="text" name="username" required>

                <label for="password">Password:</label>
                <input type="password" name="password" required>

                <input type="submit" name="cancel" value="Cancel Registration" formnovalidate Style="background-color:LightCoral;">
                <input type="submit" name="register" value="Register Account" Style="background-color:Chartreuse;">
            </fieldset>
        </form>
    </body>
</html>

