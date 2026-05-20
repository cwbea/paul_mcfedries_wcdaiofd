<?php
    header('Content-Type: application/text');
    header('Access-Control-Allow-Origin: *');
    $current_time = date('H:m:s');
    echo "The time on the server is $current_time.";
?>