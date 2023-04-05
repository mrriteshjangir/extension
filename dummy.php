<?php
// Make Database connection
require_once("./config.php");

// Page name
$thisPageName = "";
?>

<!doctype html>
<html lang="en">

<head>
  <?php require_once("./common/head.php"); ?> <!-- Including common head code -->
</head>

<body>
  <?php require_once("./common/navbar.php"); ?> <!-- Including common navbar code -->

  <!-- Main Code of Page starts -->
  <main>
    <div class="d-flex justify-content-center mt-3">
      <h3 class="dark-blue heading-border text-center rounded"> <i class="fa fa-map-signs me-2" aria-hidden="true"></i> Meet us !</h3> <!-- Displaying a heading with a border and icon -->
    </div>
  </main>

  <?php require_once("./common/footer.php"); ?> <!-- Including common footer code -->
  <?php require_once("./common/scripts.php"); ?> <!-- Including common scripts code -->
</body>

</html>