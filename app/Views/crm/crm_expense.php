<!DOCTYPE html>
<html lang="en">
<head>
    <?php include('common/header_script.php'); ?>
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
                                <h1>Categories</h1>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                    <div class="col-lg-6 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb float-end p-2">
                                    <li class="p-l-5"><a href="#">Dashboard</a></li>
                                    <li class="p-l-5"><a href="#">/</a></li>
                                    <li class="p-l-5"><a href="#">Categories</a></li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                </div>
                <!-- /# row -->
                <section id="main-content">
                    <div class="card">
						<div class="card-header">
							<form action="<?=site_url('');?>" method="post">
								<div class="row">
									<div class="col-md-6">
										<select class="form-control" name="status">
											<option value="A" <?php echo (('A'==$status)?'selected':''); ?>>Activated</option>
											<option value="D" <?php echo (('D'==$status)?'selected':''); ?>>Deactivated</option>
										</select>
									</div>
									<div class="col-md-3">
										<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
										<input type="submit" class="form-control btn btn-success" value="Fetch">
									</div>
									<div class="col-md-3">
									
										<button type="button" class="form-control btn btn-success add-button" data-bs-toggle="modal" data-bs-target="#addObject">Add</button>
									
									</div>
								</div>
							</form>
                        </div>
                        <div class="card-body">
							<table class="table f-s-13">
                                <thead>
                                    <tr>
                                        <th>S.no</th>
                                        <th>Name</th>                                   
										<th>Create At</th>
										<th>Create By</th>
										<th>Update By</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
								<tbody>
									<?php if(isset($expense_type)){ $i=1; foreach($expense_type as $obj){ ?>
									<tr>
                                        <td><?=$i++;?></td>
                                        <td><?=$obj->name;?></td>
                                        <td><?=$obj->create_at;?></td>
                                        <td><?=$user_info[$obj->create_by]->f_name;?></td>
                                        <td><?=$user_info[$obj->update_by]->f_name;?></td>
                                        <td>
											<button class="btn btn-success edit-object" data-id="<?=$obj->id;?>" data-name="<?=$obj->name;?>" data-bs-toggle="modal" data-bs-target="#editObject"><i class="fa fa-eye"></i></button>
										</td>
                                    </tr>
									<?php } } ?>
								</tbody>
							</table>
							<div class="m-t-10 text-center"></div>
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
				<p class="modal-title">Add Expense Categories</p>
				<button type="button" class="close" data-bs-dismiss="modal">&times;</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-12 attach-details">
						<form class="form-submit" method="post" action="<?= site_url('crm/expense/add_expensetype');?>">
							<div class="row">
									<label>Categories Name</label>
								<div class="col-md-6 col-sm-6 form-group" >
									<input type="text" name="name" class="form-control" placeholder="Category Name">
								</div>
								<div class="col-md-6 col-sm-6 form-group">
									<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
									<button type="submit" class="btn btn-success form-control" data-loading-text="Please Wait...!">Add</button>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
    </div>
</div>

<div class="modal fade" id="editObject" role="dialog">
	<div class="modal-dialog modal-lg modal-full">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<p class="modal-title">Update Categories</p>
				<button type="button" class="close" data-bs-dismiss="modal">&times;</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-12 attach-details">
						<form class="form-submit" method="post" action="<?= site_url('crm/expense/update')?>">
							<div class="row">
									<label>Categories Name</label>
								<div class="col-md-6 col-sm-6 form-group" >
									<input type="text" name="edt_name" class="form-control" placeholder="Category Name">
								</div>
								<div class="col-md-6 col-sm-6 form-group">
									<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
									<input type="hidden" name="edt_id" value="">
									<button type="submit" class="btn btn-success form-control" data-loading-text="Please Wait...!">Update</button>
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
<?php include('common/footer_script.php'); ?>
<script>
$(document).ready(function () {
    AjaxInit()
});

$(document).ajaxComplete(function () {
    AjaxInit()
});

function AjaxInit() {
	$('.edit-object').on('click',function(){
		var id = $(this).data("id");
		var name = $(this).data("name");
	
		$("input[name='edt_name']").attr("value",name);
		$("input[name='edt_id']").attr("value",id);
	});
	$('.add-button').on('click',function(){
		$("input[name='name']").attr("value","");
		$("input[name='url']").attr("value","");
		$("input[name='sort_count']").attr("value","");
	});
}
</script>
</body>
</html>