 <section class="content">
        <div class="container-fluid">
            <div class="block-header">
                <h2>PIN WALLET</h2>
            </div>
            <!--left link -->
            <div class="row">
             
	<?php 
	//include("show_small_ads.php");
	?>
	
              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <div class="info-box bg-red hover-expand-effect">
                        <div class="icon">
                            <i class="material-icons">account_box</i>
                        </div>
                        <div class="content">
                            <div class="text">ACCOUNT BALANCE</div>
                            <div class="total_ewalletadd" style="font-size: 20px;">Loading</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <div class="info-box bg-cyan hover-expand-effect">
                        <div class="icon">
                            <i class="material-icons">account_balance_wallet</i>
                        </div>
                        <div class="content">
                            <div class="text">PENDING PAYOUT</div>
                            <div class="number count-to" data-from="0" data-to="0" data-speed="1000" data-fresh-interval="20"></div>
                        </div>
                    </div>
                </div>
            
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                    <div class="info-box bg-orange hover-expand-effect">
                        <div class="icon">
                            <i class="material-icons">playlist_add_check</i>
                        </div>
                        <div class="content">
                            <div class="text">APPROVRD PAYOUT</div>
                            <div class="number count-to" data-from="0" data-to="" data-speed="1000" data-fresh-interval="20"></div>
                        </div>
                    </div>
                </div>
            </div>
            <!--#END# left link -->


           <!-- Basic Examples -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2>
                                <span class="card-head">REQUEST MAIN WALLET WITHDRAWAL</span>
                            </h2>
                        </div>
                        <div class="body">
                          <form action="<?php echo base_url()?>user"  method="post">
                                <div class="row">
                    <div class="col-md-3">
                  <div class="form-group label-floating is-empty">
                     <div class="col-md-12 form-line">  
					 
					 <?php /*
                        <input name="payout_amount" id="payout_amount" autocomplete="Off" required="" type="number" class="form-control" placeholder="Enter withdrawal Amount" onblur="check_amt()">
						
						*/ ?>
                        <select name="payout_amount" id="payout_amount"  class="form-control" onchange="check_amt()"> 
							
							<?php 
							for($i=1;$i<=50;$i++){ 
							if($i>=5){
								$amount = $i*100;
							?>
							
							<option value="<?php echo $amount?>">Rs <?php echo $amount?></option>
									
									
							<?php } } ?>
						</select>
                     </div>
                  </div>
                  </div>
                  <div class="col-md-3">
                  <div class="form-group label-floating is-empty">
                     <div class="col-md-12 form-line">  
                        <input name="amount_final" id="amount_final" type="number" class="form-control" placeholder="Amt after deduction!!" readonly>
                     </div>
                  </div>
              </div>
              <div class="col-md-3">
                  <div class="form-group label-floating is-empty">
                     <div class="col-md-12 form-line">  
                        <input name="transation_password" id="transation_password" type="password" class="form-control" placeholder="Transaction Password" required="">
                     </div>
                  </div>
              </div>
              <div class="col-md-3">
                  <div class="form-group label-floating is-empty">
                     <div class="col-md-12">  
                        <input type="button" value="Withdraw" class="btn btn-danger btn-lg waves-effect btn-block" onclick="return withdrawal_function()">
                     </div>
                  </div>
              </div>
              </div>
                    </form>        
                        </div>
                    </div>
                </div>
            </div>
            <!-- #END# Basic Examples -->
            
            
            
             <!-- Basic Examples -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="body">
                         <h4><label class="label label-info">&nbsp; Note &nbsp;</label> </h4>
                         <ul class="ulinfo">
                             <li>You must be add a benificiary to make withdrawal</li>
                             <li>
                                 To know more about your benificiary click 
                                 <a href="<?php echo base_url() ?>user/withdrawal/addbenificiary">
                                     <strong>Here</strong>
                                 </a>
                                 </li>
                                 <li>
                                     Minimum withdrawal Rs.500
                                 </li>
                                 <li>
                                     Maximum withdrawal Unlimited
                                 </li>
                                 <li>
                                     Total Deduction 10% (Admin charge - 10% and GST - 5%)
                                 </li>
                         </ul>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </section>
	
<script>
function withdrawal_function(){
	var payout_amount = $("#payout_amount").val();
	var transation_password = $("#transation_password").val();
	if(payout_amount==""){
		$("#payout_amount").css("border","1px solid red");
		return false;
	}
	
	if(transation_password==""){
		$("#transation_password").css("border","1px solid red");
		return false;
	}
	
	waitswal();
	
	$.post("<?php echo base_url()?>general/sendwrq",{payout_amount:payout_amount,transation_password:transation_password},function(res){
		var obj = JSON.parse(res);
		if(obj.error==0){
			swal("Success",obj.msg,"success");
		} else {
			swal("error",obj.msg,"error");
		}
	});
}
function check_amt() {
	 var payout_amount = $("#payout_amount").val();
	 var amount_final = payout_amount-payout_amount*15/100;
	 $("#amount_final").val(amount_final);
}
check_amt();
get_ewallet(user_id);  
</script>	