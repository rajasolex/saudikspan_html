<?php 
// DB credentials.

//define('DB_HOST','localhost');
//define('DB_USER','root');	//'u565888347_kspanadmin');
//define('DB_PASS','');		//'#Akc196620Akc#');
//define('DB_NAME','saudikspan_akckspan');
// Establish database connection.

define('DB_HOST','localhost');
define('DB_USER','saudikspan_akc');
define('DB_PASS','#Akc196620Akc#');
define('DB_NAME','saudikspan_akckspan');
// Establish database connection.
try
{
$dbh = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME,DB_USER, DB_PASS);
}
catch (PDOException $e)
{
exit("Error: " . $e->getMessage());
}
?>