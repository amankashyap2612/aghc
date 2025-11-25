<!DOCTYPE html>
<html lang="en">
<head>
    <?php include('common/header_script.php');?>
	 <!--<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />-->
	  <link rel="stylesheet" href="<?= site_url('assets'); ?>/css/leaflet.css" />
	<style>
.chart-samples ul { list-style: none; }

.chart-samples h4 {
	text-transform: uppercase;
	margin-bottom: 20px;
	font-weight: 400;
}

.chart-samples li {
	font-size: 16px;
	line-height: 2.2;
	font-weight: 600;
}

.chart-samples li a:not(:hover) { color: #AAA; }
    /* Adjust map size and style */
    #map {
      height: 325px;
      width: 100%;
      background-color: white;
    }

    /* Style for each country */
    .country {
      fill: blue !important;
    }

    /* Style for hover effect */
    .country:hover {
      fill: orange !important;
    }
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
                    <div class="col-lg-6 p-r-0">
                        <div class="page-header">
                            <div class="page-title">
							    <h1>Hello <?= $session['f_name']; ?>, <span>Welcome Here</span></h1>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                    <div class="col-lg-6 p-l-0">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb float-end p-2">
                                    <li class="p-l-5"><a href="#">Dashboard</a></li>
                                    <li class="p-l-5"><a href="#">/</a></li>
                                    <li class="p-l-5"><a href="#">Home</a></li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                </div>
                <!-- /# row -->
                <section id="main-content">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="stat-widget-eight">
                                    <div class="stat-header">
                                        <div class="header-title pull-left">Client Registration</div>
                                    </div>
                                    <div class="clearfix"></div>
                                    <div class="stat-content">
                                        <div class="pull-left">
                                            <i class="ti-arrow-up color-success"></i>
                                            <span class="stat-digit"> <?=$count['client'];?></span>
                                        </div>
										 
                                        <div class="pull-right">                                          
                                            <span class="progress-stats">100%</span>
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
                                    <div class="progress">
                                        <div class="progress-bar progress-bar-primary w-100" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                                            <span class="sr-only">100% Candidate</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="stat-widget-eight">
                                    <div class="stat-header">
                                        <div class="header-title pull-left">Join Us</div>
                                    </div>
                                    <div class="clearfix"></div>
                                    <div class="stat-content">
                                        <div class="pull-left">
                                            <i class="ti-arrow-up color-success"></i> 
                                        </div>
                                        <div class="pull-right">
                                            <span class="progress-stats">23%</span>
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
                                    <div class="progress">
                                        <div class="progress-bar progress-bar-success w-70" role="progressbar" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100">
                                            <span class="sr-only">25% Complete</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="stat-widget-eight">
                                    <div class="stat-header">
                                        <div class="header-title pull-left">Query Us</div>
                                    </div>
                                    <div class="clearfix"></div>
                                    <div class="stat-content">
                                        <div class="pull-left">
                                            <i class="ti-arrow-up color-danger"></i>
                                            <span class="stat-digit"> <?=$count['queries'];?> </span>
                                        </div>
                                        <div class="pull-right">
                                            <span class="progress-stats"></span>
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
                                    <div class="progress">
                                        <div class="progress-bar progress-bar-warning w-70" role="progressbar" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100">
                                            <span class="sr-only">70% Complete</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="row">
                                <div class="col-lg-7">
									<div class="card">
									 <h4>Client Registration in chart</h4>
										<div class="stat-widget-eight">
											<div class="row clearfix">
												<div class="col-lg-12 bottommargin" style="min-height: 290px;"><canvas id="chart-0"></canvas></div>
											</div>
											<!-- Charts Area End -->
											<div class="line"></div>
										</div>
									</div>
								</div>
                                <div class="col-lg-5">
                                    <div class="card alert">
                                        <div class="card-body" style="height:350px; overflow:auto;">
                                            <h4>Last 10 queries</h4>
                                            <hr>
                                            <table class="table f-s-11 table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Sno.</th>
                                                        <th>Client</th>
                                                        <th>Status</th>
                                                        <th>Created</th>
                                                        <!--<th>Updayed by</th>-->
                                                        <th>View</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if(isset($last_ten_queries)){ $count=1; foreach($last_ten_queries as $obj){ ?>
                                                    <tr>
                                                        <td><?= $count;?></td>
                                                        <td><?= $clients_info[$obj->client_id]->name; ?> </td>
                                                        <td><?= $obj->status; ?></td>
                                                        <td><?= $obj->create_at; ?></td>
                                                     <!--   <td><?= $obj->update_by; ?></td>-->
                                                        <td><a class="badge badge-success" href="<?= site_url("crm/crm_client"); ?>"><i class="ti ti-eye"></i></a></td>
                                                    </tr>
                                                    <?php $count++;} }  ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /# column -->
                        
                    </div>
                    
                     <div class="row">
						<div class="col-lg-6">
							<div class="card alert">
								<div class="card-body" style="height:350px; overflow:auto;">
									<h4>Hospitals</h4>
									<hr>
									<table class="table f-s-11 table-striped">
										<thead>
											<tr>
												<th>Sno.</th>
												<th>Name</th>
												<th>Address</th>
											</tr>
										</thead>
										<tbody>
											<?php if(isset($hospitals)){ $count=1; foreach($hospitals as $obj){ ?>
											<tr>
												<td><?= $count; ?></td>
												<td><?= $obj->name; ?></td>
												<td><?= $obj->address; ?></td>
											</tr>
											<?php $count++; } } ?>
										</tbody>
									</table>
								</div>
							</div>
                        </div>
                       <div class="col-lg-6">
                                    <div class="card alert">
                                        <div class="card-body" style="height:350px; overflow:auto;">
                                            <h4>Your Last 10 queries</h4>
                                            <hr>
                                            <table class="table f-s-11 table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Sno.</th>
                                                        <th>Client</th>
                                                        <th>Status</th>
                                                        <th>Created</th>
                                                        <!--<th>Updayed by</th>-->
                                                        <th>View</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if(isset($last_ten_queries)){ $count=1; foreach($last_ten_queries as $obj){ ?>
                                                    <tr>
                                                        <td><?= $count;?></td>
                                                        <td><?= $clients_info[$obj->client_id]->name; ?> </td>
                                                        <td><?= $obj->status; ?></td>
                                                        <td><?= $obj->create_at; ?></td>
                                                     <!--   <td><?= $obj->update_by; ?></td>-->
                                                        <td><a class="badge badge-success" href="<?= site_url("crm/crm_client"); ?>"><i class="ti ti-eye"></i></a></td>
                                                    </tr>
                                                    <?php $count++;} }  ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                    </div>
                     <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="stat-widget-eight">
                                  <div id="map"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /# row -->
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="footer">
                                <p>This dashboard was generated on <span id="date-time"></span> <a href="#" class="page-refresh">Refresh Dashboard</a></p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <div id="search">
        <button type="button" class="close">×</button>
        <form>
            <input type="search" value="" placeholder="type keyword(s) here" />
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>
    <script src="<?= base_url('assets/'); ?>/js/lib/jquery.min.js"></script>
    <!-- jquery vendor -->
    <script src="<?= base_url('assets/'); ?>/js/lib/jquery.nanoscroller.min.js"></script>
    <!-- nano scroller -->
    <script src="<?= base_url('assets/'); ?>/js/lib/menubar/sidebar.js"></script>
    <script src="<?= base_url('assets/'); ?>/js/lib/preloader/pace.min.js"></script>
    <!-- sidebar -->
    <script src="<?= base_url('assets/'); ?>/js/lib/bootstrap.min.js"></script>
    <script src="<?= base_url('assets/'); ?>/js/scripts.js"></script>
	<script src="<?= base_url('assets/'); ?>/js/chart.js"></script>
	<script src="<?= base_url('assets/'); ?>/js/chart-utils.js"></script>
	<script src="<?= base_url('assets/'); ?>/js/chart-utils.js"></script>
	<script src="<?= base_url('assets/'); ?>/js/leaflet.js"></script>
	<script>
	// for dashboard map
	const map = L.map('map').setView([28.5, 77.2], 8);

	  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
		attribution: '&copy; OpenStreetMap contributors'
	  }).addTo(map);

	  const hospitalLocations = [{
		  name: "Amrita Hospital",
		  coordinates: [28.4249251, 77.3506883],
		  image: "<?= base_url('assets/images/hospitals'); ?>/1696403903_e218e84137050d248661.jpg"
		},
		{
		  name: "Apollo Hospital",
		  coordinates: [28.541314, 77.2806433],
		  image: "<?= base_url('assets/images/hospitals'); ?>/1696399849_4dafffaccaf4058f2239.jpg"
		},
		{
		  name: "Artemis Hospital",
		  coordinates: [28.439950, 77.096697],
		  image: "<?= base_url('assets/images/hospitals'); ?>/1696404593_ceadb421b4c2e61e0e3e.png"
		},
		{
			name: "CK Birla Hospital",
			coordinates: [26.850977, 75.792662],
			image: "<?= base_url('assets/images/hospitals'); ?>/1683890100_696dd44c834aa1df9b4d.jpg"
		},
		{
		  name: "Tulip Multispeciality",
		  coordinates: [28.9914373, 77.0293884],  
		  image: "<?= base_url('assets/images/hospitals'); ?>/1683889278_206510cfcfa21253ce90.jpg"
		},
	  ];

	  hospitalLocations.forEach(location => {
		const customIcon = L.icon({
		  iconUrl: location.image,
		  iconSize: [40, 40], // Adjust the icon size as needed
		  iconAnchor: [20, 40], // Adjust the anchor point of the icon
		  popupAnchor: [0, -40] // Adjust the popup position relative to the icon
		});

		const marker = L.marker(location.coordinates, {
		  icon: customIcon
		}).addTo(map);

		marker.bindPopup(location.name);

		marker.on('mouseover', function(e) {
		  this.openPopup();
		});

		marker.on('mouseout', function(e) {
		  this.closePopup();
		});
	  });
	
		// end dashboard map
		
		// client chart
		var presets = window.chartColors;
		var utils = Samples.utils;
		var inputs = {
			min: -100,
			max: 100,
			count: 8,
			decimals: 2,
			continuity: 1
		};

		function generateData(config) {
			return utils.numbers(utils.merge(inputs, config || {}));
		}

		function generateLabels(config) {
			return utils.months(utils.merge({
				count: inputs.count,
				section: 3
			}, config || {}));
		}

		var options = {
			maintainAspectRatio: false,
			spanGaps: false,
			elements: {
				line: {
					tension: 0.000001
				}
			},
			plugins: {
				filler: {
					propagate: false
				}
			},
			scales: {
				xAxes: [{
					ticks: {
						autoSkip: false,
						maxRotation: 0
					}
				}]
			}
		};

		[false, 'origin', 'start', 'end'].forEach(function(boundary, index) {

			// reset the random seed to generate the same data for all charts
			utils.srand(8);

			new Chart('chart-' + index, {
				type: 'line',
				data: {
					labels: generateLabels(),
					datasets: [{
						backgroundColor: utils.transparentize(presets.green),
						borderColor: presets.green,
						data: generateData(),
						label: 'Dataset',
						fill: boundary
					}]
				},
				options: utils.merge(options, {
					title: {
						text: 'fill: ' + boundary,
						display: true
					}
				})
			});
		});


		function toggleSmooth(btn) {
			var value = btn.classList.toggle('btn-on');
			Chart.helpers.each(Chart.instances, function(chart) {
				chart.options.elements.line.tension = value? 0.4 : 0.000001;
				chart.update();
			});
		}

		function randomize() {
			var seed = utils.rand();
			Chart.helpers.each(Chart.instances, function(chart) {
				utils.srand(seed);

				chart.data.datasets.forEach(function(dataset) {
					dataset.data = generateData();
				});

				chart.update();
			});
		}
		// end client chart
	</script>
</body>
</html>