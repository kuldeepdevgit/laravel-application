<?php  
include_once("../../connection.php");
function get_calculation($con,$total_income,$pool){
}
function update_auto_pool_next_level($con,$user_id,$level_member,$num){
	
	$level_member_implode="";
	$sql="SELECT tree_point FROM auto_pool_user_tree WHERE  user_id in ($level_member) and tree_point!='0'";
	$data=query_fetch_data($con,$sql);
	if($data){
		$level_member_data =  array();
		for($i=0;$i<count($data);$i++){
			$level_member_data[]=$data[$i]['tree_point'];
		}
		$level_count = count($level_member_data);
		$level_member_implode = implode(",",$level_member_data);
		
		
		$sql_update="Update user_auto_pool_level_member set value_one='$level_member_implode',level_count='$level_count' where num='$num' and user_id='$user_id'";
		mysqli_query($con,$sql_update);
	}
	return $level_member_implode;
}
function update_auto_pool_member($con,$user_id,$pool){
$sql="SELECT tree_point FROM auto_pool_user_tree  WHERE user_id='$user_id' and  tree_point!='0'";
$data=query_fetch_data($con,$sql);
if($data){
  $level_member =  array();
  for($i=0;$i<count($data);$i++){
	$level_member[]=$data[$i]['tree_point'];
  } 
  if($level_member){

	
	$level_count = count($level_member);
	$level_member = implode(",",$level_member);
	 
	$sql_update="Update user_auto_pool_level_member set value_one='$level_member',level_count='$level_count' where num='1' and user_id='$user_id' ";
	$command = mysqli_query($con,$sql_update);
	if($command){  
	
	$data2=update_auto_pool_next_level($con,$user_id,$level_member,2);
		if($data2){
			
			$data3=update_auto_pool_next_level($con,$user_id,$data2,3);
			if($data3){
				$data4=update_auto_pool_next_level($con,$user_id,$data3,4);
				if($data4){
					 
					$data5=update_auto_pool_next_level($con,$user_id,$data4,5);
					if($data5){
						
						$data6=update_auto_pool_next_level($con,$user_id,$data5,6);
						if($data6){
							/*
							$data7=update_auto_pool_next_level($con,$user_id,$data6,7);
							if($data7){
								$data8=update_auto_pool_next_level($con,$user_id,$data7,8);
							}*/
						}
						
			}
		  }
	    }
	  }
	 }
   } 
 }
}
function qualify_member($con,$user_id,$user_name,$pool){
	 
}
function update_auto_pool_level_member($con,$user_id,$user_name,$pool,$upid){
	
$sql="SELECT user_id FROM user_auto_pool_level_member WHERE user_id='$upid' and pool='$pool'";
$check_level=mysqli_num_rows(mysqli_query($con,$sql));
if($check_level){
	update_auto_pool_member($con,$upid,$pool);
} else {
	$loop_count = $_POST['pool_length']??'10';
	if(website_role=="btcvariouscommunity") {
		$loop_count = 2;
	}
	echo $loop_count;
	for($i=1;$i<=$loop_count;$i++){
		mysqli_query($con,"Insert into  user_auto_pool_level_member set user_id='$upid',num='$i',pool='$pool',website_role='".website_role."'");
	}
	}
}
if($_POST){
	
	$user_id = $_POST['user_id'];
	$user_name = $_POST['user_name'];
	$upid = $_POST['upid'];
	$level_pool = $_POST['level_pool'];
	update_auto_pool_level_member($con,$user_id,$user_name,$level_pool,$upid);
	
}
 
?>