<?php
define('DB_HOST','127.0.0.1:3307');
define('DB_USER','Vihanga');
define('DB_PASS','#Tharuka99');
define('DB_NAME','php_dav');

//create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

//check the connection
if($conn->connect_error){
    die('Connection Failed '. $conn->connect_error);
}

