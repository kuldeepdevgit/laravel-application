<?php 
include_once("../../connection.php");
try {
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 
	if(!$_POST['user_id']){
		throw new Exception("User Id missing");
	}
	$user_info = array();
	$user_id = $_POST['user_id'];
	$reward_id = $_POST['reward_id'];
	if($reward_id>1){
		$last_reward_id = $reward_id-1;
		
		$check_last_rward=mysqli_num_rows(mysqli_query($con,"Select user_id from user_reward_list_achiever where user_id='$user_id' and reward_id='$last_reward_id' and status='1'"));
		if(empty($check_last_rward)){
			throw new Exception("Please Wait for Preview Reward Approved");
		}
		
		
	}
	$income=0;
	if($reward_id==1){
		$income=5000;
	} else if($reward_id==2){
		$income=25000;
	} else if($reward_id==3){
		$income=50000;
	} else if($reward_id==4){
		$income=100000;
	}
	$check_rewards=mysqli_num_rows(mysqli_query($con,"Select user_id from user_reward_list_achiever where user_id='$user_id' and reward_id='$reward_id'"));
	if(empty($check_rewards)){
		mysqli_query($con,"Insert into user_reward_list_achiever set user_id='$user_id',reward_id='$reward_id',income='$income'");
		$arr = array("error"=>0,"message"=>"Your request successfully completed");
	} else {
		$arr = array("error"=>1,"message"=>"Already Claim");
	}
} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>