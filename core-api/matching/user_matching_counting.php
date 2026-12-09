<?php 
function user_matching_counting($con,$user_id,$loop_time){
	
	$checkpaid=mysqli_num_rows(mysqli_query($con,"SELECT id as user_id FROM users WHERE  id='$user_id'"));
	if($checkpaid){
	$check=mysqli_fetch_assoc(mysqli_query($con,"Select user_leftlist,user_onlyleft,user_rightlist,user_onlyright from user_matching_binaryabtree where user_id='$user_id'"));
		if($check){
			
			$user_leftlist = $check['user_leftlist'];
			$user_onlyleft = $check['user_onlyleft'];
			$user_rightlist = $check['user_rightlist'];
			$user_onlyright = $check['user_onlyright'];
			
			$data1=updateleftright($con,$user_id,"1",array("key_name"=>"user_leftlist","listd"=>$user_leftlist));
			$data2=updateleftright($con,$user_id,"2",array("key_name"=>"user_rightlist","listd"=>$user_rightlist));
			
			$data5=update_perticular($con,$user_id,"1",array("key_name"=>"user_onlyleft","listd"=>$user_onlyleft));
			$data6=update_perticular($con,$user_id,"2",array("key_name"=>"user_onlyright","listd"=>$user_onlyright));
			
			
			if($loop_time>50){
				$arr = array("recall"=>"0");
			} else if($data1['recall']==0 and $data2['recall']==0 and $data5['recall']==0 and $data6['recall']==0){
				$arr = array("recall"=>"0");
			} else {
				$loop_time++;
				user_matching_counting($con,$user_id,$loop_time);
			}
			
			//user_matching_counting($con,$user_id,$loop_time);
		} else {
			$arr = array("recall"=>"1");
			mysqli_query($con,"Insert into  user_matching_binaryabtree set user_id='$user_id'");
			
		}
		//return $arr; 
	}
}

function updatemyfirstleg($con,$user_id,$position,$key_name){
	$q="Select tree_point from user_matching_binary_member where user_id='$user_id' and position='$position'";
	$data = mysqli_fetch_assoc(mysqli_query($con,$q));
	if($data['tree_point']>0){
		$tree_point =$data['tree_point']; 
		$q="Update user_matching_binaryabtree set $key_name='$tree_point' where user_id='$user_id'";
		mysqli_query($con,$q);
		$arr = array("recall"=>1);
		
	} else {
		$arr = array("recall"=>0);
	}
	return $arr;
}
function updateleftright($con,$user_id,$position,$arr){
	$key_name = $arr['key_name'];
	$data = $arr['listd'];
	if(empty($data)){
		$arr = updatemyfirstleg($con,$user_id,$position,$key_name);
		
	} else {
		
		$qtmorea="Select tree_point from user_matching_binary_member where  tree_point!='0' and tree_point NOT in ($data)  and user_id in ($data) order by id ASC";
		
		$acommand= mysqli_query($con,$qtmorea);
		if(mysqli_num_rows($acommand)){
			$arrlist = array();
			while($pdata=mysqli_fetch_assoc($acommand)){
				$arrlist[] = $pdata['tree_point'];	
			}
			
			$list=$data.",".implode(",",$arrlist);
			$list = implode(",",array_filter(array_unique(explode(",",$list))));
			$key_name = $arr['key_name'];
			$updateq="Update user_matching_binaryabtree set $key_name='$list' where user_id='$user_id'";
			mysqli_query($con,$updateq);
			$arr = array("recall"=>1);
		} else {
			$arr = array("recall"=>0);
			
		}
	
	}
	return $arr;
	
}
function update_perticular($con,$user_id,$position,$arr){
	$key_name = $arr['key_name'];
	$data = $arr['listd'];
	if(empty($data)){
		$arr = updatemyfirstleg($con,$user_id,$position,$key_name);
	} else {
		
		$qtmorea="Select tree_point from user_matching_binary_member where position='$position' and tree_point NOT in ($data) and tree_point!='0' and user_id in ($data) order by id ASC";
		
		$acommand= mysqli_query($con,$qtmorea);
		if(mysqli_num_rows($acommand)){
			$arrlist = array();
			while($pdata=mysqli_fetch_assoc($acommand)){
				$arrlist[] = $pdata['tree_point'];	
			}
			
			$list=$data.",".implode(",",$arrlist);
			$list = implode(",",array_filter(array_unique(explode(",",$list))));
			$key_name = $arr['key_name'];
			$updateq="Update user_matching_binaryabtree set $key_name='$list' where user_id='$user_id'";
			mysqli_query($con,$updateq);
			$arr = array("recall"=>1);
		} else {
			$arr = array("recall"=>0);
			
		} 
	
	}
	return $arr;
	
}
?>