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

    <!-- start: page --> <?php // if(count($records) > 0) {  ?>
    <div>
        <div class="row">
            <div class="col-md-12">
                <div class="">
                    <div class="row">
                        <div class="mailbox-email-header mb-lg">
                            <h3 class="mailbox-email-subject m-none text-light">
                                <button class="btn btn-info" type="button" onclick="window.history.back();">&nbsp;BACK&nbsp;</button>&nbsp;&nbsp;
                                <?php echo $records[0]->subject; ?>
                            </h3>
                            <p class="mt-lg mb-none text-md">From <a href="#"><?php echo ($records[0]->from_district == '') ? 'eCourt' : $records[0]->from_district .' '.$records[0]->from_complex.' '.$records[0]->from_court; ?></a> to <a href="#">You</a>,  on <?php echo date('d-m-Y H:i:s', strtotime($records[0]->send_date)); ?></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="">
                            <div class="panel-heading">
                                <p class="panel-title"><?php echo ($records[0]->from_district == '') ? 'eCourt' : $records[0]->from_district .' '.$records[0]->from_complex.' '.$records[0]->from_court; ?><i class="fa fa-angle-right fa-fw"></i> You
                            </div>
                            <div class="panel-body">
                                <h3><?php echo $records[0]->subject; ?></h3>
                                <p><?php echo $records[0]->content; ?></p>
                            </div>
                            <div class="panel-footer">
                                <button type="submit" class="btn btn-primary" id="submit" onclick="replyMessage();">REPLY</button>
                            </div>
                        </div>
                        <div class="row" id="reply_div" style="display: none;">
                            <form id="data_form" name="data_form">
                            <div class="panel-heading">
                                <p class="panel-title">You<i class="fa fa-angle-right fa-fw"></i> <?php echo ($records[0]->from_district == '') ? 'eCourt' : $records[0]->from_district .' '.$records[0]->from_complex.' '.$records[0]->from_court; ?>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                            <div class="col-md-2">
									<br/>Subject:
							</div>
                                    <div class="col-md-9"><br/>
                                        <input type="text" class="form-control" value="<?php echo 'Reply of '.$records[0]->subject; ?>" readonly id="subject" name="subject" placeholder="Subject"/>
                                    </div>
                            </div>
                        <br/>
                        <div class="row">
                            <div class="col-md-2">
									<br/>Content:
							</div>
                                    <div class="col-md-9"><br/>
											<textarea class="form-control" id="content" name="content"  placeholder="Message Body" rows="5"/></textarea>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" value="<?php echo $records[0]->f_district_id; ?>" id="district_id" name="district_id">
                            <input type="hidden" value="<?php echo $records[0]->f_complex_id; ?>" id="complex_id" name="complex_id">
                            <input type="hidden" value="<?php echo $records[0]->f_court_id;?>" id="court_id" name="court_id">
                            <div class="panel-footer">
                                <button type="submit" class="btn btn-primary" id="sendd" onclick="sendReply();">SEND</button>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php // } else { echo "Something went wrong...!!!"; } ?>
    <!-- end: page -->
</section>
</div>
<script>
    function replyMessage() {
        $("#reply_div").show();
    }
    
    
    $(function () {
    $("form[name='data_form']").validate({
            // -----------------Validation Rules Starts------------------ //
            rules: {
                message_to: "required",
            },
            messages: {
                message_to: "Please To",
            },
            // -----------------Validation Rules Ends------------------ //
            submitHandler: function (form) {
                if ($("#district_id").val() != '') {
                    var action = 'Insertion';
                    $.ajax({
                        type    : "POST",
                        dataType: 'json',
                        url     : "<?php echo base_url(); ?>index.php/home/Message/crudData/" + action,
                        data: {
                            db_data: $("#data_form").serialize()
                        },
                        success: function (data) {
                            //alert(action + ' Successful');
                            window.location.href = '<?php echo base_url(); ?>index.php/home/message';
                        }
                    });
                    return false;
                }
            }
        });
        });
    
    
</script>