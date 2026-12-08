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
	$nominee_name = $_POST['nominee_name'];
	$relation = $_POST['relation'];
	$aadhar_number = $_POST['aadhar_number'];

	
	$sql="Update user_nominee set nominee_name='$nominee_name',relation='$relation',aadhar_number='$aadhar_number'where user_id='$user_id'";
	$command = mysqli_query($con,$sql);
	if($command){
		$arr = array("error"=>0,"message"=>"Nominee Details Succesfully Update");
	} else {
		throw new Exception("Something went wrong");
	}
} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>