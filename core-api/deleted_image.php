<?php
include_once("../connection.php");
try {
	
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 
	
	$id = $_POST['id'];
	
	$data = query_fetch_data($con,"SELECT * FROM upload_img where id='$id'");
	if(!$data) {
		
		throw new Exception("Invalid Data");
		
	}
	delete_img($data[0]['img_url']);
	
	mysqli_query($con,"Delete from upload_img where id='$id'");
	

	
	
	$arr  = array("error"=>"0","message"=>"Image successfully Deleted");

} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>