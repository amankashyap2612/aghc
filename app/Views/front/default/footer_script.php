	<div class="modal" id="call-back" tabindex="-1" role="dialog">
		<div class="modal-dialog modal-lg">
			<div class="modal-content" style="border-radius: 10px;">
				<div class="modal-header bg-color text-white">
					<span>Call Back</span><button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-hidden="true"></button>
				</div>
				<div class="modal-body" >
					<form id="template-medical-form" class="form-submit" action="<?= site_url('form/consultant');?>" method="post">
						<div class="row">
							<div class="col-md-8 form-group">
								<input type="text" name="name" class="form-control not-dark required" value="" oninput="this.value = this.value.replace(/[^A-z .]/g, '').replace(/(\..*?)\..*/g, '$1');" autocomplete="off" placeholder="Name">
							</div>
							<div class="col-md-4 form-group">
								<input type="text" name="mobile" class="form-control not-dark required" value="" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" maxlength="10" autocomplete="off" placeholder="Phone Number">
							</div>
							<div class="w-100"></div>
							<div class="col-md-12 form-group">
								<input type="email" name="email" class="form-control not-dark required" value="" placeholder="Email Address">
							</div>
							<div class="col-md-6 form-group">
								<input type="text" name="country" class="form-control not-dark required" value="" oninput="this.value = this.value.replace(/[^A-z .]/g, '').replace(/(\..*?)\..*/g, '$1');" autocomplete="off" placeholder="Country">
							</div>
							<div class="col-md-6 form-group">
								<input type="text" name="city" class="form-control not-dark required" value="" oninput="this.value = this.value.replace(/[^A-z .]/g, '').replace(/(\..*?)\..*/g, '$1');" autocomplete="off" placeholder="city">
							</div>
							<div class="w-100"></div>
							<div class="col-md-12 form-group">
								<select name="purpose" class="form-control">
									<option value="">Choose</option>
									<option value="Patient">Patient</option>
									<option value="Hospital">Hospital</option>
									<option value="Doctor">Doctor</option>
									<option value="Wellness Center">Wellness Center</option>
									<option value="Spa">Spa</option>
								</select>
							</div>
							<div class="col-md-12 form-group">
								<textarea name="message" class="form-control not-dark required" cols="30" rows="5" placeholder="Type your Query"></textarea>
							</div>
							<div class="form-group">
								<div class="row">
									<div class="col-md-4">
										<img  id="captcha_code" width="100%">
									</div>
									<div class="col-md-3 text-center">
										<i class="icon-refresh refresh_captcha" aria-hidden="true" style="font-size: 30px;" ></i>
									</div>
									<div class="col-md-5">
										<input type="text" name="captcha_code" class="form-control" placeholder="Enter Captcha">
									</div>
								</div>
							</div>
							<div class="col-12 form-group text-end">
								<input class="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
								<button class="btn btn-success button-light button-rounded m-0" type="submit" value="submit">Call Me Back</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	
	<div class="modal" id="call-schedule" tabindex="-1" role="dialog">
		<div class="modal-dialog modal-lg">
			<div class="modal-content" style="border-radius: 10px;">
				<div class="modal-header bg-color text-white">
					<span>Schedule Video Call</span><button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-hidden="true"></button>
				</div>
				<div class="modal-body" >
					<form class="form-submit" action="<?= site_url('form/call-schedule');?>">
						<div class="row">
							<div class="col-md-8 form-group">
								<input type="text" name="name" class="form-control not-dark required" value="" oninput="this.value = this.value.replace(/[^A-z .]/g, '').replace(/(\..*?)\..*/g, '$1');" autocomplete="off" placeholder="Name">
							</div>
							<div class="col-md-4 form-group">
								<input type="text" name="mobile" class="form-control not-dark required" value="" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" maxlength="10" autocomplete="off" placeholder="Phone Number">
							</div>
							<div class="w-100"></div>
							<div class="col-md-12 form-group">
								<input type="email" name="email" class="form-control not-dark required" value="" placeholder="Email Address">
							</div>
							<div class="col-md-12 form-group">
								<h4>Schedule Date & Time</h4>
								<input type="text" name="schd_date" class="form-control datetimepicker-input datetimepicker4 text-start" data-toggle="datetimepicker" data-target=".datetimepicker4" placeholder="DD-MM-YYYY 00:00:00" >
							</div>
							<div class="w-100"></div>
							<div class="col-md-12 form-group">
								<textarea name="message" class="form-control not-dark required" cols="30" rows="5" placeholder="Type your Query"></textarea>
							</div>
							<div class="form-group">
								<div class="row">
									<div class="col-md-4">
										<img  id="captcha_code5" src="" alt="captcha_code">
									</div>
									<div class="col-md-3 text-center">
										<i class="icon-refresh refresh_captcha2" aria-hidden="true" style="font-size: 30px;" ></i>
									</div>
									<div class="col-md-5">
										<input type="text" name="captcha_code" class="form-control" placeholder="Enter Captcha">
									</div>
								</div>
							</div>
							<div class="col-12 form-group text-end">
								<input class="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
								<button class="btn btn-success button-light button-rounded m-0" type="submit">Submit</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	
	<div id="gotoTop" class="icon-angle-up"></div> 
	<script src="<?= base_url('assets/include/js/jquery.min.js');?>"></script>
	<script src="<?= base_url('assets/include/js/plugins.min.js');?>"></script> 
    <script src="<?= base_url('assets/include/js/gaurav-js.js');?>"></script>
	<script src="<?= base_url('assets/include/js/functions.js');?>"></script>
	<script src="<?= base_url('assets/include/js/components/moment.js');?>"></script>
	<script src="<?= base_url('assets/include/js/components/timepicker.js');?>"></script>
	<script src="<?= base_url('assets/include/js/components/datepicker.js');?>"></script>
	<script src="<?= base_url('assets/include/js/components/daterangepicker.js');?>"></script>
	
	<script>
	var csrf_token = '<?=csrf_token();?>';
	var csrf_hash = '<?=csrf_hash();?>';
	$('.datetimepicker3,.datetimepicker4').datetimepicker({
		format: 'DD-MM-YYYY HH:mm:ss',
		minDate: '<?=date('d-M-Y H:i:s',strtotime("+2 Hour"));?>',
	});
	</script>
	<!--Start of Tawk.to Script-->
	<script>
	
	var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
	(function(){
	var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
	s1.async=true;
	s1.src='https://embed.tawk.to/5f817791f0e7167d0017d009/default';
	s1.charset='UTF-8';
	s1.setAttribute('crossorigin','*');
	s0.parentNode.insertBefore(s1,s0);
	})();
	
	</script>
	<script {csp-script-nonce}>
		$(document).ready(function(){
			$("#captcha_code").attr("src",'<?=site_url("catch_captcha");?>');
			
			$(".refresh_captcha").on("click",function(){
				$("#captcha_code").attr("src",'<?=site_url("catch_captcha");?>');
			});
			$(".button").on("click",function(){
				$("#captcha_code").attr("src",'<?=site_url("catch_captcha");?>');
			});
			
			
			
			
			$("#captcha_code5").attr("src",'<?=site_url("catch_captcha");?>');
			$(".refresh_captcha").on("click",function(){
				$("#captcha_code5").attr("src",'<?=site_url("catch_captcha");?>');
			});
			$(".button").on("click",function(){
				$("#captcha_code5").attr("src",'<?=site_url("catch_captcha");?>');
			});
			
			
			
			
			
			
			$("#captcha_code3").attr("src",'<?=site_url("catch_captcha");?>');
			
			$(".refresh_captcha2").on("click",function(){
				$("#captcha_code3").attr("src",'<?=site_url("catch_captcha");?>');
			});
			
			
			$(".btn").click(function() {
				$("#captcha_code3").attr("src", '<?= site_url("catch_captcha"); ?>');
				$("#captcha_code").attr("src", '<?= site_url("catch_captcha"); ?>');
				$("#captcha_code5").attr("src", '<?= site_url("catch_captcha"); ?>');
			});
		});
	</script>
	<!--End of Tawk.to Script-->
	<!--
	<script src="//code.tidio.co/04c3ajttxcs8wxmcnlpsc3lelcxrcxcg.js" async></script>
	-->
	 <!-- Start of REVE Chat Script-->
	 <!--
 <script type='text/javascript'>
 window.$_REVECHAT_API || (function(d, w) { var r = $_REVECHAT_API = function(c) {r._.push(c);}; w.__revechat_account='5822172';w.__revechat_version=2;
   r._= []; var rc = d.createElement('script'); rc.type = 'text/javascript'; rc.async = true; rc.setAttribute('charset', 'utf-8');
   rc.src = ('https:' == document.location.protocol ? 'https://' : 'http://') + 'static.revechat.com/widget/scripts/new-livechat.js?'+new Date().getTime();
   var s = d.getElementsByTagName('script')[0]; s.parentNode.insertBefore(rc, s);
 })(document, window);
</script>
-->
<!-- End of REVE Chat Script -->