<?php
    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');

    $server_results['status'] = 'success';

    if (isset($_GET['user-name'])) {
        $user_name = $_GET['user-name'];
        if (empty($user_name)) {
            $server_results['status'] = 'error';
            $server_results['user-name'] = 'Missing user name';
        }
    }

    if (isset($_GET['user-email'])) {
        $user_email = $_GET['user-email'];
        if (empty($user_email)) {
            $server_results['status'] = 'error';
            $server_results['user-email'] = 'Missing email address';
        }
    }

    if ($server_results['status'] === 'success') {
        $message =
         "Success! Thanks for submitting the form, $user_name.";
         $server_results['message'] = $message;
    }

    $JSON_data = json_encode($server_results, JSON_HEX_APOS | 
        JSON_HEX_QUOT);
    
        echo $JSON_data;
    ?>
