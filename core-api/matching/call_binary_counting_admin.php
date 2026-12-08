<?php 
include_once("../../connection.php");
include_once("user_matching_counting.php");
if($_POST){
	echo $user_id = $_POST['user_id'];
	if($user_id){
		$loop_time=0;
		user_matching_counting($con,$user_id,$loop_time);
	}
	
	
}
//$user_id = 1;
//user_matching_counting($con,$user_id,$loop_time);
?>
