<?php 
include_once("../../../connection.php");

/* function update_profile($con,$user_id,$profile_picture){
$data_img = query_fetch_data($con,"Select user_profile from users where user_id='$user_id'");
if($data_img){
	if($profile_picture['error']==0){
			$profile_picture = upload($profile_picture,'profile_picture');
			if($profile_picture){
				if($data_img[0]['user_profile']){
					delete_img($data_img[0]['user_profile']);
				}	
				
				$sql="Update users set user_profile='$profile_picture' where user_id='$user_id'";
				mysqli_query($con,$sql);
			}
		}
	}
} */

try {
	if(!$_POST){
		throw new Exception("Invalid Method");
	} 
	if(!$_POST['user_id']){
		throw new Exception("User Id missing");
	}
	$user_id = $_POST['user_id'];
	$full_name = $_POST['full_name'];
	$phone_number = $_POST['phone_number'];
	$email_id = $_POST['email_id'];
	$user_state = $_POST['user_state'];
	$pin_code = $_POST['pin_code'];
	$user_address = $_POST['user_address'];
	
	$user_city = $_POST['user_city'];
	
	if($_FILES['user_profile']['error']==0){
		//update_profile($con,$user_id,$_FILES['user_profile']);
	}
	
	//full_name='$full_name',phone_number='$phone_number',email_id='$email_id',
	$sql="Update users set user_address='$user_address',pin_code='$pin_code',user_state='$user_state',user_city='$user_city',phone_number='$phone_number' where user_id='$user_id'";
	$command = mysqli_query($con,$sql);
	if($command){
		$arr = array("error"=>0,"message"=>"Profile Succesfully Update");
	} else {
		throw new Exception("Something went wrong");
	}
	
	
} catch(Exception $e) {
	$arr = array("error"=>1,"message"=>$e->getMessage());
} 
echo json_encode($arr);
?>