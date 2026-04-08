<?php
	$dsn = 'mysql:host=localhost;dbname=JAVA_Grades'; // Your database host and name
	$username = 'java_user'; //Your Database username
	$password = 'pa55word'; //Your Database password

try {
	//Establish the connection to the database using PDO
	$db = new PDO($dsn, $username, $password);
} catch (PDOException $e) {
	$error_message = $e->getMessage();
	include('database_error.php');
	exit();
}
