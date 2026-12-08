<?php 
include_once("upline_roi_income_function.php");
function level_roi_income_insert1($con,$p_user_id,$data,$array_status_required,$ads_data,$website_role){
	
	
	
	$r_user_id = $data['user_id'];
	$num = $data['num'];
    $transaction_id = $ads_data['id'];	
	$payment_date = $ads_data['payment_date'];
	$income = $ads_data['income'];
	
	$array_status_required = $array_status_required[$num-1];
	$income = $income*$array_status_required/100;
	
	
	$income_status = get_direct_income_condition($con,$r_user_id,$num,$website_role);
	
	$u_info=query_fetch_data($con,"SELECT user_paid,income_status FROM users WHERE user_id='$r_user_id'");
	if($u_info[0]['user_paid']==2) {
		$income_status = 1;
		$laps_reason = "unpaid_member";
	}
	if($u_info[0]['income_status']==1) {
		$income_status = 1;
		$laps_reason = "limit_completed";
	}
	
	$check_sql_query="Select id from level_income_roi where r_user_id='$r_user_id' and p_user_id='$p_user_id' and num='$num' and transaction_id='$transaction_id'";
	$check_already=mysqli_num_rows(mysqli_query($con,$check_sql_query));
	if(empty($check_already)){
		
		$sql="Insert into level_income_roi set r_user_id='$r_user_id',p_user_id='$p_user_id',income='$income',payment_date='$payment_date',day_name='$day_name',num='$num',pin_amount='$pin_amount',pin_id='$pin_id',transaction_id='$transaction_id',income_status='$income_status',laps_reason='$laps_reason',website_role='$website_role'";
		mysqli_query($con,$sql);
		
	}	

}
function pay_now_upline($con,$p_user_id,$data,$array_status_required,$ads_data,$website_role){
	for($i=0;$i<count($data);$i++){
		level_roi_income_insert1($con,$p_user_id,$data[$i],$array_status_required,$ads_data,$website_role);
	}
}
function pay_ads_income_upline($con,$user_id,$website_role){
	
	
	$array_status_required = array("20","10","5","5","5","2","2","2","2","2","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1");
	
	if($website_role=="solarforextrade") {
		$array_status_required = array("20","20","15","10","5","4","3","2","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","0.50","0.50","0.50","0.50");
	} else if($website_role=="starforextrade") {
		$array_status_required = array("20","10","8","6","5","4","3","2","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","0.50","0.50","0.50","0.50");
	} else if($website_role=="instanetwork") {
		$array_status_required = array("10","5","4","3","2","2","1.5","1.5","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","0.50","0.50","0.50","0.50");
	} else if($website_role=="btcvariouscommunity") {
		$array_status_required = array("5","4","3","2","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","0.50","0.50","0.50","0.50");
	} else if($website_role=="xtreamfxtrading") {
		$array_status_required = array("20","10","5","3","2","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","0.50","0.50","0.50","0.50");
	} else if($website_role=="sepinfra") { 
		$array_status_required = array("10","5","3","2","1","0.5","0.5","0.5","0.5","0.5","0.5","0.5","0.5","0.5","0.5","0.5","0.5","0.5","0.5","0.5","0.5","1","1","1","1","0.50","0.50","0.50","0.50");
	} else if($website_role=="spiderai") { 
		$array_status_required = array("1.5","1.5","1.5","1.5","1.5","1.5","1.5","1.5","1.5","1.5","1.5","1.5","0.5","0.5","0.5","0.5","0.5","0.5","0.5","0.5","0.5","1","1","1","1","0.50","0.50","0.50","0.50");
	} else if($website_role=="staraibottrading") { 
		$array_status_required = array("10","6","4","2","1","1","1","1","1","1","0.50","0.50","0.50","0.50","0.50","0.50","0.5","0.5","0.5","0.5","0.5","1","1","1","1","0.50","0.50","0.50","0.50");
	}
	
	$data_array = getLevelIncomeROISetting($con,$website_role);
	if($data_array) {
		
		$array_status_required = $data_array; 
	}
	
	
	$income_date = date('Y-m-d'); 
	
	$data=query_fetch_data($con,"SELECT user_id,num FROM level_member WHERE find_in_set($user_id,level_one) ORDER BY level_member.num ASC limit 20");
	
	$ads_data=query_fetch_data($con,"SELECT id,payment_date,income FROM user_self_roi WHERE user_id='$user_id' and payment_date='$income_date' and p_status='1'");
	
	/* echo "<pre>";
	print_r($ads_data);
	echo "</pre>";
	echo "11111111111"; */
	
	if($ads_data){
		if($data){
			for($i=0;$i<count($ads_data);$i++){	
				pay_now_upline($con,$user_id,$data,$array_status_required,$ads_data[$i],$website_role);
			}
		}  
	}
}
?>