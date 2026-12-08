<?php 
include_once("../../connection.php");
$error=1;
$data_array=array();
if(isset($_POST["limit"], $_POST["start"])){
		  
$user_id = $_POST['user_id']; 
$user_name = $_POST['user_name']; 
$wallet_type = $_POST['wallet_type']; 
$couting_number = $_POST['couting_number']; 


$sql_fetch="SELECT b.full_name,b.user_name,a.total_amount,a.transfer_fees,a.transfer_amount,a.transfer_date FROM transfer_amount_master a left JOIN users b on a.transfer_user=b.user_id WHERE a.transfer_to='$user_id' and a.wallet_type='$wallet_type' order by a.id DESC  LIMIT ".$_POST["start"].", ".$_POST["limit"]."";

$data=query_fetch_data($con,$sql_fetch);
if($data){
	for($i=0;$i<count($data);$i++){
		$couting_number++;
		
		$full_name = $data[$i]['full_name'];
		$user_name = $data[$i]['user_name'];
		$transfer_amount = $data[$i]['transfer_amount'];
		$total_amount = $data[$i]['total_amount'];
		$transfer_fees = $data[$i]['transfer_fees'];
		$transfer_date = $data[$i]['transfer_date'];
		$heading="Wallet";
		
		
		
	?>
	
		<tr>
			<td><?php echo $couting_number?></td>
			<td><?php echo $full_name?> - <?php echo $user_name?></td>
			<td><?php echo $total_amount?></td>
			<td><?php echo $transfer_fees?></td>
			<td><?php echo $transfer_amount?></td>
			<td><?php echo $transfer_date?></td>
			<td><button class="btn btn-success"><?php echo $heading?></button></td>
			
		</tr>
	<?php 
		
	}
}
}
?>