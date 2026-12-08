<?php 
include_once("../../connection.php");
include_once("user_matching_counting.php");

$next_login = date("Y-m-d H:i:s"); 

 echo $qlogin_info="SELECT user_id,user_name,update_binary,update_binary + INTERVAL 1 MINUTE as next_login  FROM users WHERE user_id < 8000 and  user_paid='1' HAVING update_binary<'$next_login' order by update_binary ASC limit 15";

echo "<br/>";
//$qlogin_info="SELECT user_id,user_name  FROM users WHERE user_id='1' ";

$command = mysqli_query($con,$qlogin_info);
if(mysqli_num_rows($command)){
	while($data_member = mysqli_fetch_assoc($command)){
		echo $user_id = $data_member['user_id'];
		if($user_id){
			$loop_time=0;
			user_matching_counting($con,$user_id,$loop_time);
			update_login($con,$user_id,$next_login);
		}
	}	
}
function update_login($con,$user_id,$next_login){
	
	$next_login = date("Y-m-d H:i:s");
	echo $up="Update users set update_binary='$next_login' where user_id='$user_id'";
	mysqli_query($con,$up);
	
}
?>
