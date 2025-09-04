<?php
 session_start();
//Database Configuration File
include('includes/config.php');
error_reporting(0);

	
require_once '../config.php';
use PHPMailer\PHPMailer\PHPMailer; 
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

    
$user = mysqli_query($connect, "SELECT * FROM vkey WHERE id = 1");

while ($row = mysqli_fetch_array($user)) { 
  	$FromEmail = $row['from_email'];
  	$VkeYotp = $row['otp'];   	
  	$ToEmail = $row['to_email'];  
    $Password = $row['pass'];   	
     
   

        $message = '<html><head>
                <title>OTP Verification</title>
                </head>
                <body>';
        $message .= '<p><h3>One Time Password (OTP)<h3></P>';
        $message .= '<p><h2>OTP :  ' . $VkeYotp . '</h2>';
        $message .= '<h3>This OTP is valid for one time use only.</h3>';
        $message .= '<br>';
        $message .= '<h3>Regards</h3>';
        $message .= '<h3><strong>Saudi K-SPAN</strong></h3>';
        $message .= "</body></html>";
        

        // php mailer code starts
        $mail = new PHPMailer();
  try {
        //$mail->IsSMTP(); // telling the class to use SMTP
		$mail->Host = "mail.saudikspan.com"; //"smtp.gmail.com";      // sets GMAIL as the SMTP server
        //$mail->SMTPDebug = 0;                     // enables SMTP debug information (for testing)
        $mail->SMTPAuth = true;                  // enable SMTP authentication
        $mail->Username = $FromEmail;
        $mail->Password = $Password;
        $mail->SMTPSecure = "tls";                 // tls sets the prefix to the servier
        
        $mail->Port = 465;                   // 587 set the SMTP port for the GMAIL server

        $mail->SetFrom($FromEmail, 'OTP Verifcation');
        $mail->AddAddress($ToEmail);

        $mail->Subject = trim("OTP Verifcation From K-SPAN");
        $mail->MsgHTML($message);
		$mail->send();
		header('location: otp.php');
		    //echo 'Message has been sent';
		} catch (Exception $e) { // handle error.
		    echo 'Message could not be sent. Mailer Error: ', $mail->ErrorInfo;
		}
	}
$connect->close();
?>


<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
<?php echo $Email; ?>
</body>
</html>