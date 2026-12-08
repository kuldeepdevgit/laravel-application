<?php 
include_once("../../connection.php");
try {
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 
	
	$delete_id = $_POST['id'];
	$data = query_fetch_data($con,"SELECT id as up_id,user_id FROM order_list  WHERE id='$delete_id'  ORDER BY id DESC");
	if($data){
		$up_id = $data[0]['up_id'];
		$user_id = $data[0]['user_id'];
	
		
		$delete_query3="Delete from order_list WHERE id='$delete_id'";
		mysqli_query($con,$delete_query3);
		 
		
	}
	
	$arr  = array("error"=>"0","message"=>"ID successfully Upgrade");

} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>