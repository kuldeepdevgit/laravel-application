<?php 
function getMyPaidDirect($con,$user_data) {
	
	$sponsor_name = $user_data['user_name'];
	$data = query_fetch_data($con,"SELECT GROUP_CONCAT(user_id SEPARATOR ',')  as user_ids FROM users WHERE sponsor_name='$sponsor_name' and user_paid='1'");
	if($data) {
		return $data[0]['user_ids'];
	}
	return false;
}
function getCountTotalUpgrade($con,$ids_list,$pool) {
	
	return mysqli_num_rows(mysqli_query($con,"SELECT upgrade_id FROM team_upgrade  WHERE upgrade_id in ($ids_list) and ( pool='$pool' or check_pool='$pool')  GROUP by upgrade_id"));
	
}
function checkTwoDirectAccordingPool($con,$user_data,$data_upgrade,$pool) {
	$ids_list = getMyPaidDirect($con,$user_data);
	if($ids_list) {
		
		if(getCountTotalUpgrade($con,$ids_list,$pool) >=2) {
			
			
			$id = $data_upgrade['id'];
			$upgrade_id = $data_upgrade['upgrade_id'];
			$comand = "Update team_upgrade set pool='$pool' where check_pool='$pool' and id='$id' and upgrade_id='$upgrade_id'";
			mysqli_query($con,$comand);
			
			
			echo "<pre>";
			print_r($user_data);
			print_r($data_upgrade);
			print_r($ids_list);
			echo "</pre>";
			
		}
		
	}
	
}
function checkPoolUpgrade($con,$user_data,$pool) {
	
	$upgrade_id = $user_data['user_id'];
	$sql_command="SELECT * FROM team_upgrade WHERE check_pool='$pool' and auto_pool='0' and upgrade_id='$upgrade_id' order by id ASC";
	$data_upgrade = query_fetch_data($con,$sql_command);
	if($data_upgrade) {
		for($i=0;$i<count($data_upgrade);$i++) {
			checkTwoDirectAccordingPool($con,$user_data,$data_upgrade[$i],$pool);	
		}
	}
}
function checkTwoDirectMember($con,$user_data) {
	
	checkPoolUpgrade($con,$user_data,'1');
	checkPoolUpgrade($con,$user_data,'2');
	checkPoolUpgrade($con,$user_data,'3');
	checkPoolUpgrade($con,$user_data,'4');
	checkPoolUpgrade($con,$user_data,'5');
	checkPoolUpgrade($con,$user_data,'6');
	checkPoolUpgrade($con,$user_data,'7');
	
}
?>