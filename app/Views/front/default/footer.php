
		<footer id="footer" class="dark" style="background-color:#515875;">
			<div class="container"> 
				<div class="footer-widgets-wrap">
					<div class="row col-mb-50">
						<div class="col-lg-8">
							<div class="row col-mb-50">
								<div class="col-md-4 col-mb-20 px-0" >
									<div class="widget clearfix">
										<a href="<?= site_url('/');?>" class="standard-logo" data-dark-logo="<?= base_url('assets/include/images/foot-logo.png');?>" ><img  style="width:100px;" src="<?= base_url('assets/include/images/foot-logo.png');?>" alt="aghc Logo"></a>
										<p style="text-align: inherit;">Aadya Global Healthcare Pvt Ltd (AGHC)</p>
									</div>
								</div>
								<div class="col-md-4">
									<div class="widget widget_links clearfix">
										<h4>Pages</h4>
										<ul>
											<li><a href="<?= site_url('/');?>">Home</a></li>
											<li><a href="<?= site_url('/about-us');?>.html">About us</a></li>
											<li><a href="<?= site_url('/contact-us');?>.html">Contact Us</a></li> 
											<li><a href="<?= site_url('/faq');?>.html">FAQ</a></li> 
											<li><a href="<?= site_url('/privacy-policy');?>.html">Privacy Policy</a></li> 
											<li><a href="https://drive.google.com/drive/folders/1ycA9ZTwYv7pyZsJlPlXUp-IVRBFnhSCh?usp=sharing" target="_blank">Upload Document</a></li>
											<li><a href="<?= base_url('assets/images/aadya-global-healthcare.pdf');?>" download > Download the Company Brochure</a></li> 
										</ul>
									</div>
								</div>
								<div class="col-md-4">
									<div class="widget clearfix">
										<h4>Head Office</h4>
										<div>
											<address>
												 
												<?= $settings['office_address'];?>
											</address>
											<abbr><strong>Phone:-</strong></abbr>&nbsp; <?= $settings['contact'];?><br>
											<abbr><strong>Email:-</strong></abbr>&nbsp; <?= $settings['email_id'];?>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-lg-4">
							<div class="row">
								<div class="col-md-5 col-lg-12">
									<div class="widget subscribe-widget clearfix">
										<h5>We Look Forward to beign a part of this great initiative  of Heal in India  by our Honorable Prime Minister</h5>
										<div class="widget-subscribe-form-result"></div>
										<form class="form-submit" action="<?= site_url('/form/subscribe');?>" method="post">
											<div class="input-group mx-auto">
												<div class="input-group-text"><i class="icon-email2"></i></div>
												<input type="email" id="widget-subscribe-form-email" name=" email" class="form-control required email" placeholder="Enter your Email">
												<button class="btn btn-success" type="submit">Subscribe</button>
											</div>
											<input class="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
										</form>
									</div>
								</div>
								<div class="col-md-3 col-lg-12">
									<div class="d-flex  ">
										<a href="https://www.facebook.com/profile.php?id=100066455247229" class="social-icon si-small si-colored si-facebook">
											<i class="icon-facebook"></i>
											<i class="icon-facebook"></i>
										</a>
										<a href="https://www.instagram.com/aadyahealthcare/" class="social-icon si-small si-colored" style=" background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%,#d6249f 60%,#285AEB 90%); border:none;">
											<i class="icon-instagram"></i>
											<i class="icon-instagram"></i>
										</a>
										<a href="https://www.youtube.com/@aadyaglobalhealth" class="social-icon si-small si-colored si-youtube"     >
											<i class="icon-youtube"></i>
											<i class="icon-youtube"></i>
										</a>
										<a href="https://www.linkedin.com/company/aadyaglobalhealthcare/" class="social-icon si-small si-colored si-linkedin">
											<i class="icon-linkedin"></i>
											<i class="icon-linkedin"></i>
										</a>
										<a href="https://twitter.com/AadyaGlobalHC" class="social-icon si-small si-colored si-linkedin">
											<i class="icon-twitter"></i>
											<i class="icon-twitter"></i>
										</a>
									</div>
								</div>
								<div class="col-md-3 col-lg-12">
									<?php
									if ($visitors !== null && is_array($visitors)) {
										$visitorsCount = count($visitors);
									} else {
										$visitorsCount = 0; // or any default value you want to set
									}
									?>
									<div class="counter ls1 fw-semibold" style="color: #D2D2D2;">
										<label style="text-transform: capitalize; font-weight: bolder;">Visitors Count : </label>
										<span data-from="1" data-to="<?= $visitorsCount; ?>" data-refresh-interval="50" data-speed="5500" style="font-size:18px; margin-left:5px;">
											<?= $visitorsCount; ?>
										</span>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="copyrights">
				<div class="container">
					<div class="row col-mb-30">
						<div class="col-md-12 text-center text-md-start">
							<?= $settings['copyright'];?>  &nbsp; &nbsp;    Design By :- <a href="https://www.pctiltd.com/">&nbsp;  PCTI Ltd.</a><br>
						</div>
					</div>
				</div>
			</div> 
		</footer> 