<?php 

//$ip_addr = "localhost";
//$username = "root";   //u565888347_kspanadmin";
//$password = "";   //#Akc196620Akc#";  
//$dbname = "saudikspan_akckspan"; 

$ip_addr = "localhost";
$username = "saudikspan_akc"; 
$password = "#Akc196620Akc#";
$dbname = "saudikspan_akckspan";  


$connect = new mysqli($ip_addr, $username, $password, $dbname);
// check connection
if($connect->connect_error) {
  die("Connection Failed : " . $connect->connect_error);
} else {
  // echo "Successfully connected";
}


?>