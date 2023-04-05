<footer class="bg-white shadow">
    <div class="row m-2">
        <div class="col-12 col-md-4 pt-2">
            <img src="./images/logos/full.png" alt="extension full logo" class="img-thumbnail mb-2"><br>
            <h6 class="digital-font d-inline text-primary fw-bolder">
                VISITORS
                <span class="bg-dark-blue text-white pe-2 ps-2 rounded">
                    <?php
                    // Get Visiter
                    $result = mysqli_query($conn, "SELECT * FROM visiter");
                    echo $result->num_rows;
                    ?>
                </span>
            </h6>
            <h6 class="digital-font d-inline text-primary fw-bolder float-end">
                YOUR IP
                <span class="bg-dark-blue text-white pe-2 ps-2 rounded">
                    <?php
                    // Ip Visiter
                    echo $visiterIp;
                    ?>
                </span>
            </h6>
        </div>
        <div class="col-6 col-md-2 pt-2">
            <h4>Company</h4>
            <ul>
                <li><a href="./" class="text-decoration-none text-dark d-block">Home</a></li>
                <li><a href="./about-us" class="text-decoration-none text-dark d-block">About Us</a></li>
                <li><a href="./gallery" class="text-decoration-none text-dark d-block">Gallery</a></li>
                <li><a href="./contact-us" class="text-decoration-none text-dark d-block">Contact Us</a></li>
            </ul>
        </div>
        <div class="col-6 col-md-3 pt-2">
            <h4>Links</h4>
            <ul>
                <li><a href="./terms-of-service" class="text-decoration-none text-dark d-block">Terms of Service</a></li>
                <li><a href="./privacy-policy" class="text-decoration-none text-dark d-block">Privacy Policy</a></li>
                <li><a class="text-decoration-none" href="./fire-show" target="_blank">🎇</a></li>
            </ul>
        </div>
    </div>
    <p class="text-center p-2 pb-1 mb-0 bg-dark text-light">
        All rights reserved by
        <span class="light-blue fw-semibold">
            <?php echo $projectName; ?>
        </span>
        | Created by
        <a class="sky-blue text-decoration-none" href="https://bit.ly/3Ts34Vx" target="_blank">
            Ritesh Jangir <i class="fa fa-angellist sky-blue" aria-hidden="true"></i>
        </a>
    </p>
</footer>