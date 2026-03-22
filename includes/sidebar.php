<nav class="ts-sidebar">
			<ul class="ts-sidebar-menu">
			
<li class="ts-label">Main Navigation</li>
				<?PHP if(isset($_SESSION['id']))
				{ ?>
					<li><a href="dashboard.php"><i class="fa fa-desktop"></i>Dashboard</a></li>

<li><a href="book-hostel.php"><i class="fa fa-file-o"></i>Book Hostel</a></li>
<li><a href="room-details.php"><i class="fa fa-file-o"></i>Room Details</a></li>
<li><a href="register-complaint.php"><i class="fa fa-file"></i> Complaint Registration</a></li>
<li><a href="my-complaints.php"><i class="fa fa-files-o"></i> Registered Complaints </a></li>
<li><a href="feedback.php"><i class="fa fa-file"></i> Feedback </a></li>
<li><a href="my-profile.php"><i class="fa fa-user"></i> My Profile </a></li>

				<!-- <li><a href="access-log.php"><i class="fa fa-file-o"></i> Access Log</a></li> -->
				<li role="separator" class="divider"></li>
				<li><a href="logout.php" class="logout-link"><i class="fa fa-sign-out"></i> Logout</a></li>
<?php } else { ?>
				
				<li><a href="registration.php"><i class="fa fa-files-o"></i> User Registration</a></li>
				<li><a href="index.php"><i class="fa fa-users"></i> User Login</a></li>
				<li><a href="admin"><i class="fa fa-user"></i> Admin Login</a></li>
				<?php } ?>

			</ul>
		</nav>