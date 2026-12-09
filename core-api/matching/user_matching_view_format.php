<?php
$matchingOrigin = $_SERVER['HTTP_ORIGIN'] ?? '';

if (in_array($matchingOrigin, ['https://www.gsihomeshop.com', 'https://gsihomeshop.com'], true)) {
    header('Access-Control-Allow-Origin: '.$matchingOrigin);
    header('Vary: Origin');
}

include_once("../../connection.php");
include_once("user_matching_view_loop_function.php");
$user_id = $_POST['user_id'];
$update_matching_team_url = $_POST['update_matching_team_url'];

if($user_id){
	$get_data=query_fetch_data($con,"Select user_name,name as full_name,user_paid,left_id,right_id from users where id='$user_id'");
	if($get_data){
		$user_name = $get_data['0']['user_name'];
		$full_name = $get_data['0']['full_name'];
		$user_paid = $get_data['0']['user_paid'];
		$firstheading="<br><span>$user_name<br>$full_name<br/><button onclick='open_userdetils($user_id)' class='btn btn-success'>View</button></span>";
		?>
		<script>
		var arr=[];
		arr.push({user_id:'<?php echo $user_id?>'});	
		var matching_send=JSON.stringify(arr);
		callajax('<?php echo $update_matching_team_url?>',matching_send);
		</script>
		<?php
		$img="user_unpaid.png";
		//$paid = user_upgrade_anypack($con,$user_id);
		if($user_paid==1){
			$img="user_paid.png";
		}
?>
<style>
.text-center {
    text-align: center;
}
table .button_class {
    font-size: 7px !important;
}
table img {
    width: 24px;
}
</style>

<table class="data-table" style="width:100%;">
   <tbody>
	   <tr class="text-center">
			<td colspan="8">
				<h3 class="text-center"><strong>MY Team</strong></h3>
			</td>
		</tr>
		<tr class="text-center">
			<td colspan="8" style="border-color:White; background-color:White;" class="text-center class_1">
				<img src="/uploads/<?php echo $img?>">	
				<?php echo $firstheading?>	
			</td>                     
		</tr>
	    <?php matching_member_leg_arrow('8','1')?> 
			
			<?php 
			$data_firstrow = array();
			$data_firstrow=get_my_member_view($con,$user_id,$data_firstrow);
			matching_member_view_img('4','2',$data_firstrow); 
			
			?> 	
		<?php matching_member_leg_arrow('4','2')?>
		
			<?php 
				$data_secondrow = array();
				$first_legfirstid = $data_firstrow[0]['user_id'];
				$first_legsecindid = $data_firstrow[1]['user_id'];
				
				$data_secondrow=get_my_member_view($con,$first_legfirstid,$data_secondrow);
				$data_secondrow=get_my_member_view($con,$first_legsecindid,$data_secondrow);

				matching_member_view_img('2','4',$data_secondrow);
			
			?> 
			
		<?php matching_member_leg_arrow('2','4')?>
			
			<?php 
				$data_thirldrow = array();
				
				$second_legfirstid = $data_secondrow[0]['user_id'];
				$second_legfirstid1 = $data_secondrow[1]['user_id'];
				$second_legfirstid2 = $data_secondrow[2]['user_id'];
				$second_legfirstid3 = $data_secondrow[3]['user_id'];
				
				$data_thirldrow=get_my_member_view($con,$second_legfirstid,$data_thirldrow);
				$data_thirldrow=get_my_member_view($con,$second_legfirstid1,$data_thirldrow);
				$data_thirldrow=get_my_member_view($con,$second_legfirstid2,$data_thirldrow);
				$data_thirldrow=get_my_member_view($con,$second_legfirstid3,$data_thirldrow);
				
				
				matching_member_view_img('1','8',$data_thirldrow) /**/?> 
		           
  </tbody>
</table>

	<?php
	}
} 
?>	
