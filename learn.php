<?php
// Make Database connection
require_once("./config.php");

if (!isset($_POST['lang'])) {
    echo "<script>window.location.replace('./');</script>";
}
// Page name
$thisPageName =  $_POST['lang'];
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
            <h3 class="dark-blue heading-border text-center rounded">
                <i class="fa fa-leanpub me-2" aria-hidden="true"></i>
                <?php echo strtoupper($_POST['lang']) . " Language Tutorial"; ?>
            </h3> <!-- Displaying a heading with a border and icon -->
        </div>

        <div class="bg-light container rounded mt-2 mb-3">
            <?php  require_once('./lang/' . $_POST['lang'] . '-language.php'); ?>
        </div>
    </main>

    <?php require_once("./common/footer.php"); ?> <!-- Including common footer code -->
    <?php require_once("./common/scripts.php"); ?> <!-- Including common scripts code -->
</body>

</html>