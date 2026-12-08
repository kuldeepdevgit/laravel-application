<?php 
function insert_data22222($con,$data){
	if($data){
		echo "<pre>";
		print_r($data);
		echo "</pre>";
		$up_id = $data['tree_id'];
		$pay_user_id = $data['user_id'];
		$pool = $data['pool'];
		$sponsor_name = 1;
		if($sponsor_name){
			
			$update_date=date('Y-m-d H:i:s');
			$income="600";
			if($pool==3){
				$income="1800";
			}
			$sql_insert=mysqli_query($con,"Insert into user_send_to_admin_income set user_id='$sponsor_name',pay_user_id='$pay_user_id',up_id='$up_id',update_date='$update_date',income='$income',pool='$pool'");
			if($sql_insert){
				mysqli_query($con,"Update auto_pool_user_tree set direct_income='1' where id='$up_id'");
			}
		} 
	} 
}
function update_admin_income($con,$pool){
	
	/* if($pool==3) {
		$total_help="26";
	} else {
	
		$total_help="2";
	
	}
	$sql="SELECT a.id as tree_id,b.user_id,c.sponsor_name,a.pool,count(b.user_id) as total_help FROM auto_pool_user_tree a left JOIN upgrade_package b on a.user_id=b.id left JOIN users c on c.user_id=b.user_id WHERE a.pool='$pool' and a.tree_point!='0' and a.direct_income='0' and b.user_id!='1' GROUP by b.user_id  HAVING total_help>$total_help order by a.id ASC";
	
	$data = query_fetch_data($con,$sql);
	if($data){
		for($i=0;$i<count($data);$i++){
			insert_data22222($con,$data[$i]);

		}
	} */ 	
}

update_admin_income($con,2);
update_admin_income($con,3);
?>