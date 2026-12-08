<?php 
if($_POST){
    
    $w_amount = $_POST['w_amount'];
    $w_type = 0;
    if($w_amount>0){
        
        	$user_id = $this->session->userdata('user_id');
        	
        	
           $getbalance=$this->db->query("SELECT total_amount FROM wallet WHERE user_id='$user_id' and total_amount>0");
           
           if($getbalance->num_rows()>0){
               
               $data  =  $getbalance->result();
               
               if($data['0']->total_amount>=$w_amount) {
                   
                   
                   
                   $w_subject = urlencode($_POST['w_subject']);
                   
                   $publish_date  = date("Y-m-d H:i:s");
                   
				$w_tds = "0";			   
		 				
	
                  
                   $w_admincharg = $w_amount*10/100;
                   $w_tds = 0;
                   
                   
                   $w_saving = "0";
                   
                   $w_tamount = $w_amount-$w_tds-$w_admincharg-$w_saving;
                   
                   $q="Insert into user_wrequest set user_id='$user_id',w_subject='$w_subject',w_amount='$w_amount',publish_date='$publish_date',w_tds='$w_tds',w_admincharg='$w_admincharg',w_tamount='$w_tamount',w_saving='$w_saving'";
                   
                   $this->db->query($q);
                   
                   
                   $arr = array("error"=>"0","msg"=>"Request successfully done ");
                   
				   
				 
		
		
		/* $first_name = $this->session->userdata('first_name');
		$last_name = $this->session->userdata('last_name');
		$user_full_name = $this->session->userdata('user_full_name');
		$user_name = $this->session->userdata('user_name');
		$full_name = $user_full_name;
		
		$get_phone = $this->db->query("Select phone_number from tbm_user where user_name='$user_name'")->result();
		$phone_number = $get_phone['0']->phone_number;

		$msg_message="Congratulations $user_full_name ($user_name) you have successfully withdraw $w_amount /- . Your commission will be deposit within 48 hours. for more info. www.aaima.online";
		
		functioncallsmg("aaimaa",$phone_number,$msg_message); */
		
		
                   
                   
               } else {
                   
                   
                   $arr = array("error"=>"1","msg"=>"Insufficient fund");
               }
               
               
               
               
           } else {
               
               $arr = array("error"=>"1","msg"=>"Insufficient fund");
               
           }
        
        
    } else {
        
        $arr = array("error"=>"1","msg"=>"Minimum Withdrawal $ 20");
    }
    
} else {
    
    
    $arr = array("error"=>"1","msg"=>"Please try again");
}

echo json_encode($arr);
?>