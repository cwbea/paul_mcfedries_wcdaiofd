<?php
    header('Content-Type: application/text');
    header('Access-Control-Allow-Origin: *');

    if (isset($_POST['email'])) {
        $email = filter_input(INPUT_POST,'email',FILTER_SANITIZE_EMAIL);
    }
    else {
        echo 'Um, you really need to enter your email address.!<br.';
        echo 'Please try again.';
        exit(0);
    }

    if (isset($_POST['password'])) {
        $password = trim($_POST['password']);
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    }
    else {
        echo 'That\'s weird: the password is missing.<br>';
        echo 'Please try again.';
        exit(0);
    }
    
    //this is where you'd store the credentials in your database.
    // For now, just output the credentials
    echo "Email: $email<br>Hashed password: $hashedPassword";
?>_