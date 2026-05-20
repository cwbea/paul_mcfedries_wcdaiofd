<?php
    mysqli_report(MYSQLI_REPORT_OFF);

    $host = 'localhost';
    $user = 'phpuser';
    $password = 'yourpassword';
    $database = 'examples';

    $connection = mysqli_connect($host, $user, $password, $database);
    if (!$connection) {
        echo 'Connection Failed!
        Error #' . mysqli_connect_errno() .''. mysqli_connect_error();
        exit(0);
    }
    else {
        echo 'so far so good!<br>';
    }

    mysqli_set_charset($connection, 'utf8');

    $sql = 'SELECT category_name, description FROM categories';
    
    $result = mysqli_query($connection, $sql);

    if (!$result) {
        echo 'Query Failed!
        Error: ' .mysqli_error($connection);
        exit(0);
    }

    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

    $total_rows = mysqli_num_rows($result);

    echo "Returned $total_rows categories:<br>";

    foreach($rows as $row) {
        echo $row['category_name'] .' : ' . $row['description'] . '<br>';
    }

    mysqli_close($connection);

?>

    

