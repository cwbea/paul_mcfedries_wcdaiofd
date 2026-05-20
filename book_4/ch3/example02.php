<?php
    mysqli_report(MYSQLI_REPORT_OFF);

    $host = 'localhost';
    $user = 'phpuser';
    $password = 'yourpassword';
    $database = 'examples';

    $connection = mysqli_connect($host, $user, $password, $database);

    if (!$connection) {
        echo 'Connection Failed!
        Error #' .mysqli_connect_errno()
        . ': ' .mysqli_connect_error();
        exit(0);
    }
    else {
        echo 'So far, so good!';
    }

    mysqli_set_charset($connection, 'utf8');

    mysqli_close($connection);
?>
