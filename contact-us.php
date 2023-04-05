<?php
// Make Database connection
require_once("./config.php");

// Page name
$thisPageName = "contact-us";
?>

<!doctype html>
<html lang="en">

<head>
  <?php require_once("./common/head.php"); ?>
  <style>
    .mail {
      color: #365b6d !important;
      text-decoration: none;
    }

    .mail:hover {
      color: black;
    }
    address{
      text-align: justify!important;
    }
  </style>
</head>

<body>
  <?php require_once("./common/navbar.php"); ?>

  <!-- Main Code of Page starts -->
  <main>
    <div class="d-flex justify-content-center mt-3">
      <h3 class="dark-blue heading-border text-center rounded">
        <i class="fa fa-address-book me-2" aria-hidden="true"></i>
        Contact Us !
      </h3>
    </div>
    <div class="bg-light container rounded mt-2 mb-3">
      <div class="row">
        <div class="col-md-4">
          <h3 class="light-blue">Main Branch</h3>

          <b>Extension IT Solutions</b>
          <address>
            Flat No. A102, 4th Floor, 5/3, JK Apartments, Wardha Road, Nagpur - 440025
          </address>
        </div>

        <div class="col-md-4">
          <h3 class="light-blue">Sub Branch</h3>

          <b>Extension IT Solutions</b>
          <address>
            Flat No. 6, Vyankatesh Residency, Wing B, Khat Rd, Rajani Nagar, Bhandara, Maharashtra 441904
          </address>
        </div>

        <div class="col-md-4">
          <h3 class="light-blue">Contact</h3>

          <b>7588123306</b>

          <a class="mail d-block" href="mailto:extensionitsolutions@gmail.com">extensionitsolutions@gmail.com</a>
          <a class="mail" href="mailto:contact@extensionitsolutions.tech">contact@extensionitsolutions.tech</a>
        </div>

      </div>
    </div>
    <!-- Map Section -->
    <section id="map" class="container">
      <div class="mt-3 ">
        <div class="d-flex justify-content-center">
          <h3 class="dark-blue heading-border text-center rounded"> <i class="fa fa-map-signs me-2" aria-hidden="true"></i> Visit us !</h3>
        </div>
        <iframe class="w-100" height="450px" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://bit.ly/3CR73oh"></iframe>
      </div>
    </section>
  </main>

  <?php require_once("./common/footer.php"); ?>
  <?php require_once("./common/scripts.php"); ?>
</body>

</html>