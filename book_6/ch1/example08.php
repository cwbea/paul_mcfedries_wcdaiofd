<?php
    header('Content-Type: application/html');
    header('Access-Control-Allow-Origin: *');

    $rawData = file_get_contents('php://input');
    $data = json_decode($rawData, true);
    $category_num = $data['category'];

    $category_num = filter_var($category_num, FILTER_VALIDATE_INT, array("options" => array("min_range" => 1, "max_range" => 8)));

    if (!$category_num) {
        die('Yo, the "category" value must be an integer from 1 to 8!');
    }

    $host = 'localhost';
    $user = 'phpuser';
    $password = 'yourpassword';
    $database = 'examples';

    $connection = mysqli_connect($host, $user, $password, $database);
    if (!$connection) {
        echo 'Connection Failed!
        Error #' . mysqli_connect_errno() .':'. mysqli_connect_error();
        exit(0);
    }

    mysqli_set_charset($connection, 'utf8');

    $sql = "SELECT unit_price, units_in_stock
            FROM products
            WHERE category_id = $category_num";
    
    $result = mysqli_query($connection, $sql);
    if (!$result) {
        echo 'Query Failed! Error: ' . mysqli_error($connection);
        exit(0);
    }

    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

    $inventory_total = 0;

    foreach($rows as $row) {
        $inventory_total += (float) $row['unit_price'] * (float) $row['units_in_stock'];
    }

    echo $inventory_total;

    mysqli_close($connection);
?>
