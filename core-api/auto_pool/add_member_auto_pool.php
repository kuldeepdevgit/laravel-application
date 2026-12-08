<?php 
Class AutoPool {
	
   public function __construct($con,$website_role) {
	 
		$this->addMemberAutoPool($con,'0',$website_role);
		$this->addMemberAutoPool($con,'1',$website_role);
		$this->addMemberAutoPool($con,'2',$website_role);
		$this->addMemberAutoPool($con,'3',$website_role);
		$this->addMemberAutoPool($con,'4',$website_role);
		$this->addMemberAutoPool($con,'5',$website_role);
		$this->addMemberAutoPool($con,'6',$website_role);
		$this->addMemberAutoPool($con,'7',$website_role);
		$this->addMemberAutoPool($con,'8',$website_role);
		
		$this->checkAutoPoolCompleted($con,'0',$website_role);
		$this->checkAutoPoolCompleted($con,'1',$website_role);
		$this->checkAutoPoolCompleted($con,'2',$website_role);
		$this->checkAutoPoolCompleted($con,'3',$website_role);
		$this->checkAutoPoolCompleted($con,'4',$website_role);
		$this->checkAutoPoolCompleted($con,'5',$website_role);
		$this->checkAutoPoolCompleted($con,'6',$website_role);
		$this->checkAutoPoolCompleted($con,'7',$website_role);
		
		
    }
	
	public function InsertDummyData($con) {
		
	}
	
	public function addMemberAutoPool($con,$pool,$website_role) {
		
		$sql="SELECT * FROM user_auto_pool_upgrade  WHERE pool='$pool' and auto_pool='0' and website_role='$website_role' order by id ASC limit 1";
		$data = query_fetch_data($con,$sql);
		
		if($data){
			$this->loopStartAutoPoolAddMember($con,$data);
		}
	}
	
	public function get_auto_pool($con,$pool,$website_role){
		$data = query_fetch_data($con,"SELECT id FROM auto_pool_user_tree WHERE tree_point='0' and pool='$pool' and website_role='$website_role' order by id ASC limit 1");
		return $data[0]['id'];
	}
	
	public function loopStartAutoPoolAddMember($con,$data) {
	
		for($i=0;$i<count($data);$i++){
			
			
			$up_id = $data[$i]['id'];
			$pool  = $data[$i]['pool'];
			$website_role  = $data[$i]['website_role'];
			$pool_count  = $data[$i]['pool_count'];
			$tree_id = $this->get_auto_pool($con,$pool,$website_role);
			if($tree_id){
				$this->addtree($con,$up_id,$tree_id,$pool,$website_role,$pool_count);
			}else {
				$this->insertPoolMember($con,$website_role,$up_id,$pool_count,$pool);
			} 			
		}
	}
	
	public function insertPoolMember($con,$website_role,$up_id,$pool_count,$pool){
		
		
		mysqli_query($con,"Update user_auto_pool_upgrade set auto_pool='1' where id='$up_id' and website_role='$website_role'");
		
		for($i=1;$i<=$pool_count;$i++){
			mysqli_query($con,"Insert into auto_pool_user_tree set user_id='$up_id',position='$i',pool='$pool',website_role='$website_role'");
		}
		
	}
	
	public function addtree($con,$up_id,$tree_id,$pool,$website_role,$pool_count){
	
		mysqli_query($con,"Update auto_pool_user_tree set tree_point='$up_id' where id='$tree_id' and pool='$pool' and website_role='$website_role'");
		
		$this->insertPoolMember($con,$website_role,$up_id,$pool_count,$pool);
		
		
	}
	public function UpdateIncomeAutoPool($con,$pool,$data) { 
		
		$income_setting = get_systemcontent($con,"auto_pool_income_setting");
		$income_setting = section_decode($income_setting[$pool-1]['value_one']); 
		if($income_setting) {
		
		$up_id  = $data[0]['id'];
		$user_id  = $data[0]['user_id'];
		$website_role  = $data[0]['website_role'];
		$next_pool = $pool+1;
		$upgrade_date = date('Y-m-d H:i:s');
		$count = mysqli_num_rows(mysqli_query($con,"SELECT id FROM auto_pool_user_tree  WHERE user_id='$up_id' and tree_point!='0' and pool='$pool'  ORDER BY `id` ASC"));
		if($count >= 2) {
			
			$admin = $income_setting->admin;
			$sponsor = $income_setting->sponsor;
			$profit = $income_setting->profit;
			$rebirth = $income_setting->rebirth;
			
			//echo "Update user_auto_pool_upgrade set  profit='$profit',admin='$admin',sponsor='$sponsor',rebirth='$rebirth' WHERE id='$up_id' and  pool='$pool'";
			mysqli_query($con,"Update user_auto_pool_upgrade set  profit='$profit',admin='$admin',sponsor='$sponsor',rebirth='$rebirth' WHERE id='$up_id' and  pool='$pool'");
			if($rebirth) {
				mysqli_query($con,"Insert into user_auto_pool_upgrade set  user_id='$user_id',pool='$pool',upgrade_date='$upgrade_date',website_role='$website_role'");
			}
			
			mysqli_query($con,"Insert into user_auto_pool_upgrade set  user_id='$user_id',pool='$next_pool',upgrade_date='$upgrade_date',website_role='$website_role'");
			
			
		
			}
		}
	}
	public function getTeamDownline($con,$user_id,$pool){
		if($pool==1) {
			return query_fetch_data($con,"SELECT tree_point as id FROM auto_pool_user_tree WHERE user_id='$user_id' and tree_point!='0' ORDER BY id ASC");
		} else {
			$list_user = [];
			for($i=0;$i<count($user_id);$i++){
				$list_user[] = $user_id[$i]['id'];
			}
			$list_user = implode(",",$list_user);
			return query_fetch_data($con,"SELECT id FROM auto_pool_user_tree WHERE user_id in($list_user) and tree_point!='0' ORDER BY id ASC");
		}
	}
	public function getCountTeamLevelAutoPool($con,$pool,$data) {
		
		$user_id = $data[0]['id'];
		return mysqli_num_rows(mysqli_query($con,"SELECT tree_point as id FROM auto_pool_user_tree WHERE user_id='$user_id' and tree_point!='0' and pool='$pool' ORDER BY id ASC"));
		
		
	}
	public function checkAutoPoolCompleted($con,$pool,$website_role,$sp_id=null) {
	
		if($sp_id) {
			$query="SELECT * FROM `user_auto_pool_upgrade` WHERE website_role='$website_role' and pool='$pool' and pool_status='0' and id='$sp_id' ORDER BY id ASC limit 1";
		} else {
			$query="SELECT * FROM `user_auto_pool_upgrade` WHERE website_role='$website_role' and pool='$pool' and pool_status='0' ORDER BY id ASC limit 1";
		}
		
		
		
		$data = query_fetch_data($con,$query);
		if($data) {
			$response = $this->getCountTeamLevelAutoPool($con,$pool,$data);
			if($data[0]['pool_count']==$response) {
				$this->insertUpdatePoolUpgrade($con,$pool,$website_role,$data);
			
			}
		}
	}
	public function insertUpdatePoolUpgrade($con,$ctpool,$website_role,$data) {
	
		$pool_count = 3;
		
		if($website_role=="myoxygen") {
			if($ctpool==1) { $pool_count = 9;}
			else if($ctpool==2) { $pool_count = 27;}
			else if($ctpool==3) { $pool_count = 81;}
			else if($ctpool==4) { $pool_count = 243;}
		}

		
			$id = $data[0]['id'];
			$user_id = $data[0]['user_id'];
			$pool = $ctpool+1;
			
			mysqli_query($con,"Update user_auto_pool_upgrade  set pool_status='1' where  id='$id'");
			mysqli_query($con,"Insert into user_auto_pool_upgrade  set user_id='$user_id',website_role='$website_role',pool_count='$pool_count',pool='$pool'"); 
			
			
			
			$u_data = query_fetch_data($con,"Select * from users where user_id='$user_id'");
			$sponsor_name =$u_data[0]['sponsor_name']; 
			$full_name =$u_data[0]['full_name']; 
			$user_name =$u_data[0]['user_name'];
				
			if($pool==6) {
				
				/* 
				mysqli_query($con,"Insert into user_auto_pool_upgrade  set user_id='$user_id',website_role='$website_role',pool_count='3',pool='1',rebirth='1',rebirth_from='$ctpool'");
				*/
				
				if($website_role=="write2earn") {
					mysqli_query($con,"Insert into users  set sponsor_name='$sponsor_name',full_name='$full_name',user_name='$user_name',website_role='$website_role',rebirth_from='$ctpool',rebirth_prnt='$sponsor_name'");
				}
				
			}else if($pool==7) {
				
				/* mysqli_query($con,"Insert into user_auto_pool_upgrade  set user_id='$user_id',website_role='$website_role',pool_count='3',pool='1',rebirth='1',rebirth_from='$ctpool'");
				mysqli_query($con,"Insert into user_auto_pool_upgrade  set user_id='$user_id',website_role='$website_role',pool_count='3',pool='1',rebirth='1',rebirth_from='$ctpool'"); */
				
			}
		
		
	}
}

?>