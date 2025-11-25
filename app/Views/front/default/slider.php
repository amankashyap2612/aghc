<section id="slider" class="slider-element   "  >
	<div class="container-fluid">
		<div id="oc-slider" class="owl-carousel carousel-widget" data-margin="0" data-items="1" data-animate-in="zoomIn" data-speed="450" data-animate-out="fadeOut"  >
			<?php foreach($home_slider as $home){ ?>
				<img src="<?= base_url('assets/images/'.$image_detail[$home->img]);?>"   class="img-fluid"/>
			<?php } ?>	
		</div>
	</div>
</section>