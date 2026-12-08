<?php 
include_once("../../../connection.php");
try {
	$update_date = date("Y-m-d H:i:s");
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 
	if(!$_POST['action_id'] and !$_POST['status']){
		throw new Exception("User Id missing");
	} 
	$id = $_POST['action_id'];
	$kyc_status = $_POST['status'];
	$remark = $_POST['remark'];
	
	$sql="Update user_kyc set kyc_status='$kyc_status',remark='$remark',update_date='$update_date' where id='$id'";
	mysqli_query($con,$sql);
	$arr = array("error"=>0,"message"=>"KYC Succesfully Update");
} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>