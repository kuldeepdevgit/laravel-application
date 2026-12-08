<?php  
include_once("../../connection.php");
$setting = get_systemcontent($con,'setting');
$setting = section_decode($setting[0]['value_one']);
$currency = $setting->currency ? $setting->currency : '$';
if(website_role!="sparrowshine"){
	$path = $_SERVER['DOCUMENT_ROOT']."/api/".website_role."/ewallet.php";
	include_once($path);
	exit();
}


if($_POST){
	$user_id = $_POST['user_id'];
	$user_name = $_POST['user_name'];
	if($_POST['action_from']=="admin") {
		
		$data = query_fetch_data($con,"Select user_id from users where user_name='$user_name'");
		$user_id = $data[0]['user_id'];
	}
	$data = query_fetch_data($con,"Select user_id from users where user_name='$user_name'");
	$user_id = $data[0]['user_id'];
	if($user_id){
		
		
		$total_product_order =0;
		$total_product_shipping_charge  =0;
		$total_downline_team=0;
		$active_downline_team=0;
		$total_fund_received=0;
		$total_fund_send=0;
		$total_level_income=0;
		$total_joining_paid=0;
		$total_income=0;
		$total_direct_income=0;
		$total_direct_member=0;
		$total_particiapte_income=0;
		$total_growth_income=0;
		$total_repurchase_income=0;
		$total_star_club_income=0;
		$total_consistency_income=0;
		$total_payable_amount=0;
		
		$total_product_franchise_order_product=0;
		
		$total_direct_member = mysqli_num_rows(mysqli_query($con,"SELECT user_id from users where sponsor_name='$user_name'"));
		
		
		$total_paid_member = mysqli_num_rows(mysqli_query($con,"SELECT user_id from users where sponsor_name='$user_name' and user_paid='1'"));
		
		//$total_downline_team = mysqli_num_rows(mysqli_query($con,"SELECT b.user_id FROM level_member a left JOIN users b on find_in_set(b.user_id,a.level_one) WHERE a.user_id='$user_id' and  a.level_one!='0'"));
		$total_downline_team = 0;
		
		
		
		//$active_downline_team = mysqli_num_rows(mysqli_query($con,"SELECT b.user_id FROM level_member a left JOIN users b on find_in_set(b.user_id,a.level_one) WHERE a.user_id='$user_id' and b.user_paid='1'"));
		$active_downline_team = 0;
		
	
		$total_direct_income = 0;
		
		$total_downline_team = get_income($con,"SELECT sum(total_countteam) as income FROM `level_member` WHERE user_id='$user_id' HAVING income  > 0;");
		$active_downline_team = get_income($con,"SELECT sum(total_paidteam) as income FROM `level_member` WHERE user_id='$user_id' HAVING income  > 0;");
		
		$total_reward_income = get_income($con,"SELECT sum(income) as income FROM `user_reward_list_achiever`  WHERE  user_id='$user_id' HAVING income>0");
		
		$total_cron_ab_income=get_income($con,"SELECT sum(income) as income FROM crown_ambassador_income WHERE user_id='$user_id' HAVING income>0");
		$total_cron_sab_income=get_income($con,"SELECT sum(sponsor_income) as income FROM crown_ambassador_income WHERE sponsor_id='$user_id' HAVING income>0");
		
		$total_matching_income = get_income($con,"SELECT sum(total_income) as income FROM user_matching_daily_closing WHERE user_id='$user_id' HAVING income>0");
		
		$self_roi_income = get_income($con,"SELECT sum(income) as income  FROM user_self_roi  WHERE user_id='$user_id' and p_status='1' HAVING income>0");
		
		$total_team = get_income($con,"SELECT sum(total_countteam) as income FROM level_member WHERE user_id='$user_id' HAVING income>0");
		
		$total_royalty_income = get_income($con,"SELECT sum(income) as income FROM user_participate_growth_history WHERE user_id='$user_id' HAVING income>0");
		
		//$total_level_income = get_income($con,"SELECT sum(total_income) as income FROM level_member   WHERE user_id='$user_id' HAVING income>0");
		$total_level_income = 0;
		
		$total_fund_fund_wallet = get_income($con,"SELECT sum(total_amount) as income FROM user_fund_transfer_wallet WHERE user_id='$user_id' and wallet='fund_to_fund_wallet' HAVING income>0");
		
		
		
		
		
		
		$sql_level_roi="SELECT sum(income) as income FROM level_income_roi  WHERE r_user_id='$user_id' and is_deleted='0' and income_status='0'"; 
		$total_level_roi_income = get_income($con,$sql_level_roi);
		
		
		
		
		$total_withdrawal = get_income($con,"SELECT sum(w_amount) as income FROM user_payout WHERE user_id='$user_id' and status!='2' HAVING income>0");
		
		$total_income_transfer_to_wallet = get_income($con,"SELECT sum(total_transfer) as income FROM `income_transfer_wallet_history` WHERE user_id='$user_id' and wallet_from='income_wallet_to_wallet' HAVING income > 0");
		
		
		
		$total_income_yet = $total_direct_income+$total_level_roi_income+$total_reward_income+$total_matching_income+$total_particiapte_income+$total_royalty_income+$self_roi_income+$total_cron_ab_income+$total_cron_sab_income;
		
		//$total_income_yet = $total_direct_income;
		
$total_fund_from_admin_income = get_income($con,"SELECT sum(credit-debit) as income FROM user_fund_list WHERE user_id='$user_id' and wallet='1'");
		
		
		$total_withdrawal_yet = $total_withdrawal; 
		$total_avaible_balance = $total_income_yet-$total_withdrawal_yet-$total_product_order-$total_product_shipping_charge-$total_income_transfer_to_wallet;
		
		$total_avaible_balance = $total_avaible_balance+$total_fund_from_admin_income;
		
$total_fund_from_admin = get_income($con,"SELECT sum(credit-debit) as income FROM user_fund_list WHERE user_id='$user_id' and wallet='0'");



$total_fund_from_order = get_income($con,"SELECT sum(product_bv)  as income FROM `order_list`  WHERE  user_id='$user_id' and wallet_type!='fran_stock_in_wallet' HAVING income>0");


		
		$total_fund_from_admin_productwallet = get_income($con,"SELECT sum(credit-debit) as income FROM user_fund_list WHERE user_id='$user_id' and wallet='2'");
		
		
		$totalidupgrade = get_income($con,"SELECT sum(upgrade_amount) as income FROM upgrade_package WHERE login_id='$user_id' HAVING income>0");
		
		$total_fund_received = get_income($con,"SELECT sum(transfer_amount) as income FROM transfer_amount_master WHERE transfer_to='$user_id' and wallet_type='fund_wallet'  HAVING income>0");
		
		
		$total_fund_send= get_income($con,"SELECT SUM(transfer_amount) as income FROM transfer_amount_master WHERE transfer_user='$user_id' and wallet_type='fund_wallet' HAVING income>0");
		
		
$total_product_order = get_income($con,"SELECT sum(product_price) as income FROM order_list WHERE user_id='$user_id' and order_wallet='fund_wallet' and wallet_type!='fran_stock_in_wallet' HAVING income>0");
		
$total_product_order_product = get_income($con,"SELECT sum(product_price)+sum(product_price*tax/100) as income FROM order_list WHERE user_id='$user_id' and order_wallet='product_wallet' and wallet_type!='fran_stock_in_wallet' HAVING income>0");
		
$total_product_franchise_order_product = get_income($con,"SELECT sum(product_price) as income FROM order_list WHERE franchise_user_id='$user_id' and order_wallet='fund_wallet_franchise' and wallet_type!='fran_stock_in_wallet' HAVING income>0");
		
$total_fund_income_to_fund = get_income($con,"SELECT sum(fund) as income FROM income_transfer_wallet_history WHERE user_id='$user_id' and wallet_type='fund_wallet' and wallet_from='income_wallet_to_wallet' HAVING income> 0");		
$total_fund_income_to_electronic_wallet = get_income($con,"SELECT sum(fund) as income FROM income_transfer_wallet_history WHERE user_id='$user_id' and wallet_type='electronic_wallet' and wallet_from='income_wallet_to_wallet' HAVING income> 0");		
$total_fund_income_to_health_wallet = get_income($con,"SELECT sum(fund) as income FROM income_transfer_wallet_history WHERE user_id='$user_id' and wallet_type='health_wallet' and wallet_from='income_wallet_to_wallet' HAVING income> 0");

		
		
$fund_wallet=$total_fund_income_to_fund+$total_fund_from_admin+$total_fund_from_order+$total_fund_received-$total_fund_send-$totalidupgrade-$total_product_order-$total_fund_fund_wallet;
		
		
$product_wallet = 	$total_fund_from_admin_productwallet+$total_fund_fund_wallet-$total_product_order_product-$total_product_franchise_order_product;	
		
		$checkdwl=mysqli_query($con,"Select user_id from user_wallet where user_id='$user_id'");
		if(mysqli_num_rows($checkdwl)>0){
			$walletq="Update user_wallet set user_balance='$total_avaible_balance',product_wallet='$product_wallet' where user_id='$user_id'";
		} else {
			$walletq="Insert into user_wallet set user_id='$user_id',user_balance='$total_avaible_balance',fund_wallet='$fund_wallet',product_wallet='$product_wallet'";
		} 
		mysqli_query($con,$walletq);

$total_payable_amount = my_limit($con,$user_id);

//$my_total_income_yet = my_total_income_yet($con,$user_id);
$my_total_income_yet = $total_income_yet;
$pending_payable_amount  = $total_payable_amount-$my_total_income_yet;

$limit_cross = 0;
if($pending_payable_amount<0) {
	$limit_cross = 1;
}

mysqli_query($con,"Update user_wallet set limit_cross='$limit_cross' where user_id='$user_id'");


$total_fund_from_admin_health_wallet =get_income($con,"SELECT sum(credit-debit) as income FROM user_fund_list WHERE user_id='$user_id' and wallet='4'");

$total_fund_received_health_wallet = get_income($con,"SELECT sum(transfer_amount) as income FROM transfer_amount_master WHERE transfer_to='$user_id' and wallet_type='health_wallet'  HAVING income>0");

$total_fund_send_health_wallet= get_income($con,"SELECT SUM(transfer_amount) as income FROM transfer_amount_master WHERE transfer_user='$user_id' and wallet_type='health_wallet' HAVING income>0");

$total_product_order_health_wallet = get_income($con,"SELECT sum(product_price) as income FROM order_list WHERE user_id='$user_id' and order_wallet='fund_wallet_franchise' and wallet_type='health_wallet' and wallet_type!='fran_stock_in_wallet' HAVING income>0");

$health_wallet =$total_fund_from_admin_health_wallet+$total_fund_received_health_wallet+$total_fund_income_to_health_wallet-$total_fund_send_health_wallet-$total_product_order_health_wallet;


$total_fund_from_admin_electronic_wallet = get_income($con,"SELECT sum(credit-debit) as income FROM user_fund_list WHERE user_id='$user_id' and wallet='5'");

$total_fund_received_electronic_wallet = get_income($con,"SELECT sum(transfer_amount) as income FROM transfer_amount_master WHERE transfer_to='$user_id' and wallet_type='electronic_wallet'  HAVING income>0");

$total_fund_send_electronic_wallet= get_income($con,"SELECT SUM(transfer_amount) as income FROM transfer_amount_master WHERE transfer_user='$user_id' and wallet_type='electronic_wallet' HAVING income>0");

$total_product_order_electronic_wallet = get_income($con,"SELECT sum(product_price) as income FROM order_list WHERE user_id='$user_id' and order_wallet='fund_wallet_franchise' and wallet_type='electronic_wallet' and wallet_type!='fran_stock_in_wallet' HAVING income>0");

$electronic_wallet =$total_fund_from_admin_electronic_wallet+$total_fund_received_electronic_wallet-$total_fund_send_electronic_wallet-$total_product_order_electronic_wallet;





$total_fund_from_repurchase_wallet = get_income($con,"SELECT sum(credit-debit) as income FROM user_fund_list WHERE user_id='$user_id' and wallet='7'");

$total_fund_from_admin_franchise = get_income($con,"SELECT sum(credit-debit) as income FROM user_fund_list WHERE user_id='$user_id' and wallet='6'");
$total_stock_order_in =  get_income($con,"SELECT sum(product_bv)  as income FROM order_list  WHERE  user_id='$user_id' and wallet_type='fran_stock_in_wallet' HAVING income>0");
$total_stock_avaible_balance = $total_fund_from_admin_franchise-$total_stock_order_in;




		 
		
$total_crypto_wallet = get_income($con,"SELECT sum(grand_deposite/90) as income FROM `user_payout` WHERE user_id='$user_id' and wallet_deposite='crypto_wallet' and status='1' HAVING income> 0");	

$total_fund_to_income_crypto = get_income($con,"SELECT sum(fund/90) as income FROM `income_transfer_wallet_history` WHERE user_id='$user_id' and wallet_type='crypto_wallet' HAVING income > 0");

$total_crypto_wallet_withdrawal = get_income($con,"SELECT sum(wamount) as income FROM `game_crypto_payout` WHERE user_id='$user_id' and wallet_deposite='crypto_wallet' and status!='2'  HAVING income> 0");	
	
$total_crypto_wallet = 	$total_crypto_wallet + $total_fund_to_income_crypto - $total_crypto_wallet_withdrawal;
	
$total_game_wallet = get_income($con,"SELECT sum(grand_deposite) as income FROM `user_payout` WHERE user_id='$user_id' and wallet_deposite='game_wallet' and status='1' HAVING income> 0");	

$total_fund_to_income_game = get_income($con,"SELECT sum(fund) as income FROM `income_transfer_wallet_history` WHERE user_id='$user_id' and wallet_type='game_wallet' HAVING income > 0");

$total_game_wallet_withdrawal = get_income($con,"SELECT sum(wamount) as income FROM `game_crypto_payout` WHERE user_id='$user_id' and wallet_deposite='game_wallet' and status!='2' HAVING income> 0");	
		
$total_game_wallet = 	$total_game_wallet + $total_fund_to_income_game - $total_game_wallet_withdrawal;


$total_repurchase_fund_transfer_to_wallet = get_income($con,"SELECT sum(fund) as income FROM `income_transfer_wallet_history` WHERE user_id='$user_id' and wallet_from='repurchase_wallet_to_wallet' HAVING income > 0");


$total_fund_from_repurchase_wallet = $total_fund_from_repurchase_wallet-$total_repurchase_fund_transfer_to_wallet; 

$repurchase_wallet_to_fund_wallet =  get_income($con,"SELECT sum(fund) as income FROM `income_transfer_wallet_history` WHERE user_id='$user_id' and wallet_from='repurchase_wallet_to_wallet' and wallet_type='fund_wallet' HAVING income > 0");
$repurchase_wallet_to_health_wallet =  get_income($con,"SELECT sum(fund) as income FROM `income_transfer_wallet_history` WHERE user_id='$user_id' and wallet_from='repurchase_wallet_to_wallet' and wallet_type='health_wallet' HAVING income > 0");

$repurchase_wallet_to_electronic_wallet =  get_income($con,"SELECT sum(fund) as income FROM `income_transfer_wallet_history` WHERE user_id='$user_id' and wallet_from='repurchase_wallet_to_wallet' and wallet_type='electronic_wallet' HAVING income > 0");

$health_wallet = $health_wallet+$repurchase_wallet_to_health_wallet;
$electronic_wallet = $electronic_wallet+$repurchase_wallet_to_electronic_wallet+$total_fund_income_to_electronic_wallet;
$fund_wallet = $fund_wallet+$repurchase_wallet_to_fund_wallet;

mysqli_query($con,"Update user_wallet set health_wallet='$health_wallet',electronic_wallet='$electronic_wallet',fran_stock_in_wallet='$total_stock_avaible_balance',total_crypto_wallet='$total_crypto_wallet',total_game_wallet='$total_game_wallet',total_repurchase_wallet='$total_fund_from_repurchase_wallet',fund_wallet='$fund_wallet',pending_payable_amount='$pending_payable_amount' where user_id='$user_id'");



		
		$arr = array(
					"total_direct_member"=>$total_direct_member,
					"total_paid_member"=>$total_paid_member,
					"total_team"=>$total_team,
					"self_roi_income"=>number_format($self_roi_income,2),
					"repurchase_wallet_to_fund_wallet"=>number_format($repurchase_wallet_to_fund_wallet,2),
					"repurchase_wallet_to_health_wallet"=>number_format($repurchase_wallet_to_health_wallet,2),
					"repurchase_wallet_to_electronic_wallet"=>number_format($repurchase_wallet_to_electronic_wallet,2),
					"total_direct_income"=>$total_direct_income,
					"total_level_roi_income"=>number_format($total_level_roi_income,2),
					"total_product_shipping_charge"=>$total_product_shipping_charge,
					"total_avaible_balance"=>number_format($total_avaible_balance,2),
					"total_withdrawal"=>number_format($total_withdrawal,2),
					"total_level_income"=>number_format($total_level_income,2),
					"total_income_yet"=>number_format($total_income_yet,2),
					"total_reward_income"=>number_format($total_reward_income,2),
					"total_matching_income"=>number_format($total_matching_income,2),
					"total_royalty_income"=>number_format($total_royalty_income,2),
					"total_growth_income"=>number_format($total_growth_income,2),
					"totalidupgrade"=>number_format($totalidupgrade,2),
					"total_fund_received"=>number_format($total_fund_received,2),
					"total_fund_send"=>number_format($total_fund_send,2),
					"total_fund_from_admin"=>number_format($total_fund_from_admin,2),
					"total_fund_from_admin_productwallet"=>number_format($total_fund_from_admin_productwallet,2),
					"total_product_order"=>number_format($total_product_order,2),
					"fund_wallet"=>number_format($fund_wallet,2),
					"total_downline_team"=>number_format($total_downline_team),
					"active_downline_team"=>number_format($active_downline_team),
					"total_payable_amount"=>number_format($total_payable_amount),
					"total_fund_fund_wallet"=>number_format($total_fund_fund_wallet),
					"total_product_order_product"=>number_format($total_product_order_product,2),
					"product_wallet"=>number_format($product_wallet),
					"pending_payable_amount"=>number_format($pending_payable_amount),
					"total_product_franchise_order_product"=>number_format($total_product_franchise_order_product),
					"total_fund_from_admin_health_wallet"=>number_format($total_fund_from_admin_health_wallet),
					"total_fund_received_health_wallet"=>number_format($total_fund_received_health_wallet),
					"total_fund_send_health_wallet"=>number_format($total_fund_send_health_wallet),
					"total_product_order_health_wallet"=>number_format($total_product_order_health_wallet),
					"health_wallet"=>number_format($health_wallet),
					"total_fund_from_admin_electronic_wallet"=>number_format($total_fund_from_admin_electronic_wallet),
					"total_fund_received_electronic_wallet"=>number_format($total_fund_received_electronic_wallet),
					"total_fund_send_electronic_wallet"=>number_format($total_fund_send_electronic_wallet),
					"total_product_order_electronic_wallet"=>number_format($total_product_order_electronic_wallet),
					"electronic_wallet"=>number_format($electronic_wallet),
					"total_fund_from_order"=>number_format($total_fund_from_order),
					"total_crypto_wallet"=>number_format($total_crypto_wallet,2),
					"total_game_wallet"=>number_format($total_game_wallet,2),
					"total_fund_income_to_fund"=>number_format($total_fund_income_to_fund,2),
					"total_income_transfer_to_wallet"=>number_format($total_income_transfer_to_wallet,2),
					"total_fund_to_income_crypto"=>number_format($total_fund_to_income_crypto,2),
					"total_fund_to_income_game"=>number_format($total_fund_to_income_game,2),
					"total_fund_from_repurchase_wallet"=>number_format($total_fund_from_repurchase_wallet,2),
					"total_fund_income_to_electronic_wallet"=>number_format($total_fund_income_to_electronic_wallet,2),
					"total_fund_income_to_health_wallet"=>number_format($total_fund_income_to_health_wallet,2),
					"total_fund_from_admin_income"=>number_format($total_fund_from_admin_income,2),
					"total_cron_ab_income"=>number_format($total_cron_ab_income,2),
					"total_cron_sab_income"=>number_format($total_cron_sab_income,2),
					"total_fund_from_admin_franchise"=>$total_fund_from_admin_franchise,
					"total_stock_order_in"=>$total_stock_order_in,
					"total_stock_avaible_balance"=>$total_stock_avaible_balance
					);
		echo json_encode($arr);
	}
}
?>