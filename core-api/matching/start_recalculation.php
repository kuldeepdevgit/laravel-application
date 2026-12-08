<?php 
include_once("../../connection.php");
include_once("user_matching_daily_closing.php");
if($_POST) {	
$user_id = $_POST['user_id'];
$bclosing_date = $_POST['bclosing_date'];

$check_date = mysqli_num_rows(mysqli_query($con,"SELECT user_id FROM user_matching_daily_closing  WHERE user_id='$user_id' and matching_date='$bclosing_date' order by matching_date ASC"));
if(empty($check_date)) {
	echo  json_encode(array("status"=>"1"));
	exit();
}


user_matching_daily_closing($con,$user_id,0,$bclosing_date,'normal');

mysqli_query($con,"Update user_matching_daily_closing set recalculation_date='$bclosing_date' where matching_date='$bclosing_date' and user_id='$user_id'");


$command = "SELECT * FROM user_matching_daily_closing  WHERE user_id='$user_id' and recalculation_date='$bclosing_date' order by matching_date ASC";
$data = query_fetch_data($con,$command);
if($data) {
$matching['matching_date'] = $data[0]['matching_date'];
$matching['myteamleftpaidmember'] = $data[0]['myteamleftpaidmember'];
$matching['myteamrightpaidmember'] = $data[0]['myteamrightpaidmember'];
$matching['total_income'] = $data[0]['total_income'];
$matching['carry_fard'] = $data[0]['carry_fard'];
$matching['c_type'] = $data[0]['c_type'];


$bclosing_date=date("Y-m-d",strtotime("+1 day",strtotime($bclosing_date)));

	$response = array(
					"status"=>"0",
					"matching"=>$matching,
					"user_id"=>$user_id,
					"bclosing_date"=>$bclosing_date
				);
} else {
	$response = array("status"=>"1");
}
echo json_encode($response);
}
?>


