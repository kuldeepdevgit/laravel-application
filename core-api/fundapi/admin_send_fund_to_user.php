<?php 
include_once("../../connection.php");
try {
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 


	
	$fund_action = $_POST['fund_action'];
	$fund_amount = $_POST['fund_amount'];
	$fund_amount_user_id = $_POST['fund_amount_user_id'];
	$wallet = $_POST['wallet'];
	$data=query_fetch_data($con,"Select user_id from users where user_name='$fund_amount_user_id'");
	
	if(!$data){
		throw new Exception("Invalid User Id");
	}
	$user_id = $data['0']['user_id'];
	$action_date = date("Y-m-d H:i:s");
	
	if($fund_action==1){
		$key_field="credit";
	} else {
		$key_field="debit";
	}
	$sql="Insert into user_fund_list set user_id='$user_id',action_date='$action_date',fund_action='$fund_action',$key_field='$fund_amount',wallet='$wallet',website_role='".website_role."'";
	mysqli_query($con,$sql); 

	$arr  = array("error"=>"0","message"=>"User ID successfully Actived");

} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>