<?php 
include_once("../../connection.php");
try {
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 
	$value_two = $_POST['value_two'];
	$address_id = $_POST['address_id'];
	if($_FILES['logo']['error']==0){
	
		$data  = query_fetch_data($con,"Select value_one from system_setting where id='$address_id'");
		if($data){
			delete_img($data['0']['value_one']);
		}
		
		$value_one = upload($_FILES['logo'],'logo','1');
		$sql="Update system_setting set value_one='$value_one',value_two='$value_two' where id='$address_id'";
		$command = mysqli_query($con,$sql);
		if($command){
			$arr = array("error"=>0,"message"=>"Request Succesfully Update");
		} else {
			throw new Exception("Something went wrong");
		} 
		
	} else {
		$sql="Update system_setting set value_two='$value_two' where id='$address_id'";
		$command = mysqli_query($con,$sql);
	}
} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>