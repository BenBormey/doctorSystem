<?php
  require_once('../database/db_config.php');

?>



<!DOCTYPE html>
<html lang="en">



<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">
    <title>Admin-SU35+</title>

    <!--[if lt IE 9]>
		<script src="assets/js/html5shiv.min.js"></script>
		<script src="assets/js/respond.min.js"></script>
	<![endif]-->
    <!--Block php-->
    <?php
    require_once('layout/styleshop.php')

    ?>
</head>

<body>


     <div class="main-wrapper">
        <?php

        require_once('layout/header.php');

        ?>
        <div class="sidebar" id="sidebar">
            <?php

            require_once('layout/sidebar.php');

            ?>
        </div>
        <div class="page-wrapper">
            <?php

            // require_once('layout/master.php');

            if (isset($_GET['doctor'])) {
                // require_once('Page/doctors/doctor_list.php');
                require_once('pages/doctor/'.$_GET['doctor'].".php");
            } else {
                require_once('layout/master.php');
            }

            ?>
            <div class="notification-box">
                <?php

                require_once('pages/doctor/message/notification.php');

                ?>
            </div>
        </div>
    </div>

    <div class="sidebar-overlay" data-reff=""></div>
    <script src="assets/js/jquery-3.2.1.min.js"></script>
	<script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/jquery.slimscroll.js"></script>
    <script src="assets/js/Chart.bundle.js"></script>
    <script src="assets/js/chart.js"></script>
    <script src="assets/js/app.js"></script>

</body>



</html>