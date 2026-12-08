<?php 
function direct_required($num){
	$array = array(
		"1"=>"1",
		"2"=>"2",
		"3"=>"3",
		"4"=>"4",
		"5"=>"5",
		"6"=>"6",
		"7"=>"7",
		"8"=>"8",
		"9"=>"9",
		"10"=>"10",
		"11"=>"10",
		"12"=>"10",
		"13"=>"10",
		"14"=>"10",
		"15"=>"10",
		"16"=>"10",
		"17"=>"10",
		"18"=>"10",
		"19"=>"10",
		"20"=>"10"
		);
	$per = $array[$num];
	return	$per;
}
function getEtorosCondition($con,$user_id,$num,$website_role){
	
	$status = 1;
	$user_name = get_user_name($con,$user_id);
	$count_paid_member=mysqli_num_rows(mysqli_query($con,"Select user_id from users where sponsor_name='$user_name' and user_paid='1'"));
	
	$selfInvestment=query_fetch_data($con,"SELECT sum(upgrade_amount) as income FROM upgrade_package WHERE user_id='$user_id' HAVING income>0");
	$selfInvestment = $selfInvestment[0]['income']??'0';
	
	$teamInvestment=query_fetch_data($con,"SELECT sum(upgrade_amount) as income FROM upgrade_package a left JOIN users b on a.user_id=b.user_id WHERE b.sponsor_name='$user_name' HAVING income>0");
	$teamInvestment = $teamInvestment[0]['income']??'0';
	
	
	
	
	if($num < 21 && $selfInvestment >= 50000 && $teamInvestment >= 100000 && $count_paid_member >= 2) {
		$status = 0;
	} else if($num < 18 && $selfInvestment >= 25000 && $teamInvestment >= 50000 && $count_paid_member >= 2) {
		$status = 0;
	} else if($num < 15 && $selfInvestment >= 10000 && $teamInvestment >= 25000 && $count_paid_member >= 2) {
		$status = 0;
	} else if($num < 12 && $selfInvestment >= 5000 && $teamInvestment >= 10000 && $count_paid_member >= 2) {
		$status = 0;
	} else if($num < 9 && $selfInvestment >= 2500 && $teamInvestment >= 5000 && $count_paid_member >= 2) {
		$status = 0;
	} else if($num < 6 && $selfInvestment >= 1000 && $teamInvestment >= 2500 && $count_paid_member >= 2) {
		$status = 0;
	} else if($num < 3 && $selfInvestment >= 250 && $teamInvestment >= 500 && $count_paid_member >= 2) {
		$status = 0;
	}
	
	
	return  $status;
}
function get_direct_income_condition($con,$user_id,$num,$website_role){
	$status = 1;
	if($website_role=="galaxytrade"){
		$data = query_fetch_data($con,"SELECT sum(b.upgrade_amount_up/100) as income FROM level_member a left JOIN upgrade_package b on find_in_set(b.user_id,a.level_one) WHERE a.user_id='$user_id' and a.num='1'");
		if($data['0']['income'] >=$num) {
			$status = 0;
		}
			
	} else if($website_role=="instanetwork"){
		$status = 0;	
	} else if($website_role=="btcvariouscommunity"){
		$status = 0;	
	} else if($website_role=="xtreamfxtrading"){
		$status = 0;	
	} else if($website_role=="spiderai"){
		$status = 0;	
	} else if($website_role=="staraibottrading"){
		$status = 0;	
	} else if($website_role=="bytetrade"){
		$status = 0;	
	}else if($website_role=="etoros"){
		$status = getEtorosCondition($con,$user_id,$num,$website_role);	
	} else {
		$user_name = get_user_name($con,$user_id);
		$my_total_direct = mysqli_num_rows(mysqli_query($con,"Select user_id from users where sponsor_name='$user_name' and user_paid='1'"));
		$required = direct_required($num);
		
		if($website_role=="mintart"){
			
			$array_status_required = array("0","0","0","3","3","3","3","3","3","3","3","0.50","0.50","0.50","0.50","0.50","0.5","0.5","0.5","0.5","0.5","1","1","1","1","0.50","0.50","0.50","0.50");
			$d_required = $array_status_required[$num-1];
			if($my_total_direct>=$d_required){
				$status = 0;
			}	
			
		} else if($website_role=="excellentgrowth"){
			
			$array_status_required = array("1","2","3","4","4","4","4","4","5","5","5","6","6","6","6","7","7","7","7","8","6","6","7","7","7","0.50","0.50","0.50","0.50");
			$d_required = $array_status_required[$num-1];
			if($my_total_direct>=$d_required){
				$status = 0;
			}	
			
		} else if($website_role=="excellentgrowthss"){
			
			$array_status_required = array("1","1","1","1","1","2","2","2","2","2","3","3","3","3","3","4","4","4","4","4","5","5","5","5","5","0.50","0.50","0.50","0.50");
			$d_required = $array_status_required[$num-1];
			if($my_total_direct>=$d_required){
				$status = 0;
			}	
			
		}
	}
	return $status;
	
}
function getLevelIncomeROISetting($con,$website_role) {
	
	$list_array = [];
	$data=query_fetch_data($con,"SELECT value_one FROM `system_setting` WHERE website_role='$website_role' and key_name='level_income_roi_list' ORDER BY id ASC");
	if($data) {
		foreach($data as $list) {
			
			$setting = section_decode($list['value_one']);
			$list_array[] = $setting->commission;
			
		}
	}
	
	return $list_array;
	
}
?>