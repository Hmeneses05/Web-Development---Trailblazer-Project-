<?php
	$dsn = 'mysql:host=localhost;dbname=PY_Grades'; // Your database host and name
	$username = 'py_user'; // Your database username
	$password = 'pa55word'; // Your database password

try {
	//Establish the connection to the database using PDO
	$db = new PDO($dsn, $username, $password);
} catch (PDOException $e) {
	$error_message = $e->getMessage();
	include('database_error.php');
	exit();
	}