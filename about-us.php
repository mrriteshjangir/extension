<?php
// Make Database connection
require_once("./config.php");

// Page name
$thisPageName = "about-us";
?>

<!doctype html>
<html lang="en">

<head>
  <?php require_once("./common/head.php"); ?>
  <style>
      .justify{
          text-align:justify!important;
      }
      /*.card-title{*/
      /*    font-size: 16px;*/
      /*}*/
      /*.card-text{*/
      /*    font-size: 14px;*/
      /*}*/
  </style>
</head>

<body>
  <?php require_once("./common/navbar.php"); ?>

  <!-- Main Code of Page starts -->
  <main>
    <div class="d-flex justify-content-center mt-3">
      <h3 class="dark-blue heading-border text-center rounded"> 
        <i class="fa fa-info-circle me-2" aria-hidden="true"></i>
        About Us !
      </h3>
    </div>
    <div class="bg-light container rounded mt-2 mb-2 p-3">
        <p class="justify">
            Welcome to Extension IT Solutions, a leading provider of online and offline classes and website development services. We are a team of experienced professionals dedicated to helping individuals and businesses improve their skills and enhance their online presence.
        </p>
        <p class="justify">
            At Extension IT Solutions, we understand that learning is a lifelong process, and that's why we offer a wide range of courses in various fields, from IT to marketing and design. Our online classes are designed to be flexible and convenient, allowing you to learn at your own pace and from the comfort of your own home. We also offer offline classes for those who prefer a more traditional classroom setting.
        </p>
        <p class="justify">
            In addition to our educational services, we also provide high-quality website development services to help businesses establish a strong online presence. Whether you need a simple website or a complex e-commerce platform, our team of skilled developers can create a customized solution that meets your unique needs.
        </p>
        <p class="justify">
            Our mission at Extension IT Solutions is to provide our clients with the highest level of service and support, and to help them achieve their goals. We are committed to excellence in everything we do, and we strive to exceed our clients' expectations at every turn.
        </p>
        <p class="justify">
            Thank you for considering Extension IT Solutions for your educational and website development needs. We look forward to working with you and helping you succeed!
        </p>
    </div>
    
     <div class="d-flex justify-content-center mt-3">
      <h3 class="dark-blue heading-border text-center rounded"> 
        <i class="fa fa-handshake-o me-2" aria-hidden="true"></i>
        Meet Us !
      </h3>
    </div>
      
    <div class="container rounded mb-3">
        <div class="row">
            <div class="col-6 col-md-2 mb-1">
        		<div class="card">
                    <img src="https://media.licdn.com/dms/image/C4E03AQGVj8ifpZvyIA/profile-displayphoto-shrink_200_200/0/1636685071927?e=1683158400&v=beta&t=88u6mepH1e9R3pzNg1hIHjZ_7e5J_5Vv09Ed-njb2ck" class="team card-img-top" alt="Amit Dhakate / UI/UX designer">
                    <div class="card-body text-center">
                        <h5 class="card-title">Amit D</h5>
                        <p class="card-text">UI/UX Designer</p>
                        <a href="https://www.linkedin.com/in/amit-dhakate-02b1331a9/" class="btn btn-primary">Know more</a>
                    </div>
                </div>
	        </div>
	        
	        <div class="col-6 col-md-2 mb-1">
        		<div class="card">
                    <img src="./images/team/ck.jpg" class="team card-img-top" alt="Chaitanya Karemore / Angular developer">
                    <div class="card-body text-center">
                        <h5 class="card-title">Chaitanya K</h5>
                        <p class="card-text">Angular Developer</p>
                        <a href="https://www.linkedin.com/in/chaitanya-pateel-2746741b6/" class="btn btn-primary">Know more</a>
                    </div>
                </div>
	        </div>
	        
        	<div class="col-6 col-md-2 mb-1">
        		<div class="card">
                    <img src="https://media.licdn.com/dms/image/C4E03AQE9DiYgFtIsCg/profile-displayphoto-shrink_200_200/0/1644284593768?e=1683158400&v=beta&t=zQNGMZHy4-tpXGnZDAthmOCE4IYafXoAOUy00qWDLsQ" class="team card-img-top" alt="Chaitanya Pateel / Graphic designer">
                    <div class="card-body text-center">
                        <h5 class="card-title">Chaitanya P</h5>
                        <p class="card-text">Graphic Designer</p>
                        <a href="https://www.linkedin.com/in/chaitanya-pateel-2746741b6/" class="btn btn-primary">Know more</a>
                    </div>
                </div>
	        </div>
	        
	        <div class="col-6 col-md-2 mb-1">
        		<div class="card">
                    <img src="https://media.licdn.com/dms/image/C5603AQHpsny4u6YX3g/profile-displayphoto-shrink_200_200/0/1646593125493?e=1683158400&v=beta&t=OGmuJGnZQo3HBmTGS3OKw_EvUrcFU05VQDCHsMYhKqA" class="team card-img-top" alt="Kalyani Lanjewar / Java Full Stack">
                    <div class="card-body text-center">
                        <h5 class="card-title">Kalyani L</h5>
                        <p class="card-text">Java Full Stack</p>
                        <a href="https://www.linkedin.com/in/kalyanilanjewar24/" class="btn btn-primary">Know more</a>
                    </div>
                </div>
	        </div>
	        
	        <div class="col-6 col-md-2 mb-1">
        		<div class="card">
                    <img src="https://media.licdn.com/dms/image/C5103AQFpJDToSnvuQg/profile-displayphoto-shrink_200_200/0/1559489347952?e=1683158400&v=beta&t=djS7ZBeOi9Ji-S9CI8Ej1CRCeMEGBERVgTB2FLMd6zQ" class="team card-img-top" alt="Mrunal Adamane / DotNET Developer">
                    <div class="card-body text-center">
                        <h5 class="card-title">Mrunal A</h5>
                        <p class="card-text">.NET Developer</p>
                        <a href="https://www.linkedin.com/in/mrunal-adamane-8b0365188/" class="btn btn-primary">Know more</a>
                    </div>
                </div>
	        </div>
	        
	        <div class="col-6 col-md-2 mb-1">
        		<div class="card">
                    <img src="https://media.licdn.com/dms/image/D4D03AQGy9kQEfQhnKg/profile-displayphoto-shrink_200_200/0/1675442397782?e=1683158400&v=beta&t=CjZnwnbw7A_lqwevSN0C0YoegS6NCYI2-pHLbwbgMmo" class="team card-img-top" alt="Ritesh Jangir / Software Engineer">
                    <div class="card-body text-center">
                        <h5 class="card-title">Ritesh J</h5>
                        <p class="card-text">Software Engineer</p>
                        <a href="https://www.linkedin.com/in/ritesh-jangir-a6089a1b6/" class="btn btn-primary">Know more</a>
                    </div>
                </div>
	        </div>
	        
        </div>
    </div>
  </main>

  <?php require_once("./common/footer.php"); ?>
  <?php require_once("./common/scripts.php"); ?>
</body>

</html>