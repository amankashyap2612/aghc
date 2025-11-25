<!DOCTYPE html>
<html lang="en">
<head>
<?php include('common/header_script.php');?>
<style>

</style>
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
                                <h1>Client Report</h1>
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
							<form action="<?=site_url('crm/client_report');?>" method="post">
								<div class="row">
									<div class="col-md-3">
										<input type="text" name="from_date" value="<?=$from_date?>" class="form-control datepicker">
										<label>From Date</label>
									</div>
									<div class="col-md-3">
										<input type="text" name="to_date" value="<?=$to_date?>" class="form-control datepicker">
										<label>To Date</label>
									</div>
									<div class="col-md-6">
										<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
										<input type="submit" class="form-control btn btn-success" value="Fetch">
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
                                        <th>Country code</th>                                   
                                        <th>Contact</th>                                   
                                        <th>Country</th>                                   
										<th>Create At</th>
										<th>Create By</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
									<tbody>
									<?php if(isset($client)){ $i=1; foreach($client as $obj){ ?>
									<tr>
                                        <td><?=$i++;?></td>
                                        <td><?=$obj->name;?></td>
                                        <td><?=$obj->country_code;?></td>
                                        <td><?=$obj->mobile_number;?></td>
                                        <td><?= $country_info[$obj->country_id]->name;?></td>
                                        <td><?=$obj->create_at;?></td>
                                        <td><?=$user_info[$obj->create_by]->f_name;?></td>
                                        <td>
											<button class="btn btn-success edit-object" data-id="<?=$obj->id;?>" data-name="<?=$obj->name;?>" data-email="<?=$obj->email;?>" data-contact="<?=$obj->mobile_number;?>" data-country="<?=$obj->country_id;?>" data-country_code="<?=$obj->country_code;?>" data-bs-toggle="modal" data-bs-target="#editObject"><i class="fa fa-eye"></i></button>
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
	
	<div class="modal fade" id="editObject" role="dialog">
	<div class="modal-dialog modal-lg modal-full">
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<p class="modal-title">Edit Client</p>
				<button type="button" class="close" data-bs-dismiss="modal">&times;</button>
			</div>
		<div class="modal-body">
				<form class="form-submit" method="post" action="<?= site_url('crm/client/edit_client')?>">
					<div class="row">
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Country</p>
							<select name="edit_country" class="form-control">
								<option value="">Choose Country</option>
								<?php foreach($countries as $obj){ ?>
								<option value="<?=$obj->id;?>" data-code="<?=$obj->phonecode;?>"><?=$obj->name;?></option>
								<?php } ?>
							</select>
						</div>
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Client Name(Not patient name)</p>
							<input type="text" name="edit_c_name" class="form-control" placeholder="Client Name">
						</div>
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Email Address</p>
							<input type="text" name="edit_email" class="form-control" placeholder="Email Address">
						</div>
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Code</p>
							<input type="text" name="edit_country_code" class="form-control" placeholder="XXXX" Readonly>
						</div>
						<div class="col-md-4 col-sm-12 form-group" >
							<p>Contact Number(M)</p>
							<input type="text" name="edit_contact_number" class="form-control" placeholder="Mobile Number">
						</div>
						<div class="col-md-4 col-sm-12 form-group">
							<input id="csrf-token" type="hidden" name="<?= csrf_token(); ?>" value="<?= csrf_hash(); ?>">
							<button type="submit" class="btn btn-success form-control m-t-40">Create Client</button>
						</div>
					</div>
				</form>
			</div>
		</div>
    </div>
</div>
<!--End Add Home Slide-->
<?php include('common/footer_script.php');?>

<script>

$(function(){
		$( "#datepicker" ).datepicker({
		maxDate : "-18y",
		changeYear: true,
		changeMonth: true
	});
	$( ".datepicker" ).datepicker({
		dateFormat: 'yy-mm-dd',
		changeYear: true,
		changeMonth: true
	});
	
	$(".delete-detail").on('click',function(){
		var id = $(this).data('id');
		$("#delete-button").data('id',id);
	});

	$("select[name=edit_country]").on("change",function(){
		var id = $(this).find(":selected").data("code");
		$("input[name=edit_country_code]").attr("value","+"+id);
	});
		$(document).on('click', '.edit-object', function () {
			var id = $(this).data("id");
			var name = $(this).data("name");
			var email = $(this).data("email");
			var contact = $(this).data("contact");
			var country = $(this).data("country");
			var countryCode = $(this).data("country_code");
			$("input[name='edit_c_id']").attr("value",id);
			$("input[name='edit_c_name']").attr("value",name);
			$("input[name='edit_email']").attr("value",email);
			$("input[name='edit_contact_number']").attr("value",contact);
			// $("input[name='edit_relation']").attr("value",relation);
			$("input[name='edit_country_code']").attr("value",countryCode);
			$("select[name='edit_country']").val(country);
		});
});
</script>

</body>
</html>