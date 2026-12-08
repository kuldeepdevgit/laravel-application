<?php 
include_once("../../../connection.php");
try {
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 
	if(!$_POST['user_id']){
		throw new Exception("User Id missing");
	}
	$user_id = $_POST['user_id'];
	$new_password = $_POST['new_password'];
	$confirm_password = $_POST['confirm_password'];
	if($new_password!=$confirm_password){
		throw new Exception("Password did not matched");
	}
	
	$sql="Update users set password='$confirm_password' where user_id='$user_id'";
	$command = mysqli_query($con,$sql);
	if($command){
		$arr = array("error"=>0,"message"=>"Password Succesfully Update");
	} else {
		throw new Exception("Something went wrong");
	}
	
} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>