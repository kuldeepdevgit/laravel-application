<?php 
include_once("../../connection.php");
function update_position($con,$data_id,$position,$key_name){
	if($position){
		if($data_id) {
		echo $command ="update system_setting set $key_name='$position' where id='$data_id' and website_role='".website_role."'";
		mysqli_query($con,$command);
		}
	}
}
function update_list_section_data($con,$value_one,$key_name,$data_id){
	if($data_id) {
		$sql="update system_setting set value_one='$value_one' where key_name='$key_name' and id='$data_id'";
		} else {
		$sql="Insert into system_setting set value_one='$value_one',key_name='$key_name',website_role='".website_role."'";
	}
	
	mysqli_query($con,$sql);
}
function update_content_section_data($con,$value_one,$key_name){
	$checknum = mysqli_num_rows(mysqli_query($con,"SELECT key_name FROM system_setting WHERE key_name='$key_name' and website_role='".website_role."'"));
	if(empty($checknum)){
			$sql="Insert into system_setting set value_one='$value_one',key_name='$key_name',website_role='".website_role."'";
	} else {
			$sql="update system_setting set value_one='$value_one' where key_name='$key_name' and website_role='".website_role."'";	
	}
	//echo $sql;
	mysqli_query($con,$sql);
}
try {
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 
	$data = $_POST; 
	$key_name = $_POST['key_name']; 
	$data_id = $_POST['data_id']; 
	$action_type = $_POST['action_type']; 
	$position = $_POST['position']; 
	$income_type = $_POST['income_type']; 
	if($_FILES){
		$counter=1;
		foreach($_FILES as $key=>$img){
			if($_FILES[$key]['error']==0){
				$data[$key] = upload($_FILES[$key],'logo',$counter);
				delete_img($_POST[$key."_old"]);
				$counter++;
			} else {
				$data[$key] = $_POST[$key."_old"];
			} 
		}
	}
	$value_one = urlencode(json_encode($data));
	
	
	if($action_type=="list") {
		
		update_list_section_data($con,$value_one,$key_name,$data_id);
	} else {
		
		update_content_section_data($con,$value_one,$key_name);
	}
	
	update_position($con,$data_id,$position,'position');
	update_position($con,$data_id,$income_type,'value_two');
	
	header("location:/admin/setting/section/$key_name");
	exit();
} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>