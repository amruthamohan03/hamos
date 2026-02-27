<section role="main" class="content-body">
    <header class="page-header">
        <h2><?php echo $main_heading; ?></h2>

        <div class="right-wrapper pull-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="<?php echo base_url(); ?>index.php/home">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li><span><?php echo $breadcrumbs1; ?></span></li>
                <li><span><?php echo $breadcrumbs2; ?></span></li>
            </ol>

            <a class="sidebar-right-toggle"><i class="fa fa-chevron-left"></i></a>
        </div>
    </header>
    <header class="page-header">
        <h2>Inbox</h2>

        <div class="right-wrapper pull-right">
            <ol class="breadcrumbs">
                <li>
                    <a href="<?php echo base_url(); ?>index.php/home">
                        <i class="fa fa-home"></i>
                    </a>
                </li>
                <li><span>Mailbox</span></li>
                <li><span>Inbox</span></li>
            </ol>

            <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
        </div>
    </header>

    <!-- start: page -->
    <section class="content-with-menu mailbox">
        <div class="content-with-menu-container" data-mailbox data-mailbox-view="folder">

            <div class="body mailbox-folder">
                <!-- START: .mailbox-header -->
                <header class="mailbox-header">
                    <div class="row">
                        <div class="col-sm-6">
                            <h1 class="mailbox-title text-light m-none">
                                <a id="mailboxToggleSidebar" class="sidebar-toggle-btn trigger-toggle-sidebar">
                                    <span class="line"></span>
                                    <span class="line"></span>
                                    <span class="line"></span>
                                    <span class="line line-angle1"></span>
                                    <span class="line line-angle2"></span>
                                </a>

                                Inbox
                            </h1>
                        </div>

                    </div>
                </header>
                <div id="mailbox-email-list" class="mailbox-email-list" style="top: 100px !important;">
                    <!--<div class="nano">-->
                        <div class="nano-content">
                            <ul id="" class="list-unstyled">
                                <?php if($records) { foreach ($records as $msg) { ?>
                                <a href="#"><li style="color: <?php echo (strpos( $msg->is_read, ','.$this->session->userdata('user_id').',' ) !== false) ? 'black' : 'red'; ?>" class="unread" id="msg_id" onclick="show_message(<?php echo (strpos( $msg->is_read, ','.$this->session->userdata('user_id').',' ) !== false) ? $msg->id.',1' : $msg->id.',0'; ?>);">
                                            <div class="col-sender">
                                                <div class="checkbox-custom checkbox-text-primary ib">
                                                    <input type="checkbox" id="mail1">
                                                    <label for="mail1"></label>
                                                </div>
                                                <p class="m-none ib"><?php echo ($msg->from_district == '') ? 'eCourt' : substr($msg->from_court .' '.$msg->from_complex.' '.$msg->from_district,0,30); ?></p>
                                            </div>
                                            <div class="col-mail">
                                                <p class="m-none mail-content">
                                                    <span class="subject"><strong><?php echo $msg->subject; ?></strong></span>
                                                    <span class="mail-partial"><?php echo $msg->content; ?></span>
                                                </p>
                                                <p class="m-none mail-date"><?php echo date('d-m-Y', strtotime($msg->send_date)); ?></p>
                                            </div>
                                        
                                    </li></a>
                                <?php } } else { ?>
                                    <li style="color: red;" class="unread">
                                            <div class="col-sender">
                                              
                                                <p class="m-none ib"></p>
                                            </div>
                                            <div class="col-mail">
                                                <p class="m-none mail-content"> <b>No Messages...!!</b></p>
                                            </div>
                                        
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                    <!--</div>-->
                </div>
            </div>
        </div>
        <!-- end: page -->
    </section>




</section>
</div>
<script>

    // -----------------Form Submit Starts------------------ //
    function show_message(id, status) {
                window.location.href = '<?php echo base_url(); ?>index.php/home/message-view/'+id+'/'+status;
            }
    // -----------------Form Submit Ends------------------ //

</script>