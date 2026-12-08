<?php/* 
include('smtp/PHPMailerAutoload.php');
function smtp_mailer($to,$subject, $msg){
	$mail = new PHPMailer(); 
	$mail->SMTPDebug  = 1;
	$mail->IsSMTP(); 
	$mail->SMTPAuth = true; 
	$mail->SMTPSecure = 'tls'; 
	$mail->Host = "smtp.gmail.com";
	$mail->Port = 587; 
	$mail->IsHTML(true);
	$mail->CharSet = 'UTF-8';
	$mail->Username = "no-reply@galaxytrade.in"; 
	$mail->Password = "fmbmjnmdsazdugdg";
	$mail->SetFrom("no-reply@galaxytrade.in","galaxytrade");
	$mail->Subject = $subject;
	$mail->Body =$msg;
	$mail->AddAddress($to);
	$mail->SMTPOptions=array('ssl'=>array(
		'verify_peer'=>false,
		'verify_peer_name'=>false,
		'allow_self_signed'=>false
	));
	if(!$mail->Send()){
		echo $mail->ErrorInfo;
	}else{
		return 'Sent'; 
	} 
}
//$html=file_get_contents("email_templete.html");
//echo smtp_mailer('singhrawatkuldeep88@gmail.com','Login Details',$html);

if($_POST){
	if($_POST['action']=="signup"){
		include_once("signup.php");
	} else if($_POST['action']=="transation_password"){
		include_once("transation_password.php");
	} else if($_POST['action']=="forget"){
		include_once("forget.php");
	}
} else {
	
	$user_id = 1;
	$password = 1;
	$full_name = 1;
	$sender_id = 'singhrawatkuldeep88@gmail.com';
	
	include_once("signup.php");
} */

?>