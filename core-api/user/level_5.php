<?php 
include_once("../../connection.php");
$level_update = date('Y-m-d H:i:s');
mysqli_query($con,"Update users set level_update='$level_update' where level_update='0'");

$level_one = array();
if(!$_POST){
	exit("Missing value");
}
$data = json_decode($_POST['data']);

$user_id = $data['0']->user_id;
$user_name = $data['0']->user_name;


$command="Select user_id,level_update,level_update + INTERVAL 1 MINUTE as next_login from users HAVING next_login<'$level_update' and user_id='$user_id'";
$user_data=query_fetch_data($con,$command);
if(empty($user_data)){
	exit("Try After Sometime");
}
mysqli_query($con,"Update users set level_update='$level_update' where user_id='$user_id'");




$checklevelone=mysqli_query($con,"SELECT user_id FROM users WHERE sponsor_name='$user_name'");
if(mysqli_num_rows($checklevelone)){
	echo "success";
	
	 
	while($data = mysqli_fetch_assoc($checklevelone)){
		$level_one[] = $data['user_id']; 
	}
	
	
	$total_countteam = count($level_one);
	$level_one_data = implode(",",$level_one);
	
	$check_level=mysqli_num_rows(mysqli_query($con,"SELECT user_id from level_member where user_id='$user_id'"));
	if($check_level==0){
		for($i=1;$i<=15;$i++){
			 $q="Insert into  level_member set user_id='$user_id',num='$i',level_one='0'";
			mysqli_query($con,$q);
		}
	}
	
	$total_paidteam  = getPaidTeamCount($con,$level_one_data);
	mysqli_query($con,"Update level_member set level_one='$level_one_data',total_countteam='$total_countteam',total_paidteam='$total_paidteam' where user_id='$user_id' and num='1'");
	if($level_one){
		$level_two = array();
		$data2 = update_level($con,$user_id,$level_one_data,'level_one','2');
		if($data2){ 
			$data3=update_level($con,$user_id,$data2,'level_one','3');
				if($data3){
					$data4=update_level($con,$user_id,$data3,'level_one','4');
					if($data4){
						$data5=update_level($con,$user_id,$data4,'level_one','5');
						if($data5){
							
							
							$data6=update_level($con,$user_id,$data5,'level_one','6');
							if($data6){
								$data7=update_level($con,$user_id,$data6,'level_one','7');
								if($data7){
									 $data8=update_level($con,$user_id,$data7,'level_one','8');
									if($data8){
										$data9=update_level($con,$user_id,$data8,'level_one','9');
										if($data9){
											$data10=update_level($con,$user_id,$data9,'level_one','10');
											if($data10){
												
												$data11=update_level($con,$user_id,$data10,'level_one','11');	
												if($data11){
													$data12=update_level($con,$user_id,$data11,'level_one','12');
													if($data12){
														$data13=update_level($con,$user_id,$data12,'level_one','13');
														if($data13){
															$data14=update_level($con,$user_id,$data13,'level_one','14');
															if($data14){
																
										$data15 = update_level($con,$user_id,$data14,'level_one','15');
																
																
															}
														}
													}
												}	
												
											}
										}
									} 
								}
							}
							
							
						}
					}
			}
		} 
	} 
		
		
}  else {
	
	echo "Worng user id";
}
function update_level($con,$user_id,$level_one_data,$key,$num){
	
	$data_array = array();
	$level_one_data_return = "";
	$getlevel_username = array();
	$sql="SELECT user_name FROM users WHERE user_id in ($level_one_data)";
	$data=query_fetch_data($con,$sql);
	if($data){
		for($i=0;$i<count($data);$i++){
			$getlevel_username[] = $data[$i]['user_name'];
		}
		$level_one_data = "'".implode("','",$getlevel_username)."'";
		$sql2="SELECT user_id FROM users WHERE sponsor_name in ($level_one_data)"; 
		$data2=query_fetch_data($con,$sql2);
		if($data2){
			for($ij=0;$ij<count($data2);$ij++){
				$data_array[] = $data2[$ij]['user_id']; 
			}
			$total_countteam = count($data_array); 
			$level_one_data_return = implode(",",$data_array);
			
			
			$total_paidteam  = getPaidTeamCount($con,$level_one_data_return);
			$q="Update level_member set $key='$level_one_data_return',total_countteam='$total_countteam',total_paidteam='$total_paidteam' where user_id='$user_id' and num='$num'";
			mysqli_query($con,$q);
		}
		return $level_one_data_return;
	}
} 
function getPaidTeamCount($con,$team){
	
	
	return  mysqli_num_rows(mysqli_query($con,"SELECT user_id FROM users WHERE user_id in ($team) and user_paid='1'"));
	
}
?>