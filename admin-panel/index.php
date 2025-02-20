<?php require('required/header.php') ?>
<?php
if (!isset($_SESSION['LOGGEDINN'])) {
	header("location: login.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php
	if (isset($_POST['deleteId'])) {
		$id = secure($_POST['deleteId']);
		$sql = "UPDATE `expert` SET `isDeleted`='1' WHERE `id`= '$id'";
		if ($mysqli->query($sql)) {
			$_SESSION['success'] = "Query Deleted Successfully";
			header("Location: index.php");
			exit();
		} else {
			$_SESSION['error'] = "Something Went Wrong";
		}
	}

	?>
	<title>HIRE ACE PLACEMENT</title>
	<style>
		.apexcharts-selection-icon,
		.apexcharts-menu-icon {
			position: relative;
			top: -40px;
		}

		table td {
			word-wrap: break-word;
			white-space: normal;
		}

		table {
			table-layout: auto;
		}

		td:nth-child(4) {
			max-width: 300px;
			overflow: hidden;
			text-overflow: ellipsis;
			word-wrap: break-word;
			white-space: normal;
		}

		a {
			text-decoration: none;
		}

		a:hover li {
			cursor: pointer;
			animation: moveUp 0.3s ease-out;
		}

		@keyframes moveUp {
			0% {
				transform: translateY(0);
			}

			100% {
				transform: translateY(-8px);
			}
		}
	</style>
</head>

<body>
	<?php require('required/sidebar.php') ?>
	<!-- CONTENT -->
	<section id="content">
		<?php require('required/navbar.php') ?>
		<!-- MAIN -->
		<main>
			<div class="head-title">
				<div class="left">
					<h1>Dashboard</h1>
				</div>
			</div>

			<div class="container-fluid">
				<ul class="box-info">
					<div class="row">
						<div class="col-4">
							<?php
							$sql = $mysqli->query("SELECT COUNT(*) AS job FROM `job` WHERE `isDeleted` = '0'");
							$row = $sql->fetch_object();
							$job = $row->job;
							if ($job > 0) {
							?>
								<a href="jobs.php">
									<li>
										<i class='bx  bxs-wallet-alt'></i>
										<span class="text">
											<h3><?= $job ?></h3>
											<p>Total Jobs</p>
										</span>
									</li>
								</a>
							<?php } ?>
						</div>
						<div class="col-4">
							<?php
							$sql = $mysqli->query("SELECT COUNT(*) AS company FROM `company` WHERE `isDeleted` = '0'");
							$row = $sql->fetch_object();
							$company = $row->company;
							if ($company > 0) {
							?>
								<a href="companies.php">
									<li>
										<i class='bx bxs-dollar-circle'></i>
										<span class="text">
											<h3><?= $company ?></h3>
											<p>Total Companies</p>
										</span>
									</li>
								</a>
							<?php } ?>
						</div>
						<div class="col-4">
							<?php
							$sql = $mysqli->query("SELECT COUNT(*) AS candidate_job_response FROM `candidate_job_response` WHERE `isDeleted` = '0'");
							$row = $sql->fetch_object();
							$candidate_job_response = $row->candidate_job_response;
							if ($candidate_job_response > 0) {
							?>
								<a href="job-response.php">
									<li>
										<i class='bx bx-down-arrow'></i>
										<span class="text">
											<h3><?= $candidate_job_response ?></h3>
											<p>Job Responses</p>
										</span>
									</li>
								</a>
							<?php } ?>
						</div>
					</div>
				</ul>
				<ul class="box-info">
					<div class="row">
						<div class="col-4">
							<?php
							$sql = $mysqli->query("SELECT COUNT(*) AS contact_us FROM `contact_us` WHERE `isDeleted` = '0'");
							$row = $sql->fetch_object();
							$contact_us = $row->contact_us;
							if ($contact_us > 0) {
							?>
								<a href="contactUs.php">
									<li>
										<i class='bx  bx-phone'></i>
										<span class="text">
											<h3><?= $contact_us ?></h3>
											<p>Total Contact Enquiries</p>
										</span>
									</li>
								</a>
							<?php } ?>
						</div>
						<div class="col-4">
							<?php
							$sql = $mysqli->query("SELECT COUNT(*) AS candidate FROM `candidate` WHERE `isDeleted` = '0'");
							$row = $sql->fetch_object();
							$candidate = $row->candidate;
							if ($candidate > 0) {
							?>
								<a href="candidates.php">
									<li>
										<i class='bx bxs-group'></i>
										<span class="text">
											<h3><?= $candidate ?></h3>
											<p>Total Candidates</p>
										</span>
									</li>
								</a>
							<?php
							}
							?>
						</div>
						<div class="col-4">
							<?php
							$sql = $mysqli->query("SELECT COUNT(*) AS admin FROM `admin` WHERE `isDeleted` = '0'");
							$row = $sql->fetch_object();
							$admin = $row->admin;
							if ($admin > 0) {
							?>
								<li>
									<i class='bx bx-shield-quarter'></i>
									<span class="text">
										<h3><?= $admin ?></h3>
										<p>ADMIN's</p>
									</span>
								</li>
							<?php } ?>
						</div>
				</ul>
			</div>
			</div>
			<div class="container">
				<div class="row">
					<div class="col-4">
					</div>
					<div class="col-8"></div>
				</div>
			</div>
			<div class="container-fluid">
				<div class="row">
					<div class="col-lg-8">
						<div class="card w-100 py-4 bg-secondary">
							<p class="text-white text-start fa-1em m-3">Revenue Vs Orders</p>
							<div class="card-body">
								<div id="revenueVsOrdersDashboard"></div>
							</div>
						</div>
					</div>
					<div class="col-lg-4">
						<div class="card w-100 bg-secondary">
							<p class="text-white text-start fa-1em m-3">Sales By Category</p>
							<div class="card-body">
								<div id="saleCategory"></div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="container-fluid">
				<div class="row">
					<div class="col-4">
						<div class="containercalendarr p-5">
							<div class="t-c">
								<div class="calendar">
									<div class="current">
										<div class="month"></div>
										<div class="date"></div>
										<div class="year"></div>
									</div>
									<div class="datelist"></div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-8 p-5 mt-3">
						<div class="reviews-container ">
							<h3>Customer Review</h3>

							<div class="review-item">
								<img src="https://via.placeholder.com/50" alt="User profile">
								<div class="review-content">
									<h4>iPhone X <span class="review-time">08:34 AM</span></h4>
									<p>Sara Jhon : This is a very nice phone in a low budget.</p>
								</div>
								<div class="star-rating">
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star empty"></i>
								</div>
							</div>

							<div class="review-item">
								<img src="https://via.placeholder.com/50" alt="User profile">
								<div class="review-content">
									<h4>Air Pod <span class="review-time">05:26 PM</span></h4>
									<p>Danish Josh : The brand Apple is original!</p>
								</div>
								<div class="star-rating">
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star empty"></i>
									<i class="fas fa-star empty"></i>
								</div>
							</div>

							<div class="review-item">
								<img src="https://via.placeholder.com/50" alt="User profile">
								<div class="review-content">
									<h4>MacBook Pro <span class="review-time">06:45 AM</span></h4>
									<p>Jhon Doe : Excellent product and awesome quality.</p>
								</div>
								<div class="star-rating">
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star empty"></i>
								</div>
							</div>

							<div class="review-item">
								<img src="https://via.placeholder.com/50" alt="User profile">
								<div class="review-content">
									<h4>MacBook <span class="review-time">08:34 AM</span></h4>
									<p>Michle : The brand Apple is original!</p>
								</div>
								<div class="star-rating">
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star empty"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="table-data">
				<div class="order">
					<div class="head">
						<h3>Recent Enquiries</h3>
					</div>
					<table>
						<thead>
							<tr>
								<th>Name</th>
								<th>Email </th>
								<th>Phone.No </th>
								<th>Message</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody>
							<?php
							$sql = $mysqli->query("SELECT * FROM `contact_us` WHERE `isDeleted` = '0' ORDER BY `id` DESC LIMIT 8");
							while ($row = $sql->fetch_object()) {
							?>
								<tr class="position-relative table-td">
									<td class="pe-4 ps-2"><?= $row->name ?></td>
									<td class="pe-5"><?= $row->email ?></td>
									<td class="pe-5"><?= $row->phone ?></td>
									<td class="pe-5"><?= $row->message ?></td>
									<td class="btn-td position-absolute end-0 pe-5 ">
										<div class=" " style="width:2em;">
											<button class="btn btn-danger" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#deleteEnquiry" data-id="<?= $row->id ?>" data-name=" <?= $row->name ?>">
												<i class=' fa-2x bx bx-trash-alt'></i>
											</button>
										</div>
									</td>
								</tr>

							<?php } ?>
						</tbody>
					</table>
				</div>
			</div>
		</main>
		<!-- MAIN -->

	</section>
	<!-- CONTENT -->

	<!-- Delete Modal  -->
	<div class="modal fade" id="deleteEnquiry" data-mdb-backdrop="static" data-mdb-keyboard="false" tabindex="-1" aria-labelledby="deleteEnquiryLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="deleteEnquiryLabel"> Confirm Delete Enquiry</h5>
					<button type="button" class="btn-close" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
				</div>
				<form method="POST">
					<div class="modal-body">
						Are you sure you want to delete <b><span id='title'></span></b>
						<input type="hidden" name='deleteId'>
					</div>
					<div class=" modal-footer">
						<button type="submit" class="btn btn-danger">Delete</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- Delete Modal ends  -->
	<footer class="bg-body-white text-center">

		<!-- Copyright -->
		<div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
			© 2024 Copyright: Hire Ace Placement, Designed with <span class="pe-2 ps-2" style="color: red;">&hearts;</span> by
			<a class="ps-2" href="https://www.linkedin.com/in/mohdzaidrehmatpure1/" target="_blank">Zaid Rehmatpure</a>
		</div>
		<!-- Copyright -->
	</footer>
	<?php require('required/footer.php') ?>
	<script>
		$('#deleteEnquiry').on('show.bs.modal', function(event) {
			var button = $(event.relatedTarget)
			var id = button.data('id')
			var title = button.data('name')
			var modal = $(this)

			modal.find('.modal-body #title').text(title)
			modal.find('.modal-body input[name=deleteId]').val(id)
		})
	</script>
</body>

</html>