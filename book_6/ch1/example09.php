<?php
    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');

    $host = 'localhost';
    $user = 'phpuser';
    $password = 'yourpassword';
    $database = 'examples';

    $connection = mysqli_connect($host, $user, $password, $database);
    if (!$connection) {
        echo 'Connection Failed! Error #' . mysqli_connect_errno() . ':'. mysqli_connect_error();
        exit(0);
    }

    mysqli_set_charset($connection,'utf8');

    $sql = "SELECT company_name, contact_name, contact_title, contact_email
        FROM suppliers";
    
    $result = mysqli_query($connection, $sql);
    if (!$result) {
        echo 'Query Failed! Error: ' .mysqli_error($connection);
        exit(0);
    }

    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

    mysqli_close($connection);

    $JSON_data = json_encode($rows, JSON_HEX_APOS | JSON_HEX_QUOT);

    echo $JSON_data;
?>

    
