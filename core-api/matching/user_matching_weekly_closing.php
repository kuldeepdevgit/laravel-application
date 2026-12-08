<?php 
include_once("../../connection.php");
include_once("weekly_closing_function.php");




function get_carry_forward($con,$user_id,$binary_date,$myteamleftpaidmember,$myteamrightpaidmember){
	
	echo "Total Left $myteamleftpaidmember <br/>";
	echo "Total Right $myteamrightpaidmember";
	$matching_date = $binary_date[0]['id']-1;
	$carry_farworddate = date('Y-m-d', strtotime('-1 day', strtotime($binary_date)));
	$sql="SELECT carry_fard,c_type FROM user_matching_weekly_closing WHERE matching_date='$matching_date' and user_id='$user_id'";
	$carrforard_date=query_fetch_data($con,$sql); 
	if($carrforard_date){
		
		
		$c_type = $carrforard_date['0']['c_type'];
		$carry_fard = $carrforard_date['0']['carry_fard'];
		if($c_type==1) {
			$myteamleftpaidmember = $myteamleftpaidmember+$carry_fard;
		} else {
			$myteamrightpaidmember = $myteamrightpaidmember+$carry_fard;
		}
	}
	$arr = array("myteamleftpaidmember"=>$myteamleftpaidmember+0,"myteamrightpaidmember"=>$myteamrightpaidmember+0);
	return $arr;
	
}

function update_daily_closing($con,$user_id,$user_name,$data_closing,$myteamleftpaidmember,$myteamrightpaidmember,$matching){
	$carry_fard="0";
	$c_type="0";
	$total_pair="0";
	$total_income="0";
	$flash_out="0";
	$data_carry =get_carry_forward($con,$user_id,$data_closing,$myteamleftpaidmember,$myteamrightpaidmember);
	$myteamleftpaidmember = $data_carry['myteamleftpaidmember'];
	$myteamrightpaidmember = $data_carry['myteamrightpaidmember'];
	
	if($myteamleftpaidmember>$myteamrightpaidmember){
		$total_pair = $myteamrightpaidmember; 
		$c_type = "1";
		$carry_fard = $myteamleftpaidmember-$myteamrightpaidmember;
	} else if($myteamrightpaidmember>$myteamleftpaidmember){
		$total_pair = $myteamleftpaidmember; 
		$c_type = "2";
		$carry_fard = $myteamrightpaidmember-$myteamleftpaidmember;
	} else {
		$total_pair=$myteamleftpaidmember;
	}
	
	$total_income = $total_pair*$matching/100;
	
	
	
	$grand_income = $total_income;
	check_update_binary_now($con,$user_id,$data_closing,$myteamleftpaidmember,$myteamrightpaidmember,$carry_fard,$c_type,$total_pair,$total_income,$flash_out,$grand_income,$matching);	
}
function check_update_binary_now($con,$user_id,$data_closing,$user_org1,$user_org2,$carry_fard,$c_type,$total_pair,$total_income,$flash_out,$grand_income,$matching){
	
	$matching_date = $data_closing[0]['id'];
	$checktodayclosing=mysqli_num_rows(mysqli_query($con,"Select user_id from user_matching_weekly_closing where user_id='$user_id' and matching_date='$matching_date'"));
	if($checktodayclosing==0){
		
		$update_binary="Insert into user_matching_weekly_closing set user_id='$user_id',matching_date='$matching_date',user_org1='$user_org1',user_org2='$user_org2',carry_fard='$carry_fard',c_type='$c_type',total_pair='$total_pair',total_income='$total_income',flash_out='$flash_out',grand_income='$grand_income',matching='$matching'";
		
	} else {
		
		$update_binary="Update user_matching_weekly_closing set user_org1='$user_org1',user_org2='$user_org2',carry_fard='$carry_fard',c_type='$c_type',total_pair='$total_pair',total_income='$total_income',flash_out='$flash_out',grand_income='$grand_income',matching='$matching' where user_id='$user_id' and matching_date='$matching_date'";
		
	}
	mysqli_query($con,$update_binary);
	//echo $update_binary;
}

function user_matching_daily_closing($con,$user_id,$user_name,$activation_date,$data_closing,$matching){
	if($user_id){
		
		/* $check_status = check_closing_date_valid($con,$user_id,$activation_date,$data_closing);
		if($check_status){}	 */
		
		$morning_date = $data_closing[0]['closing_from'];
		$evening_date = $data_closing[0]['closing_to'];
			
		$team_org1 = get_team_pv($con,$user_id,'user_leftlist',$morning_date,$evening_date);
		$team_org2 = get_team_pv($con,$user_id,'user_rightlist',$morning_date,$evening_date);
		
		update_daily_closing($con,$user_id,$user_name,$data_closing,$team_org1,$team_org2,$matching); 
			
		
		
	}
}




$data_closing = query_fetch_data($con,"SELECT * FROM `user_closing_date_list` WHERE c_status='0' order by id ASC limit 1");

//$data_closing = query_fetch_data($con,"SELECT * FROM `user_closing_date_list` WHERE id='3' order by id ASC limit 1");

echo "<pre>";
print_r($data_closing);
echo "</pre>";

echo $sql_query="SELECT user_id,user_name,activation_date,matching FROM users WHERE user_paid='1'   order by user_id ASC";
$data=query_fetch_data($con,$sql_query);
if($data){
	for($i=0;$i<count($data);$i++){
		$user_id=$data[$i]['user_id'];
		$user_name=$data[$i]['user_name'];
		$activation_date=$data[$i]['activation_date'];
		$matching=$data[$i]['matching'];
		user_matching_daily_closing($con,$user_id,$user_name,$activation_date,$data_closing,$matching);
	}
}

?>