<?php 
/* include_once("../../../connection.php");
try {
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 
	if(!$_POST['user_id']){
		throw new Exception("User Id missing");
	}
	$user_id = $_POST['user_id'];
	$bank_name = $_POST['bank_name'];
	$branch_name = $_POST['branch_name'];
	$account_name = $_POST['account_name'];
	$account_number = $_POST['account_number'];
	$ifsc_code = $_POST['ifsc_code'];
	$google_pay = $_POST['google_pay'];
	$phone_pay = $_POST['phone_pay'];
	$pay_tm = $_POST['pay_tm'];
	$tron_wallet_address = $_POST['tron_wallet_address'];
	
	$sql="Update user_bankinfo set bank_name='$bank_name',branch_name='$branch_name',account_name='$account_name',account_number='$account_number',ifsc_code='$ifsc_code',google_pay='$google_pay',phone_pay='$phone_pay',pay_tm='$pay_tm',tron_wallet_address='$tron_wallet_address' where user_id='$user_id'";
	$command = mysqli_query($con,$sql);
	if($command){
		$arr = array("error"=>0,"message"=>"Update Wallet Succesfully ");
	} else {
		throw new Exception("Something went wrong");
	}
} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr); */
?>