<?php
session_start();
error_reporting(0);
include 'includes/core.php';

if(strlen($_SESSION['userlogin'])==0)  {
    header('location:index.php');
  };
?>
<?php 
include_once '../config.php'; 

if ((isset($_GET['message'])) || (!empty($_GET['message']))) {

  $Msg = $_GET['message'];

        if ($Msg == 1){ 
          echo '<script>alert("Your message sent successfully.\nThank you !!!")</script>';
          header('Refresh: 1; url=index_edit.php');
        }elseif ($Msg == 2) {
          echo '<script>alert("Please try again after some time.\nSorry for inconvenience !!!")</script>';
          header('Refresh: 1; url=index_edit.php');
        }elseif ($Msg == 3) {
          echo '<script>alert("Your data saved successfully.\nThank you !!!")</script>';
          header('Refresh: 1; url=index_edit.php');
        }elseif ($Msg == 4) {
          echo '<script>alert("Please try again after some time.\nSorry for inconvenience !!!")</script>';
          header('Refresh: 1; url=index_edit.php');
      }

    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Saudi K Span Factory</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1, Content-Type: text/html"> 
  <!--<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">-->
  <meta name="Description" content="Saudi K-Span Factory For Steel Buildings Co. (Ltd.), The professional managed team of technical expert people are engaged in Steel buildings, steel structure, and space frame etc."/>
  <meta name="keywords" content="steel, Steel buildings, steel structure, space frame, roofing systems in Saudi Arabia, professional fumigation">

  <!-- Favicons -->
  <link href="../../img/favicon.png" rel="icon">
  <link href="../../img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i|Montserrat:300,400,500,700" rel="stylesheet">

  <!-- Bootstrap CSS File -->
  <link href="../../lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Libraries CSS Files -->
  <link href="../../lib/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <link href="../../lib/animate/animate.min.css" rel="stylesheet">
  <link href="../../lib/ionicons/css/ionicons.min.css" rel="stylesheet">
  <link href="../../lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="../../lib/lightbox/css/lightbox.min.css" rel="stylesheet">

 
  <link href="../../css/style1.css" rel="stylesheet">
 <!-- Main Stylesheet File -->    
 <div id="preloader">
        <div id="loade"></div>
  </div>
</head>

<body>

  <!--==========================
    Header
  ============================-->
  <header id="header">
    <div class="container-fluid">

      <div id="logo">
        <!-- <h1><a href="#intro" class="scrollto">PowerOn</a></h1>-->
        <a href="#intro"><img src="../../img/logo.png" alt="" title="" /></a>
      </div>

      <nav id="nav-menu-container">
        <ul class="nav-menu">
          <li class="menu-active"><a href="dashboard.php?p=567345436657687698789677">Dashboard</a></li>
          <li><a href="logout.php"><i class="fa fa-sign-in fa-lg"></i></a></li>
        </ul>
      </nav>
    </div>
  </header><!-- #header -->

  <!--==========================
    Intro Section
  ============================-->

  <section id="intro">
    <div class="intro-container">
      <div id="introCarousel" class="carousel  slide carousel-fade" data-ride="carousel">
        
        <div class="carousel-inner" role="listbox">
          <div class="carousel-item active">
              
            <div class="carousel-background img-fluid">    
                  <?php
                    $editdata = "SELECT * FROM edit_website WHERE id = 1";
                    $dataResult = $connect->query($editdata);
                    while ($row = $dataResult->fetch_array()) { 
                         $Slogan = $row['slogan'];
                         $Path = $row['picpath'];                               
                            echo "<img src='../../img/intro-carousel/".$Path."' alt='photo_default.png'>";     
                        }
                    ?>               
              </div>
              <div class="carousel-container">
                <div class="carousel-content"> 
                  <div class="css-typing">
                      <h2><?php echo $Slogan; ?></h2>
                  </div>
                    <div>
                      <a href="" data-toggle="modal" data-target="#editModal1" class="btn-get-started">Edit This Page</a>
                    </div>
              </div>
            </div>
          </div>

          <div class="carousel-item">
                 <div class="carousel-background img-fluid">    
                  <?php
                    $editdata = "SELECT * FROM edit_website WHERE id = 2";
                    $dataResult = $connect->query($editdata);
                    while ($row = $dataResult->fetch_array()) { 
                         $Slogan = $row['slogan'];
                         $Path = $row['picpath'];                               
                            echo "<img src='../../img/intro-carousel/".$Path."' alt='photo_default.png'>";       
                        }
                    ?>                    
                  </div>
            <div class="carousel-container">
              <div class="carousel-content">                
                  <div class="css-typing">
                      <h2><?php echo $Slogan; ?></h2>
                  </div>
                  <div>
                    <a href="" data-toggle="modal" data-target="#editModal2" class="btn-get-started">Edit This Page</a>
                  </div> 
              </div>
            </div>
          </div>

          <div class="carousel-item">
            <div class="carousel-background img-fluid">    
                  <?php
                    $editdata = "SELECT * FROM edit_website WHERE id = 3";
                    $dataResult = $connect->query($editdata);
                    while ($row = $dataResult->fetch_array()) { 
                         $Slogan = $row['slogan'];
                         $Path = $row['picpath'];                               
                            echo "<img src='../../img/intro-carousel/".$Path."' alt='photo_default.png'>";       
                        }
                    ?>                    
                  </div>
            <div class="carousel-container">
              <div class="carousel-content">                
                  <div class="css-typing">
                      <h2><?php echo $Slogan; ?></h2>
                  </div>

                  <div>
                    <a href="" data-toggle="modal" data-target="#editModal3" class="btn-get-started">Edit This Page</a>
                  </div>
              </div>
            </div>
          </div>

          <div class="carousel-item">
            <div class="carousel-background img-fluid">    
                  <?php
                    $editdata = "SELECT * FROM edit_website WHERE id = 4";
                    $dataResult = $connect->query($editdata);
                    while ($row = $dataResult->fetch_array()) { 
                         $Slogan = $row['slogan'];
                         $Path = $row['picpath'];                               
                            echo "<img src='../../img/intro-carousel/".$Path."' alt='photo_default.png'>";       
                        }
                    ?>                    
                  </div>                  
            <div class="carousel-container">
              <div class="carousel-content">             
                  <div class="css-typing">
                      <h2><?php echo $Slogan; ?></h2>
                  </div>
                <div>
                    <a href="" data-toggle="modal" data-target="#editModal4" class="btn-get-started">Edit This Page</a>
              </div>
              </div>
            </div>
          </div>

          <div class="carousel-item">
            <div class="carousel-background img-fluid">    
                  <?php
                    $editdata = "SELECT * FROM edit_website WHERE id = 5";
                    $dataResult = $connect->query($editdata);
                    while ($row = $dataResult->fetch_array()) { 
                         $Slogan = $row['slogan'];
                         $Path = $row['picpath'];                               
                            echo "<img src='../../img/intro-carousel/".$Path."' alt='photo_default.png'>";       
                        }
                    ?>                    
            </div>
            <div class="carousel-container">
              <div class="carousel-content">            
                  <div class="css-typing">
                      <h2><?php echo $Slogan; ?></h2>
                  </div>
                  <div>
                    <a href="" data-toggle="modal" data-target="#editModal5" class="btn-get-started">Edit This Page</a>
              </div>
              </div>
            </div>
          </div>

          <div class="carousel-item">
            <div class="carousel-background img-fluid">    
                  <?php
                    $editdata = "SELECT * FROM edit_website WHERE id = 6";
                    $dataResult = $connect->query($editdata);
                    while ($row = $dataResult->fetch_array()) { 
                         $Slogan = $row['slogan'];
                         $Path = $row['picpath'];                               
                            echo "<img src='../../img/intro-carousel/".$Path."' alt='photo_default.png'>";       
                        }
                    ?>                    
            </div>
            <div class="carousel-container">
              <div class="carousel-content">            
                  <div class="css-typing">
                      <h2><?php echo $Slogan; ?></h2>
                  </div>
                  <div>
                    <a href="" data-toggle="modal" data-target="#editModal6" class="btn-get-started">Edit This Page</a>
              </div>
              </div>
            </div>
          </div>

          <div class="carousel-item">
            <div class="carousel-background img-fluid">    
                  <?php
                    $editdata = "SELECT * FROM edit_website WHERE id = 7";
                    $dataResult = $connect->query($editdata);
                    while ($row = $dataResult->fetch_array()) { 
                         $Slogan = $row['slogan'];
                         $Path = $row['picpath'];                               
                            echo "<img src='../../img/intro-carousel/".$Path."' alt='photo_default.png'>";       
                        }
                    ?>                    
            </div>
            <div class="carousel-container">
              <div class="carousel-content">            
                  <div class="css-typing">
                      <h2><?php echo $Slogan; ?></h2>
                      <!--<h2>The passionate pursuit of producing excellence.</h2> -->
                  </div>
                  <div>
                    <a href="" data-toggle="modal" data-target="#editModal7" class="btn-get-started">Edit This Page</a>
              </div>
              </div>
            </div>
          </div>

        </div> <!--  Carousel-Inner  -->

        <a class="carousel-control-prev" href="#introCarousel" role="button" data-slide="prev">
          <span class="carousel-control-prev-icon ion-chevron-left" aria-hidden="true"></span>
          <span class="sr-only">Previous</span>
        </a>

        <a class="carousel-control-next" href="#introCarousel" role="button" data-slide="next">
          <span class="carousel-control-next-icon ion-chevron-right" aria-hidden="true"></span>
          <span class="sr-only">Next</span>
        </a>

      </div>
    </div> <!-- intro-container -->
  </section> <!-- #intro -->


  <!-- Modal -->

<?php include 'modal.php' ?>
  <!-- JavaScript Libraries -->
 
  <script src="../../lib/jquery/jquery.min.js"></script>
  <script src="../../lib/jquery/jquery-migrate.min.js"></script>
  <script src="../../lib/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../../lib/easing/easing.min.js"></script>
  <script src="../../lib/superfish/hoverIntent.js"></script>
  <script src="../../lib/superfish/superfish.min.js"></script>
  <script src="../../lib/wow/wow.min.js"></script>
  <script src="../../lib/waypoints/waypoints.min.js"></script>
  <script src="../../lib/counterup/counterup.min.js"></script>
  <script src="../../lib/owlcarousel/owl.carousel.min.js"></script>
  <script src="../../lib/isotope/isotope.pkgd.min.js"></script>
  <script src="../../lib/lightbox/js/lightbox.min.js"></script>
  <script src="../../lib/touchSwipe/jquery.touchSwipe.min.js"></script>

  <!-- Template Main Javascript File -->
  <script src="../../js/main.js"></script>
  
<script type="text/javascript">
    // Picture upload
    var loadPicture1 = function(event) {
      var output = document.getElementById('output1');
      output.src = URL.createObjectURL(event.target.files[0]);
      output.onload = function() {
        URL.revokeObjectURL(output.src) // free memory
      }
    }; 
    var loadPicture2 = function(event) {
      var output = document.getElementById('output2');
      output.src = URL.createObjectURL(event.target.files[0]);
      output.onload = function() {
        URL.revokeObjectURL(output.src) // free memory
      }
    }; 
    var loadPicture3 = function(event) {
      var output = document.getElementById('output3');
      output.src = URL.createObjectURL(event.target.files[0]);
      output.onload = function() {
        URL.revokeObjectURL(output.src) // free memory
      }
    }; 
    var loadPicture4 = function(event) {
      var output = document.getElementById('output4');
      output.src = URL.createObjectURL(event.target.files[0]);
      output.onload = function() {
        URL.revokeObjectURL(output.src) // free memory
      }
    }; 
    var loadPicture5 = function(event) {
      var output = document.getElementById('output5');
      output.src = URL.createObjectURL(event.target.files[0]);
      output.onload = function() {
        URL.revokeObjectURL(output.src) // free memory
      }
    }; 
    var loadPicture6 = function(event) {
      var output = document.getElementById('output6');
      output.src = URL.createObjectURL(event.target.files[0]);
      output.onload = function() {
        URL.revokeObjectURL(output.src) // free memory
      }
    }; 
    var loadPicture7 = function(event) {
      var output = document.getElementById('output7');
      output.src = URL.createObjectURL(event.target.files[0]);
      output.onload = function() {
        URL.revokeObjectURL(output.src) // free memory
      }
    }; 

    if ( window.history.replaceState ) {
      window.history.replaceState( null, null, window.location.href );
    }    
</script>
<!-- <script type="text/javascript">
    function openModel1(){
      setTimeout(function() { 
        window.history.pushState("", "", '?func=7');
        $('#function1').modal('show');
      }, 100);
    };

    function closeModel(){
      setTimeout(function() { 
        window.history.pushState("", "", 'http://localhost/KSPAN/index_edit.php');
        $('#function1').modal('hide');        
      }, 100);
    };  
</script> -->
</body>
</html>