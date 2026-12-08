<?php 
include_once("../../connection.php");
try {
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 

	 
	$name = $_POST['name'];
	$email = $_POST['email'];
	$subject = $_POST['subject'];
	$message = $_POST['message'];
	$contact_number = $_POST['contact_number'];
	$update_date = date('Y-m-d H:i:s');
	
	$sql="Insert into contact_us_list set name='$name',email='$email',contact_number='$contact_number',message='$message',update_date='$update_date'";
	
	$command = mysqli_query($con,$sql);
	if($command){
		$arr = array("error"=>0,"message"=>"Ticket Succesfully Update");
	} else {
		throw new Exception("Something went wrong");
	}
} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>