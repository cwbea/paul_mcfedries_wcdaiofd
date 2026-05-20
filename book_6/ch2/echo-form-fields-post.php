<?php
// Receives POST parameters from the form and echoes them back as HTML.
    header('Access-Control-Allow-Origin: *');

    echo "<strong>Form fields received:</strong><br><br>";

    foreach ($_POST as $key => $value) {
        //sanitize output to prevent XSS
        $safeKey = htmlspecialchars($key, ENT_QUOTES, 'UTF-8');
        $safeValue = htmlspecialchars($value, ENT_QUOTES, 'utf-8');
        echo "<strong>{$safeKey}:</strong> {$safeValue}<br>";
    }