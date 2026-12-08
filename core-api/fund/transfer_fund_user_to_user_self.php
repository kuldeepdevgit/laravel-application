<?php 
include_once("../../connection.php");
try {
	if(!$_POST){throw new Exception("Invalid Method");}
	
	$user_id = trim($_POST['user_id']);
	$transfer_amount = trim($_POST['transfer_amount']);
	$fund_type = trim($_POST['fund_type']);
	$transfer_date = date("Y-m-d H:i:s");
	
	if($transfer_amount<5000) {
		//throw new Exception("Minimum fund transfer 5000");
	}
	if(!ctype_digit($transfer_amount)){
				throw new Exception("transfer amount should be numeric");
	}
	
	$check_usernamevalid=query_fetch_data($con,"Select user_id,user_name from users where user_id='$user_id'");
	if(empty($check_usernamevalid)){
			throw new Exception("Invalid User Id");
	}
	$pay_user_id =$check_usernamevalid[0]['user_id'];
	$user_name =$check_usernamevalid[0]['user_name'];
	if($pay_user_id==$login_id){
		//throw new Exception("You can not send fund yourself");
	}
	
	$check_direct_member=mysqli_num_rows(mysqli_query($con,"Select user_id from users where sponsor_name='$user_name' and user_paid='1'"));
	if($check_direct_member<2){
		//throw new Exception("Required 2 Direct for Fund Transfer");
		
	}
	
	$sql_checkfund="SELECT id FROM user_wallet  WHERE user_balance>=$transfer_amount and user_id='$user_id'";
	$avilable_amount=mysqli_num_rows(mysqli_query($con,$sql_checkfund));
	if(empty($avilable_amount)){
		throw new Exception("Insufficient Funds");
	}
	
	$total_amount = $transfer_amount; 
	$admin_charge = $total_amount*3/100;
	$grand_amount = $total_amount - $admin_charge;
	$wallet = $_POST['wallet_key'];
	$query_insert="Insert into user_fund_transfer_wallet set grand_amount='$grand_amount',user_id='$user_id',transfer_date='$transfer_date',admin_charge='$admin_charge',total_amount='$total_amount',wallet='$wallet'";
	$command = mysqli_query($con,$query_insert);
	if($command){
			$arr = array("error"=>"0","message"=>"Successfully Transfer Fund");
		} else {
			throw new Exception("Something went wrong"); 
		}
	} catch(Exception $e) {
		
	$arr = array("error"=>"1","message"=>$e->getMessage());
		  
}
echo json_encode($arr);	  
?>