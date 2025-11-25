<!-- Top Bar
============================================= -->
<div id="top-bar">
	<div class="container clearfix">
		<div class="row justify-content-between">
			<div class="col-12 col-md-auto d-none d-md-flex">
				<!-- Top Links
				============================================= -->
				<div class="top-links">
					<ul class="top-links-container">
						<!--<li class="top-links-item"><a href="#"><i class="icon-time"></i> 09:00AM - 06:00PM</a></li>-->
						<li class="top-links-item"><a href="#"><i class="icon-phone3"></i> <?=$settings['contact'];?></a></li>
						<li class="top-links-item"><a href="#" class="nott"><i class="icon-envelope2"></i> <?=$settings['email_id'];?></a></li>
					</ul>
				</div><!-- .top-links end -->
			</div>
			<div class="col-12 col-md-auto">
				<!-- Top Links
				============================================= -->
				<div class="top-links">
					<ul class="top-links-container">
						<li class="top-links-item"><a href="#">EN</a>
							<ul class="top-links-sub-menu">
								<li class="top-links-item"><a href="#"> বাংলা</a></li>
								<li class="top-links-item"><a href="#"> française</a></li>
							</ul>
						</li>
						<li class="top-links-item"><a href="#" data-bs-toggle="modal" data-bs-target="#call-back" class="bg-color text-white">Call Back</a></li>
						<li class="top-links-item"><a href="#" data-bs-toggle="modal" data-bs-target="#call-schedule" class="bg-color text-white">Schedule Video Call</a></li>
					</ul>
				</div><!-- .top-links end -->
			</div>
		</div>
	</div>
</div><!-- #top-bar end -->
<!-- Header
============================================= -->
<header id="header" data-menu-padding="28" data-sticky-menu-padding="8">
	<div id="header-wrap">
		<div class="container">
			<div class="header-row">

				<!-- Logo
				============================================= -->
				
				<div id="logo">
					<?php foreach($logo_detail as $log){  ?>
						<a href="<?=base_url();?>" class="standard-logo" data-dark-logo="<?=base_url('assets/images/'.$image_detail[$log->img_id]);?>">
							<img class="p-3" src="<?=base_url('assets/images/'.$image_detail[$log->img_id]);?>" alt="<?= $log->name ;?>" style="height: 80px;">
						</a>
						<a href="<?=base_url();?>" class="retina-logo" data-dark-logo="<?=base_url('assets/images/'.$image_detail[$log->img_id]);?>">
							<img class="p-3" src="<?=base_url('assets/images/'.$image_detail[$log->img_id]);?>" alt="<?= $log->name ;?>" style="height: 80px;">
						</a>
					<?php  } ?>
				</div>
				
				<div id="primary-menu-trigger">
					<svg class="svg-trigger" viewBox="0 0 100 100"><path d="m 30,33 h 40 c 3.722839,0 7.5,3.126468 7.5,8.578427 0,5.451959 -2.727029,8.421573 -7.5,8.421573 h -20"></path><path d="m 30,50 h 40"></path><path d="m 70,67 h -40 c 0,0 -7.5,-0.802118 -7.5,-8.365747 0,-7.563629 7.5,-8.634253 7.5,-8.634253 h 20"></path></svg>
				</div>

				<!-- Primary Navigation
				============================================= -->
				<nav class="primary-menu style-3 menu-spacing-margin">

					<ul class="menu-container ">
							<!--
						<li class="menu-item"><a class="menu-link" href="demo-medical-doctors.html"><div>Doctors</div></a>
							<ul class="sub-menu-container">
								<li class="menu-item"><a class="menu-link" href="demo-medical-doctors-lists.html"><div>2 columns - List style</div></a></li>
								<li class="menu-item"><a class="menu-link" href="demo-medical-doctors-3.html"><div>3 columns</div></a></li>
								<li class="menu-item"><a class="menu-link" href="demo-medical-doctors.html"><div>4 columns</div></a></li>
							</ul>
						</li>
						-->
						<?php
						$header_data = header_menu();
						foreach($header_data['header_top_menu'] as $top){
						?>
							<li class="menu-item sub-menu-<?=(($url==$top->name)?"current":"");?>">
								<a class="menu-link" href="<?=$top->page_url;?>"><div><?=$top->name;?></div></a>
								<?php if(isset($header_data['header_sub_menu'][$top->id])){ ?>
									<ul class="sub-menu-container">
										<?php foreach($header_data['header_sub_menu'][$top->id]  as $sub){ ?>
											<li class="menu-item">
												<a class="menu-link" href="<?=$sub->page_url;?>"><div><?=$sub->name;?></div></a>
											</li>
										<?php } ?>
									</ul>
								<?php } ?>
							</li>
						<?php } ?>
						<?php if(isset($specialties_menu)){ ?>
							<li class="menu-item mega-menu">
								<a class="menu-link mt-20 mb-20" href="#"  ><div>Specialties</div></a>
								<div class="mega-menu-content mega-menu-style-2">
									<div class="container">
										<div class="row">
										<?php $i=1; foreach($specialties_menu as $parentid => $menus){ if($parentid == 0){ ?>
											<ul class="sub-menu-container mega-menu-column col-lg-3">
											<?php foreach($menus as $menu_obj){ ?>
												<li class="menu-item">
													<ul class="sub-menu-container">
														<li class="menu-item border-bottom">
															<a class="menu-link" href="#"><div><img class="sp-icon" src="<?=base_url("assets/images/".$image_detail[$menu_obj->img_id]);?>" alt="menu link"> <?=$menu_obj->name;?></div></a>
															<ul class="sub-menu-container mega-menu-dropdown">
															<?php if(isset($specialties_menu[$menu_obj->id])){ foreach($specialties_menu[$menu_obj->id] as $sub_menus){ ?>
																<li class="menu-item">
																	<a class="menu-link" href="<?=site_url('specialties/'.$sub_menus->url);?>.html"><div><?=$sub_menus->name;?></div></a>
																</li>
															<?php } } ?>
															</ul>
														</li>
													</ul>
												</li>
											<?php if($i%10 == 0){ ?>
											</ul>
											<ul class="sub-menu-container mega-menu-column col-lg-3">
											<?php } $i++; } ?>
											</ul>
										<?php  } } ?>
										</div>
									</div>
								</div>
							</li>
						<?php } ?>
					</ul>
				</nav><!-- #primary-menu end -->
			</div>
		</div>
	</div>
	<div class="header-wrap-clone"></div>
</header><!-- #header end -->