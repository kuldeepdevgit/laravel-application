<?php 
include_once("../../connection.php");
try {
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 
	$action_id = $_POST['action_id'];
	$req_status = $_POST['status'];
	$request_type = $_POST['request_type'];
	$update_comment = urldecode($_POST['remark']);
	$update_date = date("Y-m-d H:i:s");
	
	$data=query_fetch_data($con,"Select user_id,fund_type,total_amount from fund_request where id='$action_id'");
	if(!$data){
		throw new Exception("Invalid Rejected");
	}
	$user_id = $data[0]['user_id'];
	$fund_type = $data[0]['fund_type']; //health_wallet
	$total_amount = $data[0]['total_amount']; //health_wallet
	
	$user_info=query_fetch_data($con,"Select user_id,sponsor_name,website_role,user_paid from users where user_id='$user_id'");
	if(!$user_info){
		throw new Exception("Invalid User");
	}
	$getuser_id = getsponsorid($con,$user_info[0]['sponsor_name']);
	$website_role = $user_info['0']['website_role'];
	
	$file=$_SERVER['DOCUMENT_ROOT']."/api/fundapi/$website_role/approve_fund.php";
	if(file_exists($file)) {
		include_once($file);	
		exit();	
	}

	
	
	
	$sql_update="Update fund_request set req_status='$req_status',update_comment='$update_comment',update_date='$update_date' where id='$action_id'";
	
	mysqli_query($con,$sql_update); 
	
	if($req_status==1){
		
		$wallet = "0";
		$key_field = "credit";
		$fund_action = "1";
		$sql="Insert into user_fund_list set user_id='$user_id',action_date='$update_date',fund_action='$fund_action',$key_field='$total_amount',wallet='$wallet',website_role='$website_role'";
		mysqli_query($con,$sql);
		
	} 
	
	$arr  = array("error"=>"0","message"=>"User ID successfully Actived");

} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>