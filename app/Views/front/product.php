<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>
<?php include ('default/header_script.php');?>
<style>

input {
  outline: 0;
  border-width: 0 0 2px;
  border-color: #00adcb
}
input:focus {
  border-color: #016b9e;
  outline: 1px dotted #000
}
 textarea { 
    border-style: none; 
    border-color: Transparent; 
    overflow: auto;        
  }
</style>
</head>
<body class="stretched">
 <div id="wrapper" class="clearfix">
 <?php include ('default/navbar.php');?>
		<?php include ('default/slider.php');?>
		
		<section id="content">
			<div class="content-wrap">
				
				<hr>
				<section class="container">
					<!-- Tab Nav -->
					<div class="nav-wrapper position-relative mb-2">
						<ul class="nav nav-pills nav-fill flex-column flex-md-row" id="tabs-text" role="tablist">
							<li class="nav-item">
								<a class="nav-link mb-sm-3 mb-md-0 active " id="tabs-text-1-tab" data-bs-toggle="tab" href="#tabs-text-1" role="tab" aria-controls="tabs-text-1" aria-selected="true">Best </a>
							</li>
							<li class="nav-item">
								<a class="nav-link mb-sm-3 mb-md-0" id="tabs-text-2-tab" data-bs-toggle="tab" href="#tabs-text-2" role="tab" aria-controls="tabs-text-2" aria-selected="false">Newest</a>
							</li>
							<li class="nav-item">
								<a class="nav-link mb-sm-3 mb-md-0" id="tabs-text-3-tab" data-bs-toggle="tab" href="#tabs-text-3" role="tab" aria-controls="tabs-text-3" aria-selected="false">Top Seller</a>
							</li>
						</ul>
					</div>
					<!-- End of Tab Nav -->
					<!-- Tab Content -->
					<div class="card border-0">
						<div class="card-body p-0">
							<div class="tab-content" id="tabcontent1">
								<div class="tab-pane fade show active" id="tabs-text-1" role="tabpanel" aria-labelledby="tabs-text-1-tab">
									<div id="oc-portfolio" class="owl-carousel portfolio-carousel carousel-widget" data-pagi="false" data-items-xs="1" data-items-sm="2" data-items-md="3" data-items-lg="4">
										<?php foreach($products as $pro)
										{
										?>
										<div class="portfolio-item">
											<div class="portfolio-image">
												<a href="#">
													<img src="<?= base_url("assets/images/".$images[$pro->img_id]->location );?>" alt="Open Imagination">
												</a>
												<div class="bg-overlay">
													<div class="bg-overlay-content dark" data-hover-animate="fadeIn" data-hover-speed="350">
														<a   href="#myModal1" data-lightbox="inline" data-description="<?= $pro->description;?>" data-price="<?= $pro->price;?>" data-name="<?= $pro->name;?>" data-img="<?= base_url("assets/images/".$images[$pro->img_id]->location );?>"  class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeInUpSmall" data-hover-speed="350"><i class="icon-eye"></i></a>
													</div>
													<div class="bg-overlay-bg dark" data-hover-animate="fadeIn" data-hover-speed="350"></div>
												</div>
											</div>
											<div class="portfolio-desc">
												<h3><a href="#"><?= $pro->name;?></a></h3>
												
											</div>
										</div>
										<?php
										}
										?>
									</div>
								</div>
								<div class="tab-pane fade" id="tabs-text-2" role="tabpanel" aria-labelledby="tabs-text-2-tab">
										<div id="oc-portfolio" class="owl-carousel portfolio-carousel carousel-widget" data-pagi="false" data-items-xs="1" data-items-sm="2" data-items-md="3" data-items-lg="4">
										
										<?php foreach($produc as $pro)
										{
										?>
										
										<div class="portfolio-item">
											<div class="portfolio-image">
												<a href="#">
													<img src="<?= base_url("assets/images/".$images[$pro->img_id]->location );?>" alt="Open Imagination">
												</a>
												<div class="bg-overlay">
													<div class="bg-overlay-content dark" data-hover-animate="fadeIn" data-hover-speed="350">
														<!--<a href="<?= site_url('/product_detail/'.$pro->id);?>" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeInUpSmall" data-hover-speed="350"><i class="icon-arrow-right"></i></a>-->
														<a   href="#myModal1" data-lightbox="inline" data-description="<?= $pro->description;?>" data-price="<?= $pro->price;?>" data-name="<?= $pro->name;?>" data-img="<?= base_url("assets/images/".$images[$pro->img_id]->location );?>"  class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeInUpSmall" data-hover-speed="350"><i class="icon-eye"></i></a>
													</div>
													<div class="bg-overlay-bg dark" data-hover-animate="fadeIn" data-hover-speed="350"></div>
												</div>
											</div>
											<div class="portfolio-desc">
												<h3><a href="#"><?= $pro->name;?></a></h3>
												<span><a href="#">Media</a>, <a href="#">Icons</a></span>
											</div>
										</div>
										
										<?php
										}
										?>
										
									</div>
								</div>
								<div class="tab-pane fade" id="tabs-text-3" role="tabpanel" aria-labelledby="tabs-text-3-tab">
									<div id="oc-portfolio" class="owl-carousel portfolio-carousel carousel-widget" data-pagi="false" data-items-xs="1" data-items-sm="2" data-items-md="3" data-items-lg="4">
										
										<?php foreach($prod as $pro)
										{
										?>
										
										<div class="portfolio-item">
											<div class="portfolio-image">
												<a href="#">
													<img src="<?= base_url("assets/images/".$images[$pro->img_id]->location );?>" alt="Open Imagination">
												</a>
												<div class="bg-overlay">
													<div class="bg-overlay-content dark" data-hover-animate="fadeIn" data-hover-speed="350">
														<!--<a href="<?= site_url('/product_detail/'.$pro->id);?>" class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeInUpSmall" data-hover-speed="350"><i class="icon-eye"></i></a>-->
														<a   href="#myModal1" data-lightbox="inline" data-description="<?= $pro->description;?>" data-price="<?= $pro->price;?>" data-name="<?= $pro->name;?>" data-img="<?= base_url("assets/images/".$images[$pro->img_id]->location );?>"  class="overlay-trigger-icon bg-light text-dark" data-hover-animate="fadeInDownSmall" data-hover-animate-out="fadeInUpSmall" data-hover-speed="350"><i class="icon-eye"></i></a>
														 
													</div>
													<div class="bg-overlay-bg dark" data-hover-animate="fadeIn" data-hover-speed="350"></div>
												</div>
											</div>
											<div class="portfolio-desc">
												<h3><a href="#"><?= $pro->name;?></a></h3>
												<span><a href="#">Media</a>, <a href="#">Icons</a></span>
											</div>
										</div>
										
										<?php
										}
										?>
										
									</div>
								</div>
							</div>
						</div>
					</div>
				<!-- End of Tab Content -->
				</section>
				<div class="section footer-stick">
					<h4 class="text-uppercase center">What <span>Clients</span> Say?</h4>

					<div class="fslider testimonial testimonial-full" data-animation="fade" data-arrows="false">
						<div class="flexslider">
							<div class="slider-wrap">
								<div class="slide">
									<div class="testi-image">
										<a href="#"><img src="<?= base_url('assets/include/images/new/client/user.png');?>" alt="Customer Testimonails"></a>
									</div>
									<div class="testi-content">
										<p style="text-align: center;">Best and Quility product I get From here.</p>
										<div class="testi-meta">
											Rahul Sinha
											<span>AGHC User</span>
										</div>
									</div>
								</div>
								<div class="slide">
									<div class="testi-image">
										<a href="#"><img src="<?= base_url('assets/include/images/new/client/user.png');?>" alt="Customer Testimonails"></a>
									</div>
									<div class="testi-content">
										<p style="text-align: center;">I found best and lowest Price Products & medicine Guess What I recived it on Time </p>
										<div class="testi-meta">
											Richa Chadda
											<span>AGHC User</span>
										</div>
									</div>
								</div>
								<div class="slide">
									<div class="testi-image">
										<a href="#"><img src="<?= base_url('assets/include/images/new/client/user.png');?>" alt="Customer Testimonails"></a>
									</div>
									<div class="testi-content">
										<p style="text-align: center;">Incidunt deleniti blanditiis quas aperiam recusandae consequatur ullam quibusdam cum libero illo rerum!</p>
										<div class="testi-meta">
											John Doe
											<span>XYZ Inc.</span>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		
<!-- Modal -->
<div class="modal1 mfp-hide" id="myModal1">
	<div class="block mx-auto" style="background-color: #FFF; max-width: 700px;">
		<div class="row m-0">
			<div class="col-md-6 " data-height-xl="456" data-height-lg="456" data-height-md="456" data-height-sm="0" data-height-xs="0" style="background-size: cover; background-position: center;"  id="display-img"></div>
			<div class="col-md-6 col-padding" data-height-xl="456" data-height-lg="456" data-height-md="456" data-height-sm="456" data-height-xs="456">
				<div>
				<form action="#" class="row mb-0" style="max-width: 300px;">
					<div class="col-12 form-group">
						<label for="" class="text-capitalize fw-semibold">Name</label>
						<input type="text"  name="name" value="" readonly />
					</div>
					<div class="col-12 form-group">
						<label for="" class="text-capitalize fw-semibold">Quantity:</label>
						<input type="number" id="quantity" name="quantity" value="1"  />
					</div>
					<div class="col-12 form-group">
						<label for="" class="text-capitalize fw-semibold">Price:</label>
						<input type="text" id="price" name="price" value=""  readonly />
					</div>
					<div class="col-12 form-group">
						<label for="" class="text-capitalize fw-semibold"> Total Price:</label>
						<input type="text" id="price" name="total" value=""  readonly />
					</div>
					<div class="col-12 form-group">
						<textarea name="description" class="" readonly></textarea>
					</div>
					<div class="col-12 form-group">
						<button type="submit" class="button button-rounded button-small button-dark m-0" value="submit">Buy Now</button>
					</div>
				</form>
				<p class="mb-0"><small class="fw-light"><em>* No Credit Card Required</em></small></p>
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
			$('.overlay-trigger-icon').on('click',function(){
				var name = $(this).data('name');
				var price = $(this).data('price');
				var quantity = 1;
				var total = price*quantity;
				var description = $(this).data('description');
				var img_src = $(this).data('img');
				$('input[name=name]').attr('value',name);
				
				$('input[name=price]').attr('value',price);
				$('input[name=total]').attr('value',total);
				$('textarea[name=description]').val(description);
				$("#display-img").css("background-image", "url(" + img_src + ")");
				
				
			});
			
			
			$('#quantity').on('change', function(){
				
				var quantity = $("#quantity").val();
					var iPrice = $("#price").val();

					var total = quantity * iPrice;

					$("#total_price").val(total); 
					$('input[name=total]').attr('value',total);
					
					$('input[type=number]').on('mouseup keyup', function () {
					  $(this).val(Math.min(10, Math.max(1, $(this).val())));
					});
			});
			
			
			
		});
	</script>

</body>
</html>