<?php 
function boosterincomedistribution($con){
	$data= query_fetch_data($con,"SELECT id FROM team_upgrade WHERE upgrade_type='1' and total_income='0' and admin_charge='0' ORDER BY id ASC limit 1");
	if($data){
		$user_id = $data[0]['id'];
		$checktotalmember=mysqli_num_rows(mysqli_query($con,"SELECT id FROM auto_pool_user_tree WHERE pool='0'  and tree_point!='0' and user_id='$user_id'"));
		if($checktotalmember==2){
			$income_date = date('Y-m-d H:i:s');
			mysqli_query($con,"Update team_upgrade set total_income='800',income_date='$income_date',admin_charge='200' where id='$user_id' and upgrade_type='1'");
			
		}
		
	}
}
function addboosterincome($con){
	$data=query_fetch_data($con,"SELECT id FROM team_upgrade WHERE addstatus='0'  and upgrade_type='1' ORDER BY `id` ASC limit 1");
	if($data){
		$user_id = $data[0]['id'];
		$pool = 0; 
		$tree_id = get_auto_pool($con,$pool);
		if($tree_id){
			
			mysqli_query($con,"Update auto_pool_user_tree set tree_point='$user_id' where id='$tree_id' and pool='$pool'");
			mysqli_query($con,"Update team_upgrade set addstatus='1' where id='$user_id'");
			
			for($i=1;$i<=2;$i++){
				mysqli_query($con,"Insert into auto_pool_user_tree set user_id='$user_id',position='$i',pool='$pool'");
			}
		}
	}
	boosterincomedistribution($con);
}
addboosterincome($con);
?>