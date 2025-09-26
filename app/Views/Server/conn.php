<?php

$servername = "localhost";
$dbname = "ipykbdey_Admin123";
$username = "ipykbdey_Admin123";
$password = "Admin@123";


$conn = mysqli_connect($servername,$username,$password,$dbname);

if(!$conn) {

die(" PROBLEM WITH CONNECTION : " . mysqli_connect_error());

}
  
?>