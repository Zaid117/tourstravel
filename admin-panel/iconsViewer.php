<?php
session_start();
if (!isset($_SESSION['LOGGEDINN'])) {
    header("location: login.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require('required/header.php') ?>
    <title>AL-Taiba</title>
</head>

<body>

    <?php echo file_get_contents('required/icons.php') ?>



    <?php require('required/footer.php') ?>
</body>

</html>