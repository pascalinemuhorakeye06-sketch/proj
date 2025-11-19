<?php
$correct_username = "admin";
$correct_password = "12345";

if ($_POST['username'] == $correct_username && $_POST['password'] == $correct_password) {
    header("Location: dashboard.php");
    exit();
} else {
    echo "Wrong username or password!";
}
?>
