<?php
    $host = 'localhost';
    $user = 'phpuser';
    $password = 'yourpassword';
    $database = 'examples';

    $connection = mysqli_connect($host, $user, $password, $database);
    if (!$connection) {
        echo 'Connection Failed!
        Error #'
         . mysqli_connect_errno() .':' . mysqli_connect_error();
         exit(0);
    }

    $sql = "INSERT INTO categories (category_name, description)
            VALUES ('Breads', 'Multi-grain, rye, and other deliciousness')";

    $result = mysqli_query($connection, $sql);
    if (!$result) {
        echo 'Query Failed! Error: ' . mysqli_error($connection);
        exit(0);
    }
    else {
        echo "Success!";
    }

    mysqli_close($connection);
?>