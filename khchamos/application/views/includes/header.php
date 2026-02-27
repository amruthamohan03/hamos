<?php
if (!$this->session->userdata('user_id')) {
    redirect('/', 'refresh');
    exit;
}
?>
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
    </head>

    <body>
        <section class="body">
            <header class="header">
                <div class="logo-container">
                    <a href="<?php echo base_url(); ?>index.php/home" class="logo">
                        <img src="<?php echo base_url(); ?>assets/images/logo.png" height="35" alt="eCourt Logo" />
                    </a>
                    <div class="visible-xs toggle-sidebar-left" data-toggle-class="sidebar-left-opened" data-target="html" data-fire-event="sidebar-left-opened">
                        <i class="fa fa-bars" aria-label="Toggle sidebar"></i>
                    </div>
                </div>
				<div class="logo-container logo">
					<form action="<?php echo base_url(); ?>index.php/home/device-info" method="post">
							<input type="text" required placeholder="Search Device" name="device_id" id="device_id" />
							<input type="submit" value="Search" />
					</form>
                </div>
                <div class="header-right">
                    <!--                    <form action="pages-search-results.html" class="search nav-form">
                                            <div class="input-group input-search">
                                                <input type="text" class="form-control" name="search" id="search" placeholder="Search...">
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="submit"><i class="fa fa-search"></i></button>
                                                </span>
                                            </div>
                                        </form>-->
                    <span><b><?php echo getCourtName($this->session->userdata('court_id'), $this->session->userdata('district_id')); ?></b></span>
                    <span class="separator"></span>
                    <ul class="notifications">
                        <li data-toggle="tooltip" data-placement="bottom" title="" data-original-title="Messages">
                            <a href="#" class="dropdown-toggle notification-icon" data-toggle="dropdown" >
                                <i class="fa fa-envelope"></i>
                                <span class="badge"><?php
                                    $notifications = getNotifications($this->session->userdata('court_id'), $this->session->userdata('complex_id'), $this->session->userdata('district_id'), $this->session->userdata('user_type_id'), $this->session->userdata('user_id'));
                                    if ($notifications) {
                                        echo count($notifications);
                                    }
                                    ?></span>
                            </a>
                            <div class="dropdown-menu notification-menu">
                                <div class="notification-title">
                                    Messages
                                </div>
                                <div class="content">
                                    <ul>
                                        <?php
                                        if ($notifications) {
                                            foreach ($notifications as $msg) {

                                                $sender = $msg->from_district . ' ' . $msg->from_complex . ' ' . $msg->from_court;
                                                ?>
                                                <li>
                                                    <a href="<?php echo base_url() . 'index.php/home/message-view/' . $msg->id.'/0'; ?>" class="clearfix">
                                                        <figure class="image">
                                                            <img src="<?php echo base_url(); ?>assets/images/!sample-user.jpg" alt="" class="img-circle" />
                                                        </figure>
                                                        <span class="title"><?php echo ($msg->from_district == '') ? 'eCourt' : $sender; ?></span>
                                                        <span class="message"><?php echo substr($msg->subject, 0, 100); ?></span>
                                                    </a>
                                                </li>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </ul>
                                    <hr />
                                    <div class="text-right">
                                        <a href="<?php echo base_url(); ?>index.php/home/message-inbox" class="view-more">View All</a>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li data-toggle="tooltip" data-placement="bottom" title="" data-original-title="Downtime Ends">
                            <a href="#" class="dropdown-toggle notification-icon" data-toggle="dropdown" >
                                <i class="fa  fa-spotify"></i>
                                <span class="badge"><?php
                                    $notifications = getDowntimeOver($this->session->userdata('court_id'), $this->session->userdata('district_id'), $this->session->userdata('user_type_id'));
                                    if ($notifications) {
                                        echo count($notifications);
                                    }
                                    ?></span>
                            </a>
                            <div class="dropdown-menu notification-menu">
                                <div class="notification-title">
                                    Downtime Ends
                                </div>
                                <div class="content">
                                    <ul>
                                        <?php
                                        if ($notifications) {
                                            foreach ($notifications as $msg) {

                                                $item = $msg->item_name . ' ' . $msg->serial_no;
                                                ?>
                                                <li>
                                                    <a href="<?php echo base_url(); ?>index.php/reports/complaint/html" class="clearfix">
                                                        <figure class="image">
                                                            <img src="<?php echo base_url(); ?>assets/images/!sample-user.jpg" alt="" class="img-circle" />
                                                        </figure>
                                                        <span class="title"><?php echo $item; ?></span>
                                                        <span class="message"><?php echo substr($msg->court_name, 0, 100); ?></span>
                                                    </a>
                                                </li>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </ul>
                                    <hr />
                                    <div class="text-right">
                                        <a href="<?php echo base_url(); ?>index.php/reports/complaint/html" class="view-more">View All</a>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li data-toggle="tooltip" data-placement="bottom" title="" data-original-title="Notifications">
                            <a href="#" class="dropdown-toggle notification-icon" data-toggle="dropdown" >
                                <i class="fa fa-bell"></i>
                                <span class="badge"><?php
                                    $expired = getExpiredSoon($this->session->userdata('court_id'), $this->session->userdata('district_id'), $this->session->userdata('user_type_id'));
                                    if ($expired) {
                                        echo count($expired);
                                    }
                                    ?></span>
                            </a>
                            <div class="dropdown-menu notification-menu">
                                <div class="notification-title">
                                    Notifications
                                </div>
                                <div class="content">
                                                                   <ul>
                                    <?php
                                    if ($expired) {
                                        foreach ($expired as $exp) {
                                            ?>
                                                                                            <li>
                                                                                                <a href="<?php echo base_url() . 'index.php/reports/expired-item/'; ?>" class="clearfix">
                                                                                                    <figure class="image">
                                                                                                        <img src="<?php echo base_url(); ?>assets/images/!sample-user.jpg" alt="" class="img-circle" />
                                                                                                    </figure>
                                                                                                    <span class="title"><?php echo $exp->serial_no; ?></span>
                                                                                                    <span class="message"><?php echo $exp->item_name; ?></span>
                                                                                                    <input type="hidden" id="order_id" name="order_id">
                                                                                                </a>
                                                                                            </li>
                                            <?php
                                        }
                                    }
                                    ?>
                                                                        </ul>
                                    <hr />
                                    <div class="text-right">
                                        <a href="<?php echo base_url(); ?>index.php/reports/expired-item" class="view-more" target="_blank">View All</a>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                    <span class="separator"></span>
                    <div id="userbox" class="userbox">
                        <a href="#" data-toggle="dropdown">
                            <figure class="profile-picture">
                                <img src="<?php echo base_url(); ?>assets/images/user.png" alt="Joseph Doe" class="img-circle" data-lock-picture="<?php echo base_url(); ?>assets/images/!logged-user.jpg" />
                            </figure>
                            <div class="profile-info" data-lock-name="John Doe" data-lock-email="johndoe@okler.com">
                                <span class="name"><?php echo $this->session->userdata('username'); ?></span>
                                <span class="role"><?php echo $this->session->userdata('user_type'); ?></span>
                            </div>
                            <i class="fa custom-caret"></i>
                        </a>
                        <div class="dropdown-menu">
                            <ul class="list-unstyled">
                                <li class="divider"></li>
                                <li>
                                    <a role="menuitem" tabindex="-1" href="<?php echo base_url(); ?>index.php/home/profile"><i class="fa fa-user"></i> My Profile</a>
                                </li>
                                <!--                                <li>
                                                                    <a role="menuitem" tabindex="-1" href="#" data-lock-screen="true"><i class="fa fa-lock"></i> Lock Screen</a>
                                                                </li>-->
                                <li>
                                    <a role="menuitem" tabindex="-1" href="<?php echo base_url(); ?>index.php/logout"><i class="fa fa-power-off"></i> Logout</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </header>

            <div class="inner-wrapper">
                <aside id="sidebar-left" class="sidebar-left">
                    <div class="sidebar-header">
                        <div class="sidebar-title">
                            <!--Navigation-->
                        </div>
                        <div class="sidebar-toggle hidden-xs" data-toggle-class="sidebar-left-collapsed" data-target="html" data-fire-event="sidebar-left-toggle">
                            <i class="fa fa-bars" aria-label="Toggle sidebar"></i>
                        </div>
                    </div>
                    <div class="nano">
                        <div class="nano-content">
                            <nav id="menu" class="nav-main" role="navigation">
                                <ul class="nav nav-main">
                                    <?php
                                    $main_menus = get_main_menu($this->session->userdata('user_type_id'));
                                    foreach ($main_menus as $main_menu) {
                                        $sub_menus = get_sub_menu1($main_menu->id, $this->session->userdata('user_type_id'));
                                        $active = get_active_mainmenu($main_menu->id);
                                        ?>
                                        <li class="<?php
                                        echo ($sub_menus == true) ? 'nav-parent' : '';
                                        echo ' ' . $active['main'];
                                        ?>">
                                            <a href="<?php echo ($main_menu->link_url == '#') ? $main_menu->link_url : base_url() . 'index.php/' . $main_menu->link_url; ?>" target="<?php echo $main_menu->target; ?>">
                                                <span class="pull-right label label-primary"><?php echo $main_menu->label_right; ?></span>
                                                <i class="<?php echo $main_menu->icon; ?>" aria-hidden="true"></i>
                                                <span><?php echo $main_menu->link_name; ?></span>
                                            </a>
                                            <?php if ($sub_menus) { ?>
                                                <ul class="nav nav-children">
                                                    <?php
                                                    foreach ($sub_menus as $sub_menu) {
                                                        $active = get_active_submenu($sub_menu->id);
                                                        ?>
                                                        <li class="<?php echo $active['sub']; ?>">
                                                            <a href="<?php echo base_url() . 'index.php/' . $sub_menu->link_url; ?>" target="<?php echo $sub_menu->target; ?>"><?php echo $sub_menu->link_name; ?></a>
                                                        </li>
                                                    <?php } ?>
                                                </ul>
                                            <?php } ?>
                                        </li>
                                    <?php } ?>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </aside>

                <div id="loading">
                    <img src="<?php echo base_url(); ?>assets/images/loading.gif" />
                </div>