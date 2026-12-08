<?php 
include_once("../../../connection.php");
try {
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 
	if(!$_POST['user_id']){
		throw new Exception("User Id missing");
	}
	$user_info = array();
	$user_id = $_POST['user_id'];
	$start_from="bank_name,branch_name,account_name,account_number,ifsc_code,google_pay,phone_pay,pay_tm,tron_wallet_address,trc_20_wallet";
	$sql="Select $start_from from user_bankinfo where user_id='$user_id'";
	$data = query_fetch_data($con,$sql);
	if(!$data){
		mysqli_query($con,"Insert into user_bankinfo set user_id='$user_id',website_role='".website_role."'");
		echo json_encode(array("error"=>0,"message"=>"success","user_info"=>$user_info));
		exit();
	}
	
	$bank_name_show="";
	if($data['0']['bank_name']){
		$bank_name_show = $data['0']['bank_name'];
	}
	$branch_name_show="";
	if($data['0']['branch_name']){
		$branch_name_show = $data['0']['branch_name'];
	}
	$account_name_show="";
	if($data['0']['account_name']){
		$account_name_show = $data['0']['account_name'];
	}
	$account_number_show="";
	if($data['0']['account_number']){
		$account_number_show = $data['0']['account_number'];
	}
	$ifsc_code_show="";
	if($data['0']['ifsc_code']){
		$ifsc_code_show = $data['0']['ifsc_code'];
	}
	$google_pay_show="";
	if($data['0']['google_pay']){
		$google_pay_show = $data['0']['google_pay'];
	}
	$phone_pay_show="";
	if($data['0']['phone_pay']){
		$phone_pay_show = $data['0']['phone_pay'];
	}
	$pay_tm_show="";
	if($data['0']['pay_tm']){
		$pay_tm_show = $data['0']['pay_tm'];
	}
	$tron_wallet_address_show="";
	if($data['0']['tron_wallet_address']){
		$tron_wallet_address_show = $data['0']['tron_wallet_address'];
		
	}
	$trc_20_wallet = $data['0']['trc_20_wallet'];
	
	$user_info[] = array("key"=>"bank_name","value"=>$bank_name_show);
	$user_info[] = array("key"=>"branch_name","value"=>$branch_name_show);
	$user_info[] = array("key"=>"account_name","value"=>$account_name_show);
	$user_info[] = array("key"=>"account_number","value"=>$account_number_show);
	$user_info[] = array("key"=>"ifsc_code","value"=>$ifsc_code_show);
	$user_info[] = array("key"=>"google_pay","value"=>$google_pay_show);
	$user_info[] = array("key"=>"phone_pay","value"=>$phone_pay_show);
	$user_info[] = array("key"=>"pay_tm","value"=>$pay_tm_show);
	$user_info[] = array("key"=>"tron_wallet_address","value"=>$tron_wallet_address_show);
	$user_info[] = array("key"=>"trc_20_wallet","value"=>$trc_20_wallet);
	

	$arr = array("error"=>0,"message"=>"success","user_info"=>$user_info);
	
} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>