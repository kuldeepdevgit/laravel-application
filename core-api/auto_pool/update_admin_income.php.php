<?php 
function insert_data2($con,$data){
	echo "=======";
	if($data){
		
		$up_id = $data['tree_id'];
		$pay_user_id = $data['user_id'];
		$pool = $data['pool'];
		$sponsor_name = 1000;
		if($sponsor_name){
			
			$update_date=date('Y-m-d H:i:s');
			$income="100";
			echo $sql="Insert into user_send_to_admin_income set user_id='$sponsor_name',pay_user_id='$pay_user_id',up_id='$up_id',update_date='$update_date',income='$income',pool='$pool'";
			$sql_insert=mysqli_query($con,$sql);
			if($sql_insert){
				mysqli_query($con,"Update auto_pool_user_tree set direct_income='1' where id='$up_id'");
			}
		} 
	} 
}
function update_admin_income($con,$pool){
	echo $sql="SELECT a.id as tree_id,b.user_id,c.sponsor_name,a.pool FROM auto_pool_user_tree a left JOIN upgrade_package b on a.user_id=b.id left JOIN users c on c.user_id=b.user_id WHERE a.pool='$pool' and a.position='2' and a.tree_point!='0' and a.direct_income='0' and b.user_id!='1' order by a.id ASC";
	$data = query_fetch_data($con,$sql);
	if($data){
		for($i=0;$i<count($data);$i++){
			insert_data2($con,$data[$i]);

		}
	}	
}

update_admin_income($con,2);
?>