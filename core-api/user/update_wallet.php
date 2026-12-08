<?php 
function update_wallet($con,$user_id,$user_name){
	
	$total_paid_member = mysqli_num_rows(mysqli_query($con,"SELECT user_id from users where sponsor_name='$user_name' and user_paid='1'"))*300;
	
	$total_level_income = get_income($con,"SELECT sum(total_income) as income FROM level_member   WHERE user_id='$user_id' HAVING income>0");
	
	$total_matching_income = get_income($con,"SELECT sum(grand_income) as income FROM user_matching_weekly_closing WHERE user_id='$user_id' HAVING income>0");
	
	$total_reward_income = get_income($con,"SELECT sum(income) as income FROM user_reward_list_achiever WHERE user_id='$user_id' HAVING income>0");
	
	
	$total_payout = get_income($con,"SELECT sum(w_amount) as income FROM user_payout WHERE user_id='$user_id' and status='1' HAVING income>0");
	
	$total_income_yet = $total_paid_member + $total_level_income + $total_matching_income +$total_reward_income;
	$user_balance = $total_income_yet - $total_payout;
	
	update_payout($con,$user_id,$user_balance);
	
	
	
}
function update_payout($con,$user_id,$user_balance){
	echo $user_balance;
	if($user_balance){
		$w_admincharg = $w_tds = $w_saving = $user_balance * 5 /100;
		$w_tamount = $user_balance - $w_admincharg - $w_tds - $w_saving;
		$check_payout=mysqli_num_rows(mysqli_query($con,"SELECT user_id FROM user_payout WHERE user_id='$user_id'"));
		if(empty($check_payout)){
			$sql_insert="Insert into user_payout set user_id='$user_id',w_amount='$user_balance',w_admincharg='$w_admincharg',w_tds='$w_tds',w_saving='$w_saving',w_tamount='$w_tamount'";
		} else {
			$check_status=mysqli_num_rows(mysqli_query($con,"SELECT user_id FROM user_payout WHERE user_id='$user_id' and status='0'"));
			if($check_status){
			$sql_insert="Update  user_payout set w_amount='$user_balance',w_admincharg='$w_admincharg',w_tds='$w_tds',w_saving='$w_saving',w_tamount='$w_tamount' where user_id='$user_id' and status='0'";
			} else {
			$sql_insert="Insert into user_payout set user_id='$user_id',w_amount='$user_balance',w_admincharg='$w_admincharg',w_tds='$w_tds',w_saving='$w_saving',w_tamount='$w_tamount'";
				
			}
		}
		mysqli_query($con,$sql_insert);
	}
}
?>