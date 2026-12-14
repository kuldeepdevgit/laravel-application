<?php 
include_once("user_matching_counting.php");
$file=$_SERVER['DOCUMENT_ROOT']."/api/matching/".website_role."/daily_closing.php";
if(file_exists($file)) {	
}
function check_closing_date_valid($con,$user_id,$upgrade_amount,$bclosing_date){
	$sql="SELECT DATE_FORMAT(activation_date,'%Y-%m-%d') as upgrade_date FROM `users`  WHERE id='$user_id'";
	return  mysqli_num_rows(mysqli_query($con,$sql));
}
function get_team_pv($con,$user_id,$field_key,$upgrade_amount,$morning_date,$evening_date,$closing_type){
	$team_pv = 0;
	$query="SELECT user_id,$field_key as data_team FROM user_matching_binaryabtree  WHERE user_id='$user_id'";
	$data =query_fetch_data($con,$query);
	if($data){
		$data_team = $data['0']['data_team'];
		if($data_team){
			if($closing_type=="gold_closing") {
				
				$query_getpv="SELECT user_id FROM users WHERE user_id in ($data_team) and    silver_date between '$morning_date' and '$evening_date'";
				$team_pv = mysqli_num_rows(mysqli_query($con,$query_getpv));
			
			} else {
				
				$query_getpv="SELECT sum(total_bv) as income FROM orders WHERE user_id in ($data_team) and    created_at between '$morning_date' and '$evening_date'";
				
				$team_pv = get_income($con,$query_getpv);
			}
			
			
		}
		
	}
	return $team_pv;
}

function user_matching_daily_closing($con,$data,$user_id,$upgrade_amount,$bclosing_date,$closing_type){
	if($user_id){
		
		$check_status = check_closing_date_valid($con,$user_id,$upgrade_amount,$bclosing_date);
		if($check_status){
			$morning_date = $bclosing_date." 00:00:00";
			$evening_date = $bclosing_date." 23:59:59";
			
			
			$myteamleftpaidmember = get_team_pv($con,$user_id,'user_leftlist',$upgrade_amount,$morning_date,$evening_date,$closing_type);
			
			$myteamrightpaidmember = get_team_pv($con,$user_id,'user_rightlist',$upgrade_amount,$morning_date,$evening_date,$closing_type);
			
			update_daily_closing($con,$data,$user_id,$bclosing_date,$myteamleftpaidmember,$myteamrightpaidmember,$closing_type);
			
		} 
	}
}
function get_carry_forward($con,$user_id,$binary_date,$myteamleftpaidmember,$myteamrightpaidmember,$closing_type){
	
	$carry_farworddate = date('Y-m-d', strtotime('-1 day', strtotime($binary_date)));
	$carrforard_date=query_fetch_data($con,"SELECT carry_fard,c_type FROM user_matching_daily_closing WHERE matching_date='$carry_farworddate' and user_id='$user_id' and closing_type='$closing_type'"); 
	if($carrforard_date){
		/* echo "<pre>";
		print_r($carrforard_date);
		echo "</pre>"; */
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

function update_daily_closing($con,$data,$user_id,$binary_date,$myteamleftpaidmember,$myteamrightpaidmember,$closing_type){
	$carry_fard="0";
	$c_type="0";
	$total_pair="0";
	$total_income="0";
	$flash_out="0";
	$data_carry =get_carry_forward($con,$user_id,$binary_date,$myteamleftpaidmember,$myteamrightpaidmember,$closing_type);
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
	/* if($total_pair>5){
		$flash_out=$total_pair-5;
		$total_pair=5;
		
	} */
	
	$total_income = $total_pair*10/100;
	if($data['website_role']=="onlinehelpingworld") {
		$total_income = ($total_pair/65)*4;
		if($closing_type=="gold_closing") {
			$total_income = $total_pair*12;
		}
	} else if($data['website_role']=="peakwelth") {
		$total_income = $total_pair*40/100;
	} else if($data['website_role']=="btcvariouscommunity") {
		$total_income = $total_pair*10/100;
	} else if($data['website_role']=="hypowergloble") {
		$total_income = $total_pair*80/100;
	} else if($data['website_role']=="kivotrade") {
		$total_income = $total_pair*6/100;
		$carry_fard = 0;
		$c_type = 0;
	}
	
	$grand_income = $upgrade_wallet = $total_income;
	$self_income = round($total_income * 4 / 5, 2);
	$sponsor_income = round($total_income - $self_income, 2);
	check_update_binary_now($con,$data,$user_id,$binary_date,$myteamleftpaidmember,$myteamrightpaidmember,$carry_fard,$c_type,$total_pair,$total_income,$self_income,$sponsor_income,$flash_out,$grand_income,$upgrade_wallet,$closing_type);	
}
function check_update_binary_now($con,$data,$user_id,$matching_date,$myteamleftpaidmember,$myteamrightpaidmember,$carry_fard,$c_type,$total_pair,$total_income,$self_income,$sponsor_income,$flash_out,$grand_income,$upgrade_wallet,$closing_type){
	
	$sponsor_income = $self_income = $total_income/2;
	$website_role = $data['website_role'];
	$checktodayclosing=mysqli_num_rows(mysqli_query($con,"Select user_id from user_matching_daily_closing where user_id='$user_id' and matching_date='$matching_date'  and closing_type='$closing_type' "));
	if($checktodayclosing==0){
		
		$update_binary="Insert into user_matching_daily_closing set user_id='$user_id',matching_date='$matching_date',myteamleftpaidmember='$myteamleftpaidmember',myteamrightpaidmember='$myteamrightpaidmember',carry_fard='$carry_fard',c_type='$c_type',total_pair='$total_pair',total_income='$total_income',self_income='$self_income',sponsor_income='$sponsor_income',flash_out='$flash_out',grand_income='$grand_income',upgrade_wallet='$upgrade_wallet',website_role='$website_role',closing_type='$closing_type'";
		
	} else {
		
		$update_binary="Update user_matching_daily_closing set myteamleftpaidmember='$myteamleftpaidmember',myteamrightpaidmember='$myteamrightpaidmember',carry_fard='$carry_fard',c_type='$c_type',total_pair='$total_pair',total_income='$total_income',self_income='$self_income',sponsor_income='$sponsor_income',flash_out='$flash_out',grand_income='$grand_income',upgrade_wallet='$upgrade_wallet',website_role='$website_role' where user_id='$user_id' and matching_date='$matching_date' and closing_type='$closing_type'";
		
	}
	 
	mysqli_query($con,$update_binary);
	//echo $update_binary;
	
	if($website_role=="onlinehelpingworld") {
		echo "<br/> ============= <br/>";
		//echo "SELECT user_id FROM users WHERE website_role='onlinehelpingworld' and user_id='$user_id'  and silver_date is null ORDER BY user_id DESC"; 
		
		$check_silver=mysqli_num_rows(mysqli_query($con,"SELECT user_id FROM users WHERE website_role='onlinehelpingworld' and user_id='$user_id'  and silver_date is null ORDER BY user_id DESC"));
		if($check_silver) {
			
			 $selectcheck=mysqli_num_rows(mysqli_query($con,"Select user_id from user_matching_daily_closing where user_id='$user_id' and total_income!='0' and matching_date='$matching_date'"));
			 if($selectcheck) {
				 
				 $silver_date = $matching_date." ".date('H:i:s');
				 mysqli_query($con,"Update users set silver_date='$silver_date' WHERE user_id='$user_id' ");
				 
				
				
			 }
			
		}
	}
	
}
/* 
$current_date= date("Y-m-d");
$bclosing_date=date("Y-m-d",strtotime("-1 day",strtotime($current_date)));


$sql_query="SELECT * FROM `users` WHERE user_id='1' order by user_id ASC";
$data=query_fetch_data($con,$sql_query);
if($data){
	for($i=0;$i<count($data);$i++){
		$user_id=$data[$i]['user_id'];
		$upgrade_amount=0;
		user_matching_daily_closing($con,$user_id,$upgrade_amount,$bclosing_date);
	}
} */

?>