<?php 
function count_my_direct_member($con,$user_id,$user_name){
	
	$count_mydirectsql="SELECT a.customer_id FROM stock_transfer_customer a left JOIN users b on a.customer_id=b.user_id WHERE b.sponsor_name='$user_name' and a.o_status=1 and a.order_type=0 and pbv!='0' order by a.customer_id ASC";
	$total_direct= mysqli_num_rows(mysqli_query($con,$count_mydirectsql));
	if($total_direct>=2){
		$user_type=1;
		mysqli_query($con,"Delete from user_participate_growth where user_id='$user_id' and user_type='0'");
	} else {
		$user_type=0;
	}
	
	$sql_check=mysqli_num_rows(mysqli_query($con,"SELECT user_id FROM user_participate_growth WHERE user_id='$user_id' and user_type='$user_type'"));
	if(empty($sql_check)){
		
		mysqli_query($con,"Insert into user_participate_growth set user_id='$user_id',user_type='$user_type'");
		
	}
	
}
?>