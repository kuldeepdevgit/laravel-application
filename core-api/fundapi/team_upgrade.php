<?php 
include_once("../../connection.php");

$array_matching = array("0"=>"0","2560"=>"10","7680"=>"12","15360"=>"14","30724"=>"16","53760"=>"18","64000"=>"20");

try {
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 
	$upgrade_date = date("Y-m-d H:i:s");
	$user_id = $_POST['user_id'];
	$upgrade_id = $_POST['upgrade_id'];
	$upgrade_amount = $_POST['upgrade_amount'];
	if(empty($upgrade_amount)){
		//throw new Exception("Upgrade Amount Missing");
	}
	$datauser=query_fetch_data($con,"Select user_id,user_paid,sponsor_name from users where user_name='$upgrade_id'");
	$upgrade_id = $datauser[0]['user_id'];
	$user_paid = $datauser[0]['user_paid'];
	$sponsor_name = $datauser[0]['sponsor_name'];
	if(empty($upgrade_id)){
		throw new Exception("Invalid User Id");
	}
	
	if($_POST['req_ssssssss']!="admin") {
		
		
		$check_user_purchase=mysqli_num_rows(mysqli_query($con,"SELECT sum(product_bv) as total_purchase FROM order_list WHERE user_id='$user_id' HAVING total_purchase >='4000'"));
		if(empty($check_user_purchase)) {
			throw new Exception("Please purchase 4000");
		}
	
	}
	
	
	if($user_paid==2){
		//throw new Exception("Please Be Paid Member First");
	}
	$check_already=mysqli_num_rows(mysqli_query($con,"SELECT user_id FROM upgrade_package WHERE user_id='$upgrade_id' and upgrade_amount='$upgrade_amount'"));
	if($check_already){
		//throw new Exception("ID Already Upgrade");
	}
	$check_balance=mysqli_num_rows(mysqli_query($con,"SELECT user_id FROM user_wallet WHERE user_id='$user_id' and fund_wallet>=$upgrade_amount"));
	if(empty($check_balance)){
		throw new Exception("Insufficient funds");
	}
	
	//$matching  = $array_matching[$upgrade_amount];
	$matching  = 5;
	
	mysqli_query($con,"Update users set matching='$matching' where user_id='$upgrade_id'");
	
	
	mysqli_query($con,"Update users set user_paid='1',activation_date='$upgrade_date' where user_id='$upgrade_id' and user_paid='2'");
	
	$sql_update="Insert into upgrade_package set login_id='$user_id',user_id='$upgrade_id',upgrade_date='$upgrade_date',upgrade_amount='$upgrade_amount'";
	mysqli_query($con,$sql_update); 
	
	
	mysqli_query($con,"Insert into user_direct_income set pay_user_id='$user_id',user_id='$getuser_id',pay_amount='10',p_date='$update_date',m_percentage='$m_percentage'");
	
	
	
	//update_direct_income($con,$sponsor_name,$upgrade_id,$upgrade_amount,$upgrade_date);
	$arr  = array("error"=>"0","message"=>"ID successfully Upgrade");

} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>