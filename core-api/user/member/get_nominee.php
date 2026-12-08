<?php 
include_once("../../../connection.php");
try {
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 
	if(!$_POST['user_id']){
		throw new Exception("User Id missing");
	}
	$user_info = array();
	$user_id = $_POST['user_id'];
	$start_from="nominee_name,relation,aadhar_number";
	$sql="Select $start_from from user_nominee where user_id='$user_id'";
	$data = query_fetch_data($con,$sql);
	if(!$data){
		mysqli_query($con,"Insert into user_nominee set user_id='$user_id'");
		echo json_encode(array("error"=>0,"message"=>"success","user_info"=>$user_info));
		exit();
	}
	
	$nominee_name = $data['0']['nominee_name'];
	$relation = $data['0']['relation'];
	$aadhar_number = $data['0']['aadhar_number'];
	$user_info[] = array("key"=>"nominee_name","value"=>$nominee_name);
	$user_info[] = array("key"=>"relation","value"=>$relation,"drop_down"=>1,"id"=>"relation");
	$user_info[] = array("key"=>"aadhar_number","value"=>$aadhar_number);
	
	
	$arr = array("error"=>0,"message"=>"success","user_info"=>$user_info);
	
	
	
} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>