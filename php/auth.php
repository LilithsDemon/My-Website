<?php

// gives codes
require_once("./include/_bdie.php");

// requires both username and a password using post
if (isset($_POST['username'], $_POST['password'])) {
    // automatically sanitises inputs
    require_once("./include/_execute.php");

    $username = $_POST['username'];
    $user_password = $_POST['password'];

    //sql to get information
    $get_user_sql = "SELECT * FROM `Users` WHERE `UserName` = ?";
    $get_user_data = ExecuteCommand($get_user_sql, "s", [$username]);

    if (mysqli_num_rows($get_user_data) === 1) {
        $USER = mysqli_fetch_assoc($get_user_data);

        //bycrypt
        $hash = $USER['Password'];

        if (password_verify($user_password, $hash)) {
            if (session_status() != PHP_SESSION_NONE) {
                session_destroy();
            }

            session_start();

            $_SESSION['auth'] = 'true';


            DieWithStatus("true", 200);
        }
    }

    DieWithStatus("Your username or password is incorrect.", 401);
}

DieWithStatus("You must enter a username and password.", 400);

?>