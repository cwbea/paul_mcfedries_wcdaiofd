<?php
    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');

    $server_results['status'] = 'success';

    if(isset($_GET['user-name'])) {
        $user_name = $_GET['user-name'];
        if (empty($user_name)) {
            $server_results['status'] = 'error';
            $server_results['user-name'] = 'Missing user name';
        }
        else {
            if (!ctype_alpha($user_name)) {
                $server_results['status'] = 'error';
                $server_results['user-name'] = 
                'User name must be text';
            }
            else {
                if (strlen($user_name) < 3 || strlen($user_name) > 12) {
                    $server_results['status'] = 'error';
                    $server_results['user-name'] =
                     'User name must be 3 to 12 characters long';
                }
            }
        }
    }

    if ($server_results['status'] == 'success') {
        $message =
         "Success! Thanks for submitting the form, $user_name.";
        $server_results['message'] = $message;
    }

    $JSON_data = 
    json_encode($server_results, JSON_HEX_APOS | JSON_HEX_QUOT);

    echo $JSON_data;
?>

