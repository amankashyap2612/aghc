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
							<div class="col-md-4">
								<ul class="sidenav">
									<?php foreach($main_hospital as $hosp){ ?>
									<li class="<?=(($hosp->name == $hospital_name)?"ui-tabs-active":"");?>"><a href="<?=site_url("hospitals/".str_replace(" ","-",strtolower($hosp->name)));?>.html"><i class="icon-screen"></i><?=$hosp->name;?><i class="icon-chevron-right"></i></a></li>
									<?php } ?>
								</ul>
							</div>
							<div class="col-md-8">
								<?php if(isset($hospitals)){ ?>
								<div class="row">
									<?php $count = 1; foreach($hospitals as $hos){ //if($count == '5'){ break; } ?>
									<div class="oc-item col-md-3 col-sm-6 col-12 mt-3 p-2">
										<div class="product">
											<div class="product-image">
												<img src="<?= base_url("assets/images/". $image_detail[$hos->img_id] );?>" alt="<?= $hos->name;?>">
											</div>
											<div class="product-desc center vh p-2">
												<div class="product-title"><h3 class="font-12"><?= $hos->address;?></h3></div>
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