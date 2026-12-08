<?php 
include_once("../../connection.php");

try {
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 
	
	
	$user_id = $_POST['user_id'];  
	$active_user_id = $_POST['active_user_id'];  
	$transation_number = $_POST['transation_number'];
	$total_amount = $_POST['total_amount'];
	$total_amountdoller = $total_amount*10;
	$comment = $_POST['comment']; 
	
	$request_type = $_POST['request_type']; 
	$package_type = $_POST['package_type']; 
	$fund_type = $_POST['fund_type']; 
	$user_panscreenshot="0";
	$r_date = date("Y-m-d H:i:s");
	
	$image_name = time().'.png';
    $year = date("Y");
	$month = date("m");
	
	$deposite_time = date('Y-m-d H:i:s');   
	if($total_amount < 50){
		//throw new Exception("Required Deposite amount 50 USDT");
	}
	if(empty($deposite_time)){
		throw new Exception("Deposite Time Required");
	}
	$data_active_id=query_fetch_data($con,"Select user_id,user_paid from users where user_id='$user_id'");
	if(!$data_active_id){
		throw new Exception("Invalid Active User ID");
	}
	$user_paid = $data_active_id[0]['user_paid'];
	$active_user_id = $data_active_id[0]['user_id'];
	
	if($package_type=="account_activation") {
		/* if($user_paid==1){
			throw new Exception("ID Already Active");
		} */
	}
	
	
	$check_hash=mysqli_num_rows(mysqli_query($con,"Select user_id from fund_request where  transation_number='$transation_number'"));
	if($check_hash){
		throw new Exception("Transation Number already exists");
	}
	
	if($_FILES['trasation_photo']['error']==0){
		$user_panscreenshot = upload($_FILES['trasation_photo'],'fund',1);
		$trasation_photo = img_compressfunction($user_panscreenshot,'fund');

		$q="Insert into fund_request set user_id='$user_id',transation_number='$transation_number',trasation_photo='$trasation_photo',total_amount='$total_amount',total_amountdoller='$total_amountdoller',comment='$comment',r_date='$r_date',active_user_id='$active_user_id',deposite_time='$deposite_time',request_type='$request_type',package_type='$package_type',fund_type='$fund_type',website_role='".website_role."'";
		mysqli_query($con,$q);
	
		$arr = array("error"=>0,"message"=>"Request successfully sent");
		
		
	} else {
		throw new Exception("Screenshot is Required");
	}
	
} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>