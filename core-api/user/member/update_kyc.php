<?php 
include_once("../../../connection.php");
try {

	if(!$_POST){
		throw new Exception("Invalid Method");
	} 
	if(!$_POST['user_id']){
		throw new Exception("User Id missing");
	}
	
	$user_id = $_POST['user_id'];
	$user_pancardnumber = $_POST['user_pancardnumber'];
	$user_adharnumcard = $_POST['user_adharnumcard'];
	
	if($_FILES['user_panscreenshot']['error']==0){
		$user_panscreenshot = upload($_FILES['user_panscreenshot'],'kyc','1');
		delete_img($_POST['user_panscreenshot_old']);
	} else {
		$user_panscreenshot = $_POST['user_panscreenshot_old'];
	}
	
	if($_FILES['user_aadharscreenshot']['error']==0){
		$user_aadharscreenshot = upload($_FILES['user_aadharscreenshot'],'kyc','2');
		delete_img($_POST['user_aadharscreenshot_old']);
	} else {
		$user_aadharscreenshot = $_POST['user_aadharscreenshot_old'];
	}
	
	if($_FILES['cancelled_cheque']['error']==0){
		$cancelled_cheque = upload($_FILES['cancelled_cheque'],'kyc','3');
		delete_img($_POST['cancelled_cheque_old']);
	} else {
		$cancelled_cheque = $_POST['cancelled_cheque_old'];
	}
	
	$sql="Update user_kyc set user_pancardnumber='$user_pancardnumber',user_panscreenshot='$user_panscreenshot',user_adharnumcard='$user_adharnumcard',user_aadharscreenshot='$user_aadharscreenshot',cancelled_cheque='$cancelled_cheque' where user_id='$user_id'";
	$command = mysqli_query($con,$sql);
	if($command){
		$arr = array("error"=>0,"message"=>"Profile Succesfully Update");
	} else {
		throw new Exception("Something went wrong");
	}
	 
	$arr = array("error"=>0,"message"=>"KYC Succesfully Update");
} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>