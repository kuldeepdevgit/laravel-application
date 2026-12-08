<?php 
include_once("../../connection.php");
try {
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 
	
	$delete_id = $_POST['id'];
	$data = query_fetch_data($con,"SELECT id as up_id,user_id FROM upgrade_package  WHERE id='$delete_id'  ORDER BY id DESC");
	if($data){
		echo "<pre>";
		print_r($data);
		echo "</pre>";
		$up_id = $data[0]['up_id'];
		$user_id = $data[0]['user_id'];
		
		$delete_query2="Delete from user_self_roi WHERE user_id='$user_id' and up_id='$up_id'";
		mysqli_query($con,$delete_query2);
		
		$delete_query3="Delete from upgrade_package WHERE id='$delete_id'";
		mysqli_query($con,$delete_query3);
		 /**/
		/*
		$self_roi_command="SELECT id as transaction_id,p_status FROM user_self_roi WHERE up_id='$up_id' and p_status='1' and user_id='$user_id'";
		$data2 = query_fetch_data($con,$self_roi_command);
		if($data2) {
			 for($j=0;$j<count($data2);$j++) {
				
				$transaction_id = $data2[$j]['transaction_id'];
				
				$delete_query="Delete from level_income_roi WHERE transaction_id='$transaction_id'";
				mysqli_query($con,$delete_query);
				
			} 
			
			$delete_query2="Delete from user_self_roi WHERE user_id='$user_id'";
			mysqli_query($con,$delete_query2);
		}
		*/
		
	}
	
	$arr  = array("error"=>"0","message"=>"ID successfully Upgrade");

} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>