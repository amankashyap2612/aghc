<!DOCTYPE html>
<html lang="en">
<head>
<?php include('common/header_script.php');?>
<script type="text/javascript" src="<?= base_url('assets'); ?>/js/nicEdit-latest.js"></script> 
	<script type="text/javascript">
	//<![CDATA[
		bkLib.onDomLoaded(function() { new nicEditor({fullPanel : true}).panelInstance('main-content-text'); });
		bkLib.onDomLoaded(function() { new nicEditor({fullPanel : true}).panelInstance('bangla-content-text'); });
		bkLib.onDomLoaded(function() { new nicEditor({fullPanel : true}).panelInstance('nepali-content-text'); });
	//]]>
	</script>
</head>
<body>

    <?php include('common/side.php'); ?>
    <!-- /# sidebar -->
    <?php include('common/header.php'); ?>
    <div class="content-wrap">
        <div class="main">
            <div class="container-fluid">
                
                <div class="row">
                    <div class="col-lg-6 p-r-0 title-margin-right">
                        <div class="page-header">
                            <div class="page-title">
                                <h1>Add Web Pages</h1>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                    <div class="col-lg-6 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="#">Dashboard</a></li>
                                    <li class="active">Add Web Page</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                </div>
                <!-- /# row -->
                <section id="main-content">
                    <div class="card">
                        <div class="card-header m-b-20">
                            <div class="row">
                                <div class="col-md-12">
                                    <h4>Add New Page</h4>
                                </div>
                            </div>
                        </div>
							<form class="form-submit" action="<?= site_url('web-admin/web_pages/create_page'); ?>" method="post">
                        <div class="card-body">
								<div class="row">
									<div class="col-md-6 form-group">
										<label> Heading</label>
										<p><input class="form-control" type="text" name="heading"></p>
									</div>
								
									<div class="col-md-6 form-group">
										<label> Title</label>
										<p><input class="form-control" type="text" name="title"></p>
									</div>
								</div>
								<div class="row">
									<div class="col-md-6 form-group">
										<label> Keyword</label>
										<p><input class="form-control" type="text" name="keyword"></p>
									</div>
									<div class="col-md-6 form-group">
										<label> Description</label>
										<p><input class="form-control" type="text" name="description"></p>
									</div>
								</div>
								<div class="row">
									<div class="col-md-6 form-group">
										<label> URL  (After Domain | without: space | without: any special charector )</label>
										<p><input class="form-control" type="text" name="url"></p>
									</div>
									<div class="col-md-6 form-group">
										<label> Contact Form</label>
										<p>
											<select class="form-control" name="form">
												<option value="Y">Yes</option>
												<option value="N">NO</option>
											</select>
										</p>
									</div>
								</div>
								<!--
								<div class="row">
									<div class="col-md-12 form-group">
										<label><a class="btn btn-success" style="width:100%;" href="#" data-toggle="modal" data-target="#banner_image"><span class="btn-val">Banner Image</span></a></label>
										<p><img id="display-img" src="" style="width:100%;height:200px;"><input type="hidden" name="image_id" value=""></p>
									</div>
								</div>
								-->
								<div class="row">
									<div class="col-md-12 form-group">
										<label>English Content</label>
										<p><textarea id="main-content-text" class="form-control" name="main_content" ></textarea></p>
									</div>
								</div>
								<div class="row">
									<div class="col-md-12 form-group">
										<label>Bangla Content</label>
										<p><textarea id="bangla-content-text" class="form-control" name="bangla_content" ></textarea></p>
									</div>
								</div>
								<div class="row">
									<div class="col-md-12 form-group">
										<label>Nepali Content</label>
										<p><textarea id="nepali-content-text" class="form-control" name="nepali_content" ></textarea></p>
									</div>
								</div>
								<div class="row">
									<div class="col-md-12 form-group">
										<label> Header Script Option</label>
										<p><textarea class="form-control" name="header_script" style="height: 200px;" ></textarea></p>
									</div>
								</div>
								<div class="row">
									<div class="col-md-12 form-group">
										<label> Footer Script Option</label>
										<p><textarea class="form-control" name="footer_script" style="height: 200px;" ></textarea></p>
									</div>
								</div>
								<div class="row">
									<div class="col-md-12 form-group">
									<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
										<button type="submit" class="btn btn-success" style="width: 100%;"> <span class="btn-val">Add Page</span></button>
									</div>
								</div>
							</form>
						
                        </div>

                    </div>
                    
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="footer">
                                <p>This page was generated on <span id="date-time"><?= date('h:i a, d M Y')?>. </span> <a href="#" class="page-refresh">Refresh Page</a></p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <!--add slider-->
	
<div class="modal fade" id="banner_image" role="dialog">
	<div class="modal-dialog modal-lg modal-full">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">Demo Course</h4>
			</div>
			<div class="modal-body">
				<ul class="nav nav-tabs">
					<li ><a data-toggle="tab" href="#uploadadd">Upload Files</a></li>
					<li class="active"><a data-toggle="tab" href="#mediaadd">Media Library</a></li>
				</ul>
				<div class="tab-content">
					<div id="uploadadd" class="tab-pane fade">
						<form class="form-submit" style="margin:40px 0;" action="<?= site_url('web-admin/web_pages/upload_banner_img')?>" method="post" enctype="multipart/form-data">
							<input type="file" name="banner_images" multiple>
							<small>Image Size : (1200x800)</small>
							<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
							<button type="submit" class="btn btn-custom" style="margin-top:10px;"> <span class="btn-val">Upload</span></button>
						</form>
					</div>
					<div id="mediaadd" class="tab-pane fade in active">
						<div class="row">
							<div class="col-sm-12">
								
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" id="close" class="btn btn-default" data-dismiss="modal">Select</button>
			</div>
		</div>
    </div>
</div>
<!--End Add Home Slide-->


    <!-- jquery vendor -->
    <script src="<?= base_url('assets'); ?>/js/lib/jquery.min.js"></script>
    <script src="<?= base_url('assets'); ?>/js/lib/jquery.nanoscroller.min.js"></script>
    <!-- nano scroller -->
    <script src="<?= base_url('assets'); ?>/js/lib/menubar/sidebar.js"></script>
    <script src="<?= base_url('assets'); ?>/js/lib/preloader/pace.min.js"></script>
    <!-- sidebar -->
    <script src="<?= base_url('assets'); ?>/js/lib/bootstrap.min.js"></script>
    <!-- bootstrap -->
    <script src="<?= base_url('assets'); ?>/js/scripts.js"></script>
    <script src="<?= base_url('assets'); ?>/js/myjs.js"></script>
    <script src="<?= base_url('assets'); ?>/js/ckeditor.js"></script>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
	
	
	
    <script>
        $( function() {
            $( "#datepicker" ).datepicker({
                maxDate : "-18y",
                changeYear: true,
                changeMonth: true
            });
            $( "#datepicker1,#datepicker2" ).datepicker({
                changeYear: true,
                changeMonth: true
            });
			$('.img-select').on('click',function(){
				$("li").removeClass('bg-color-active');
				$(this).parent().parent('li').addClass('bg-color-active');
				
				//alert($(this).data('id'));
				var img_src = $(this).attr('src');
				var img_id = $(this).data('id');
				$('#display-img').attr('src',img_src);
				$('input[name=image_id]').attr('value',img_id);
			});
			
		});
    </script>
</body>
</html>