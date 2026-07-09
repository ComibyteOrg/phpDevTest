<?php 
    require_once "../Module1/Database.php";

    // This is the sql error 
    $sql = "SELECT * FROM users WHERE username = '" . $_POST['user'] . "'";
    $result = $wpdb->query($sql);