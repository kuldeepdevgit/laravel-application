<?php 
include_once("../../connection.php");
try {
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 
	if($_FILES['logo']['error']==0){
	
		$data  = query_fetch_data($con,"Select value_one from system_setting where key_name='logo' and website_role='".website_role."'");
		if($data){
			delete_img($data['0']['value_one']);
		}
	
		$value_one = upload($_FILES['logo'],'logo','1');
		$sql="Update system_setting set value_one='$value_one' where key_name='logo' and website_role='".website_role."'";
		$command = mysqli_query($con,$sql);
		if($command){
			$arr = array("error"=>0,"message"=>"Logo Succesfully Update");
		} else {
			throw new Exception("Something went wrong");
		} 
		
	} else {
		throw new Exception("Logo missing");
	}
} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>