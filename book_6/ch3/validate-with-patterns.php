<?php
    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');

    $server_results['status'] = 'success';

    if (isset($_GET['account-number'])) {
        $account_number = $_GET['account-number'];
        if (empty($account_number)) {
            $server_results['status'] = 'error';
            $server_results['account-number'] = 'No account entered';
        }
        else {
            if (!preg_match('/[A-Z]{2}-[0-9]{5}/', $account_number)) {
                $server_results['status'] = 'error';
                $server_results['account-number'] = 'The account number must use the AA-12345 format.';
            }
        }
    }
    if ($server_results['status'] == 'success') {
        $message = "Success!";
        $server_results['message'] = $message;
    }

    $JSON_data = json_encode($server_results, JSON_HEX_APOS | JSON_HEX_QUOT);

    echo $JSON_data;
?>