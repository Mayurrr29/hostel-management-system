<?php
session_start();
include('includes/config.php');
include('includes/checklogin.php');
check_login();

?>
<!doctype html>
<html lang="en" class="no-js">

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="description" content="">
	<meta name="author" content="">
	<meta name="theme-color" content="#3e454c">
	
	<title>DashBoard</title>
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
	<link rel="stylesheet" href="css/bootstrap-social.css">
	<link rel="stylesheet" href="css/bootstrap-select.css">
	<link rel="stylesheet" href="css/fileinput.min.css">
	<link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
	<link rel="stylesheet" href="css/style.css">


</head>



	<div class="ts-main-content">
		<?php include("includes/sidebar.php");?>
		<div class="content-wrapper">
			<div class="container-fluid">

<div class="row dashboard-row" >
					<div class="col-md-12">

						<h2 class="page-title">Dashboard</h2>
						
						<div class="row">
							<div class="col-md-12">
		<div class="row">
									<div class="col-md-3">
										<div class="panel panel-default">
											<div class="panel-body bk-primary text-light">
												<div class="stat-panel text-center">
													<i class="fa fa-user-circle fa-3x text-white mb-3"></i>
													<div class="stat-panel-number h1 "><?php echo $_SESSION['username'] ?? 'User'; ?></div>
													<small class="text-light-50">ID: <?php echo $_SESSION['id'] ?? '123'; ?></small>
												</div>
											</div>
											<a href="my-profile.php" class="block-anchor panel-footer">View Profile <i class="fa fa-arrow-right"></i></a>
										</div>
									</div>
									<div class="col-md-3">
										<div class="panel panel-default">
											<div class="panel-body bk-success text-light">
												<div class="stat-panel text-center">
													<i class="fa fa-bed fa-3x text-white mb-3"></i>
													<div class="stat-panel-number h1 ">Room 101</div>
													<small class="text-light-50">4-Seater</small>
												</div>
											</div>
											<a href="room-details.php" class="block-anchor panel-footer">Room Details <i class="fa fa-arrow-right"></i></a>
										</div>
									</div>
									<div class="col-md-3">
										<div class="panel panel-default">
											<div class="panel-body bk-warning text-light">
												<div class="stat-panel text-center">
													<i class="fa fa-exclamation-triangle fa-3x text-white mb-3"></i>
													<div class="stat-panel-number h1 ">0</div>
													<small class="text-light-50">Pending Complaints</small>
												</div>
											</div>
											<a href="my-complaints.php" class="block-anchor panel-footer">View Complaints <i class="fa fa-arrow-right"></i></a>
										</div>
									</div>
									<div class="col-md-3">
										<div class="panel panel-default">
											<div class="panel-body bk-info text-light">
												<div class="stat-panel text-center">
													<i class="fa fa-comment fa-3x text-white mb-3"></i>
													<div class="stat-panel-number h1 ">5</div>
													<small class="text-light-50">Feedback Given</small>
												</div>
											</div>
											<a href="feedback.php" class="block-anchor panel-footer">Give Feedback <i class="fa fa-arrow-right"></i></a>
										</div>
									</div>
						</div>
							</div>
						</div>

						<!-- Charts Section -->
						<div class="row mt-4">
							<div class="col-md-6">
								<div class="panel panel-default">
									<div class="panel-heading">Activity Overview</div>
									<div class="panel-body">
										<canvas id="dashReport" height="200"></canvas>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="panel panel-default">
									<div class="panel-heading">Complaints Status</div>
									<div class="panel-body">
										<canvas id="chart-area3" height="200"></canvas>
									</div>
								</div>
							</div>
						</div>

					</div>
				</div>

			</div>
		</div>
	</div>

	<!-- Loading Scripts -->
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap-select.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/jquery.dataTables.min.js"></script>
	<script src="js/dataTables.bootstrap.min.js"></script>
	<script src="js/Chart.min.js"></script>
	<script src="js/fileinput.js"></script>
	<script src="js/chartData.js"></script>
	<script src="js/main.js"></script>
	
	<script>
		// Mock Chart Data
		var swirlData = {
			labels : ["Jan","Feb","Mar","Apr","May","Jun","Jul"],
			datasets : [{
				label: "My Activity",
				fillColor : "rgba(55,166,196,0.2)",
				strokeColor : "rgba(55,166,196,1)",
				pointColor : "rgba(55,166,196,1)",
				pointStrokeColor : "#fff",
				pointHighlightFill : "#fff",
				pointHighlightStroke : "rgba(55,166,196,1)",
				data : [65,59,90,81,56,55,40]
			}]
		};
		var doughnutData = [
			{
				value: 30,
				color: "#37a6c4",
				highlight: "#5db9d1",
				label: "Resolved"
			},
			{
				value: 50,
				color: "#93c54b",
				highlight: "#a8d56c",
				label: "In Progress"
			},
			{
				value: 20,
				color: "#f47c3c",
				highlight: "#f47c3c",
				label: "Pending"
			}
		];
		
		window.onload = function(){
			var ctx = document.getElementById("dashReport");
			if (ctx) {
				var lineCtx = ctx.getContext("2d");
				window.myLine = new Chart(lineCtx).Line(swirlData, {
					responsive: true,
					scaleShowVerticalLines: false,
					scaleBeginAtZero: true,
				}); 
			}
			var doctx = document.getElementById("chart-area3");
			if (doctx) {
				var pieCtx = doctx.getContext("2d");
				window.myDoughnut = new Chart(pieCtx).Pie(doughnutData, {responsive : true});
			}
		}
	</script>

</body>

</html>