<?php 
include_once("../connection.php");
include_once("matching/user_matching_daily_closing.php");
include_once("matching/user_matching_counting.php");
$date_start = date("Y-m-d");
$next_login = date("Y-m-d H:i:s");
$bclosing_date=date("Y-m-d",strtotime("-1 day",strtotime($next_login))); 
$bclosing_date;
mysqli_query($con,"update users set update_login='$next_login' where update_login='0'");

$current_hour = date("H");
$current_time = "morning";
$limit = 100;
if($current_hour > "04"){
	$current_time = "evening";
	
	//$limit = 50;
	$limit = 10;
}
$limit = 100;
$current_time = "morning";



echo $qlogin_info="SELECT id as user_id,user_name,left_id,right_id,activation_date,update_login,update_login + INTERVAL 1 MINUTE as next_login  FROM users WHERE user_paid='1' HAVING next_login<'$next_login' order by update_login ASC limit $limit";




$data = query_fetch_data($con,$qlogin_info);
if($data){
	for($i=0;$i<count($data);$i++){
		
		echo "<pre>";
		print_r($data[$i]);
		echo "</pre>"; /**/
		$user_id = $data[$i]['user_id'];
		$user_name = $data[$i]['user_name'];
		$activation_date = $data[$i]['activation_date'];
		user_matching_counting($con,$user_id,"15");	
		user_matching_daily_closing($con,$data[$i],$user_id,10,$bclosing_date,'package_closing');
		
		
		 
	}
}

?>