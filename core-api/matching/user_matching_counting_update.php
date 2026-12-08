<?php 
include_once("../../connection.php");
function user_matching_counting_update($con,$user_id,$loop_time){
	$checkpaid=mysqli_num_rows(mysqli_query($con,"SELECT user_id FROM users WHERE  user_id='$user_id'"));
	if($checkpaid){
		$data=query_fetch_data($con,"Select user_leftlist,user_onlyleft,user_rightlist,user_onlyright from user_matching_binaryabtree where user_id='$user_id'");
		if($data){
			
			$user_leftlist = $data['0']['user_leftlist'];
			update_my_team_leg($con,$user_id,"1","user_leftlist",$user_leftlist,'0');
			
			$user_onlyleft = $data['0']['user_onlyleft'];
			update_my_team_leg($con,$user_id,"1","user_onlyleft",$user_onlyleft,'1');
			
			$user_rightlist = $data['0']['user_rightlist'];
			update_my_team_leg($con,$user_id,"2","user_rightlist",$user_rightlist,'0');
			
			$user_onlyright = $data['0']['user_onlyright'];
			update_my_team_leg($con,$user_id,"2","user_onlyright",$user_onlyright,'1');
			
			if($loop_time>1){
				
			} else {
				$loop_time++;
				user_matching_counting_update($con,$user_id,$loop_time);
			}
			
			
		} else {
			mysqli_query($con,"Insert into  user_matching_binaryabtree set user_id='$user_id'");
		}
	}
}
function my_team_first_leg($con,$user_id,$position,$key_name){
	$keyposition="left_id";
	if($position==2){ 
		$keyposition="right_id";
	}
	$sql="Select $keyposition as top_id from users where user_id='$user_id' and $keyposition!='0'";
	$data = query_fetch_data($con,$sql);
	if($data){
		$top_id = $data['0']['top_id'];
		mysqli_query($con,"Update user_matching_binaryabtree set $key_name='$top_id' where user_id='$user_id'");
		$arr = array("recall"=>1);
	} else {
		$arr = array("recall"=>0);
	}
	return $arr;
}
function update_my_team_leg($con,$user_id,$position,$key_name,$data,$peticular){
	if($data){
		if($peticular==0){
		$sql="SELECT CONCAT(GROUP_CONCAT(left_id),',',GROUP_CONCAT(right_id)) as my_team FROM users WHERE user_id in ($data)";
		} else {
		$sql="SELECT GROUP_CONCAT(left_id) as my_team FROM users WHERE user_id in ($data)";
		}
		$data_get=query_fetch_data($con,$sql);
		if($data_get){
			
			$my_team = $data.",".$data_get['0']['my_team'];
			$my_team = implode(",",array_unique(array_filter(explode(",",$my_team))));
			$sql_update="Update user_matching_binaryabtree set $key_name='$my_team' where user_id='$user_id'";
			mysqli_query($con,$sql_update);
			$data_response = array("recall"=>0);
		} else {
			$data_response = array("recall"=>0);
		}
	} else {
		$data_response = my_team_first_leg($con,$user_id,$position,$key_name);
	}
	return $data_response;
}
user_matching_counting_update($con,'1','0');
?>