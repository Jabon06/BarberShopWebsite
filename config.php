<?php
// login details for our database
$host = "localhost";
$username = "fcont32622";
$password = "sleep throw rough train";
$database = "webgroup3_default";

// open connnetion to the database
$connection = mysqli_connect($host, $username, $password, $database);


// will show up if it didnt work and why
if(!$connection){ 
	
		die("Database conection failed: " . mysqli_connect_error());

}
?>