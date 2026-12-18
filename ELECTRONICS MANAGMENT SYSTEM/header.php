<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>My Bootstrap Offline Page</title>

  <!-- Use local Bootstrap CSS -->
  <link href="css/bootstrap.min.css" rel="stylesheet">
     <link href="css/home.css" rel="stylesheet">
</head>
<body>
<?php
$connection = mysqli_connect("localhost", "root", "", "Electron");

// Check connection
if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
  <!-- Navbar -->

  <nav class="navbar navbar-expand-lg navbar-dark bg- height-400px">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">My Offline Site</a>
   
      <div class="tittle">
      <a class="navbar-brand" href="#"> WELLCOME TO WEB BASED ELECTRONICS MANAGMENT SYSTEM</a>
    </div>
    <div class="righttittle">
      <a class="navbar-brand" href="#"> logo</a>
    </div>
</div>
  </nav>
    <nav class="navhomesidemenu">
        <div class="container-fluid ">
<div class="homesidemenu">
      <a class="navbar-brand" href="#"> Home</a>
      <a class="navbar-brand" href="#"> Feedback</a>
      <a class="navbar-brand" href="#"> Contact us</a>
      <a class="navbar-brand" href="#"> Help</a>
     <a class="navbar-brand" href="#"> Login</a>




    </div>
     </div>
     </nav>
     

  

  <!-- Use local Bootstrap JS -->
  <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
