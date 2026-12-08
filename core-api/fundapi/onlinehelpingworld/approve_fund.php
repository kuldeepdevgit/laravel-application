<?php 
if($user_info) {
	
	try {
		
		$user_id = $upgrade_id = $user_info[0]['user_id'];
		$user_paid = $user_info[0]['user_paid'];
		$upgrade_date = date("Y-m-d H:i:s");
		$upgrade_amount = 65;
		
		$sql_update="Update fund_request set req_status='$req_status',update_comment='$update_comment',update_date='$update_date' where id='$action_id'";
		mysqli_query($con,$sql_update);
			
		if($req_status==2){
			
			$arr  = array("error"=>"0","message"=>"Request Successfully Done");
			
		} else {
			
			if($user_paid==1) {
				throw new Exception("ID Already Active");
			}
			
			 
			
			mysqli_query($con,"Update users set user_paid='1',activation_date='$upgrade_date' where user_id='$upgrade_id' and user_paid='2'");
			
			
			$sql_update="Insert into upgrade_package set login_id='$upgrade_id',user_id='$upgrade_id',upgrade_date='$upgrade_date',upgrade_amount='$upgrade_amount',website_role='".website_role."',roi_status='1'";
			mysqli_query($con,$sql_update); 
		
			
			$arr  = array("error"=>"0","message"=>"User ID successfully Actived");
		}
	
	} catch(Exception $e) {
		
		$arr = array("error"=>1,"message"=>$e->getMessage());
		
	}
}

echo json_encode($arr);
exit();
?>