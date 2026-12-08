<?php 
include_once("../../connection.php");
try {
	if(!$_POST){throw new Exception("Invalid Method");}
	
	$pay_user_id = trim($_POST['transfer_to']);
	$login_id = trim($_POST['login_id']);
	$transfer_amount = trim($_POST['transfer_amount']);
	$transfer_date = date("Y-m-d H:i:s");

	if(!ctype_digit($transfer_amount)){
				throw new Exception("transfer amount should be numeric");
	}
	
	$check_usernamevalid=query_fetch_data($con,"Select user_id from users where user_name='$pay_user_id'");
	if(empty($check_usernamevalid)){
			throw new Exception("Invalid User Id");
	}
	$pay_user_id =$check_usernamevalid[0]['user_id'];
	if($pay_user_id==$login_id){
		throw new Exception("You can not send fund yourself");
	}
	

	$avilable_amount=mysqli_num_rows(mysqli_query($con,"SELECT id FROM user_wallet  WHERE user_balance>='$transfer_amount' and user_id='$login_id'"));
	if(empty($avilable_amount)){
		throw new Exception("Insufficient Funds");
	}
	$query_insert="Insert into user_fund_transfer_wallet set transfer_amount='$transfer_amount',login_id='$login_id',pay_user_id='$pay_user_id',transfer_date='$transfer_date'";
	$command = mysqli_query($con,$query_insert);
	if($command){
			$arr = array("error"=>"0","msg"=>"Successfully Transfer Fund");
		} else {
			throw new Exception("Something went wrong"); 
		}
	} catch(Exception $e) {
		
	$arr = array("error"=>"1","msg"=>$e->getMessage());
		  
}
echo json_encode($arr);	  
?>