<?php
require "db.php"; 
session_start();

if (isset($_POST["new_pass"])) {
    if (authenticate($_POST["username"], $_POST["o_password"])) { 
            if ($_SESSION["employee"]) {
            set_password($_POST["username"], $_POST["n_password"]);
            header("LOCATION:emp_main.php");
        } else {
            set_password($_POST["username"], $_POST["n_password"]);
            header("LOCATION:cust_main.php");
        }
       
        exit;
    } else {
        echo "<p style='color:red'>incorrect username and password</p>";
    }
}

?>
<html>
    <head>
        <title>Change Password</title>
    </head>
    <body>
        <form method="post" action="change_pass.php">
            <fieldset style="background-color: Thistle">
                <legend> Change Password: </legend>
                <p>Enter old and new password</p>
                Username: <input type="text" name="username"><br>
                Old Password: <input type="password" name="o_password"><br>
                New Password: <input type="password" name="n_password"><br>
                <input type="submit" name="new_pass" value="Change Password"> <br>
            </fieldset>
        </form>
    </body>
</html>