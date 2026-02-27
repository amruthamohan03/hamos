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
					<?php $flashdata = $this->session->flashdata('message'); if(isset($flashdata)) { ?>
                    <div class="notification" style="text-align: center; padding: 10px; background-color: #dde9f1; color: #023060;">
                        <b><?php echo $this->session->flashdata('message'); ?></b>
                    </div>
					<?php } ?>
                </header>
                <input type="hidden" value="Insertion" name="action" id="action" />
                <form id="data_form" name="data_form">
                    <input type="hidden" name="id" id="id" value="NULL" />
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label">User Type</label>
                                    <select class="form-control" name="user_type_id" id="user_type_id">
                                            <option value="4">Court User</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label">Display Name</label>
                                    <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name of User">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">District</label>
                                    <select class="form-control" name="district_id" id="district_id">
                                        <option value="">Choose...</option>
                                        <option value="<?php echo $district[0]->id; ?>"><?php echo $district[0]->district_name; ?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Court Complex</label>
                                    <select class="form-control" name="complex_id" id="complex_id">
                                        <option value="">Choose...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Court</label>
                                    <select class="form-control" name="court_id" id="court_id">
                                        <option value="">Choose...</option>
                                    </select>
                                </div>
                            </div>                            
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Username</label><span id="status"></span>
                                    <input type="text" parameter="" id="username" name="username" class="form-control" placeholder="Enter Username">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Password</label>
                                    <input type="password" id="passwordcheck" name="password" class="form-control" placeholder="Enter Password">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label"> Confirm Password</label>
                                    <input type="password" id="password" name="password" class="form-control" placeholder="Confirm Password">
                                </div>
                            </div>
                        </div>
                    </div>

                    <footer class="panel-footer">
                        <button type="submit" class="btn btn-primary" id="submit">SAVE</button>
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
                    <a href="#" class="fa fa-caret-down"></a>
                    <a href="#" class="fa fa-times"></a>
                </div>

                <h2 class="panel-title"><?php echo $table_heading; ?></h2>
            </header>
            <div class="panel-body">
                <table class="table table-bordered table-striped mb-none" id="datatable-editable">
                    <thead>
                        <tr>
                            <th>SI NO</th>
                            <th style="display:none;"></th>
                            <th style="display:none;"></th>
                            <th style="display:none;"></th>
                            <th style="display:none;"></th>
                            <th>USER TYPE</th>
                            <th>DISPLAY NAME</th>
                            <th>USER NAME</th> 
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        foreach ($records as $record) {
                            $i++;
                            ?>
                            <tr class="gradeA" id="row_<?php echo $record->id; ?>">
                                <td><?php echo $i; ?></td>
                                <td style="display:none;" id="user_type_id_<?php echo $record->id; ?>"><?php echo $record->user_type_id; ?></td>
                                <td style="display:none;" id="district_id_<?php echo $record->id; ?>"><?php echo $record->district_id; ?></td>
                                <td style="display:none;" id="complex_id_<?php echo $record->id; ?>"><?php echo $record->complex_id; ?></td>
                                <td style="display:none;" id="court_id_<?php echo $record->id; ?>"><?php echo $record->court_id; ?></td>
                                <td id="user_type_name_<?php echo $record->id; ?>"><?php echo $record->user_type_name; ?></td>
                                <td id="name_<?php echo $record->id; ?>"><?php echo $record->name; ?></td>
                                <td id="username_<?php echo $record->id; ?>"><?php echo $record->username; ?></td>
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
</div>
<script>

    // -----------------Form Submit Starts------------------ //
    $(function () {
        
        $("form[name='data_form']").validate({
            // -----------------Validation Rules Starts------------------ //
            rules: {
                name    : "required",
                username: "required",
                 passwordcheck : {
                    minlength : 5
                },
                password : {
                    minlength : 5,
                    equalTo   : "#passwordcheck"
                }
            },
            messages: {
                name    : "Please Enter Display Name",
                username: "Please Enter user type",
            },
            // -----------------Validation Rules Ends------------------ //
            submitHandler: function (form) {
                var action = $("#action").val();
                $.ajax({
                    type    : "POST",
                    dataType: 'json',
                    url     : "<?php echo base_url(); ?>index.php/home/Users/crudDataDistrict/" + action,
                    data    : {db_data: $("#data_form").serialize()},
                    success : function (data) {
                        //alert(action + ' Successful');
                        window.location.href = '<?php echo base_url(); ?>index.php/home/manage-users';
                    }
                });
                return false;
            }
        });
        $("#user_type_id").change(function () {
            var user_type_id = $("#user_type_id").val();
            if (user_type_id != 1 && user_type_id != 2) {
                var $options = '<option value="">Choose...</option>';
                $.ajax({
                    type    : "POST",
                    dataType: 'json',
                    url     : "<?php echo base_url(); ?>index.php/DynamicData/getDistrict",
                    success : function (data) {
                        $.each(data, function (i, item) {
                            $options += '<option value="' + data[i].id + '">' + data[i].district_name + '</option>';
                        });
                        $("#district_id").html($options);
                    }
                });
            } else {
                $("#district_id").html('<option value="">Choose...</option>');
                $("#complex_id").html('<option value="">Choose...</option>');
                $("#court_id").html('<option value="">Choose...</option>');
            }

        });
        $("#district_id").change(function () {
            var district_id = $("#district_id").val();
            var user_type_id = $("#user_type_id").val();
            if (user_type_id != 1 && user_type_id != 2 && user_type_id != 3) {
                var $options = '<option value="">Choose...</option>';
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
                    }
                });
            } else {
                $("#complex_id").html('<option value="">Choose...</option>');
                $("#court_id").html('<option value="">Choose...</option>');
            }
        });
        $("#complex_id").change(function () {
            var complex_id  = $("#complex_id").val();
            var $options    = '<option value="">Choose...</option>';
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
        });
        
        //Availibility Check//
        var ajax = '';
        $("#username").blur(function () {
            if (ajax) {
                ajax.abort();
            }
            var edit_val    = $('#username').attr("parameter");
            var check_val   = $("#username").val();
            var usertype    = $("#user_type_id").val();
            var district    = $("#district_id").val();
            var complex     = $("#complex_id").val();
            var court       = $("#court_id").val();
            var db_data     = {
                                username    : check_val,
                                user_type_id: usertype,
                                district_id : district,
                                complex_id  : complex,
                                court_id    : court
                            };
            if(edit_val != check_val) {
            $("#status").html('<img src="<?php echo base_url(); ?>assets/images/indicator.gif" align="absmiddle">');
            var server_response;
            ajax = $.ajax({
                type: "post",
                url : "<?php echo base_url() . "index.php/Validation/availability"; ?>",
                data: {check_val    : check_val, 
                       table_name   : 'user_t', 
                       db_field     : db_data
                      },
                success: function (server_respons) {
                    console.log(server_respons);
                    server_response = server_respons;
                    if (server_response == 0)
                    {
                        $("#status").html('<img src="<?php echo base_url(); ?>assets/images/available.png" align="absmiddle">');
                        $('#submit').attr("disabled", false);
                    } else if (server_response == 1)
                    {
                        $("#status").html('<img src="<?php echo base_url(); ?>assets/images/not_available.png" align="absmiddle">');
                        $('#submit').attr("disabled", "disabled");
                    }
                }
            });
            return false;
            } else {
                $("#status").html('<img src="<?php echo base_url(); ?>assets/images/available.png" align="absmiddle">');
                $('#submit').attr("disabled", false);
            }
        });
        //Availibility Check//
        
    });
    // -----------------Form Submit Ends------------------ //

    function edit_row(id) {
        var user_type_id = $("#user_type_id_" + id).html();
        var district_id  = $("#district_id_" + id).html();
        var complex_id   = $("#complex_id_" + id).html();
        var court_id     = $("#court_id_" + id).html();
        var name         = $("#name_" + id).html();
        var username     = $("#username_" + id).html();
        $("#user_type_id").val(user_type_id);
        $("#district_id").val(district_id);
        $("#complex_id").val(complex_id);
        $("#court_id").val(court_id);
        $("#name").val(name);
        $("#username").val(username);
        $("#id").val(id);
        $("#action").val('Updation');
        $("#submit").html('Update');
        user_type_change(user_type_id);
        district_change(district_id);
        complex_change(complex_id, court_id);
        $("html, body").animate({ scrollTop: 0 }, "slow");
    }
    function deleteModal(id) {
        $(".modal-footer").html( "<a href='' class='btn btn-default' >Cancel</a><a onclick='delete_row("+id+");' class='btn btn-primary btn-danger'>Continue Anyway</a>");
    }
    function delete_row(id) {
        var ids = $(this).attr('data-deleteid');
        if (ids != null) {
            $.ajax({
                type    : "POST",
                dataType: 'json',
                url     : "<?php echo base_url(); ?>index.php/home/Users/crudData/Deletion",
                data    : {db_data: id},
                success : function (data) {
                    //alert('Record Deleted!!');
                    window.location.href = '<?php echo base_url(); ?>index.php/home/users';
                }
            });
        }
    }
    
    function user_type_change(user_type_id) {
    //var user_type_id = $("#user_type_id").val();
            if (user_type_id != 1 && user_type_id != 2) {
                var $options = '<option value="">Choose...</option>';
                $.ajax({
                    type    : "POST",
                    dataType: 'json',
                    url     : "<?php echo base_url(); ?>index.php/DynamicData/getDistrict",
                    success : function (data) {
                        $.each(data, function (i, item) {
                            $options += '<option value="' + data[i].id + '">' + data[i].district_name + '</option>';
                        });
                        $("#district_id").html($options);
                    }
                });
            } else {
                $("#district_id").html('<option value="">Choose...</option>');
                $("#complex_id").html('<option value="">Choose...</option>');
                $("#court_id").html('<option value="">Choose...</option>');
            }
    }
    
    function district_change(district_id) { alert("ok");
            $("#district_id option[value="+district_id+"]").attr('selected','selected');
            var user_type_id = $("#user_type_id").val();
            if (user_type_id != 1 && user_type_id != 2 && user_type_id != 3) {
                var $options = '<option value="">Choose...</option>';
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
                    }
                });
            } else {
                $("#complex_id").html('<option value="">Choose...</option>');
                $("#court_id").html('<option value="">Choose...</option>');
            }
    }
    
    function complex_change(complex_id, court_id) { alert("ok");
        $("#complex_id option[value="+complex_id+"]").attr('selected','selected');
            var $options = '<option value="">Choose...</option>';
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
            }); alert("ok");
            $("#court_id option[value="+court_id+"]").attr('selected','selected');
    }
    

</script>
