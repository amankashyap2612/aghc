<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>
<?php include ('default/header_script.php');?>
</head>
<body class="stretched">
	<div id="wrapper" class="clearfix">
	<?php include ('default/navbar.php');?>
		<!--<section id="slider" class="slider-element  swiper_wrapper min-vh-60 min-vh-md-100  ">-->
		<section id="slider" class="slider-element   swiper_wrapper  slider_height " >
			<div class="slider-inner">
				<div class="swiper-container swiper-parent">
					<div class="swiper-wrapper">
						<div class="swiper-slide">
							<div class="container">
								<div class="slider-caption">
									<h2 data-animate="fadeInUp"> Empanelled Doctors</h2>
								</div>
							</div>
							<div class="swiper-slide-bg" style="background-image: url('<?= base_url('assets/include/images/new/slider/s8.jpeg');?>'); background-size: cover; background-position: center center;"></div>
						</div>
					</div>
					<div class="slider-arrow-left"><i class="icon-angle-left"></i></div>
					<div class="slider-arrow-right"><i class="icon-angle-right"></i></div>
				</div>
				<a href="#" data-scrollto="#content" data-offset="100" class="one-page-arrow dark"><i class="icon-angle-down infinite animated fadeInDown"></i></a>
			</div>
		</section>
		 
 
		<section id="content">
			<div class="content-wrap pb-0">
			<!--<div id="page-menu-wrap" style="padding: 0px; background-color:#01a3c8; ">
				<div class="container">
					<center><h1 class="text-white"> Our Doctors</h1></center>
				</div>
			</div>-->
			 
			<?php
				if(isset($doctors)){
			?>
				<div class="container"  style="  margin-top: 30px; ">  
					<div class="row">	
							<?php
							foreach($doctors as $doc)
							{
							?>
						<div class="oc-item col-md-3 col-sm-6 col-12">
							<div class="product">
								<div class="product-image">
									<a href="#"><img src="<?= base_url("assets/images/". $images[$doc->img_id]->location );?>" alt="<?= $doc->alt;?>"></a>
									<a href="#"><img src="<?= base_url("assets/images/". $images[$doc->img_id]->location );?>" alt="<?= $doc->alt;?>"></a> 
									 
								</div>
								<div class="product-desc center vh" style=" box-shadow: 0 1px 10px rgb(0 0 0 / 10%); padding: 20px; height:200px; margin-bottom:25px;">
									<div class="product-title"><h3><a href="#" style="font-size:16px; cursor: context-menu;"><?= $doc->name;?></a></h3></div>
									<div class="product-price vh"  style="font-family: -webkit-body; font-size: 13px; white-space: break-spaces; " > Specialist :- <ins><?= $doctor_category[$doc->profile]->name;?></ins></div>
									<div class="product-rating">
										<p  style="font-family: -webkit-body; font-size: 13px; white-space: break-spaces;"><?= $doc->description;?></p>
									</div>
								</div>
							</div>
						</div>
						<?php							
							}
							}
						?> 
					</div>
				</div>
			</div>
		</section> 
				
			</div>
		</section> 
		<?php include('default/footer.php');?>
	</div> 
	<?php include('default/footer_script.php');?>

</body>
</html>