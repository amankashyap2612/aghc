<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>
<?php include('default/new_header_script.php');?>
</head>
<body class="stretched">
	<div id="wrapper" class="clearfix">
		<?php include ('default/new_navbar.php');?>
		<?php include ('default/banner.php');?>
		<?php if(isset($management_board_member) || isset($advisory_board_member)){ ?>
		<section id="content">
			<div class="content-wrap">
				<div class="container clearfix">
					<div class="row">
						<!-- Post Content
						============================================= -->
						<div class="postcontent">
							<div class="tabs clearfix" id="tab-1">
								<ul class="tab-nav">
									<li><a href="#tabs-1">Management Board Member</a></li>
									<li><a href="#tabs-2">Advisory Board Member</a></li>
								</ul>
								<div class="tab-container">
									<div class="tab-content" id="tabs-1">
										<div class="container mt-3">  
											<div class="row"> 
												<?php if(isset($management_board_member)){ foreach($management_board_member as $member){ $descrip = explode(" ",$member->description); ?>
													<div class="oc-item col-md-3 col-sm-6 col-12 mt-3 p-2">
														<div class="product wdt">

															<div class="product-desc ">
																<div class="board-image">
																	<img title="<?= $member->name;?>" class="board-image" alt="<?= $member->name;?>" src="<?= base_url("assets/images/". $image_detail[$member->img_id] );?>" >
																</div>
																<div class="product-title">
																	<h3 class="text-center"><a href="#" class="fs-6"><?= $member->name;?></a></h3>
																</div>
																<div class="product-price fs-7 text-center"><ins><?= $member->position;?></ins></div> 
																<div class="product-rating text-center">
																	<p class="font-12 text-center mb-0"><?php $i=0; foreach($descrip as $word){ if($i<10){ echo $word.' '; } $i++; } ?></p>
																	<a href="#" class="badge badge-success font-10 text-dark read" data-bs-toggle="modal" data-bs-target="#board-member-profile" data-description="<?= $member->description?>" data-img="<?=base_url("assets/images/".$image_detail[$member->img_id]);?>" data-name="<?=$member->name;?>" data-position="<?=$member->position;?>">Read More</a>
																</div>
															</div>
														</div>
													</div>
												<?php  } } ?>
											</div>
										</div>
									</div>
									<div class="tab-content" id="tabs-2">
										<div class="container mt-3">  
											<div class="row"> 
											<?php if(isset($advisory_board_member)){ foreach($advisory_board_member as $member){ $descrip = explode(" ",$member->description); ?>
												<div class="oc-item col-md-3 col-sm-6 col-12 mt-3 p-2">
													<div class="product wdt">

														<div class="product-desc ">
															<div class="board-image">
																<img title="<?= $member->name;?>" class="board-image" alt="<?= $member->name;?>" src="<?= base_url("assets/images/". $image_detail[$member->img_id] );?>" >
															</div>
															<div class="product-title">
																<h3 class="text-center"><a href="#" class="fs-6"><?= $member->name;?></a></h3>
															</div>
															<div class="product-price fs-7 text-center"><ins><?= $member->position;?></ins></div> 
															<div class="product-rating text-center">
																<p class="font-12 text-center mb-0"><?php $i=0; foreach($descrip as $word){ if($i<10){ echo $word.' '; } $i++; } ?></p>
																<a href="#" class="badge badge-success font-10 text-dark read" data-bs-toggle="modal" data-bs-target="#board-member-profile" data-description="<?= $member->description?>" data-img="<?=base_url("assets/images/".$image_detail[$member->img_id]);?>" data-name="<?=$member->name;?>" data-position="<?=$member->position;?>">Read More</a>
															</div>
														</div>
													</div>
												</div>
											<?php  } } ?>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<?php } ?>
		<?php include('default/footer.php');?>
	</div>
	<div class="modal" id="board-member-profile" tabindex="-1" role="dialog">
		<div class="modal-dialog modal-lg">
			<div class="modal-content" >
				<div class="modal-header bg-color text-white">
					<span id="pop_name"></span><button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-hidden="true"></button>
				</div>
				<div class="modal-body" >
					<div class="pop_work">
						<img id="pop_img" class="board_pop_image" src="" >
						<p id="pop_member" class="fs-3 mb-0"></p>
						<hr>
						<p id="pop_description" class="text-dark text-justify"></p>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php include('default/footer_script.php');?>
	<script>
	//$(document).load(function () {
	$(document).ready(function() { 
		$('.read').on('click',function(){
			var img = $(this).data('img'); 
			var name = $(this).data('name'); 
			var position = $(this).data('position'); 
			var description = $(this).data('description');

			$('#pop_name').html(name);
			$('#pop_member').html(position);
			$('#pop_description').html(description);

			$('#pop_img').attr('src',img);
			$('#pop_img').attr('title',name);
			$('#pop_img').attr('alt',name);
		});
		
		<?php if($type_name == "Board"){ ?>
			$( "#tab-1" ).tabs({ active: 0 });
		<?php }else{ ?>
			$( "#tab-1" ).tabs({ active: 1 });
		<?php } ?>
	});
	</script>
</body>
</html>