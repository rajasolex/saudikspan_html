<?php
require_once 'config.php';
//session_start();

if($_POST) {

$name = $_POST['name'];
$phoneno = $_POST['phone'];
$email = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];
$uip = $_SERVER ['REMOTE_ADDR'];
// Insert quaery
$sql = "INSERT INTO  tblcontactdata (FullName, PhoneNumber, EmailId, Subject, Message, UserIp, Is_Read) VALUES ('$name', '$phoneno', '$email', '$subject', '$message', '$uip', 0)";
 	
  	if($connect->query($sql) === TRUE) {
		header('location: ./admin/index_edit.php?message=1');
	} else {
		header('location: ./admin/index_edit.php?message=2');		
	}
	 
  }	
  $connect->close();
?>