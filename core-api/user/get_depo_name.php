<?php 
include_once("../../connection.php");
$user_id = $_POST['user_id'];
$sql="SELECT full_name FROM `franchise_member` WHERE user_id='$user_id' and franchise_type='0'";
if($_POST['franchise_type']){
	$franchise_type = $_POST['franchise_type'];
	$sql="SELECT full_name FROM `franchise_member` WHERE user_id='$user_id' and franchise_type='1'";
}
$sql=query_fetch_data($con,$sql);
echo $sql[0]['full_name'];
?>