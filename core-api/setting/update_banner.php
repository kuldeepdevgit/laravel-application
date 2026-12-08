<?php 
include_once("../../connection.php");
try {
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 
	
	$banner_id = $_POST['banner_id'];
	$banner_type = $_POST['banner_type'];
	$banner_status = $_POST['banner_status'];
	
	if($_FILES['banner_img']['error']==0){
		$banner_img = upload($_FILES['banner_img'],'banner','1');
		delete_img($_POST['banner_img_old']);
	} else {
		$banner_img = $_POST['banner_img_old']; 
	}

	if($banner_id){
		$q="Update banner_list set banner_type='$banner_type',banner_img='$banner_img',banner_status='$banner_status' where id='$banner_id'";
	} else {
		$q="Insert into banner_list set banner_type='$banner_type',banner_img='$banner_img',banner_status='$banner_status'";
	}

	mysqli_query($con,$q);
	
	header("location:/admin/setting/banner_list/");
	exit();
} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>