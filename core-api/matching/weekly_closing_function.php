<?php 
function get_support_bonus($con,$data_closing,$user_id,$user_name){
	
	$support_bonus=0;
	$morning_date = $data_closing[0]['closing_from'];
	$evening_date = $data_closing[0]['closing_to'];
	
	
	$team_org1 = get_team_pv($con,$user_id,'user_leftlist',$morning_date,$evening_date);
	$team_org2 = get_team_pv($con,$user_id,'user_rightlist',$morning_date,$evening_date);
	
	$match_pair =$team_org1;
	if($team_org1>$team_org2){
		$match_pair = $team_org2;
	}
	if($match_pair>=20000){
		$support_bonus = 2000; 
	} 
	return $support_bonus;		
			
}
function check_closing_date_valid($con,$user_id,$upgrade_amount,$bclosing_date){
	return 1;
	/* $sql="SELECT DATE_FORMAT(upgrade_date,'%Y-%m-%d') as upgrade_date FROM `user_matching_upgrade`  WHERE user_id='$user_id' and upgrade_amount='$upgrade_amount' HAVING upgrade_date<='$bclosing_date'";
	return  mysqli_num_rows(mysqli_query($con,$sql)); */
}
function get_team_pv($con,$user_id,$field_key,$morning_date,$evening_date){
	
	
	
	$self_virtual_power=query_fetch_data($con,"SELECT sum(product_pv) as income FROM order_list WHERE user_id='$user_id' and order_date between  '$morning_date' AND  '$evening_date' and order_type=1 and position='$position' HAVING income>0");
	
	$self_virtual_power = $self_virtual_power[0]['income'];
	
	$query="SELECT sum(b.product_pv) as pv  FROM user_matching_binaryabtree a left JOIN order_list b on find_in_set(b.user_id,a.$field_key) WHERE a.user_id='$user_id' and  b.order_date between '$morning_date' AND  '$evening_date'   and b.user_id is NOT NULL ";
	$team_downline_power =   query_fetch_data($con,$query);
	
	
	
	$query2="SELECT sum(b.upgrade_amount) as total_bv FROM user_matching_binaryabtree a left JOIN upgrade_package b on find_in_set(b.user_id,a.$field_key) WHERE a.user_id='$user_id' and b.upgrade_date between '$morning_date' and  '$evening_date'  ";
	
	$team_pv =   query_fetch_data($con,$query2);
	return $team_pv[0]['total_bv']+$self_virtual_power+$team_downline_power[0]['pv'];
}
?>