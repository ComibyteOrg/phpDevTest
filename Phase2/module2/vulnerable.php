<?php 
    require_once "../Module1/Database.php";

    // This is the sql error 
    // $sql = "SELECT * FROM users WHERE username = '" . $_POST['user'] . "'";
    // $result = $wpdb->query($sql);



    // Solving the Vulnerability 
    $username = filter_var($_POST['user'], FILTER_SANITIZE_SPECIAL_CHARS);

    // Using Prepared Statements
    $stmt = $db->query("SELECT * FROM users WHERE username = :user", [
        'user' => $username
    ]);
    $user = $stmt->fetch();