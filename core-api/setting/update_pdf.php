<?php 
include_once("../../connection.php");
try {
	if(!$_POST){
		throw new Exception("Invalid Method");
	}
	if($_FILES['logo']['error']==0){
		$pdf_id = $_POST['pdf_id'];
		$value_two = $_POST['value_two'];
		
		$data  = query_fetch_data($con,"Select value_one from system_setting where id='$pdf_id' and website_role='".website_role."'");
		if($data){
			delete_img($data['0']['value_one']);
		}	
		echo $value_one = upload_pdf($_FILES['logo'],'logo');
		
		die("===");
		$sql="Update system_setting set value_one='$value_one',value_two='$value_two' where id='$pdf_id' and website_role='".website_role."'";
		$command = mysqli_query($con,$sql);
		if($command){
			$arr = array("error"=>0,"message"=>"Request Succesfully Update");
		} else {
			throw new Exception("Something went wrong");
		} 
	} else {
		throw new Exception("PDF File missing");
	}
	
} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr); 
?>