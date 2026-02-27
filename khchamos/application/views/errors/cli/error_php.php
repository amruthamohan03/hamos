
<!doctype html>
<html class="fixed <?php if (uri_string() == 'home' || uri_string() == 'search') echo 'sidebar-left-collapsed'; ?>">

    <head>
        <meta charset="UTF-8">
        <!--Title-->
        <title><?php echo $title; ?></title>
        <!--Meta-->
        <meta name="keywords" content="Ecourt" />
        <meta name="description" content="">
        <meta name="author" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <!--CSS-->
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/bootstrap/css/bootstrap.css" />
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/font-awesome/css/font-awesome.css" />
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/magnific-popup/magnific-popup.css" />
<!--        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/bootstrap-datepicker/css/datepicker3.css" />-->
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/select2/select2.css" />
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/jquery-datatables-bs3/assets/css/datatables.css" />
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/stylesheets/theme.css" />
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/stylesheets/jquery-ui.css" />
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/stylesheets/skins/default.css" />
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/stylesheets/theme-custom.css">
        <link rel="stylesheet" type="text/css" href='<?php echo base_url() . "assets/stylesheets/jquery.autocomplete.css" ?>' />
        <!--JS-->
        <script src="<?php echo base_url(); ?>assets/vendor/jquery/jquery.js"></script>
<!--        <script src="<?php echo base_url(); ?>assets/js/jquery.min.js"></script>-->
        <!--<script src="<?php echo base_url(); ?>assets/js/jquery-validate.js"></script>-->

        <script src="<?php echo base_url(); ?>assets/vendor/bootstrap-wizard/jquery.bootstrap.wizard.js"></script>
        <script src="<?php echo base_url(); ?>assets/vendor/jquery-validation/jquery.validate.js"></script>
        <script src="<?php echo base_url(); ?>assets/js/jquery-ui.js"></script>
        <script src="<?php echo base_url(); ?>assets/vendor/jquery-browser-mobile/jquery.browser.mobile.js"></script>
        <script src="<?php echo base_url(); ?>assets/vendor/modernizr/modernizr.js"></script>
        <style>
            .notification.glow {
                text-shadow: 0 0 10px green;
            }
            .notification {
                border: 1px solid green;
            }
        </style>
        
<body>
  <!-- **********************************************************************************************************************************************************
      MAIN CONTENT
      *********************************************************************************************************************************************************** -->
  <div class="container">
    <div class="row">
      <div class="col-lg-6 col-lg-offset-3 p404 centered">
        <img src="<?php echo base_url(); ?>assets/img/404.png" alt="">
        <h1>DON'T PANIC!!</h1>
        <h3>The page you are looking for doesn't exist.</h3>
        <br>
        <h5 class="mt">Hey, maybe you will be interested in these pages:</h5>
        <p><a href="<?php echo base_url(); ?>index.php/home">Home</a> </p>
      </div>
    </div>
  </div>
  <!-- js placed at the end of the document so the pages load faster -->
  <script src="<?php echo base_url(); ?>assets/lib/jquery/jquery.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/lib/bootstrap/js/bootstrap.min.js"></script>
</body>

</html><?php exit; ?>