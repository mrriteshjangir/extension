<nav class="navbar navbar-expand-lg bg-white shadow">
    <div class="container">
        <a class="navbar-brand" href="./">
            <img src="./images/logos/half.png" alt="" width="40" height="34"> <span class="dark-blue"><?php echo $projectName; ?></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo $thisPageName == "home" ? "active" : "" ?>" aria-current="page" href="./">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $thisPageName == "about-us" ? "active" : "" ?>" aria-current="page" href="./about-us">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $thisPageName == "gallery" ? "active" : "" ?>" aria-current="page" href="./gallery">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $thisPageName == "contact" ? "active" : "" ?>" aria-current="page" href="./contact-us">Contact Us</a>
                </li>
                <!-- <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="./#news">News</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="./#map">Map</a>
                </li> -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Tutorials
                    </a>
                    <ul class="dropdown-menu">
                        <form action="./learn" method="POST">
                            <li>
                                <input type="hidden" name="lang" value="c">
                                <button class="dropdown-item" type="submit">C Language</button>
                            </li>
                        </form>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Downloads
                    </a>
                    <ul class="dropdown-menu">
                        <form action="./download-certificate" method="POST">
                            <li><input type="hidden" name="certificate" value="Offer Letter"><button class="dropdown-item" type="submit">Offer Letter</button></li>
                        </form>
                        <form action="./download-certificate" method="POST">
                            <li><input type="hidden" name="certificate" value="Internship Letter"><button class="dropdown-item" type="submit">Internship Letter</button></li>
                        </form>
                        <form action="./download-certificate" method="POST">
                            <li><input type="hidden" name="certificate" value="Course Certificate"><button class="dropdown-item" type="submit">Course Certificate</button></li>
                        </form>
                    </ul>
                </li>
            </ul>
            <div class="d-flex">
                <a href="tel:+91<?php echo $contactNumber; ?>" class="text-decoration-none text-primary me-2" target="_blank">
                    <i class="fa fa-mobile" aria-hidden="true"></i>
                    Call us
                </a>

                <a href="mailto:<?php echo $emailAddressMain ?>" class="text-decoration-none text-danger me-2" target="_blank">
                    <i class="fa fa-envelope" aria-hidden="true"></i>
                    Mail us
                </a>

                <a href="./users" class="text-decoration-none text-success" target="_blank">
                    <i class="fa fa-user" aria-hidden="true"></i>
                    Admin
                </a>
            </div>
        </div>
    </div>
</nav>