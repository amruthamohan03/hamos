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

    <div class="row">
        <div class="col-md-12">
            <section class="panel">
                <header class="panel-heading">
                    <div class="panel-actions">
                        <a href="#" class="fa fa-caret-down"></a>
                    </div>

                    <h2 class="panel-title"><?php echo $form_heading; ?></h2>

                    <p class="panel-subtitle">
                        <?php echo $form_sub_heading; ?>
                    </p>
                    <?php $flashdata = $this->session->flashdata('message');
                    if (isset($flashdata)) { ?>
                        <div class="notification" style="text-align: center; padding: 10px; background-color: #dde9f1; color: #023060;">
                            <b><?php echo $this->session->flashdata('message'); ?></b>
                        </div>
<?php } ?>
                </header>
                <input type="hidden" value="Insertion" name="action" id="action" />

                <div class="panel-body">

                <form id="data_form" name="data_form">
                    <div class="row">
                        <div class="col-md-2">
								<br/>To:
						</div>
							<div class="col-md-3">
								<label class="control-label">District</label>
                                    <select onchange="district_change(0)" class="form-control" name="district_id" id="district_id">
                                        <option value="0">The State</option>
                                        <?php foreach ($district_names as $district_name) { ?>
                                            <option value="<?php echo $district_name->id; ?>"><?php echo $district_name->district_name; ?></option>
                                        <?php } ?>
                                    </select>
							</div>
							<div class="col-md-3">
								<label class="control-label">Complex</label>
                                    <select onchange="complex_change(0)" class="form-control" name="complex_id" id="complex_id">
                                        <option value="0">Choose...</option>
                                    </select>
							</div>
							<div class="col-md-3">
								<label class="control-label">Court</label>
                                    <select class="form-control" name="court_id" id="court_id">
                                        <option value="0">Choose...</option>
                                    </select>
							</div>
                        </div>
                    <br/>
                    
                        <input type="hidden" id="message_to" name="message_to" />
                        <input type="hidden" id="message_from" name="message_from" value="<?php echo $this->session->userdata('court_id'); ?>"/>
                        <input type="hidden" name="id" id="id" value="NULL" />
                        <div class="row">
                            <div class="col-md-2">
									<br/>Subject:
							</div>
                                    <div class="col-md-9"><br/>
                                        <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject"/>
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
                        <br/>
                        <footer class="panel-footer">
                            <button type="submit" class="btn btn-primary" id="submit">SEND</button>
                            <button class="btn btn-success" id="reset" type="reset" onclick="window.history.back();">BACK</button>
                        </footer>
                    </form>
                </div>
            </section>
        </div>
    </div>

    <div class="row">
			<div class="col-md-12">
        <section class="panel">
            <header class="panel-heading">
                <div class="panel-actions">
                    <a href="#" class="fa fa-caret-down"></a>
                </div>

                <h2 class="panel-title"><?php echo $table_heading; ?></h2>
            </header>
            <div class="panel-body">
                <table class="table table-bordered table-striped mb-none" id="datatable-editable">
                    <thead>
                        <tr>
                            <th>SI No</th>
                            <th>SUBJECT</th>
                            <th>TO</th>
                            <th>DATE</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        foreach ($records as $record) {
                            $message_to = explode('-',$record->message_to);
                            if($this->session->userdata('user_type_id')==4){
                                if ($message_to[2] == 0) { 
                                    $msg_to   = 'e-Court';
                                } else {
                                    $msg_to   = $court_array[$message_to[2]];
                                }
                            }else if($this->session->userdata('user_type_id')==3){
                                if ($message_to[0] == 0) { 
                                    $msg_to   = 'e-Court';
                                } else {
                                    $msg_to   = $dist_array[$message_to[0]];
                                }
                            }else if($this->session->userdata('user_type_id')==1 || $this->session->userdata('user_type_id')==2){
                                if($message_to[0] == 0) {
                                    $msg_to   = 'e-Court';
                                } else {
                                    $msg_to   = ($message_to[2]!=0)?$dist_array[$message_to[0]].', '.$court_array[$message_to[2]]:$dist_array[$message_to[0]];
                                }
                            }
                            $i++;
                            ?>
                            <tr class="gradeA" id="row_<?php echo $record->id; ?>" onclick="show_message(<?php echo $record->id; ?>);">
                                <td><?php echo $i;  ?></td>
                                <td><?php if($record->is_read == 1) { ?><img src="<?php echo base_url(); ?>assets/images/read_ok.png" width="30" /><?php } else { ?><img src="<?php echo base_url(); ?>assets/images/read.png" width="30" /><?php } echo $record->subject; ?></td>
                                <td><?php echo $msg_to; ?></td>
								<td><?php echo convertDate($record->send_date);  ?></td>
                            </tr>
<?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
			</div>
    </div>


</section>
</div>
<?php

function convertDate($date) {
    $dt = explode('-', $date);
    $datte = $dt[2] . '-' . $dt[1] . '-' . $dt[0];
    return $datte;
}
?>
<script>   
function district_change(no) {
    var district_id = $("#district_id").val();
    var $options    = '<option value="0">Choose...</option>';
    $.ajax({
        type    : "POST",
        dataType: 'json',
        url     : "<?php echo base_url(); ?>index.php/DynamicData/getComplex",
        data    : {district_id: district_id},
        success : function (data) {
            $.each(data, function (i, item) {
                $options += '<option value="' + data[i].id + '">' + data[i].complex_name + '</option>';
            });
            $("#complex_id").html($options);
            $("#court_id").html('<option value="0">Choose...</option>');
        }
    });
}

function complex_change(no) {
    var complex_id  = $("#complex_id").val();
    var $options    = '<option value="0">Choose...</option>';
    $.ajax({
        type    : "POST",
        dataType: 'json',
        url     : "<?php echo base_url(); ?>index.php/DynamicData/getCourt",
        data    : {complex_id: complex_id},
        success : function (data) {
            $.each(data, function (i, item) {
                $options += '<option value="' + data[i].id + '">' + data[i].court_name + '</option>';
            });
            $("#court_id").html($options);
        }
    });
}
/** @function auto_complete *
    * @message_to_autocomplete : Automatically get suggestions for Receiver of Messages
 */  
    $(function () {

        $("#message_to_autocomplete").autocomplete({
            url: '<?php echo base_url(); ?>index.php/DynamicData/getCourtAutocomplete?output=json',
            showResult: function (data, value) {
                return '<span style="z-index: 2000;">' + data + '</span>';
            },
            onItemSelect: function (item) {
                $("#message_to").val(item.data);
            },
            mustMatch       : false,
            maxItemsToShow  : 10,
            selectFirst     : false,
            autoFill        : true,
            selectOnly      : true,
            remoteDataType  : 'json'
        });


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
                    var action = $("#action").val();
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
    // -----------------Form Submit Ends------------------ //



function show_message(id) {
    window.location.href = '<?php echo base_url(); ?>index.php/home/message-view/'+id;
}
</script>