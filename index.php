<?php
  require_once('database/db_config.php');

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>PDA-SU35</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->


<!--
How to include page in php
1. require()
2. require_once()
3. include()
4. include_once()  
-->

<?php require("layout/styleshop.php") ?>

</head>

<body class="index-page">

  <header id="header" class="header sticky-top">
<?php require("layout/header.php") ?> 
  </header>

  <main class="main">

<?php require("layout/master.php") ?>  
  
  </main>

  <footer id="footer" class="footer">

 <?php require("layout/footer.php")?>
  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->

  <?php require("layout/jsshop.php")?>


</body>

</html>