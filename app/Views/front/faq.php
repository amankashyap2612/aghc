<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>
<?php include('default/new_header_script.php');?>
</head>
<body class="stretched">
	<div id="wrapper" class="clearfix">
		<?php include ('default/new_navbar.php');?>
		<section id="slider" class="slider-element swiper_wrapper min-vh-50 slider_height">
			<div class="slider-inner">
				<div class="swiper-container swiper-parent">
					<div class="swiper-wrapper">
						<div class="swiper-slide">
							<div class="container">
								<div class="slider-caption">
									<h1 data-animate="fadeInUp">FAQ's</h1>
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
			<div class="content-wrap">
				<div class="container clearfix">
					<div class="row col-mb-50">
						<div class="col-md-7">
							<div class="fancy-title title-bottom-border">
								<h3> What is medical value tourism?</h3>
							</div>
							<p>Medical value tourism is a type of tourism in which travelers visit another country to receive medical treatment or procedures that are either not available or are too expensive in their home country.</p>
							<div class="accordion accordion-bg">
							
								<?php if(isset($list)){ foreach($list as $li){ ?>
									<div class="accordion-header">
										<div class="accordion-icon">
											<i class="accordion-closed icon-ok-circle"></i>
											<i class="accordion-open icon-remove-circle"></i>
										</div>
										<div class="accordion-title">
											<?=$li->title;?>
										</div>
									</div>
									<div class="accordion-content">
										<p><i class="accordion-icon icon-ok-circle" style="margin-right:10px;"></i>
										<?=$li->description;?>
										</p>
									</div>
								<?php } } ?>
								
								
								
								
								<?php /* ?>
								<div class="accordion-header">
									<div class="accordion-icon">
										<i class="accordion-closed icon-ok-circle"></i>
										<i class="accordion-open icon-remove-circle"></i>
									</div>
									<div class="accordion-title">
                                        Why should I consider medical value tourism in India? 
									</div>
								</div>
								
								
								<div class="accordion-content">
                                    <p><i class="accordion-closed icon-ok-circle" style="margin-right:10px;"></i>India is known for its world-class medical facilities, experienced doctors, and affordable medical procedures. Medical value tourism in India can offer visitors significant cost savings without sacrificing quality of care.</p>
								</div>
								<div class="accordion-header">
									<div class="accordion-icon">
										<i class="accordion-closed icon-ok-circle"></i>
										<i class="accordion-open icon-remove-circle"></i>
									</div>
									<div class="accordion-title">
                                         What types of medical treatments are available in India?
									</div>
								</div>
								<div class="accordion-content"><p><i class="accordion-closed icon-ok-circle" style="margin-right:10px;"></i>India offers a wide range of medical treatments, including but not limited to cosmetic surgery, dental procedures, fertility treatments, organ transplants, and cancer treatments.</p></div>
                                <div class="accordion-header">
									<div class="accordion-icon">
										<i class="accordion-closed icon-ok-circle"></i>
										<i class="accordion-open icon-remove-circle"></i>
									</div>
									<div class="accordion-title">
                                        How do I choose the right hospital or medical facility in India?
									</div>
								</div>
								<div class="accordion-content"><p><i class="accordion-closed icon-ok-circle" style="margin-right:10px;"></i>It's important to research and compare medical facilities before choosing one. Look for hospitals that are accredited and have a good reputation for the specific treatment you require. You can also read reviews and testimonials from previous patients.</p></div>
                                <div class="accordion-header">
									<div class="accordion-icon">
										<i class="accordion-closed icon-ok-circle"></i>
										<i class="accordion-open icon-remove-circle"></i>
									</div>
									<div class="accordion-title">
                                        Do I need a visa to travel to India for medical value tourism? 
									</div>
								</div>
								<div class="accordion-content"><p><i class="accordion-closed icon-ok-circle" style="margin-right:10px;"></i>Yes, visitors from most countries require a medical visa to travel to India for medical treatment. You can apply for a medical visa through the Indian embassy or consulate in your home country.</p></div>
                                <div class="accordion-header">
									<div class="accordion-icon">
										<i class="accordion-closed icon-ok-circle"></i>
										<i class="accordion-open icon-remove-circle"></i>
									</div>
									<div class="accordion-title">
                                         What is the cost of medical value tourism in India?
									</div>
								</div>
								<div class="accordion-content"><p><i class="accordion-closed icon-ok-circle" style="margin-right:10px;"></i>The cost of medical treatment in India varies depending on the type of treatment and the hospital or medical facility you choose. However, medical value tourism in India can be significantly cheaper than in many Western countries.</p></div>
                                <div class="accordion-header">
									<div class="accordion-icon">
										<i class="accordion-closed icon-ok-circle"></i>
										<i class="accordion-open icon-remove-circle"></i>
									</div>
									<div class="accordion-title">
                                        What should I expect during my medical value tourism trip to India?
									</div>
								</div>
								<div class="accordion-content"><p><i class="accordion-closed icon-ok-circle" style="margin-right:10px;"></i>You can expect to receive quality medical care from experienced doctors and healthcare professionals. You may also have the opportunity to explore the local culture and attractions during your recovery period.</p></div>
                                <div class="accordion-header">
									<div class="accordion-icon">
										<i class="accordion-closed icon-ok-circle"></i>
										<i class="accordion-open icon-remove-circle"></i>
									</div>
									<div class="accordion-title">
                                        Is it safe to travel to India for medical value tourism? 
									</div>
								</div>
								<div class="accordion-content"><p><i class="accordion-closed icon-ok-circle" style="margin-right:10px;"></i>India is generally a safe country for travelers, but it's important to take the necessary precautions to protect your health and safety while traveling. It's also important to choose a reputable medical facility and follow all medical advice and instructions. Aadya global healthcare is accredited by the highest rating body in the country and offers verified top of the line and panel hospitals for treatment as by your choice and specifications. Undertaking treatment through our agency will significantly cut cost time and hidden charges and take the entire headache away as far is planning and getting into rupees is concerned.</p></div>
								<?php */ ?>
							</div>
						</div>
                        <div class="col-md-5 ">
							<div class="form-widget"> 
								<img src="<?= base_url('assets/images/faq.jpg');?>" />
							</div>
						</div>
					</div>
				</div>
			</div>
		</section><!-- #content end -->
        <?php include('default/footer.php');?>
	</div> 
	<?php include('default/footer_script.php');?>
</body>
</html>