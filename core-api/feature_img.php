<?php
include_once("../connection.php");
if($_POST){
	if($_POST['data_crop']){
		$user_id = $_POST['data_crop']['0']['user_id'];
		$data_id = $_POST['data_crop']['0']['data_id'];
		$folder_name = $_POST['data_crop']['0']['folder_name'];
		if($folder_name){
			$img_type = $_POST['data_crop']['0']['img_type'];
			$file_path = filuploadpath($folder_name);
			
			$image = $_POST['image'];
			list($type, $image) = explode(';',$image);
			list(, $image) = explode(',',$image);
			$image = base64_decode($image);
			$image_name = time().'.png';
			$year = date("Y");
			$month = date("m");
			
			$img_url = "uploads/$folder_name/$year/$month/".$image_name;
			$source_img = path.'/'.$img_url;
			file_put_contents($source_img, $image);
			/*
			$newnameadd = $folder_name."".$data_id;
			$img_url = "uploads/$folder_name/$year/$month/$newnameadd-".$image_name;
			$destination_img =path."/$img_url";
			compress($source_img, $destination_img, 1);
			
			delete_img($img_url_old);
			*/ 
			
			
			
			$feature_img = 0;
			if($img_type!="gallery_img"){
				$feature_img = 1;
				mysqli_query($con,"Update upload_img set feature_img='0' where data_id='$data_id'");
				
			}
			
			$sql="Insert  upload_img set data_id='$data_id',img_url='$img_url',folder_name='$folder_name',feature_img='$feature_img',img_type='$img_type'";
			$command = mysqli_query($con,$sql);
			$img_id = mysqli_insert_id($con);
			if($folder_name=="category"){
				$sql="Update category set feature_img='$img_id' where id='$data_id'"; 
				mysqli_query($con,$sql);
			} else if($folder_name=="product"){
				if($img_type!="gallery_img"){
					$sql="Update product set feature_img='$img_id' where id='$data_id'"; 
					mysqli_query($con,$sql);
				}
			}
			$feature_img="/$img_url";
			echo json_encode(array("data_id"=>$data_id,"feature_img"=>$feature_img));
			
		}
	}
}
/* function compress($source, $destination, $quality) {
$info = getimagesize($source);
if($info['mime'] == 'image/jpeg') 
	$image = imagecreatefromjpeg($source);
else if ($info['mime'] == 'image/gif') 
	$image = imagecreatefromgif($source);
else if ($info['mime'] == 'image/png') 
	$image = imagecreatefrompng($source);
	imagejpeg($image, $destination, $quality);
	return $destination;
} */
?>