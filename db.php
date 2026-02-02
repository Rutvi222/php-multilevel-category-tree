<?php
$servername = ''; // your server name
$username = ''; // your server user name
$password = ''; // your server password
$dbname = ''; // your database name

$con = mysqli_connect($servername, $username, $password, $dbname);

if (!$con) {
	die("DB Connection error.");
}
