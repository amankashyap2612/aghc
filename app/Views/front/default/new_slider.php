<!-- Slider
============================================= -->
<section id="slider" class="slider-element swiper_wrapper min-vh-50 min-vh-md-100" data-loop="true" data-autoplay="5000">
	<div class="slider-inner">
		<div class="swiper-container swiper-parent">
			<div class="swiper-wrapper">
				<?php foreach($home_slider as $home){ ?>
					<div class="swiper-slide">
						<div class="container">
							<div class="slider-caption">
								<div>
									<?php  if($home->top_line != ""){?>
										<h2 data-animate="zoomIn"><?=$home->top_line;?></h2>
									<?php }?>
									<p class="d-none d-sm-block" data-animate="zoomIn" data-delay="500"><?=$home->bottom_text;?></p>
								</div>
							</div>
						</div>
						<div class="swiper-slide-bg" style="background-image: url('<?=base_url('assets/images/'.$image_detail[$home->img]);?>');"></div>
					</div>
				<?php } ?>	
				<!--
				<div class="swiper-slide">
					<div class="container">
						<div class="slider-caption slider-caption-right" style="max-width: 700px;">
							<div>
								<h2 data-animate="flipInX">Team of Experts<span>.</span></h2>
								<p class="d-none d-sm-block" data-animate="flipInX" data-delay="500">Our Team of Doctors are specialized in Various Disciplines to make sure you get the Best Treatment.</p>
							</div>
						</div>
					</div>
					<div class="swiper-slide-bg" style="background-image: url('demos/medical/images/slider/2.jpg');"></div>
				</div>
				-->
			</div>
		</div>
	</div>
</section><!-- #slider end -->