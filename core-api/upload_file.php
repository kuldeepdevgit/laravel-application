<?php 
function filuploadpath($folder_name){
	 $upload_path = path."/uploads/$folder_name/".date('Y');
	if(!file_exists($upload_path)) {
		mkdir($upload_path, 0777, true);
	}
	$upload_path = $upload_path."/".date("m")."/";
	if(!file_exists($upload_path)) {
		mkdir($upload_path, 0777, true);
	} 
	return $upload_path;
}

function upload($files,$folder_name,$num){
	$return ="";
	$extension_loaded = array("image/png","image/jpg","image/jpeg");

	if(in_array($files['type'],$extension_loaded)){
		$file_path = filuploadpath($folder_name);
				if($files['error']=="0"){
					$img_name = $file_path."$num".time()."".str_replace(" ","-",strtolower($files['name']));
					if(move_uploaded_file($files['tmp_name'], $img_name)) {
						
						$return  = str_replace(path."/","",$img_name);
						
					}
				} 
		}
	return $return;
}
function delete_img($file){
	if($file){
		if(file_exists(path."/".$file)){
			unlink(path."/".$file);
		}	
	}
}
function file_exist($file){
	if($file){
		if(file_exists(path."/".$file)){
			return $file;
		}	
	}
}


function img_compressfunction($source_img,$folder_name,$num=null){
	filuploadpath($folder_name);
	$year = date('Y');
	$month = date('m');
	$image_name = "cimg"."$folder_name$num".time().'.png';
	$source_imgfullpath = path.'/'.$source_img;
	$destination_img = "uploads/$folder_name/$year/$month/".$image_name;
	$destination_imgfullpath = path."/$destination_img";
	compress($source_imgfullpath,$destination_imgfullpath, 20);
	delete_img($source_img);
	return $destination_img;
}
function compress($source, $destination, $quality) {
$info = getimagesize($source);
if($info['mime'] == 'image/jpeg') 
	$image = imagecreatefromjpeg($source);
else if ($info['mime'] == 'image/gif') 
	$image = imagecreatefromgif($source);
else if ($info['mime'] == 'image/png') 
	$image = imagecreatefrompng($source);
	imagejpeg($image, $destination, $quality);
	return $destination;
}
function upload_pdf($files,$folder_name){
	$return ="";
	$extension_loaded = array("application/pdf");
	if(in_array($files['type'],$extension_loaded)){
		$file_path = filuploadpath($folder_name);
				if($files['error']=="0"){
					$img_name = $file_path."".time()."".str_replace(" ","-",strtolower($files['name']));
					if(move_uploaded_file($files['tmp_name'], $img_name)) {
						
						$return  = str_replace(path."/","",$img_name);
						
					}
				} 
		}
	return $return;
}
?>