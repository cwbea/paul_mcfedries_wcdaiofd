<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$server_results['status'] = 'success';

if (isset($_GET['user-age'])) {
    $user_age = $_GET['user-age'];

    if (empty($user_age)) {
        $server_results['status'] = 'error';
        $server_results['user-age'] = 'Missing age value';
    } else {
        if (!filter_var($user_age, FILTER_VALIDATE_INT)) {
            $server_results['status'] = 'error';
            $server_results['user-age'] = 'Age must be an integer';
        } else {
            $options = array('options' => array('min_range' => 14, 'max_range' => 114));

            if (!filter_var($user_age, FILTER_VALIDATE_INT, $options)) {
                $server_results['status'] = 'error';
                $server_results['user-age'] = 'Age must be between 14 and 114';
            }
        }
    }
}

if ($server_results['status'] == 'success') {
    $message =
        "Success! You don't look a day over " . intval($user_age - 1) . ".";
    $server_results['message'] = $message;
}

$JSON_data =
    json_encode($server_results, JSON_HEX_APOS | JSON_HEX_QUOT);

echo $JSON_data;
?>