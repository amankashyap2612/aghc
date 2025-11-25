<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>
<?php include('default/new_header_script.php');?>

</head>
<body class="stretched">
	<div id="wrapper" class="clearfix">
		<?php include ('default/new_navbar.php');?>
		<section id="content">
			<div class="row">
				<div class="col-md-12">
					<div class="bg-light p-6">
						<div class="container">
							<div class="heading-block center border-bottom-0 mb-0">
								<h3><span>Event</span> Memories</h3>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-12 p-2">
					<div class="masonry-thumbs grid-container grid-4" data-big="4" data-lightbox="gallery">
						<?php foreach($gallery as $gallery_img) { ?>
						<a class="grid-item "  href="<?= base_url('assets/images/'.$image_detail[$gallery_img->img_id]);?>"  data-lightbox="gallery-item" ><img   src="<?= base_url('assets/images/'.$image_detail[$gallery_img->img_id]);?>"/>
						<div class="bg-overlay">
							<div class="bg-overlay-content dark"> 
								<p data-hover-animate="fadeIn text-uppercase"><?= $gallery_img->title;?></p>
							</div>
							<div class="bg-overlay-bg dark" data-hover-animate="fadeIn"></div>
							
						</div>
						</a>
						<?php } ?>
					</div>
				
				</div>
				
				<div id="portfolio" class="portfolio row g-0 portfolio-reveal grid-container">
					<?php foreach($videos_detail as $videos) { ?>
						<article class="portfolio-item col-6 col-md-2 col-lg-2 pf-media pf-icons">
							<div class="grid-inner">
								<div class="portfolio-image">
									<a href="portfolio-single.html">
										<img src="<?= base_url('assets/images/'.$image_detail[$videos->img_id]);?>" alt="Open Imagination">
									</a>
									<div class="bg-overlay">
										<div class="bg-overlay-content dark" data-hover-animate="fadeIn" data-hover-parent=".portfolio-item">
											<a href="<?= 'https://www.youtube.com/watch?v='.$videos->url;?>" data-lightbox="iframe" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeOutUpSmall" data-hover-speed="350" data-hover-parent=".portfolio-item" data-lightbox="image" title="Image"><i class="icon-youtube-play"></i></a>
											 
										</div>
										<div class="bg-overlay-bg dark" data-hover-animate="fadeIn" data-hover-parent=".portfolio-item"></div>
									</div>
								</div>
								<div class="portfolio-desc"> 
									<span><a href="#"><?= $videos->name;?></a></span>
								</div>
							</div>
						</article>
					<?php } ?>
				</div>
				
				
				
			</div>
		</section>
		
		
		
		
		

		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		 
		<?php include('default/footer.php');?>
	</div> 
	<?php include('default/footer_script.php');?>
	
</body>
</html>