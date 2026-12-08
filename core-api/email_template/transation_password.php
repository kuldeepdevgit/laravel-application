<?php 
$html=file_get_contents("transation_password_email.php");
$otp = $_POST['otp_number'];
$sender_id = $_POST['email_id'];
$html = str_replace("{{otp}}","$otp",$html);
echo smtp_mailer($sender_id,'OTP',$html);
?>