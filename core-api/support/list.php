<section class="content">
<div class="container-fluid">
    <div class="row clearfix">
		<div class="col-xs-12 col-sm-12">
			<div class="card profile-card">
			
			<div class="header">
						<h2><span class="card-head">WITHDRAWAL LIST</span></h2>
			</div>
	
		
			<div class="row">

				

				<div class="col-md-12">

					<div class="portlet box grey-cascade">

		<div class="portlet-body" style="overflow-x: auto;">
				
				
										<br/>
										<br/>
										<table class="table table-striped table-bordered table-hover" id="222">
											<thead>
												<tr>
													<th>Sr.No</th>
													<th>Subject</th>
													<th>WithDrawal Amount</th>
													
													<th>Admin Charged( 10% )</th>
													<th>TDS</th>
													
													
													<th>Total Amount</th>
													<th>Request Date</th>
						<th>Status</th>
													
					</tr>
				</thead>							
					<tbody>
	<?php
	$counter="1";
	$user_id = $this->session->userdata('user_id');
	$user_name = $this->session->userdata('user_name');
	$q="SELECT * FROM user_wrequest where user_id='$user_id' and w_from='0' order by id DESC";
	$command = $this->db->query($q);
	if($command->num_rows()>0){
		$data = $command->result();
		foreach($data as $details){
			
			$w_subject = $details->w_subject;
			$w_amount = $details->w_amount;
			$publish_date = $details->publish_date;
			$status = $details->status;
			$w_tds = $details->w_tds;
			$w_admincharg = $details->w_admincharg;
			$w_tamount = $details->w_tamount;
			
			
			$w_saving = $details->w_saving;
				
				$w_admincharg = $details->w_admincharg;
			
			
		
	?>	
		<tr>
			<td><?php echo $counter?></td>
			<td><?php echo $w_subject?></td>
			<td>Rs <?php echo $w_amount?></td>
			
			<td>Rs <?php echo $w_admincharg?></td>
			<td>Rs <?php echo $w_tds?></td>
			
			
				<td>Rs <?php echo $w_tamount?></td>
			
			<td><?php echo $publish_date?></td>
			<td>
				<?php 
				if($status==0) {
					
					echo '<button class="btn btn-warning">Pending</button>';
				
				} else if($status==1) {
					
					echo '<button class="btn btn-success">Approved</button>';
				
				} else if($status==2) {
					
					echo '<button class="btn btn-warning">Reject</button>';
				
				}
				?>
			</td>
		
		</tr>				
					
					
					
	<?php $counter++; } } else { ?>
		<tr><td colspan="8"> No Record</td></tr>

	<?php } ?>	
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
<script>
function withdrwalforms(){
	
	var w_subject = $("#w_subject").val();
	var w_amount = $("#w_amount").val();
	var w_type = $("#w_type").val();
	var w_message = escape($("#w_message").val());
	
	if(w_subject==""){
		$("#w_subject").css("border","1px solid red");
		return false
	}
	$("#w_subject").css("border","");
	
	if(w_amount==""){
		$("#w_amount").css("border","1px solid red");
		return false
	}
	$("#w_amount").css("border","");
	
	if(w_message==""){
		$("#w_message").css("border","1px solid red");
		return false
	}
	$("#w_message").css("border","");
	
	 swal({
			  title: 'Are you sure?',
			  text:"Do you want Send WithDrawal Request ?",
			  type: 'warning',
			  showCancelButton: true,
			  confirmButtonColor: '#3085d6',
			  cancelButtonColor: '#d33',
			  allowOutsideClick: false,
			  confirmButtonText: 'Yes, Confirm'
			}).then((result) => {
				if (result.value) {
					
					swal({
						  title: 'Please wait...',
						  text: '',
						  allowOutsideClick:false,
						  onOpen: () => {
							swal.showLoading()
						  }
						});
	$.post("<?php echo base_url()?>general/sendwrq",{w_subject:w_subject,w_amount:w_amount,w_message:w_message,w_type:w_type},function(res){
	    
	    
	    var data =  $.parseJSON(res);
	    
	    if(data.error==0){
	        swal("Success","Request Successfully Send", "success");			
			window.location.href='<?php echo base_url()?>user/dashboard/withdrwal/listwrequest';
	        
	    } else {
	        swal("error",data.msg, "error");			
			//window.location.href='<?php echo base_url()?>user/dashboard/withdrwal/listwrequest';
	        
	    }
		
			
					
		});
			}}); 
	
}
function formmsg(){
	
	$("#newupdatesysmte").modal("show");
}

</script>
			</div>
		</div>
	</div>
</div>
</section>