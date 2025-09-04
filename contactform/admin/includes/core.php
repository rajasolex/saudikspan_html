<?php 

session_start();

require_once 'config.php';

if(!$_SESSION['userlogin']) {
	header('location: ../');
} 