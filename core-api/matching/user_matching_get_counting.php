<?php 
include_once("../../connection.php");
include_once("user_matching_counting.php");
try {  

	if(!$_POST){
		throw new Exception("Invalid Method");
	}
	$data = json_decode($_POST['data']);
	if(!$data){
		throw new Exception("Missing Data");
	}
	if(!isset($data['0']->user_id)){
		throw new Exception("User name is missing");
	}
	$user_id = $data['0']->user_id;
	$user_info=query_fetch_data($con,"SELECT id as user_id,name as full_name,user_name from users where id='$user_id'");
	if(!$user_info){
		throw new Exception("Invalid user name");
	}
	
	$user_id = $user_info['0']['user_id'];
	$full_name = $user_info['0']['full_name'];
	$user_name = $user_info['0']['user_name'];
	$couting_loop=10;
	user_matching_counting($con,$user_id,$couting_loop);
	$arr = array("user_name"=>$user_name);
	
	
} catch(Exception $e) {  
     $message = $e->getMessage();  
	 $arr = array("error"=>1,"message"=>$message);
} 
echo json_encode($arr);	
?>