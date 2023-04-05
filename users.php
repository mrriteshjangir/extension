<?php
// Make Database connection
require_once("./config.php");

echo '<script>
  let pass = prompt("Please enter your password");
  if (pass != "121297") {
    window.location.replace("./");
  }
</script>';

// Page name
$thisPageName = "Users";
?>

<!doctype html>
<html lang="en">

<head>
    <?php require_once("./common/head.php"); ?>

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.js"></script>
</head>

<body>
    <?php require_once("./common/navbar.php"); ?>

    <!-- Main Code of Page starts -->
    <main>
        <div class="d-flex justify-content-center mt-3">
            <h3 class="dark-blue heading-border text-center rounded"> <i class="fa fa-user me-2" aria-hidden="true"></i> Our Users !</h3>
        </div>

        <div class="container">
            <table class="table table-hover" id="visters">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">IP</th>
                        <th scope="col">City</th>
                        <th scope="col">More</th>
                        <th scope="col">Visted at</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $list = "SELECT * FROM visiter ORDER BY `createdAt` DESC";
                    $check = $conn->query($list);
                    if ($check->num_rows > 0) {
                        while ($row = $check->fetch_assoc()) {
                            echo '<tr>
                                <th scope="row">' . $row['id'] . '</th>
                                <td>' . $row['visiterIp'] . '</td>
                                <td>' . $row['visiterCity'] . '</td>
                                <td>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#SR' . $row['id'] . '">
                                        More
                                    </button>
                                </td>
                                <td>' . date("d-M-y h:m A", strtotime($row['createdAt'])) . '</td>
                            </tr>';

                            // Modal
                            echo '<div class="modal fade" id="SR' . $row['id'] . '" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Users Location</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            IP address: ' . $row["visiterIp"] . ' <br>
                                            City: ' . $row["visiterCity"] . ' <br>
                                            Region: ' . $row["visiterRegion"] . ' <br>
                                            Country: ' . $row["visiterCountry"] . ' <br>
                                            Postal code: ' . $row["visiterPostal"] . ' <br>
                                            Latitude: ' . $row["visiterLatitude"] . ' <br>
                                            Longitude: ' . $row["visiterLongitude"] . ' <br>
                                        </div>
                                    </div>
                                </div>
                            </div>';
                        }
                    }
                    ?>

                </tbody>
            </table>
        </div>
    </main>
    <?php require_once("./common/footer.php"); ?>
    <?php require_once("./common/scripts.php"); ?>
    <script>
        $(document).ready(function() {
            $('#visters').DataTable();
        });
    </script>
</body>

</html>