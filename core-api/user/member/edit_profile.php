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
	$start_from="full_name,email_id,phone_number,user_address,pin_code,user_profile,user_state,user_city";
	$sql="Select $start_from from users where user_id='$user_id'";
	$data = query_fetch_data($con,$sql);
	if(!$data){
		throw new Exception("Invalid User Id");
	}
	
	$user_info = array();
	$full_name = $data['0']['full_name'];
	$phone_number = $data['0']['phone_number'];
	$email_id = $data['0']['email_id'];
	$user_address = $data['0']['user_address'];
	$pin_code = $data['0']['pin_code'];
	$user_profile = $data['0']['user_profile'];
	$user_state = $data['0']['user_state'];
	$user_city = $data['0']['user_city'];
	
	if($user_address=="0") {
		$user_address="";
	}
	
	
	$user_info[] = array("key"=>"full_name","value"=>$full_name);
	$user_info[] = array("key"=>"phone_number","value"=>$phone_number);
	$user_info[] = array("key"=>"email_id","value"=>$email_id);
	$user_info[] = array("key"=>"user_address","value"=>$user_address);
	$user_info[] = array("key"=>"pin_code","value"=>$pin_code);
	$user_info[] = array("key"=>"user_profile","value"=>$user_profile);
	$user_info[] = array("key"=>"user_state","value"=>$user_state);
	$user_info[] = array("key"=>"user_city","value"=>$user_city);
	
	
	$arr = array("error"=>0,"message"=>"success","user_info"=>$user_info);
	
	
	
} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>