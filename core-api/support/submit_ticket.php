<?php 
include_once("../../connection.php");
try {
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 
	if(!$_POST['user_id']){
		throw new Exception("User Id missing");
	}
	$user_id = $_POST['user_id'];
	$subject = $_POST['subject'];
	$email_id = $_POST['email_id'];
	$phone_number = $_POST['phone_number'];
	$msg = $_POST['msg'];
	$ticket_date = date('Y-m-d H:i:s');
	
	$sql="Insert into support_ticket set user_id='$user_id',subject='$subject',email_id='$email_id',phone_number='$phone_number',msg='$msg',ticket_date='$ticket_date',website_role='".website_role."'";
	$command = mysqli_query($con,$sql);
	if($command){
		$arr = array("error"=>0,"message"=>"Ticket Succesfully Update");
	} else {
		throw new Exception("Something went wrong");
	}
} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>