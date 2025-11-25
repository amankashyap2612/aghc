<!DOCTYPE html>
<html lang="en">
<head>
<?php include('common/header_script.php');?>
</head>
<body>
    <?php include('common/side.php'); ?>
    <?php include('common/header.php'); ?>
    <div class="content-wrap">
        <div class="main">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-6 p-r-0 title-margin-right">
                        <div class="page-header">
                            <div class="page-title">
                                <h1>News & Updates</h1>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                    <div class="col-lg-6 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="#">Dashboard</a></li>
                                    <li class="active">News & Updates</li>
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
                           <div class="card-header m-b-20">
								<div class="row form-group">
									<form action="<?=site_url('web-admin/news_and_update');?>" method="post">
										<div class="col-md-4">
											<select class="form-control" name="status">
												<option value="A" <?php echo (('A'==$status)?'selected':''); ?>>Activated</option>
												<option value="D" <?php echo (('D'==$status)?'selected':''); ?>>Deactivated</option>
											</select>
										</div>
										<div class="col-md-4">
											<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
											<input type="submit" class="form-control btn btn-success" value="Fetch">
										</div>
										<div class="col-md-4 text-right">
											<button class="btn btn-success form-control" type="button" data-toggle="modal" data-target="#addObject">Add</button>
										</div>
									</form>
								</div>
							</div>
                        </div>
                        <div class="card-body">
                            <table class="table f-s-13">
                                <thead>
                                    <tr>
                                        <th>S.no</th>  
                                        <th>News</th> 
										<th>Link</th>
                                        <th>Last Updated</th>
                                        <th>Updated By</th>
                                        <th>Action</th>
                                        <th>Edit</th>
                                    </tr>
                                </thead>
								<tbody>
                                    <?php $count = 1; if(isset($news)){ foreach($news as $obj){ ?>
										<tr>
											<td><?= $count++;?></td>
											<td><?= $obj->news; ?></td>
											<td><a href="<?= $obj->url; ?>" target="_blank">Link</a></td>
											<td><?= $obj->last_update; ?></td>
											<td><?= $user_info[$obj->update_by]->f_name; ?></td>
											<td id="object-<?=$obj->id?>"><?= ($obj->status == 'D')?'<a href="#"
											 data-src="'.site_url('/web-admin/news/change_news_status').'"   data-id="'.$obj->id.'" data-status="'.$obj->status.'" class="change-status badge badge-primary">ACTIVE</a>':'<a href="#" data-src="'.site_url('/web-admin/news/change_news_status').'" data-id="'.$obj->id.'" data-status="'.$obj->status.'" class="change-status badge badge-danger">DEACTIVE</a>'; ?></td>
											<td><button class="edit-object badge badge-primary" data-toggle="modal" data-target="#editObject" data-url="<?=$obj->url;?>" data-news="<?= $obj->news; ?>" data-id="<?= $obj->id; ?>" >Edit</button></td>
										</tr>
									<?php } } ?>
                                </tbody> 
                            </table>
                            <div class="m-t-10 text-center">
                            </div>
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
	
<div class="modal fade" id="addObject" role="dialog">
	<div class="modal-dialog modal-lg modal-full">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">News & Updates</h4>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-12">
						<form class="form-submit" method="post" action="<?=site_url('web-admin/news/add_news');?>">
							<div class="row">
								<div class="col-md-12 col-sm-12 form-group" >
									<label>News & Updates</label>
									<input type="text" name="news" class="form-control" placeholder="News & Updates">
								</div> 
							</div>
							<div class="row">
								<div class="col-md-12 col-sm-12 form-group" >
									<label>Link or URL</label>
									<input type="text" name="url" class="form-control" placeholder="Link or URL">
								</div>
							</div>
							<div class="row">
								<div class="col-md-12 col-sm-12 form-group">
									<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
									<button type="submit" class="btn btn-success form-control">Add News</button>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
    </div>
</div>
<!--End Add Home Slide-->

<!--Edit slider-->
	
<div class="modal fade" id="editObject" role="dialog">
	<div class="modal-dialog modal-lg modal-full">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">News & Update </h4>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-12">
						<form class="form-submit" method="post" action="<?= site_url('web-admin/news/update_news')?>">
							<div class="row">
								<div class="col-md-12 col-sm-12 form-group" >
									<label>News</label>
									<input type="text" name="edt_news" class="form-control" placeholder="Enter News">
								</div> 
							</div>
							<div class="row">
								<div class="col-md-12 col-sm-12 form-group" >
									<label>Link</label>
									<input type="text" name="edt_url" class="form-control" placeholder="Enter Link">
								</div>
							</div>
							<div class="row">
								<div class="col-md-12 col-sm-12 form-group">
									<input type="hidden" class="form-control" name="edt_id">
									<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
									<button type="submit" class="btn btn-success form-control">Update Service</button>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
    </div>
</div>
<?php include ('common/footer_script.php');?>
<?php include ('common/footer.php');?>
    <script>
        $( function() {
			$('.edit-object').on('click',function(){
				var id = $(this).data('id');
				var news = $(this).data('news'); 
				var url = $(this).data('url');
				
				$('input[name=edt_id]').attr('value',id);
				$('input[name=edt_news]').attr('value',news);
				$('input[name=edt_url]').attr('value',url);  
			});
		});
    </script>
</body>
</html>