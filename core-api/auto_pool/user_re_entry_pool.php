<?php 
function user_re_entry_pool_2($con,$pool){
	
$upgrade_date = date('Y-m-d H:i:s');	

if($pool==1){
	$required_help=4;
	$key_rentry = "pool_2_rentry";
	$total_rebirth = 1;
} else if($pool==2){
	$required_help=8;
	$key_rentry = "pool_2_rentry";
	$total_rebirth = 4;
} else if($pool==3){
	$required_help=10;
	$key_rentry = "pool_3_rentry";
	$total_rebirth = 8;
	
}else if($pool==4){
	$required_help=10;
	$key_rentry = "pool_3_rentry";
	$total_rebirth = 24;
	
}else if($pool==4){
	$required_help=10;
	$key_rentry = "pool_3_rentry";
	$total_rebirth = 36;
	
}
echo "<br/>";
$sql="SELECT a.user_id,COUNT(a.user_id) as  total_help,b.user_id as upgrade_id FROM auto_pool_user_tree a left JOIN upgrade_package b on b.id=a.user_id WHERE a.pool='$pool' and a.tree_point!='0' and a.$key_rentry='0' GROUP by user_id HAVING total_help>=$required_help order by a.user_id ASC limit 1"; 


echo $sql;
$sql_data=query_fetch_data($con,$sql);
if($sql_data){
	for($i=0;$i<count($sql_data);$i++){
		
		$user_id = $sql_data[$i]['user_id'];
		$upgrade_id = $sql_data[$i]['upgrade_id'];
		
		$sql="Update auto_pool_user_tree set $key_rentry='1' where user_id='$user_id'";
		$update_command=mysqli_query($con,$sql);
		
		if($update_command){
				for($i=1;$i<=$total_rebirth;$i++){
					mysqli_query($con,"Insert into upgrade_package set user_id='$upgrade_id',re_entry='1',pool='1',upgrade_date='$upgrade_date'");
				
				}
			} 	
		}
	}
}
user_re_entry_pool_2($con,1);
user_re_entry_pool_2($con,2);
user_re_entry_pool_2($con,3);
?>