<?php
// Make Database connection
require_once("./config.php");

//Redirect to home, if no choice selected for download certificate
if (!isset($_POST['certificate'])) {
  header("Location: ./");
}

?>
<!doctype html>
<html lang="en">

<head>
  <?php require_once("./common/head.php"); ?>
  <script>
    function fireAlert() {
      // Show alert using SweetAlert library
      Swal.fire({
        title: 'Error!',
        text: 'No certificate found',
        icon: 'error',
        confirmButtonText: 'Okay'
      })
    }
  </script>
</head>

<body>
  <?php require_once("./common/navbar.php"); ?>
  <!-- Main Code of Page starts -->
  <main>
    <div class="d-flex justify-content-center mt-3">
      <!-- Heading for the page -->
      <h3 class="dark-blue heading-border text-center rounded">
        <i class="fa fa-graduation-cap me-2" aria-hidden="true"></i>
        Get your certficate !
      </h3>
    </div>
    <div class="bg-light container rounded mt-2 mb-3 p-3">
      <h5>Get your <b><?php echo $_POST['certificate']; ?></b>, just fill below form !</h5>
      <form>
        <div class="row mb-3">
          <label for="email" class="col-sm-2 col-form-label">Email</label>
          <div class="col-sm-10">
            <!-- Input field for Email -->
            <input type="email" class="form-control" id="email" min-length="5" max-length="30" required>
          </div>
        </div>
        <div class="row mb-3">
          <label for="dob" class="col-sm-2 col-form-label">Date of Birth</label>
          <div class="col-sm-10">
            <!-- Input field for Date of Birth -->
            <input type="date" class="form-control" id="dob" required>
          </div>
        </div>
        <!-- Button to trigger certificate generation -->
        <button type="button" class="btn btn-primary" onclick="fireAlert()">Get Certificate</button>
      </form>
    </div>
  </main>
  <?php require_once("./common/footer.php"); ?>
  <?php require_once("./common/scripts.php"); ?>
</body>

</html>