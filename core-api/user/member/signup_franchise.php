<?php 
include_once("../../../connection.php");
try {
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 
	$user_id = $_POST['user_id'];
	if(!$user_id){
		throw new Exception("User Id is  Required");
	}
	
	$sponsor_name = $_POST['sponsor_name'];
	$full_name = $_POST['full_name'];
	$password = $_POST['password'];
	$phone_number = $_POST['phone_number'];
	$email_id = $_POST['email_id'];
	$address = $_POST['address'];
	
	
	
	$check_user_id=mysqli_num_rows(mysqli_query($con,"Select id from franchise_member where user_id='$user_id'"));
	if($check_user_id){
		throw new Exception("User ID Already Exists");
	}
	$franchise_type=1;
	$franchise_status=1;
	$joining_date = date('Y-m-d H:i:s');
	
	$command_query = "Insert into franchise_member set sponsor_name='$sponsor_name',user_id='$user_id',password='$password',full_name='$full_name',email_id='$email_id',phone_number='$phone_number',franchise_type='$franchise_type',joining_date='$joining_date',franchise_status='$franchise_status',address='$address'";
	$command = mysqli_query($con,$command_query);
	if($command){
		$arr = array("error"=>0,"message"=>"Franchise member succesfully added");
	} else {
		throw new Exception("Something went wrong");
	}
	
} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>