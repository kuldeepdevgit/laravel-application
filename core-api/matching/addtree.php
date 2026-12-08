<?php 
if(!defined('AddBinary')) {
  die("constent is not define");
}
$qlist="SELECT user_id,sponsor_name,position   FROM users WHERE  a_match='0'  and website_role='".website_role."' order by user_id ASC limit 1";
$user_info = query_fetch_data($con,$qlist);
if($user_info){
	for($i=0;$i<count($user_info);$i++){
		
		$sponsor_name = getsponsorid($con,$user_info[$i]['sponsor_name']);
		$user_id = $user_info[$i]['user_id'];
		$position = $user_info[$i]['position'];
		call_matching_tree($con,$sponsor_name,$user_id,$position);
		
		echo "<pre>";
		print_r($user_info[$i]);
		echo "</pre>";
	}
}
function call_matching_tree($con,$sponsor_name,$user_id,$position){
	
	if($sponsor_name and $user_id and $position){
		$keyposition="left_id";
		if($position==2){ 
			$keyposition="right_id";
		}
		
		addmembertree($con,$sponsor_name,$user_id,$keyposition,$position);
	} else {
		
		$arr = array("error"=>"1","message"=>"Missing Position");
	}
	//return $arr;
}
function addmembertree($con,$sponsor_name,$user_id,$keyposition,$position){
	$checkfirstsponsor=mysqli_num_rows(mysqli_query($con,"SELECT user_id from users where user_id='$sponsor_name' and $keyposition='0' and website_role='".website_role."' "));
	if($checkfirstsponsor==1){
		$data_response = addtree($con,$sponsor_name,$user_id,$keyposition,$position);
	} else {
		
		
		$data = user_matching_counting($con,$sponsor_name,"10");
		
		
		
		if($data['recall']==0){
			
			$datalist = call_leftrightvalue($con,$sponsor_name,$user_id,$keyposition,$position);
		} 
	}
	//return $data_response; 
}
function call_leftrightvalue($con,$sponsor_name,$user_id,$keyposition,$position){
	$getkey="user_onlyleft";
	if($position==2){
		$getkey="user_onlyright";
	}
	$getusername=mysqli_fetch_assoc(mysqli_query($con,"SELECT $getkey as mydownlist FROM user_matching_binaryabtree WHERE  user_id='$sponsor_name'"));
	$mydownlist = implode(",",array_unique(array_filter(explode(",",$getusername['mydownlist']))));
	echo $querycommand="SELECT user_id from users where user_id in ($mydownlist) and position='$position' and $keyposition='0' and website_role='".website_role."' order by user_id ASC limit 1";
	$command=mysqli_query($con,$querycommand);
	if(mysqli_num_rows($command)>0){
		$data_user = mysqli_fetch_assoc($command);
		if($data_user['user_id']){
			addtree($con,$data_user['user_id'],$user_id,$keyposition,$position);
		}
	}	
}

function addtree($con,$sponsor_name,$user_id,$keyposition,$position){
	$arr = array("error"=>"1","message"=>"Something Missing");
	validation($con);
	$query1="Update users set $keyposition='$user_id' where user_id='$sponsor_name' and website_role='".website_role."'";
	$command_run= mysqli_query($con,$query1);
	if($command_run){
		validation($con);
		$commandrun2=mysqli_query($con,"Update users set a_match='1' where user_id='$user_id' and website_role='".website_role."'");
		if($commandrun2){
			mysqli_query($con,"Update user_matching_binary_member set tree_point='$user_id' where position='$position' and user_id='$sponsor_name' and website_role='".website_role."'");
			for($i=1;$i<=2;$i++){
				mysqli_query($con,"Insert into  user_matching_binary_member set user_id='$user_id',position='$i',website_role='".website_role."'");
			}
			$arr = array("error"=>"0","message"=>"Succesfully Placed");
		}
	}
	return $arr;
}
/* $joining_date = date("Y-m-d H:i:s");
for($i=0;$i<=5000;$i++){
	echo $q="Insert into users set sponsor_name='1',full_name='test',position='1',joining_date='$joining_date'";
	mysqli_query($con,$q);
	mysqli_query($con,"update users set user_name=user_id where user_name='0'");
} */


?>