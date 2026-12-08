<?php 
include_once("../../connection.php");
try {
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 
	$value_one = $_POST['value_one'];
	$value_two = $_POST['value_two'];
	
	mysqli_query($con,"Update system_setting set value_one='$value_one',value_two='$value_two' where key_name='payout_setting'");
	header("location:/admin/setting/payout_setting");
	
} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>