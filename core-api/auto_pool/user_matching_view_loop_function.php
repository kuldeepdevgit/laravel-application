<?php
function user_upgrade_anypack($con,$user_id){
	$status=0;
	return $status;
} 
function get_my_member_view($con,$user_id,$data){
	$autopool_id=query_fetch_data($con,"SELECT id FROM user_auto_pool_upgrade a WHERE a.user_id='$user_id'");
	if($autopool_id) {
		$id = $autopool_id[0]['id'];
		if($id) {
			$tree_point = query_fetch_data($con,"SELECT tree_point FROM auto_pool_user_tree WHERE user_id='$id'   ORDER BY id ASC");
			if($tree_point) {
				for($i=0;$i<2;$i++){
					
					$user_id="0";
					$user_name="0";
					$user_paid="0";
					$user_status="0";
					
					/* echo "<pre>";
					print_r($tree_point[$i]['tree_point']);
					echo "</pre>"; */
					
					if(isset($tree_point[$i]['tree_point'])) {
						
						$data_info = query_fetch_data($con,"SELECT b.user_id,b.user_name,b.full_name,b.user_paid,b.user_status FROM user_auto_pool_upgrade a left JOIN users b on b.user_id=a.user_id WHERE a.id='".$tree_point[$i]['tree_point']."'");
						$user_id = $data_info[0]['user_id'];
						$user_name = $data_info[0]['user_name'];
						$full_name = $data_info[0]['full_name'];
						$user_paid = $data_info[0]['user_paid'];
						$user_status = $data_info[0]['user_status'];
						
					}
					
					$data[] = array("user_id"=>$user_id,"user_name"=>$user_name,"full_name"=>$full_name,"paid"=>$paid_b,"user_paid"=>$user_paid,"user_status"=>$user_status);
				}
					
			}
		}
	}
	
	/* $query="SELECT u.user_id,u.user_name,u.full_name,u.user_paid,u.user_status FROM user_matching_binary_member mview left JOIN users u on mview.tree_point=u.user_id  WHERE mview.user_id='$user_id' order by mview.id ASC";
	$datas = query_fetch_data($con,$query);
	for($i=0;$i<2;$i++){
		$user_id="0";
		$user_name="0";
		$user_paid="0";
		$user_status="0";
		if(isset($datas[$i])){
			$user_id = $datas[$i]['user_id'];
			$user_name = $datas[$i]['user_name'];
			$full_name = $datas[$i]['full_name'];
			$user_paid = $datas[$i]['user_paid'];
			$user_status = $datas[$i]['user_status'];
		}
		
		$data[] = array("user_id"=>$user_id,"user_name"=>$user_name,"full_name"=>$full_name,"paid"=>$paid_b,"user_paid"=>$user_paid,"user_status"=>$user_status);
	} */
	return $data;
}
function matching_member_leg_arrow($colspan,$loop_count){
	?>
	<tr class="text-center loop_class">
		<?php for($i=0;$i<$loop_count;$i++){?>
			<td colspan="<?php echo $colspan?>" style="border-color:White; background-color:White;" class="text-center"><div class="tree-border"></div></td>
		<?php } ?>
    </tr>
	<?php 
}
function matching_member_view_img($colspan,$loop_count,$data){
	
	?>
	<tr class="text-center">
		<?php 
			for($i=0;$i<$loop_count;$i++){
				$user_id = $data[$i]['user_id'];
				if(!empty($user_id) and !is_null($user_id)){
					
					$user_name = $data[$i]['user_name'];	
					$full_name = $data[$i]['full_name'];	
					$user_paid = $data[$i]['user_paid'];
					$user_status = $data[$i]['user_status'];
					
					
					
					$img="user_unpaid.png";
					if($user_paid==1){
						$img="user_paid.png";
					}
					if($user_status==3){
						$img="block.png";
					}
					$class_name="click_menu";
					$heading="<br><span>$user_name<br/>$full_name<br/><button onclick='open_userdetils($user_id)' class='btn btn-success button_class'>View</button></span>";
					$update_matching_team_url = $_POST['update_matching_team_url'];
					
					?>
					
					<script>
					var arr=[];
					arr.push({user_id:'<?php echo $user_id?>'});	
					var matching_send=JSON.stringify(arr);
					//callajax('<?php echo $update_matching_team_url?>',matching_send);
					</script>
		
					<?php 
					$link="/user/autopool?user_id=$user_id";
				} else {
					$img="user_nomember.png";
					$heading="<br><span>....<br><button class='btn btn-warning button_class' disabled>View</button></span>";
					$link="";
					$class_name="";
				}
			
			?>
			<td colspan="<?php echo $colspan?>" style="border-color:White; background-color:White;" class="text-center class_1">
				<a href="<?php echo $link?>" class="<?php echo $class_name ?>">	
					<img src="/uploads/<?php echo $img?>">	
				</a>	
				<?php echo $heading ?>		
			</td>  
		<?php } ?>	                    
	</tr>
	<?php 
}
?>