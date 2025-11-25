<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>
<?php include('default/new_header_script.php');?>
<link rel="canonical" href= "https://www.aadyaglobal.com/services-medical-treatment-in-india/" />
<meta property="og:title" content="Medical Treatment in India for Foreigners | Medical Tourism in Delhi" />
<meta property="og:url" content="https://www.aadyaglobal.com/Services-medical-treatments-in-india/" />
<meta property="og:description" content="Aadya Global Healthcare Private Limited is India’s leading providers of world class healthcare services. Being the best Medical Treatment  Facilitator in India for Foreigners, the service’s we offer are tailored to fit each patient, meeting the highest standard of excellence through sophisticated diagnostic & therapeutic services." />
</head>
<body class="stretched">
	<div id="wrapper" class="clearfix">
		<?php include ('default/new_navbar.php');?>
		<?php include ('default/banner.php');?>
		<section id="content">
			<p><?= $page_info->main_content;?></p>
			<div class="content-wrap pb-0">
			<?php if(isset($service)){ ?>
				<div class="container mt-3">  
					<div class="row"> 
						<?php foreach($service as $serv) { ?>
						<div class="oc-item col-md-3 col-sm-6 col-12 mt-3 p-2">
							<div class="product">
								<div class="product-image" style="cursor: pointer;">
									<img class="service-profile" data-img="<?= base_url('assets/images/'.$image_detail[$serv->img_id]);?>" data-description="<?= $serv->description;?>" data-bs-toggle="modal" data-bs-target="#service-profile" data-name="<?= $serv->name;?>"  src="<?= base_url('assets/images/'.$image_detail[$serv->img_id]);?>"  alt="<?= $serv->alt;?>">
								</div>
								<div class="product-desc center vh p-2">
									<div class="product-title"><h3><a href="#" class="font-16 color"><?= $serv->name;?></a></h3></div>
								</div>
							</div>
						</div>
						<?php } ?> 
					</div>
				</div>
			<?php } ?> 
			</div>
		</section> 
<div class="modal" id="service-profile" tabindex="-1" role="dialog">
	<div class="modal-dialog modal-lg">
		<div class="modal-content" >
			<div class="modal-header bg-color text-white">
				<span id="pop_name"></span><button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-hidden="true"></button>
			</div>
			<div class="modal-body" >
				<div class="pop_work">
					<img id="pop_img" class="board_pop_image" src="" >
					<p id="pop_member" class="mb-0" style="font-size:1.5rem;"></p>
					<hr>
					<p id="pop_description" class="text-dark text-justify"></p>
				</div>
			</div>
		</div>
	</div>
</div>
		<?php include('default/footer.php');?>
	</div>  
	<?php include('default/footer_script.php');?>
<script>
	$(function(){
		$('.service-profile').on('click',function(){ 
			var img = $(this).data('img');
			var description = $(this).data('description');
			var name = $(this).data('name');
			$('#pop_description').html(description);
			$('#pop_member').html(name);
			$('#pop_img').attr('src',img);
			console.log(img);
		});
	});
</script>
</body>
</html>