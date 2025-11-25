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
								<?=$page_info->main_content;?>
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