<?php 
$html=file_get_contents("signup_email.php");

$user_id="1";
$full_name="1";
$password="1";
$sender_id="singhrawatkuldeep88@gmail.com";
if($_POST){
	$user_id = $_POST['user_id'];
	$full_name = $_POST['full_name'];
	$password = $_POST['password'];
	$sender_id = $_POST['sender_id'];
}

$html = str_replace("{{full_name}}","$full_name",$html);
$html = str_replace("{{user_id}}","$user_id",$html);
$html = str_replace("{{password}}","$password",$html);
smtp_mailer($sender_id,'Login Details',$html);
?>