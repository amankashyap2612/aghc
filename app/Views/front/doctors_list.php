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
					<div class="container mt-3"> 
						<div class="row">
							<div class="col-md-12">
								<?php if(isset($doctors)){ ?>
								<div class="row">
									<?php $count = 1; foreach($doctors as $doc){ //if($count == '5'){ break; } ?>
									<div class="oc-item col-md-2 col-sm-6 col-12 mt-3 p-2">
										<div class="product">
											<div class="product-image">
												<img src="<?= base_url("assets/images/". $image_detail[$doc->img_id] );?>" alt="<?= $doc->name;?>">
											</div>
											<div class="product-desc center vh p-2">
												<div class="product-title"><h3 class="font-12 color"><?= $doc->name;?></h3></div>
												<div class="product-title"><h3 class="font-10"><?= $doc->title;?></h3></div>
											</div>
										</div>
									</div>
									<?php $count++; } ?>
								</div>
								<?php } ?> 
							</div>
						</div>
					</div>
				</div>
			</section>
		<?php include('default/footer.php');?>
	</div> 
	<?php include('default/footer_script.php');?>
</body>
</html>