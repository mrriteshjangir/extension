<?php
// Make Database connection
require_once("./config.php");
?>
<!doctype html>
<html lang="en">

<head>
  <?php require_once("./common/head.php"); ?>
</head>

<body>
  <?php require_once("./common/navbar.php"); ?>

  <!-- Main Code of Page starts -->
  <main>
    <!-- course sample -->
    <section id="course">
      <?php require_once("./includes/course.php"); ?>
    </section>
    
     <!-- News Section -->
    <!-- <section class="bg-light" id="news">
      <?php require_once("./includes/news.php"); ?>
    </section> -->
    
    <!-- Map Section -->
    <section id="map">
      <div class="mt-3">
        <div class="d-flex justify-content-center">
          <h3 class="dark-blue heading-border text-center rounded"> <i class="fa fa-map-signs me-2" aria-hidden="true"></i> Visit us !</h3>
        </div>
        <iframe class="w-100" height="450px" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://bit.ly/3CR73oh"></iframe>
      </div>
    </section>
  </main>
  <?php require_once("./common/footer.php"); ?>
  <?php require_once("./common/scripts.php"); ?>
  <?php require_once("./libs/whatsapp-block.php"); ?>
</body>
</html>