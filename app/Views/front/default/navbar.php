<header id="header" class="full-header transparent-header" data-sticky-class="not-dark">
			<div id="header-wrap">
				<div class="container">
					<div class="header-row">
						<div id="logo"> 
							<?php
							foreach($logo_detail as $log){
							?>
								<a href="<?= site_url($log->url);?>" class="standard-logo" data-dark-logo="<?= base_url('assets/images/'.$logo[$log->img_id]->location);?>" ><img src="<?= base_url('assets/images/'.$logo[$log->img_id]->location);?>" alt="<?= $log->name ;?>"></a>
								<a href="<?= site_url($log->url);?>" class="retina-logo" data-dark-logo="<?= base_url('assets/images/'.$logo[$log->img_id]->location);?>" style="width:35px;  padding-top:10px;"><img src="<?= base_url('assets/images/'.$logo[$log->img_id]->location);?>" alt="<?= $log->name ;?>"></a>
							<?php
							}
							?>
						</div>
						
						<div id="primary-menu-trigger">
							<svg class="svg-trigger" viewBox="0 0 100 100"><path d="m 30,33 h 40 c 3.722839,0 7.5,3.126468 7.5,8.578427 0,5.451959 -2.727029,8.421573 -7.5,8.421573 h -20"></path><path d="m 30,50 h 40"></path><path d="m 70,67 h -40 c 0,0 -7.5,-0.802118 -7.5,-8.365747 0,-7.563629 7.5,-8.634253 7.5,-8.634253 h 20"></path></svg>
						</div> 
						<nav class="primary-menu">
							<ul class="menu-container">
								<li class="menu-item">
									<a class="menu-link" href="<?= site_url('/');?>"><div>Home</div></a>
								</li>
								<li class="menu-item">
									<a class="menu-link" href="<?= site_url('/board_member');?>" target="_blank"><div>Members</div></a>
								</li>
								<li class="menu-item">
									<a class="menu-link" href="<?= site_url('/service');?>"><div>Services</div></a>
								</li>
								<li class="menu-item">
									<a class="menu-link" href="<?= site_url('/doctors');?>"><div>Doctors</div></a>
									<!--<ul class="sub-menu-container">
										<li class="menu-item">
											<a class="menu-link"href="<?= site_url('/doctors');?>" ><div><i class="icon-stack"></i>Ortho</div></a>
										</li>
										<li class="menu-item">
											<a class="menu-link"href="<?= site_url('/doctors');?>" ><div><i class="icon-umbrella"></i>Gestro</div></a> 
										</li>
										<li class="menu-item mega-menu mega-menu-small">
											<a class="menu-link" href="<?= site_url('/doctors');?>" ><div><i class="icon-align-justify2"></i>View All</div></a>
										</li> 
									</ul>-->
								</li>
								<li class="menu-item">
									<a class="menu-link" href="<?= site_url('/hospitals');?>"><div>Hospitals</div></a>
								</li>
								<li class="menu-item  ">
									<a class="menu-link" href="<?= site_url('/product');?>"><div> PRODUCTS </div></a>
								</li>
								<li class="menu-item">
									<a class="menu-link" href="<?= site_url('/about-us');?>"><div>About</div></a> 
								</li>

								<li class="menu-item  ">
									<a class="menu-link" href="<?= site_url('/contact-us');?>"><div>CONTACT </div></a>
								</li>
								<li class="menu-item  ">
									<a class="menu-link" href="<?= site_url('/faq');?>"><div>Faq's</div></a>
								</li>
							</ul>
						</nav>
						<form class="top-search-form" action="" method="get">
							<input type="text" name="q" class="form-control" value="" placeholder="Type &amp; Hit Enter.." autocomplete="off">
						</form>
					</div>
				</div>
			</div>
	<div class="header-wrap-clone"></div>
</header> 