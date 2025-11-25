<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>
<?php include('default/new_header_script.php');?>
</head>
<body class="stretched page-transition" data-loader-html="<div id='css3-spinner-svg-pulse-wrapper'><svg id='css3-spinner-svg-pulse' version='1.2' height='210' width='550' xmlns='https://www.w3.org/2000/svg' viewport='0 0 60 60' xmlns:xlink='https://www.w3.org/1999/xlink'><path id='css3-spinner-pulse' stroke='#DE6262' fill='none' stroke-width='2' stroke-linejoin='round' d='M0,90L250,90Q257,60 262,87T267,95 270,88 273,92t6,35 7,-60T290,127 297,107s2,-11 10,-10 1,1 8,-10T319,95c6,4 8,-6 10,-17s2,10 9,11h210' /></svg></div>">
 <div id="wrapper" class="clearfix">
	<?php include ('default/new_navbar.php');?>
		<?php include ('default/new_slider.php');?>
		<section id="content">
			<div class="wrapp">
				<section id="content">
					<div class="row footer-stick align-items-stretch">
						<div class="col-lg-6 dark col-padding overflow-hidden bg-color">
							<div data-animate="fadeInLeft">
								<h3 class="text-uppercase">Mission</h3>
								<p>To be world leaders in Travel for Healthcare & Wellness Industry, providing integrated support to Global Clients incorporating a bouquet of end to end affordable, efficient and value for money services and solutions.</p>
							</div>
							<i class="icon-medical-i-cardiology bgicon"></i>
						</div>

						<div class="col-lg-6 dark col-padding overflow-hidden bg-color2">
							<div data-animate="fadeInLeft" data-delay="200">
								<h3 class="text-uppercase">Vision</h3>
								<p>To provide world class integrated travel for healthcare services to Global Clientele.</p>
							</div>
							<i class="icon-medical-i-administration bgicon"></i>
						</div>
						<div class="clear"></div>
					</div>
				</section>
				
				<section id="content" class="bg-light pt-5 pb-5">
					<div class="container clearfix">
						<div class="row justify-content-between">
							<div class="col-lg-12" data-lightbox="gallery">
								<div class="heading-block border-bottom-0 bottommargin-sm">
									<h3 class="nott ls0 text-center">Empanelled Hospitals</h3>
								</div>
								<div id="oc-products" class="owl-carousel products-carousel carousel-widget" data-pagi="false" data-items-xs="1" data-items-sm="2" data-items-md="3" data-items-lg="4">
									<?php $count = 1; foreach($hospitals as $hos){ if($count == '5'){ break; } ?>
									<div class="oc-item">
										<div class="product">
											<div class="product-image">
												<a href="#"><img src="<?= base_url("assets/images/". $image_detail[$hos->img_id] );?>" alt="<?= $hos->alt;?>"></a>
												<a href="#"><img  class="imghov" src="<?= base_url("assets/images/". $image_detail[$hos->img_id] );?>" alt="<?= $hos->alt;?>"></a> 
											</div>
											<div class="product-desc center"  >
												<div class="product-title"><h3><a href="#"><?= $hos->name;?></a></h3></div> 
											</div>
										</div>
									</div>
									<?php $count++; } ?>
								</div>
							</div>
							<?php if(isset($hospitals) && count($hospitals) > 0){ ?>
							<div class="col-lg-12 text-center"><a href="<?= site_url('/hospitals');?>" class="view btn btn-success">View All Hospitals</a></div>
							<?php }else{ ?>
							<div class="col-lg-12 text-center">
								<h2 class="color">Tie- Ups in Progress</h2>
							</div>
							<?php } ?>
						</div>
					</div>
				</section> 
				
				<section id="content" class="pt-5 pb-5">
					<div class="container clearfix">
						<div class="row justify-content-between">
							<div class="col-lg-12" data-lightbox="gallery">
								<div class="heading-block border-bottom-0 bottommargin-sm">
									<h3 class="nott ls0 text-center">Empanelled Doctors</h3>
								</div>
								<div id="oc-products" class="owl-carousel products-carousel carousel-widget" data-pagi="false" data-items-xs="1" data-items-sm="2" data-items-md="3" data-items-lg="4">
									<?php $count = 1; foreach($doctors as $doc){ if($count == '5'){ break; } ?>
									<div class="oc-item">
										<div class="product">
											<div class="product-image">
												<a href="#"><img src="<?= base_url("assets/images/". $image_detail[$doc->img_id] );?>" alt="<?= $doc->alt;?>"></a>
												<a href="#"><img src="<?= base_url("assets/images/". $image_detail[$doc->img_id] );?>" alt="<?= $doc->alt;?>"></a>
											</div>
											<div class="product-desc center">
												<div class="product-title"><h3><a href="#"><?= $doc->name;?></a></h3></div>
												<div class="product-price"> Specialist :- <ins><?= $doctor_category[$doc->profile]->name;?></ins></div> 
											</div>
										</div>
									</div>
									<?php $count++; } ?>
								</div>
							</div>
							<?php if(isset($doctors) && count($doctors) > 0){ ?>
							<div class="col-lg-12 text-center"><a href="<?= site_url('/doctors');?>" class="view btn btn-success">View All Doctors</a></div>
							<?php }else{ ?>
							<div class="col-lg-12 text-center">
								<h2 class="color">Tie- Ups in Progress</h2>
							</div>
							<?php } ?>
						</div>
					</div>
				</section>
				
				<section id="content" class="bg-light pt-5 pb-5">
					<div class="container clearfix">
						<div class="row justify-content-between">
							<div class="col-lg-12" data-lightbox="gallery">
								<div class="heading-block border-bottom-0 bottommargin-sm">
									<h3 class="nott ls0 text-center">Empanelled Services</h3>
								</div>
								<div id="oc-products" class="owl-carousel products-carousel carousel-widget" data-pagi="false" data-items-xs="1" data-items-sm="2" data-items-md="3" data-items-lg="4">
									<?php $count = 1; foreach($service as $ser){ if($count == '5'){ break; } ?>
									<div class="oc-item">
										<div class="product"> 
											<div class="product-image">
												<a href="#"><img src="<?= base_url("assets/images/".$image_detail[$ser->img_id]);?>" alt="<?= $ser->alt;?>"></a>
												<a href="#"><img  class="imghov" src="<?= base_url("assets/images/".$image_detail[$ser->img_id]);?>" alt="<?= $ser->alt;?>" alt="<?= $ser->alt;?>"></a> 
											</div>

											<div class="product-desc text-center">
												<div class="product-title"><h3><a href="#"><?= $ser->name;?></a></h3></div> 
											</div>
										</div>
										
									</div>
									<?php $count++;  } ?>
								</div>
							</div>
							<div class="col-lg-12 text-center"><a href="<?= site_url('/service');?>" class="view btn btn-success">View All Service</a></div>
						</div>
					</div>
				</section>
				
				<section id="content">
					<div class="row">
						<div class="col-lg-5" style="background: url('assets/images/section-bg.jpg') center center no-repeat; background-size: cover; min-height: 250px;">
							<div>&nbsp;</div>
						</div>
						<div class="col-lg-7 p-0" id="booking-appointment-form">
							<div class="bg-color form-widget col-padding" data-loader="button">
								<h2 class="text-white">Book an Appointment.</h2>
								<form id="template-medical-form" class="form-submit" action="<?= site_url('form/consultant');?>" method="post">
									<div class="row">
										<div class="col-md-8 form-group">
											<label class="text-white">Name:</label>
											<input type="text" name="name" class="form-control not-dark required" value="" oninput="this.value = this.value.replace(/[^A-z .]/g, '').replace(/(\..*?)\..*/g, '$1');" autocomplete="off">
										</div>
										<div class="col-md-4 form-group">
											<label class="text-white">Phone:</label>
											<input type="text" name="mobile" class="form-control not-dark required" value="" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" maxlength="10" autocomplete="off">
										</div>
										<div class="w-100"></div>
										<div class="col-md-12 form-group">
											<label class="text-white">Email Address:</label>
											<input type="email" name="email" class="form-control not-dark required" value="">
										</div>
										<div class="col-md-6 form-group">
											<label class="text-white">Country:</label>
											<input type="text" name="country" class="form-control not-dark required" value="" oninput="this.value = this.value.replace(/[^A-z .]/g, '').replace(/(\..*?)\..*/g, '$1');" autocomplete="off">
										</div>
										<div class="col-md-6 form-group">
											<label class="text-white">City:</label>
											<input type="text" name="city" class="form-control not-dark required" value="" oninput="this.value = this.value.replace(/[^A-z .]/g, '').replace(/(\..*?)\..*/g, '$1');" autocomplete="off">
										</div>
										<div class="w-100"></div>
										<div class="col-md-12 form-group">
											<label class="text-white">Purpose</label>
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
											<label class="text-white">Message:</label>
											<textarea name="message" class="form-control not-dark required" cols="30" rows="5"></textarea>
										</div>
										<div class="col-12 form-group text-end">
											<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
											<button class="button button-white button-light button-rounded m-0" type="submit" value="submit">Confirm Booking</button>
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>
					<div class=" info-8-img text-center" ></div>
				</section>
				
				<section id="content" class="bg-light pt-5 pb-5">
					<div class="container clearfix">
						<div class="row justify-content-between">
							<div class="col-lg-12" data-lightbox="gallery">
								<div class="heading-block border-bottom-0 bottommargin-sm">
									<h3 class="nott ls0 text-center">Travel to India for Medical Treatment</h3>
									<span class="text-center">Our company is committed to providing exceptional customer service to ensure a seamless experience from start to finish.</span>
								</div>
							</div>
							<div class="col-lg-9">
								<img src="<?= base_url('assets/include/images/new/slider/stepp.jpg');?>" />
							</div>
							<div class="col-lg-3">
								<ul class="price-table leftmargin-sm mb-0">
									<li>
										<div class="value">-</div>
										<span>Have a Query?</span>
									</li>
									<li>
										<span>Contact Us</span>
										<div class="value">-</div>
									</li>
									<li>
										<span>Free Teleconsultation</span>
										<div class="value">-</div>
									</li>
									<li>
										<span>Plan Travel for Treatment</span>
										<div class="value">-</div>
									</li>
									<li>
										<span>Hassle Free Admission in Hospital</span>
										<div class="value">-</div>
									</li>
									<li>
										<span>Treatment</span>
										<div class="value">-</div>
									</li>
									<li>
										<span>Hassle Free Discharge</span>
										<div class="value">-</div>
									</li>
									<li>
										<span>Healthcare Wellness</span>
										<div class="value">-</div>
									</li>
									<li>
										<span>Return Home/Follow Up</span>
										<div class="value">-</div>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</section> 
				
				<section id="content" class="pt-5 pb-5">
					<div class="container clearfix">
						<div class="row justify-content-between">
							<div class="col-lg-12" data-lightbox="gallery">
								<div class="heading-block border-bottom-0 bottommargin-sm">
									<h3 class="nott ls0 text-center">Board Member</h3>
								</div>
							</div>
							<div class="container"> 
								<div id="oc-products" class="owl-carousel products-carousel carousel-widget" data-pagi="false" data-items-xs="1" data-items-sm="2" data-items-md="3" data-items-lg="4">
									<?php $count = 1; foreach($board_member as $member){ if($count == '5'){ break; } $descrip = explode(" ",$member->description); ?>
									<div class="oc-item">
										<div class="product wdt">
											<div class="board-image">
												<img title="<?= $member->name;?>" alt="<?= $member->name;?>" src="<?= base_url("assets/images/". $image_detail[$member->img_id] );?>" >
												<img class="imghov" title="<?= $member->name;?>" alt="<?= $member->name;?>" src="<?= base_url("assets/images/".$image_detail[$member->img_id]);?>" > 
											</div>

											<div class="product-desc ">
												<div class="product-title">
													<h3 class="text-center"><a href="#" class="fs-6"><?= $member->name;?></a></h3>
												</div>
												<div class="product-price fs-7 text-center"><ins><?= $member->position;?></ins></div> 
												<div class="product-rating text-center">
													<p class="font-12 text-center mb-0"><?php $i=0; foreach($descrip as $word){ if($i<10){ echo $word.' '; } $i++; } ?></p>
													<a class="badge badge-success font-10 text-dark read" data-bs-toggle="modal" data-bs-target="#board-member-profile" data-description="<?= $member->description?>" data-img="<?=base_url("assets/images/".$image_detail[$member->img_id]);?>" data-name="<?=$member->name;?>" data-position="<?=$member->position;?>">Read More</a>
												</div>
											</div>
										</div>
									</div>
									<?php $count++; } ?>
								</div>
								<p class="text-center"><a href="<?= site_url('/board_member');?>" class="btn btn-success">View All Board Member</a></p>
								<div class="clear"></div>
							</div>
						</div>
					</div>
				</section>

				<!--<section id="content">
					<div class="content-wrap pb-0"> 
						<div class="fancy-title title-center title-border topmargin">
						<h3>Event Type</h3>
					</div>

					<div id="oc-portfolio" class="owl-carousel portfolio-carousel carousel-widget" data-pagi="false" data-items-xs="1" data-items-sm="2" data-items-md="3" data-items-lg="4">
						<?php foreach($cat_gallery as $cat) {
							?>
						<div class="portfolio-item">
							<div class="portfolio-image">
								<a>
									<img src="<?= base_url('assets/images/'.$image_detail[$cat->img_id]);?>" alt="<?= $cat->alt;?>"/> 
								</a>
								<div class="bg-overlay">
									<div class="bg-overlay-content dark" data-hover-animate="fadeIn">
										<a  href="<?= site_url('event/'.$cat->url);?>" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeOutUpSmall" data-hover-speed="350"><i class="icon-arrow-right"></i></a>
									</div>
									<div class="bg-overlay-bg dark" data-hover-animate="fadeIn"></div>
								</div>
							</div>
							<div class="portfolio-desc">
								<h3><a><?= $cat->name;?></a></h3> 
							</div>
						</div>
						<?php				
									
							} 
										
						?>	

					</div>
					</div>
				</section>-->
				<!--
				<div class="section footer-stick">

					<h4 class="text-uppercase center">Client <span>Testimonial</span></h4>

					<div class="fslider testimonial testimonial-full" data-animation="fade" data-arrows="false">
						<div class="flexslider">
							<div class="slider-wrap">
								<div class="slide">
									<div class="testi-image">
										<a href="#"><img src="<?= base_url('assets/include/images/new/client/user.png');?>" alt="Customer Testimonails"></a>
									</div>
									<div class="testi-content">
										<p style="text-align: center;">Best and Quility product I get From here.</p>
										<div class="testi-meta">
											Rahul Sinha
											<span>AGHC User</span>
										</div>
									</div>
								</div>
								<div class="slide">
									<div class="testi-image">
										<a href="#"><img src="<?= base_url('assets/include/images/new/client/user.png');?>" alt="Customer Testimonails"></a>
									</div>
									<div class="testi-content">
										<p style="text-align: center;">I found best and lowest Price Products & medicine Guess What I recived it on Time </p>
										<div class="testi-meta">
											Richa Chadda
											<span>AGHC User</span>
										</div>
									</div>
								</div>
								<div class="slide">
									<div class="testi-image">
										<a href="#"><img src="<?= base_url('assets/include/images/new/client/user.png');?>" alt="Customer Testimonails"></a>
									</div>
									<div class="testi-content">
										<p style="text-align: center;">Incidunt deleniti blanditiis quas aperiam recusandae consequatur ullam quibusdam cum libero illo rerum!</p>
										<div class="testi-meta">
											John Doe
											<span>XYZ Inc.</span>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				-->
				
				<!--<section id="content">
					<div class="row">
						<div class="col-md-6">
							<video id="remote_video_element_id" width="250" autoplay ></video>
						</div>
						<div class="col-md-6">
							<video id="local_video_element_id" width="250" autoplay ></video>
						</div>
					</div>
				</section>-->
			</div>
		</section> 
		<?php include('default/footer.php');?>
	</div> 
	<div class="modal" id="board-member-profile" tabindex="-1" role="dialog">
		<div class="modal-dialog modal-lg">
			<div class="modal-content" >
				<div class="modal-header bg-color text-white">
					<span id="pop_name"></span><button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-hidden="true"></button>
				</div>
				<div class="modal-body" >
					<div class="pop_work">
						<img id="pop_img" class="board_pop_image" src="" >
						<p id="pop_member" class="fs-3 mb-0"></p>
						<hr>
						<p id="pop_description" class="text-dark text-justify"></p>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php include('default/footer_script.php');?>
	<!--<script type="text/javascript">
		SendBirdCall.init('BE5138B4-378D-4706-9D46-BAEE33872163'); 
		const authOption = { userId: 'ashish@cftedu.in', accessToken:  '710ad6c11eb3f38dedae3a710e7f4e2644334142'};
		SendBirdCall.authenticate(authOption, (result, error) => {
			if (result) {
				SendBirdCall.connectWebSocket().then(data=>{
					SendBirdCall.addListener('ashish@cftedu.in', {
						onRinging: (call) => {
							//console.log('test');
						}
					});
					const dialParams = {
						userId: 'gaurav@pctiltd.com',
						isVideoCall: true,
						callOption: {
							localMediaView: document.getElementById('local_video_element_id'), 
							remoteMediaView: document.getElementById('remote_video_element_id'),
							audioEnabled: true,
							videoEnabled: true
							}
						}
						var call = SendBirdCall.dial(dialParams, (call, error) => {
							if (error) {
								//console.log(error);
							}else{
									call.onConnected = (call) => {
										//...
									};

									call.onEnded = (call) => {
										//...
									};

									call.onRemoteAudioSettingsChanged = (call) => {
										//...
									};

									call.onRemoteVideoSettingsChanged = (call) => {
										//...
									};

								// Dialing succeeded.
								const acceptParams = {
									callOption: {
										localMediaView: document.getElementById('local_video_element_id'),
										remoteMediaView: document.getElementById('remote_video_element_id'),
										audioEnabled: true,
										videoEnabled: true
									}
								};
								call.accept(acceptParams);
							}
						});
				}).catch(data=>{
					console.log('false');
				});		
			}
		});
		
	</script>-->
	<script>
		$(function(){
			$('.read').on('click',function(){
				var img = $(this).data('img'); 
				var name = $(this).data('name'); 
				var position = $(this).data('position'); 
				var description = $(this).data('description');

				$('#pop_name').html(name);
				$('#pop_member').html(position);
				$('#pop_description').html(description);

				$('#pop_img').attr('src',img);
				$('#pop_img').attr('title',name);
				$('#pop_img').attr('alt',name);
			});
		});
	</script>
</body>
</html>