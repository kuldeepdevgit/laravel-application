<?php 
include_once("../../connection.php");
if($_POST){
	$user_id = $_POST['user_id'];
	
	$sql="SELECT b.user_name as sponsor_name,CONCAT(b.full_name) as sponsor_name_full_name,CONCAT(a.full_name) as full_name,a.user_name FROM users a left JOIN users b on a.sponsor_name=b.user_name WHERE a.user_id='$user_id'";
	$data = query_fetch_data($con,$sql);
	
	$sponsor_name = $data['0']['sponsor_name'];
	$sponsor_name_full_name = $data['0']['sponsor_name_full_name'];
	$full_name = $data['0']['full_name'];
	$user_name = $data['0']['user_name'];
	
	
	
	
	
	$arr['user_info'][] = array("heading_name"=>"Sponsor ID","heading_value"=>$sponsor_name,"heading_name2"=>"Full Name","heading_value2"=>$sponsor_name_full_name);
	$arr['user_info'][] = array("heading_name"=>"Full Name","heading_value"=>$full_name,"heading_name2"=>"User Id","heading_value2"=>$user_name);
	
	/*
	$data_virtaul_left = get_my_virtual_power($con,$user_id,1)+0;
	$data_virtaul_right = get_my_virtual_power($con,$user_id,2)+0;
	
	$datacount = getleftorightcount($con,$user_id); 
	$arr['user_info'][] = array("heading_name"=>"Total Left Member","heading_value"=>$datacount['user_leftlist'],"heading_name2"=>"Total Right Member","heading_value2"=>$datacount['user_rightlist']);
	
	$arr['user_info'][] = array("heading_name"=>"My CF Business Left","heading_value"=>$data_virtaul_left,"heading_name2"=>"My CF Business Right","heading_value2"=>$data_virtaul_right);
	
	$data_bv = get_leftrightbv($con,$user_id);
	
	$my_left_team_business=$data_bv['team_leftbv'];
	$my_right_team_business=$data_bv['team_rightbv'];
	
	$arr['user_info'][] = array("heading_name"=>"My Left Team Business","heading_value"=>$my_left_team_business,"heading_name2"=>"My Right Team Business","heading_value2"=>$my_right_team_business);
	
	$data_currentbv = get_current_bv($con,$user_id);
	
	$current_leftbv=$data_currentbv['team_currentleftbv'];
	$current_rightbv=$data_currentbv['team_currentrightbv'];
	
	
	
	$arr['user_info'][] = array("heading_name"=>"My Current Left Team Business","heading_value"=>$current_leftbv,"heading_name2"=>"My Current Right Team Business","heading_value2"=>$current_rightbv);
	
	$today_team_leftbv=$data_currentbv['today_team_leftbv'];
	$today_team_rightbv=$data_currentbv['today_team_rightbv'];
	$arr['user_info'][] = array("heading_name"=>"Today Left Team BV","heading_value"=>$today_team_leftbv,"heading_name2"=>"Today  Right Team Business","heading_value2"=>$today_team_rightbv);
	*/ 
	
	echo json_encode($arr);
}
?>