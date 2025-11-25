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
				<div class="content-wrap pb-0">
				<?php if(isset($hospitals)){ ?>
					<div class="container mt-3">  
						<div class="row"> 
							<div class="heading-block border-bottom-0 bottommargin-sm">
								<h3 class="nott ls0 text-center">Empanelled Hospitals</h3>
							</div>
							<?php $count = 1; ksort($hospitals); foreach($hospitals as $hos){ if(isset($hos->img_id)){ ?>
							<div class="oc-item col-md-3 col-sm-6 col-12 mt-3 p-2">
								<div class="product">
									<a href="<?=site_url("hospitals/".str_replace(" ","-",strtolower($hos->name)));?>.html">
										<div class="product-image">
											<img src="<?= base_url("assets/images/". $image_detail[$hos->img_id] );?>" alt="<?= $hos->name;?>">
										</div>
										<div class="product-desc center vh p-2">
											<div class="product-title"><h3 class="font-16"><?= $hos->name;?></h3></div>
										</div>
									</a>
								</div>
							</div>
							<?php $count++; } } ?>
						</div>
					</div>
				<?php } ?> 
				</div>
			</section> 
			
		<?php include('default/footer.php');?>
	</div> 
	<?php include('default/footer_script.php');?>
</body>
</html>