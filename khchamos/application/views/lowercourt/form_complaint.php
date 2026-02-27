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

    <!-- start: page -->


    <div class="row">
        <div class="col-md-12">
            <section class="panel">
                <header class="panel-heading">
                    <div class="panel-actions">
                        <a href="#" class="fa fa-caret-down"></a>
                        <!--                                        <a href="#" class="fa fa-times"></a>-->
                    </div>

                    <h2 class="panel-title"><?php echo $form_heading; ?></h2>

                    <p class="panel-subtitle">
                        <?php echo $form_sub_heading; ?>
                    </p>
                </header>
                <input type="hidden" value="Insertion" name="action" id="action" />
                <form id="data_form" name="data_form">
                    <input type="hidden" name="id" id="id" value="NULL" />
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label">Court Name</label>
                                    <select name="court_id" class="form-control" id="court_id" onchange="session_selected_court_id()">
                                        <?php foreach ($court_names as $court_name) { ?>
                                            <option value="<?php echo $court_name->id; ?>"><?php echo $court_name->court_name; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label">Select Category</label>
                                    <select class="form-control" name="item_id" id="item_id" onchange="session_selected_court_id();">                                        
                                        <?php foreach ($item_names as $item_name) { ?>
                                            <option value="<?php echo $item_name->id; ?>"><?php echo $item_name->item_name; ?></option>
                                        <?php } ?>
                                            <option value="0">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label">Serial No</label>
                                    <input type="text" name="serial_no" id="serial_no" class="form-control serial_no_autocomplete" placeholder="Search Serial No">
                                    <input type="hidden" name="serial_no" id="serial_no_post_0" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label">Select Escalation Matrix</label>
                                    <select class="form-control" name="matrix_id" id="matrix_id">
                                        <option value="">Choose...</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label class="control-label">Complaint</label>
                                    <textarea id="complaint" name="complaint" rows="6" class="form-control" placeholder="Enter Complaint"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <footer class="panel-footer">
                        <button type="submit" class="btn btn-primary" id="send">SEND</button>
                        <button class="btn btn-success" id="reset" type="reset" onclick="window.history.back();">BACK</button>
                    </footer>
                </form>
            </section>
        </div>
    </div>

    <div class="row">
        <section class="panel">
            <header class="panel-heading">
                <div class="panel-actions">
						<a href="#" class="fa fa-rectangle" style="background: red;"></a> <b>Pending</b> &nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;<a href="#" class="fa fa-rectangle-landscape" style="background: green;"></a> <b>Resolved</b>
                    <a href="#" class="fa fa-caret-down"></a>
<!--                    <a href="#" class="fa fa-times"></a>-->
                </div>

                <h2 class="panel-title"><?php echo $table_heading; ?></h2>
            </header>
            <div class="panel-body">
                <table class="table table-bordered table-striped mb-none" id="datatable-editable">
                    <thead>
                        <tr>
                            <th>SI NO</th>
                            <th style="display:none;"></th>
                            <th>CATEGORY</th>
                            <th>SERIAL NO</th>
                            <th>COMPLAINT</th> 
                            <th>REGISTRATION DATE</th>
                            <th>DOWN TIME ENDS ON</th>
                            <th>STATUS</th> 
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        foreach ($records as $record) {
                            $i++;
                            $dd       = date('Y-m-d H:i:s', strtotime($record->down_end_time));
                            $now      = new DateTime();
                            $get_date = new DateTime($dd);
                            $interval = $get_date->diff($now);
                            $color    = '#ffffff';
                            if($record->status=='1'){
                                $color = '#bcbbb7';
                            }
                            $location  =  '';
                            if(($this->session->userdata('user_type_id')== 1) || ($this->session->userdata('user_type_id')== 2) ){
                                $location  =  $record->court_name.'<br/>'.$record->complex_name.'<br/>'.$record->district_name;
                            } else if($this->session->userdata('user_type_id')== 3){
                                $location  =  $record->court_name.'<br/>'.$record->complex_name;
                            } else {
                                $location  = '';
                            }
                            ?>
                        <tr class="gradeA" id="row_<?php echo $record->id; ?>" style="background-color:<?php echo $color;?>">
                                <td><?php echo $i; ?></td>
                                <td style="display:none;" id="item_id_<?php echo $record->id; ?>"><?php echo $record->item_id; ?></td>
                                <td id="item_id_<?php echo $record->id; ?>"><?php echo $record->item_name; ?></td>
                                <td id="serial_no_html_<?php echo $record->id; ?>"><input type="hidden" id="serial_no_<?php echo $record->id; ?>" value="<?php echo $record->serial_no; ?>" /><a  href="<?php echo base_url(); ?>index.php/home/complaint-description/<?php echo $record->item_id.'/'.$record->serial_no; ?>"><?php echo $record->serial_no; ?></a></td>
                                <td id="complaint_<?php echo $record->id; ?>"><?php echo $record->complaint; ?></td>
                                <td id="date_registration_<?php echo $record->id; ?>"><?php echo convertDate($record->date_registration); ?></td>
                                <td id="end_down_time_<?php echo $record->id; ?>"><?php echo date('d-m-Y H:i:s', strtotime($record->down_end_time)); ?></td>                              
                                <td id="status_<?php echo $record->id; ?>"><div class="switch switch-sm switch-success me"><input id ="status_d_<?php echo $record->id; ?>" onchange="updateStatus(<?php echo $record->id.','.$record->status; ?>);" type="checkbox" name="switch" data-plugin-ios-switch <?php echo ($record->status==0)?'checked':''; ?> /></div></td>
                                <td class="actions">
                                    <a id="edit_<?php echo $record->id; ?>" onclick="edit_row(<?php echo $record->id; ?>);" class=""><i class="fa fa-pencil"></i></a>
                                    <a id="deletemodal" onclick="deleteModal(<?php echo $record->id; ?>);"  style="color: red;" data-toggle='modal'  data-backdrop='static' data-keyboard='false' data-target='#exampleModal' data-deleteid='<?php echo $record->id; ?>' href=""><i class="fa fa-trash-o" aria-hidden="true"></i></a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</section>
<?php 
function convertDate($date) {
     $dt     = explode('-', $date);
     $datte  = $dt[2] . '-' . $dt[1] . '-' . $dt[0];
     return $datte;
}
?>
</div>
<script>

    // -----------------Form Submit Starts------------------ //
    $(function () {
        
        session_selected_court_id();

        $("#serial_no").autocomplete({
            url         : '<?php echo base_url(); ?>index.php/DynamicData/getItemSerialNoWithItemInfo?output=json',
            showResult  : function (data, value) {
                return '<span style="z-index: 2000;">' + data + '</span>';
            },
            onItemSelect: function (item) {
                $("#serial_no_post_0").val(item.value);
                $.ajax({
                    type    : "POST",
                    dataType: 'json',
                    url     : "<?php echo base_url(); ?>index.php/DynamicData/getServiceProviderId/"+item.data,
                    data    : {order_details_id: item.data},
                    success : function (data) {
                       getMatrix(data);
                       console.log(data);
                    }
                });
            },
            mustMatch       : false,
            maxItemsToShow  : 10,
            selectFirst     : false,
            autoFill        : true,
            selectOnly      : true,
            remoteDataType  : 'json',
            useCache: false
        });


        $("form[name='data_form']").validate({
            // -----------------Validation Rules Starts------------------ //
            rules: {
                item_id     : "required",
                complaint   : "required",
            },
            messages: {
                item_id     : "Please Select Item",
                complaint   : "Please Enter Complaint",
            },
            // -----------------Validation Rules Ends------------------ //
            submitHandler: function (form) {
                var action = $("#action").val();
                $.ajax({
                    type    : "POST",
                    dataType: 'json',
                    url     : "<?php echo base_url(); ?>index.php/lowercourt/Complaint/crudData/" + action,
                    data    : {db_data: $("#data_form").serialize()},
                    success : function (data) {
                        console.log(data);
                        alert(action + ' Successful');
                        window.location.href = '<?php echo base_url(); ?>index.php/lowercourt/complaint';
                    }
                });
                return false;
            }
        });
        
        
//        $("#send").click(function () {
//            window.location.href = '<?php echo base_url(); ?>index.php/lowercourt/Complaint/sendComplaint/';
//        });  
        
    });
    // -----------------Form Submit Ends------------------ //

    function edit_row(id) {
        var item_id     = $("#item_id_" + id).html();
        var serial_no   = $("#serial_no_" + id).val();
        var complaint   = $("#complaint_" + id).html();
        $("#item_id").val(item_id);
        $("#serial_no").val(serial_no);
        $("#complaint").val(complaint);
        $("#id").val(id);
        $("#action").val('Updation');
        $("#submit").html('Update');
        $("html, body").animate({ scrollTop: 0 }, "slow");
    }
    function deleteModal(id) {
        $(".modal-footer").html( "<a href='' class='btn btn-default' >Cancel</a><a onclick='delete_row("+id+");' class='btn btn-primary btn-danger'>Continue Anyway</a>");
    }
    function delete_row(id) {
        var serial_no =  $("#serial_no_"+id).html();
        if (id != null) {
            $.ajax({
                type    : "POST",
                dataType: 'json',
                url     : "<?php echo base_url(); ?>index.php/lowercourt/Complaint/crudData/Deletion",
                data    : { id          : id,
                            serial_no   : serial_no},
                success : function (data) {
                    window.location.href = '<?php echo base_url(); ?>index.php/home/complaint';
                }
            });
        }
    }
    
    function session_selected_court_id() {
        var court_id  = $("#court_id").val();
        var item_id   = $("#item_id").val();
        $.ajax({
            type    : "POST",
            dataType: 'json',
            url     : "<?php echo base_url(); ?>index.php/lowercourt/LegacyDistribution/sessionCourtId",
            data    : {court_id: court_id,
                       item_id : item_id},
            success : function (data) {
                
            }
        });
    }
    
    function updateStatus(id,status) {
        $.ajax({
            type    : "POST",
            dataType: 'json',
            url     : "<?php echo base_url(); ?>index.php/lowercourt/Complaint/updateStatus",
            data    : {complaint_id: id, status: status},
            success : function (data) {
                
            }
        });
    }
    function getMatrix(id) { 
        var $options = '<option value="">Choose...</option>';
        $.ajax({
            type    : "POST",
            dataType: 'json',
            url     : "<?php echo base_url(); ?>index.php/DynamicData/getMatrixDetails",
            data    : {service_provider_id: id},
            success : function (data) {
               $.each(data, function (i, item) {
                        $options += '<option value="' + data[i].id + '">' + data[i].contact_name + ', '+data[i].cp_address +'</option>';
                    });
                    $("#matrix_id").html($options);
            }
        });
    }
    

</script>
<script src="<?php echo base_url(); ?>assets/vendor/ios7-switch/ios7-switch.js"></script>
