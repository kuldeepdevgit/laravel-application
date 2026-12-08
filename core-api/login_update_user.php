<?php 
include_once("../connection.php");
include_once("roi_api/generate_daily_roi.php");
include_once("roi_api/compoundingincome.php");
include_once("fund/pay_level_income_upline.php");
include_once("matching/user_matching_daily_closing.php");
include_once("matching/user_matching_counting.php");
$date_start = date("Y-m-d");
$next_login = date("Y-m-d H:i:s");
$bclosing_date=date("Y-m-d",strtotime("-1 day",strtotime($next_login))); 
$bclosing_date;
mysqli_query($con,"update users set update_login='$next_login' where update_login='0'");

$current_hour = date("H");
$current_time = "morning";
$limit = 10;
if($current_hour > "04"){
	$current_time = "evening";
	
	//$limit = 50;
	$limit = 10;
}
$limit = 10;
$current_time = "morning";

$qlogin_info="SELECT user_id,user_name,left_id,right_id,activation_date,website_role,update_login,update_login + INTERVAL 1 MINUTE as next_login  FROM users WHERE user_paid='1' and (  website_role='xtreamfxtrading' ) HAVING next_login<'$next_login' order by update_login ASC limit $limit";

$qlogin_info="SELECT user_id,user_name,left_id,right_id,activation_date,website_role,update_login,update_login + INTERVAL 1 MINUTE as next_login  FROM users WHERE user_paid='1' and ( website_role='excellentgrowth' or  website_role='buzzmania' or  website_role='etoros' or  website_role='excellentgrowthss'  or  website_role='hypowergloble' ) HAVING next_login<'$next_login' order by update_login ASC limit $limit";

//$qlogin_info="SELECT user_id,user_name,left_id,right_id,activation_date,website_role,update_login,update_login + INTERVAL 1 MINUTE as next_login  FROM users WHERE user_paid='1' and user_id='80301' and (  website_role='mintart' ) "; 



$data = query_fetch_data($con,$qlogin_info);
if($data){
	for($i=0;$i<count($data);$i++){
		/*
		 echo "<pre>";
		print_r($data[$i]);
		echo "</pre>"; */
		
		$user_id = $data[$i]['user_id'];
		$user_name = $data[$i]['user_name'];
		$activation_date = $data[$i]['activation_date'];
		$website_role = $data[$i]['website_role'];
		if($current_time=="morning") {
	
			/* user_matching_counting($con,$user_id,"15");	
			user_matching_daily_closing($con,$data[$i],$user_id,10,$bclosing_date,'normal');
			if($website_role=="onlinehelpingworld") {
				user_matching_daily_closing($con,$data[$i],$user_id,10,$bclosing_date,'gold_closing');
			} */
			
		} else {
			
			
		}
		
		if($website_role=="hypowergloble") {
			user_matching_counting($con,$user_id,"15");	
			user_matching_daily_closing($con,$data[$i],$user_id,10,$bclosing_date,'package_closing');
		}
		
		
		pay_ads_income_upline($con,$user_id,$website_role);
		compoundingincome($con,$user_id,$website_role);
		/* echo "<pre>";
		print_r($data[$i]);
		echo "</pre>"; */
		update_login($con,$user_id,$next_login);
		
		 
	}
}

?>