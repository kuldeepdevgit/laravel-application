<?php 
function insert_data($con,$data){
	if($data){
		$up_id = $data['tree_id'];
		$pay_user_id = $data['user_id'];
		$pool = $data['pool'];
		$re_entry = $data['re_entry'];
		$sponsor_name = getsponsorid($con,$data['sponsor_name']);
		if($sponsor_name){
			echo "<pre>";
			print_r($data);
			echo "</pre>";
			$update_date=date('Y-m-d H:i:s');
			$income="500";
			if($re_entry==0){
				
				$sql_insert=mysqli_query($con,"Insert into user_direct_income set user_id='$sponsor_name',pay_user_id='$pay_user_id',up_id='$up_id',update_date='$update_date',income='$income',pool='$pool'");
				if($sql_insert){
					mysqli_query($con,"Update auto_pool_user_tree set direct_income='1' where id='$up_id'");
				}
			} else {
				
				$sql_insert=mysqli_query($con,"Insert into user_direct_income set user_id='$pay_user_id',pay_user_id='$pay_user_id',up_id='$up_id',update_date='$update_date',income='$income',pool='$pool',income_type='1'");
				if($sql_insert){
					mysqli_query($con,"Update auto_pool_user_tree set direct_income='1' where id='$up_id'");
				}
			}
		}
	} 
}
function update_direct_income($con,$pool){
	$sql="SELECT a.id as tree_id,b.user_id,c.sponsor_name,a.pool,b.re_entry FROM auto_pool_user_tree a left JOIN upgrade_package b on a.user_id=b.id left JOIN users c on c.user_id=b.user_id WHERE a.pool='$pool' and a.position='1' and a.tree_point!='0' and a.direct_income='0' and b.user_id!='1' order by a.id ASC";
	$data = query_fetch_data($con,$sql);
	if($data){
		for($i=0;$i<count($data);$i++){
			insert_data($con,$data[$i]);
	
		}
	}	
}
function update_direct_income_level_3($con,$pool){
	$pool_check = $pool+1;
	echo $sql="SELECT a.id,a.re_entry,a.upgrade_date,b.user_id,b.full_name,c.user_id as sponsor_id FROM upgrade_package a left JOIN users b on b.user_id=a.user_id left JOIN users c on c.user_name=b.sponsor_name WHERE a.pool=4 and a.update_direct_income='0' order by a.id ASC limit 1";
	$data = query_fetch_data($con,$sql);
	if($data){
		
		echo "<pre>";
		print_r($data);
		echo "</pre>";
		$sponsor_name =$data[0]['sponsor_id']; 
		$pay_user_id =$data[0]['user_id']; 
		$up_id =$data[0]['id']; 
		$update_date =$data[0]['upgrade_date']; 
		$re_entry =$data[0]['re_entry']; 
		$income = 500;
		
		if($re_entry==0){
			
			$sql_insert=mysqli_query($con,"Insert into user_direct_income set user_id='$sponsor_name',pay_user_id='$pay_user_id',up_id='$up_id',update_date='$update_date',income='$income',pool='$pool'");
			if($sql_insert){
				mysqli_query($con,"Update upgrade_package set update_direct_income='1' where id='$up_id'");
			}
			
		}
		
		
	}
}
update_direct_income_level_3($con,3);
update_direct_income($con,2);
?>