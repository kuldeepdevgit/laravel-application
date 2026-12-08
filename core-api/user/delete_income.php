<?php  
include_once("../../connection.php");
if($_POST){
	
	$id = $_POST['id'];
	$table = $_POST['table'];
	$deleted_at = date('Y-m-d H:i:s');
	$command = "Update $table set deleted_at='$deleted_at' where id='$id'";
	mysqli_query($con,$command);
}
?>