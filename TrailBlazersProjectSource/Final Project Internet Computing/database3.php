<?php
    $dsn = 'mysql:host=localhost;dbname=InternetComputing_Grades'; // Your database host and name
    $username = 'internetcomputing_user'; //Database username
    $password = 'pa55word'; //Your Database password

try {

    //Establish the connection to the database using PDO
    $db = new PDO($dsn, $username, $password);
} catch (PDOException $e) {
    $error_message = $e->getMessage();
    include('database_error.php');
    exit();
}
