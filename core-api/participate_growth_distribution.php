<?php 
include_once("../connection.php");
function distribution($con,$data,$total_bv,$income_type,$month){
	
	
		$income = $total_bv/count($data);
		for($i=0;$i<count($data);$i++){
			
			$user_id = $data[$i]['user_id'];
			echo $sql_insert="Insert into user_participate_growth_history set user_id='$user_id',income_type='$income_type',income='$income',month='$month'";
			mysqli_query($con,$sql_insert);
		}
	
	echo "<pre>";
	print_r($data);
	echo "</pre>";
}
function get_total_pbv($con){
	
	if($_POST){
		
		$month = $_POST['month'];
		mysqli_query($con,"DELETE FROM user_participate_growth_history  WHERE month='$month'");
		
	} else {
		$month = date('Y-m-d');
		$month = date('Y-m-d', strtotime('-1 day', strtotime($month)));
	}
	
	$month_start = $month." 00:00:00";
	$month_end = $month." 23:59:59";
	
	
	$sql="SELECT sum(upgrade_amount) as total_pbv FROM upgrade_package WHERE upgrade_date BETWEEN '$month_start' and '$month_end'";
	$data=query_fetch_data($con,$sql);
	$total_pbv = $data[0]['total_pbv'];
	
	return array("month"=>$month,"total_pbv"=>$total_pbv);
}
function participate_growth_distribution($con){
	
	$data = get_total_pbv($con);
	$month=$data['month'];
	$total_participate=$data['total_pbv']*5/100;
	$total_growth=$data['total_pbv']*15/100;
	
	$check_already=mysqli_num_rows(mysqli_query($con,"Select id from user_participate_growth_history where month='$month'"));
	if(empty($check_already)){
		$data_sql=query_fetch_data($con,"SELECT user_id FROM users WHERE user_rank='1'");
		distribution($con,$data_sql,$total_participate,0,$month);
	}
	
	
	
	
	
	//$data_sql2=query_fetch_data($con,"SELECT user_id FROM user_participate_growth WHERE user_type='1' order by id ASC");
	//distribution($con,$data_sql2,$total_growth,1,$month);
	
	echo "<pre>";
	print_r($data);
	echo "</pre>";
	
}
participate_growth_distribution($con);
?>