<?php
// Make Database connection
require_once("./config.php");

// Page name
$thisPageName = "gallery";
?>
<!doctype html>
<html lang="en">

<head>
	<?php require_once("./common/head.php"); ?>
	<style>
		.row {
			display: flex;
			flex-wrap: wrap;
			padding: 0 4px;
		}

		/* Create four equal columns that sits next to each other */
		.column {
			flex: 33%;
			max-width: 33%;
			padding: 0 4px;
		}

		.column img {
			border-radius: 5px;
			margin-top: 8px;
			vertical-align: middle;
			width: 100%;
		}

		/* Responsive layout - makes a two column-layout instead of four columns */
		@media screen and (max-width: 800px) {
			.column {
				flex: 50%;
				max-width: 50%;
			}
		}

		/* Responsive layout - makes the two columns stack on top of each other instead of next to each other */
		@media screen and (max-width: 600px) {
			.column {
				flex: 100%;
				max-width: 100%;
			}
		}
	</style>
</head>

<body>
	<?php require_once("./common/navbar.php"); ?>
	<!-- Main Code of Page starts -->
	<main>
		<div class="d-flex justify-content-center mt-3">
			<h3 class="dark-blue heading-border text-center rounded">
				<i class="fa fa-picture-o me-2" aria-hidden="true"></i>
				Gallery !
			</h3>
		</div>
		<div class="bg-light container rounded mt-2 mb-3">
			<div class="row">
				<div class="column">
					<a href="./images/gallery/gallery-1.jpg" target="_black"><img src="./images/gallery/gallery-1.jpg"></a>
					<a href="./images/gallery/gallery-4.jpg" target="_black"><img src="./images/gallery/gallery-4.jpg"></a>
					<a href="./images/gallery/gallery-7.jpg" target="_black"><img src="./images/gallery/gallery-7.jpg"></a>
				</div>
				<div class="column">
					<a href="./images/gallery/gallery-2.jpg" target="_black"><img src="./images/gallery/gallery-2.jpg"></a>
					<a href="./images/gallery/gallery-5.jpg" target="_black"><img src="./images/gallery/gallery-5.jpg"></a>
					<a href="./images/gallery/gallery-8.jpg" target="_black"><img src="./images/gallery/gallery-8.jpg"></a>
				</div>
				<div class="column">
					<a href="./images/gallery/gallery-3.jpg" target="_black"><img src="./images/gallery/gallery-3.jpg"></a>
					<a href="./images/gallery/gallery-6.jpg" target="_black"><img src="./images/gallery/gallery-6.jpg"></a>
					<a href="./images/gallery/gallery-9.jpg" target="_black"><img src="./images/gallery/gallery-9.jpg"></a>
				</div>
				<div>
				</div>
	</main>
	<?php require_once("./common/footer.php"); ?>
	<?php require_once("./common/scripts.php"); ?>
</body>

</html>