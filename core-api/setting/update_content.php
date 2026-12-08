<?php 
include_once("../../connection.php");
try {
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 
	
	$page_id = $_POST['page_id'];
	$key_name = $_POST['key_name'];
	$heading = $_POST['heading'];
	$content = urlencode($_POST['content']);
	
	/* echo "<pre>";
	print_r($_POST);
	echo "</pre>"; */


	if($page_id){
		$q="Update pages set heading='$heading',content='$content' where id='$page_id' ";
	} else {
		//$q="Insert into pages set key_name='$key_name',heading='$heading',content='$content'";
	}
	
	mysqli_query($con,$q);
	header("location:/admin/setting/pages/");
	//exit();
} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>