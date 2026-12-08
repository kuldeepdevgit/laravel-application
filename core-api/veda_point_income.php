<?php 
function veda_point_income($con,$data){
	$user_id = $data['user_id'];
	
	$check_6400 = mysqli_num_rows(mysqli_query($con,"SELECT user_id FROM upgrade_package WHERE upgrade_amount='64000' and user_id='$user_id'"));
	if($check_6400) {
		
		$data_team=query_fetch_data($con,"SELECT user_leftlist,user_rightlist FROM user_matching_binaryabtree WHERE user_id='$user_id'");
		$user_leftlist = $data_team[0]['user_leftlist'];
		$user_rightlist = $data_team[0]['user_rightlist'];
		

		$team_abv=query_fetch_data($con,"SELECT sum(upgrade_amount) as income FROM upgrade_package WHERE  user_id in ($user_leftlist)");
		
		$team_bbv=query_fetch_data($con,"SELECT sum(upgrade_amount) as income FROM upgrade_package WHERE  user_id in ($user_rightlist)");
		
		$total_bv_left = $team_abv[0]['income'];
		$total_bv_right = $team_bbv[0]['income'];
		if($total_bv_left>="2560"){
			if($total_bv_right>="2560"){
				
				$check=mysqli_num_rows(mysqli_query($con,"Select user_id from vedat_point_royalty_member where user_id='$user_id'"));
				if(empty($check)) {
					
					$qualify_date = date('Y-m-d');	
					mysqli_query($con,"Insert into vedat_point_royalty_member set user_id='$user_id',qualify_date='$qualify_date'");
				
				}
				
			}
		}
	}


		
}
function veda_point_income_distribution($con){
	
	$data_closing = query_fetch_data($con,"SELECT * FROM user_closing_date_list WHERE c_status='0' order by id ASC limit 1");
	$data_closing = query_fetch_data($con,"SELECT * FROM user_closing_date_list WHERE id='10' order by id ASC limit 1");
	$closing_date = $data_closing[0]['id'];
	$start_date = $data_closing[0]['closing_from'];
	$closing_to = $data_closing[0]['closing_to'];
	
	$total_bv=get_income($con,"SELECT sum(upgrade_amount) as income FROM upgrade_package WHERE upgrade_date between '$start_date' and '$closing_to'");
	$percentage  = 2;
	$get_amount = $total_bv*$percentage/100;
	
	
	$get_member_list=query_fetch_data($con,"SELECT id,user_id FROM vedat_point_royalty_member order by id ASC");
	if($get_member_list){
		$income = $get_amount/count($get_member_list);
		for($i=0;$i<count($get_member_list);$i++){
			
			$user_id = $get_member_list[$i]['user_id'];
			mysqli_query($con,"Insert into vedat_point_royalty_income set user_id='$user_id',income='$income',closing_date='$closing_date'");
			
		}
	}
	echo "<pre>";
	print_r($total_bv);
	print_r($data_closing);
	echo "</pre>";
	
}
//veda_point_income_distribution($con);
?>