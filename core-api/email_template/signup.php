<?php 
$html=file_get_contents("signup_email.php");
if($_POST){
$user_id = $_POST['user_id'];
$password = $_POST['password'];
$sender_id = $_POST['sender_id'];
$full_name = $_POST['full_name'];
}
$html = str_replace("{{user_id}}","$user_id",$html);
$html = str_replace("{{password}}","$password",$html);
$html = str_replace("{{full_name}}","$full_name",$html);
echo $html;

echo smtp_mailer($sender_id,'Login Details',$html);
?>