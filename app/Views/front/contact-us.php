<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>
<?php include('default/new_header_script.php');?>
</head>
<body class="stretched">
	<div id="wrapper" class="clearfix">
		<?php include ('default/new_navbar.php');?>
		<?php include ('default/banner.php');?>
		<section id="content">
			<div class="content-wrap">
				<section id="content">
						<div class="container clearfix">
							<div class="row align-items-stretch col-mb-50">
								<div class="col-lg-6 min-vh-50 p-3 mt-3">
									<section class="gmap h-100"><iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d13997.203917586894!2d77.12099020781248!3d28.710549900000007!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d03c6f5ceb3d9%3A0xb17f5ce78275f6e7!2sAadya%20Global%20Healthcare%20Private%20Limited!5e0!3m2!1sen!2sin!4v1677823810617!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></section>
								</div><!-- Google Map End -->
								<div class="col-lg-6">
									<div class="row ">
										<div class="col-md-6">
											<div class="feature-box fbox-center fbox-bg fbox-plain">
												<div class="fbox-icon">
													<a href="#"><i class="icon-phone3"></i></a>
												</div>
												<div class="fbox-content">
													<h3>Speak to Us<span class="subtitle"><?= $settings['contact'];?></span></h3>
												</div>
											</div>
										</div>
										<div class="col-md-6">
											<div class="feature-box fbox-center fbox-bg fbox-plain">
												<div class="fbox-icon">
													<a href="#"><i class="icon-mail"></i></a>
												</div>
												<div class="fbox-content">
													<h3>Email<span class="subtitle"><?= $settings['email_id'];?></span></h3>
												</div>
											</div>
										</div>
										<div class="col-md-6">
											<div class="feature-box fbox-center fbox-bg fbox-plain">
												<div class="fbox-icon">
													<a href="#"><i class="icon-eye"></i></a>
												</div>
												<div class="fbox-content">
													<h3><span class="subtitle">We look forward to being a part of this great initiative of Heal in India by our Honorable Prime Minister</span></h3>
												</div> 
											</div>
										</div>
										<div class="col-md-6">
											<div class="feature-box fbox-center fbox-bg fbox-plain">
												<div class="fbox-icon">
													<a href="#"><i class="icon-map-marker2"></i></a>
												</div>
												<div class="fbox-content">
													<h3>Our Headquarter<span class="subtitle"><?= $settings['office_address'];?></span><br></h3>
												</div>
											</div>
										</div>
										<div class="col-md-12">
											<div class="feature-box fbox-plain">
												<button data-bs-toggle="modal" data-bs-target="#contactFormModal" class="btn btn-success form-control m-3">Send an Email</button>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</section><!-- #content end -->
				<section>
					<div class="container blu">
						<div class="row">
							<div class="col-md-12">
								<div class="text-white text-center">
									<img src="<?= base_url('assets/include/images/new/queue.png');?>"/>
								</div>
							</div>
						</div>
					</div>
				</section>	
			</div>
		</section> 
		<?php include('default/footer.php');?>
	</div> 
	<div class="modal fade" id="contactFormModal" tabindex="-1" role="dialog" aria-labelledby="contactFormModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header bg-color">
					<h4 class="modal-title text-white" id="contactFormModalLabel">Send Us an Email</h4>
					<button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-hidden="true"></button>
				</div>
				<div class="modal-body">
					<div class="form-widget">
						<form class="form-submit" action="<?=site_url('form/contact_us');?>" method="post">
							<div class="row">
								<div class="col-sm-6 form-group">
									<input type="text"  name="fname" value="" class="form-control  " placeholder="First Name*" />
								</div>
								<div class="col-sm-6 form-group">
									<input type="text"   name="lname" value="" class=" email  form-control" placeholder="Last Name"/>
								</div>
								<div class="w-100"></div>
								<div class="col-sm-6 form-group">
									<input type="text"   name="mobile" value="" class=" form-control" placeholder="Phone" />
								</div>
								<div class="col-sm-6 form-group">
									<input type="email"   value="" name="email" class="  email  form-control" placeholder="Email Address*" />
								</div>
								<div class="w-100"></div>
								<div class="col-12 form-group">
									<input type="text"   name="subject" value="" class="   form-control" placeholder="Subject*" />
								</div>
								<div class="col-12 form-group">
									<textarea class="  form-control"  name="message" rows="6" cols="30" Placeholder="Message*"></textarea>
								</div> 
								<div class="col-12 form-group">
									<input class="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
									<button class="btn btn-success m-0" type="submit" value="submit">Send Message</button>
								</div>
							</div>
						</form>
					</div>
				</div>
				
			</div><!-- /.modal-content -->
		</div><!-- /.modal-dialog -->
	</div><!-- /.modal -->
	<!-- Modal Contact Form End -->
	<?php include('default/footer_script.php');?>
	<script type="text/javascript">
    $(window).on('load', function() {
        $('#contactFormModal').modal('show');
    });
	</script>
</body>
</html>