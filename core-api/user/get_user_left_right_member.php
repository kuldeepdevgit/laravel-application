<?php 
include_once("../../connection.php");
$error=1; 
$data_array=array();
if(isset($_POST["limit"], $_POST["start"])){
	
	$start = $_POST['start'];
	$limit = $_POST['limit'];	
	$user_id = trim($_POST['user_id']); 
	$team = trim($_POST['team']); 
	$couting_number = trim($_POST['couting_number']); 
	
	
	if(!empty($_POST['from_date']) && !empty($_POST['to_date'])) {
		
		if($team=="a"){
			$team_key = "user_leftlist";
		} else {
			$team_key = "user_rightlist";
		}
		
$team_list=query_fetch_data($con,"SELECT $team_key as team FROM user_matching_binaryabtree WHERE user_id='$user_id'");
if($team_list) {
	
	$team_list_user = $team_list[0]['team'];
	$command = "SELECT user_id,upgrade_amount,upgrade_date FROM upgrade_package WHERE user_id in($team_list_user) and upgrade_date between '".$_POST['from_date']."' and '".$_POST['to_date']."' order by id ASC limit $start,$limit";
	$list_bv=query_fetch_data($con,$command);
	if($list_bv){
		for($i=0;$i<count($list_bv);$i++) {
		$couting_number++;
		
		$upgrade_amount = $list_bv[$i]['upgrade_amount'];
		$upgrade_date = $list_bv[$i]['upgrade_date'];
		$bv_user_id = $list_bv[$i]['user_id'];
		
$user_info = query_fetch_data($con,"Select full_name,user_name,joining_date from users where user_id='$bv_user_id'");		
		
		?>
		
			<tr>
			
				<td><?php echo $couting_number?></td>
				<td><?php echo $user_info[0]['full_name']?> - <?php echo $user_info[0]['user_name']?></td>
				<td><?php echo $user_info[0]['joining_date']?></td>
				<td><?php echo $upgrade_date?></td>
				<td><?php echo $upgrade_amount?></td>
				<td><button type="button" class="btn btn-success">Upgrade</button></td>
				
			</tr>
			
	
		<?php 
		}
	}
	}
		exit();	
	}
	
	
	if($team=="a"){
		
	$q="SELECT b.user_id,b.full_name,b.user_paid,b.user_name,b.joining_date,b.activation_date FROM user_matching_binaryabtree a left JOIN users b on find_in_set(b.user_id,a.user_leftlist)  WHERE a.user_id='$user_id' having  b.user_name is not NULL order by b.user_id ASC limit $start,$limit";
	
	
	} else {
		$q="SELECT b.user_id,b.full_name,b.activation_date,b.user_paid,b.user_name,b.joining_date FROM user_matching_binaryabtree a left JOIN users b on find_in_set(b.user_id,a.user_rightlist)  WHERE a.user_id='$user_id' having  b.user_name is not NULL  order by b.user_id ASC limit $start,$limit";
	}
	$data = query_fetch_data($con,$q);
	if($data){
		for($i=0;$i<count($data);$i++){
			$couting_number++;
			$user_id = $data[$i]['user_id'];
			$full_name = $data[$i]['full_name'];
			$user_name = $data[$i]['user_name'];
			$joining_date = $data[$i]['joining_date'];
			$user_paid = $data[$i]['user_paid'];
			$activation_date = $data[$i]['activation_date'];
			
			
			$activation_amount = get_income($con,"SELECT sum(upgrade_amount) as income FROM upgrade_package WHERE user_id='$user_id' HAVING income>0");
			?>
			
			<tr>
				<td><?php echo $couting_number ?></td> 
				<td><?php echo $full_name ?> - <?php echo $user_name ?></td> 
				<td><?php echo $joining_date ?></td> 
				<td><?php echo $activation_date?></td> 
				<td><?php echo $activation_amount?></td> 
				<td>
				<?php 
					if($user_paid==1){
						$button_status='<button class="btn btn-success">Paid</button>';
					} else {
						$button_status='<button class="btn btn-warning">Unpaid</button>';
					}
					echo $button_status; 
				?>
				</td> 
			</tr>
			
			
			<?php 
		}
	}
}
?>