<?php 
include_once("../../connection.php");
try{
	if(!$_POST){
		throw new Exception("Invalid Method");
	}
	$user_id = $_POST['user_id'];
	$upgrade_amount = $_POST['upgrade_amount'];

	if(!$user_id  or !$upgrade_amount){
		throw new Exception("Missing Value");
	}
	
	$check_user=mysqli_num_rows(mysqli_query($con,"SELECT user_id FROM users WHERE user_id='$user_id'"));
	if(empty($check_user)){
		throw new Exception("Wrong User ID");
	}
	
	$sql_check_up="SELECT user_id FROM user_matching_upgrade WHERE user_id='$user_id' and upgrade_amount='$upgrade_amount'"; 
	$checkalready=mysqli_num_rows(mysqli_query($con,$sql_check_up));
	if($checkalready){
		throw new Exception("Already Upgrade This package");
	}
		
	$check_w=query_fetch_data($con,"SELECT upgrade_wallet_income from current_wallet where user_id='$user_id'");
	$avilable_amount = $check_w['0']['upgrade_wallet_income'];
	
	if($avilable_amount < $upgrade_amount) {
		throw new Exception("insufficient funds");
	} 
	$upgarde_date = date("Y-m-d H:i:s");
			
	$sql_upwallet="Insert into upgrade_package_up_wallet set user_id='$user_id',upgrade_amount='$upgrade_amount',upgarde_date='$upgarde_date',update_from='$user_id',upgrade_type='1'";
	$command = mysqli_query($con,$sql_upwallet);
	if($command){
		
		$q="Insert into user_matching_upgrade set user_id='$user_id',upgrade_amount='$upgrade_amount',upgrade_date='$upgarde_date',update_date='$upgarde_date'";
		mysqli_query($con,$q);
		$arr = array("error"=>"0","msg"=>"Successfully Upgrade Account");
	} else {
		throw new Exception("Something went wrong"); 
	}
		
	} catch(Exception $e){
		
	$arr = array("error"=>"1","msg"=>$e->getMessage());
}		
echo json_encode($arr);		
?>