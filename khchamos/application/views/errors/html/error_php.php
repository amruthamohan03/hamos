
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
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/select2/select2.css" />
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/jquery-datatables-bs3/assets/css/datatables.css" />
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/stylesheets/theme.css" />
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/stylesheets/jquery-ui.css" />
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/stylesheets/skins/default.css" />
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/stylesheets/theme-custom.css">
        <link rel="stylesheet" type="text/css" href='<?php echo base_url() . "assets/stylesheets/jquery.autocomplete.css" ?>' />
     
        
<body>
  <!-- **********************************************************************************************************************************************************
      MAIN CONTENT
      *********************************************************************************************************************************************************** -->
  <div class="container" >
    <div class="row" style="top: 100px;margin-top: 100px;">
      <div class="col-lg-6 col-lg-offset-3 p404 centered">
          <img src="<?php echo base_url(); ?>assets/images/oops.png" alt="" width="300px" height="175px">
        <!--<h1>DON'T PANIC!!</h1>-->
        <h1>Something Went Wrong......</h1>
        <br>
        <h5 class="mt">Hey, maybe you will be interested in these pages:</h5>
        <p><button class="btn btn-success" id="reset" type="reset" onclick="window.history.back();">BACK</button> </p>
      </div>
    </div>
  </div>
</body>

</html><?php exit; ?>