<?php
function get_systemcontent($con,$key_name){
	$data = query_fetch_data($con,"SELECT * FROM system_setting WHERE key_name='$key_name' and website_role='".website_role."' order by id ASC");
	return $data;
}
function section_decode($data){
	$data = json_decode(urldecode($data));
	return $data;
}
function query_fetch_data($con,$query){
	$data_return = array(); 
	$listmenu=mysqli_query($con,$query);
	if(mysqli_num_rows($listmenu)>0){
		while($datalistmenu=mysqli_fetch_assoc($listmenu)){
			$data_return[] = $datalistmenu;
		}
	}
	return $data_return; 
}
function get_user_name($con,$user_id){
	$quserid=query_fetch_data($con,"Select user_name from users where user_id='$user_id'");
	return $quserid['0']['user_name'];
}
function getsponsorid($con,$user_name){
	$quserid=query_fetch_data($con,"Select id as user_id from users where user_name='$user_name'");
	return $quserid['0']['user_id'];
}
function getleftorightcount($con,$user_id){
	$user_matching_data=query_fetch_data($con,"SELECT user_leftlist,user_rightlist FROM user_matching_binaryabtree WHERE  user_id='$user_id'");
	$user_leftlist="";
	$user_rightlist="";
	if(isset($user_matching_data['0'])){
		$user_leftlist=$user_matching_data['0']['user_leftlist'];
		$user_rightlist=$user_matching_data['0']['user_rightlist'];
	}
	
	
	$user_leftlist = count(array_unique(array_filter(explode(",",$user_leftlist))));
	$user_rightlist = count(array_unique(array_filter(explode(",",$user_rightlist))));
	$arr  = array("user_leftlist"=>$user_leftlist,"user_rightlist"=>$user_rightlist);
	return $arr;
}
function getleftorightmemberlist($con,$user_id){
	$user_matching_data=query_fetch_data($con,"SELECT user_leftlist,user_rightlist FROM user_matching_binaryabtree WHERE  user_id='$user_id'");
	$user_leftlist=$user_matching_data['0']['user_leftlist'];
	$user_rightlist=$user_matching_data['0']['user_rightlist'];
	$arr  = array("user_leftlist"=>$user_leftlist,"user_rightlist"=>$user_rightlist);
	return $arr;
}

function get_active_package_member($con,$user_id,$upgrade_amount){
	$data_mymember=getleftorightmemberlist($con,$user_id);
	$team_a = $data_mymember['user_leftlist'];
	$team_b = $data_mymember['user_rightlist'];
	
	$command_a="SELECT id FROM user_matching_upgrade WHERE upgrade_amount='$upgrade_amount' and user_id in ($team_a)"; 
	$team_a_active_m=mysqli_num_rows(mysqli_query($con,$command_a));
	
	$team_b_active_m=mysqli_num_rows(mysqli_query($con,"SELECT id FROM user_matching_upgrade WHERE upgrade_amount='$upgrade_amount' and user_id in ($team_b)"));

	$arr  = array("team_a_active_m"=>$team_a_active_m,"team_b_active_m"=>$team_b_active_m);
	return $arr;
}
function user_upgrade_pack($con,$user_id,$upgrade_amount){
	$status=0;
	$check_paid = mysqli_num_rows(mysqli_query($con,"SELECT user_id FROM user_matching_upgrade  WHERE upgrade_amount='$upgrade_amount' and user_id='$user_id'"));
	if($check_paid){
		$status=1;
	}
	return $status;
}
function get_income($con,$query){
	$income=0;
	$direct_query=mysqli_query($con,$query);
	if(mysqli_num_rows($direct_query)>0){
		$dquery = mysqli_fetch_assoc($direct_query);
		$income = $dquery['income'];
	}
	return $income;
}
function generate_randome_number(){ 
	$parola="";
	$mixarr = array("A", "B", "C", "D", "E", "F", "G", "H", "J", "K", "L", "M", "N", "P",  "Q", "R", "S", "T",  "U", "V", "W", "X", "Y", "Z", "1", "2", "3", "4", "5", "6", "7", "8", "9");
	for($j=0; $j<=15; $j++)
		{
			$random = array_rand($mixarr);
			$parola .= $mixarr[$random];
		}
	return $parola;
}
function get_my_virtual_power($con,$user_id,$position){
	$data = query_fetch_data($con,"SELECT sum(product_pv)  as income FROM order_list WHERE user_id='$user_id' and position='$position' and order_type='1' HAVING income>0");
	
	$field_key = "user_rightlist";
	if($position==1){
		$field_key = "user_leftlist";
	}
	$query="SELECT sum(b.product_pv) as income  FROM user_matching_binaryabtree a left JOIN order_list b on find_in_set(b.user_id,a.$field_key) WHERE a.user_id='$user_id' having income>0 ";
	$team_pv =   query_fetch_data($con,$query);
	$team_pv_bv = 0;
	if($team_pv) {
		$team_pv_bv = $team_pv[0]['income'];
	}
	$data_bv = 0;
	if($data) {
		$data_bv = $data[0]['income'];
	}
	return $team_pv_bv+$data_bv;
}
function get_leftrightbv($con,$user_id){
	
	$data_mymember=getleftorightmemberlist($con,$user_id);
	$team_a = $data_mymember['user_leftlist'];
	$team_b = $data_mymember['user_rightlist'];
	
	$team_leftbv=get_income($con,"SELECT sum(upgrade_amount) as income FROM upgrade_package WHERE id > '417' and  user_id in ($team_a) and upgrade_type='activation' having income>0");
	
	$team_rightbv=get_income($con,"SELECT sum(upgrade_amount) as income FROM upgrade_package WHERE id > '417' and user_id in ($team_b) and upgrade_type='activation' having income>0");
	
	$arr  = array("team_leftbv"=>$team_leftbv,"team_rightbv"=>$team_rightbv);
	return $arr;
}
function get_current_bv($con,$user_id){
	
	$data_mymember=getleftorightmemberlist($con,$user_id);
	$team_a = $data_mymember['user_leftlist'];
	$team_b = $data_mymember['user_rightlist'];
	
	$data = query_fetch_data($con,"SELECT * FROM user_closing_date_list order by id DESC limit 1");
	//$start = $data[0]['closing_from'];
	//$closing_to = $data[0]['closing_to'];
	$team_leftbv =0;
	$team_rightbv =0;
	/*
	$team_leftbv=get_income($con,"SELECT sum(upgrade_amount) as income FROM upgrade_package WHERE upgrade_date between '$start' and '$closing_to' and  user_id in ($team_a) having income>0");
	
	$team_rightbv=get_income($con,"SELECT sum(upgrade_amount) as income FROM upgrade_package WHERE upgrade_date between '$start' and '$closing_to' and  user_id in ($team_b) having income>0");
	*/
	$start = date('Y-m-d')." 00:00:00";
	$closing_to = date('Y-m-d')." 23:59:59";
	
	$today_team_leftbv=get_income($con,"SELECT sum(upgrade_amount) as income FROM upgrade_package WHERE upgrade_date between '$start' and '$closing_to' and  user_id in ($team_a) having income>0");
	
	$today_team_rightbv=get_income($con,"SELECT sum(upgrade_amount) as income FROM upgrade_package WHERE upgrade_date between '$start' and '$closing_to' and  user_id in ($team_b) having income>0");
	
	$arr  = array("team_currentleftbv"=>$team_leftbv,"team_currentrightbv"=>$team_rightbv,"today_team_leftbv"=>$today_team_leftbv,"today_team_rightbv"=>$today_team_rightbv);
	return $arr;
}
function my_limit($con,$user_id){
	$mycurrent_package=get_income($con,"Select sum(upgrade_amount) as income from upgrade_package where user_id='$user_id' order by id DESC");
	return $mycurrent_package*4;
}
function my_total_income_yet($con,$user_id){
	
	$total_roi_income = get_income($con,"SELECT sum(income) as income  FROM `user_roi_income_list`  WHERE user_id='$user_id' and roi_status='1' HAVING income>0");
	$total_level_income = get_income($con,"SELECT sum(income) as income FROM level_income_history  WHERE user_id='$user_id' and income_status='0'  HAVING income>0");
	
	return $total_roi_income + $total_level_income;
}
function update_login($con,$user_id,$next_login){
	$next_login = date("Y-m-d H:i:s");
	$up="Update users set update_login='$next_login' where user_id='$user_id'";
	mysqli_query($con,$up);
	
}
function check_manager($con,$user_id,$user_name,$activation_date){
	
	$after_10_days = date('Y-m-d H:i:s', strtotime("+10 day", strtotime($activation_date)));
	$manager_date  = $after_10_days;
	$command="SELECT sum(upgrade_amount) as income FROM `level_member` a left JOIN upgrade_package b on find_in_set(b.user_id,a.level_one) WHERE a.user_id='$user_id' and a.num='1' and b.upgrade_date BETWEEN '$activation_date' and '$after_10_days'"; 
	$get_bv= get_income($con,$command);
	
	
	if($get_bv >= 100000) {
		
		mysqli_query($con,"Update users set manager='1',manager_date='$manager_date' where user_id='$user_id'");
		
	} 
	
	
	
	
}
?>