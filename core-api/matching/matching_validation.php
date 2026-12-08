<?php 
function validation($con){
	
	$v1="SELECT left_id,COUNT(left_id) as total_count FROM `users` WHERE left_id!='0' and website_role='".website_role."' GROUP by left_id  HAVING total_count>1";
	$command=mysqli_num_rows(mysqli_query($con,$v1));
	if(!empty($command)){
		exit("Something Went Wrong Left Side");
	}
	
	$v2="SELECT right_id,COUNT(right_id) as total_count FROM `users` WHERE right_id!='0' and website_role='".website_role."' GROUP by right_id  HAVING total_count>1";
	$command=mysqli_num_rows(mysqli_query($con,$v1));
	if(!empty($command)){
		exit("Something Went Wrong Right Side");
	}
	
	$con_query="SELECT user_id,COUNT(user_id) as total_user FROM user_matching_binary_member where  website_role='".website_role."' GROUP by user_id HAVING total_user>3";
	$command_check = mysqli_query($con,$con_query);
	$gettotal_member=mysqli_num_rows($command_check);
	if($gettotal_member>0){
		exit("Something Went Wrong");
	}
	$con_secondquery="SELECT tree_point,COUNT(tree_point) as total_user FROM user_matching_binary_member WHERE tree_point!='0' and  website_role='".website_role."' GROUP by tree_point HAVING total_user>1";
	$command_check2 = mysqli_query($con,$con_secondquery);
	$gettotal_member2=mysqli_num_rows($command_check2);
	if($gettotal_member2>0){
		exit("Something Went Wrong 2");
	}
}
function update_treestatus($con){
	$check_treem=mysqli_query($con,"SELECT user_id,sponsor_name FROM users WHERE a_match=0 and user_id!='1' and sponsor_name!='0' and website_role='".website_role."' order by user_id ASC limit 10");
	if(mysqli_num_rows($check_treem)){
		while($data=mysqli_fetch_assoc($check_treem)){
			$tree_point = $user_id = $data['user_id'];
			$check_num=mysqli_num_rows(mysqli_query($con,"SELECT tree_point from  user_matching_binary_member where  tree_point='$tree_point' and  website_role='".website_role."' "));
			if($check_num>=1){
				mysqli_query($con,"Update users set a_match='1' where user_id='$user_id' and website_role='".website_role."'");
			}
		}
	}
}
?>