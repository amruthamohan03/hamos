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
                <input type="hidden" value="<?php echo $this->session->userdata('user_type_id'); ?>" name="user_type" id="user_type" />
                <input type="hidden" value="<?php echo $this->session->userdata('complex_id'); ?>" name="comp_id" id="comp_id" />
				<?php if($this->session->userdata('user_type_id') == 4) { ?>
                <input type="hidden" value="<?php echo $current_complex[0]->complex_name; ?>" name="comp_name" id="comp_name" />
				<?php } ?>
                <form id="data_form" name="data_form">
                    <input type="hidden" name="id" id="id" value="NULL" />
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">District</label>
                                    <select class="form-control" name="district_id" id="district_id">
                                        <option value="">Choose...</option>
                                        <?php foreach ($district_names as $district_name) { ?>
                                            <option value="<?php echo $district_name->id; ?>"><?php echo $district_name->district_name; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Court Complex</label>
                                    <select class="form-control" name="complex_id" id="complex_id">
<!--                                        <option value="">Choose...</option>-->
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Court Name</label><span id="status"></span>
                                    <input type="text" parameter="" name="court_name" id="court_name" class="form-control" placeholder="Enter Name of Court">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Court Code</label>
                                    <input type="text" id="court_code" name="court_code" class="form-control" placeholder="Enter Court Code">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Phone No</label>
                                    <input type="text" id="phone_no" name="phone_no" class="form-control" placeholder="Enter Phone No">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Email</label>
                                    <input type="email" id="email" name="email" class="form-control" placeholder="Enter Email">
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
		<div class="col-md-12">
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
								<th>DISTRICT</th>
								<th>COMPLEX</th>
								<th>COURT NAME</th>
								<th>COURT CODE</th> 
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
									<td style="display:none;" id="district_id_<?php echo $record->id; ?>"><?php echo $record->district_id; ?></td>
									<td style="display:none;" id="complex_id_<?php echo $record->id; ?>"><?php echo $record->complex_id; ?></td>
									<td style="display:none;" id="email_<?php echo $record->id; ?>"><?php echo $record->email; ?></td>
									<td style="display:none;" id="phone_no_<?php echo $record->id; ?>"><?php echo $record->phone_no; ?></td>
									<td id="district_name_<?php echo $record->id; ?>"><?php echo $record->district_name; ?></td>
									<td id="complex_name_<?php echo $record->id; ?>"><?php echo $record->complex_name; ?></td>
									<td id="court_name_<?php echo $record->id; ?>"><?php echo $record->court_name; ?></td>
									<td id="court_code_<?php echo $record->id; ?>"><?php echo $record->court_code; ?></td>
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
    </div>
</section>
</div>
<script>
    // -----------------Form Submit Starts------------------ //
    $(function () {
        var court_id = $('#id').val();
        var user_type_id    = $('#user_type').val();
//        
        var comp_id      = $('#comp_id').val();
        var comp_name    = $('#comp_name').val();
        var $op_complex      = '<option value="' + comp_id + '">' + comp_name + '</option>';
         if(user_type_id==4){
                    $("#complex_id").html($op_complex);
                }
        if(court_id!=0){
            //edit_row(court_id);
//            $options += '<option value="' + data[i].id + '">' + data[i].complex_name + '</option>';
        }
        $("form[name='data_form']").validate({
            // -----------------Validation Rules Starts------------------ //
            rules: {
                district_id: "required",
                complex_id : "required",
                court_name : "required",
                email: {
                    email    : true,
                    required : true
                },
                phone_no: {
                    number   : true,
                    minlength: 10
                }
            },
            messages: {
                phone_no   : "Please enter valid Phone Number",
                district_id: "Please Select District",
                complex_id : "Please Select Complex",
                court_name : "Please Enter Court Name",
                email      : "Please Enter Email"
            },
            // -----------------Validation Rules Ends------------------ //
            submitHandler: function (form) {
                var action = $("#action").val();
                $.ajax({
                    type    : "POST",
                    dataType: 'json',
                    url     : "<?php echo base_url(); ?>index.php/home/Court/crudData/" + action,
                    data: {db_data: $("#data_form").serialize()},
                    success: function (data) {
                        //alert(action + ' Successful');
                        window.location.href = '<?php echo base_url(); ?>index.php/home/court';
                    }
                });
                return false;
            }
            
        });

        
        //Availibility Check//
        var ajax = '';
        $("#court_name").blur(function () {
            if (ajax) {
                ajax.abort();
            }
            var edit_val    = $('#court_name').attr("parameter");
            var check_val   = $("#court_name").val();
            var district    = $("#district_id option:selected").val();
            var complex     = $("#complex_id option:selected").val();
            var db_data     = {district_id : district, complex_id:complex,court_name : check_val};
            if(edit_val != check_val) {
            $("#status").html('<img src="<?php echo base_url(); ?>assets/images/indicator.gif" align="absmiddle">');
                var server_response;
                ajax = $.ajax({
                    type: "post",
                    url: "<?php echo base_url() . "index.php/Validation/availability"; ?>",
                    data: {check_val    : check_val, 
                           table_name   : 'court_t', 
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
        
        
        $("#district_id").change(function () {
            var district_id = $("#district_id").val();
            var $options = '<option value="">Choose...</option>';
            $.ajax({
                type: "POST",
                dataType: 'json',
                url: "<?php echo base_url(); ?>index.php/DynamicData/getComplex",
                data: {district_id: district_id},
                success: function (data) {
                    $.each(data, function (i, item) {
                        $options += '<option value="' + data[i].id + '">' + data[i].complex_name + '</option>';
                    });
                    if(user_type_id!=4){
                        $("#complex_id").html($options);
                    }
                }
            });
        });

    });
    // -----------------Form Submit Ends------------------ //

    function edit_row(id) {
        var district_id = $("#district_id_" + id).html();
        var complex_id  = $("#complex_id_" + id).html();
        var court_name  = $("#court_name_" + id).html();
        var court_code  = $("#court_code_" + id).html();
        var email       = $("#email_" + id).html();
        var phone_no    = $("#phone_no_" + id).html();
        var user_type_id= $('#user_type').val();
        var complex_name= $("#complex_name_" + id).html();
        $("#district_id").val(district_id);
        $("#court_name").val(court_name);
        
        var $options = '<option value="">Choose...</option>';
        $.ajax({
            type: "POST",
            dataType: 'json',
            url: "<?php echo base_url(); ?>index.php/DynamicData/getComplex",
            data: {district_id: district_id},
            success: function (data) {
                $.each(data, function (j, item) {
                    var selected = '';
                    if(complex_id == data[j].id) { selected ="selected"; }
                    $options += '<option value="' + data[j].id + '" '+selected+' >' + data[j].complex_name + '</option>';
                });
               if(user_type_id!=4){
                    $("#complex_id").html($options);
                } else {
                    $("#complex_id").html('<option value="' + complex_id + '">' + complex_name + '</option>');
                }
            }
        }); //alert("ok");
        ///$('#complex_id').val(complex_id);
        $("#court_code").val(court_code);
        
        $("#email").val(email);
        $("#phone_no").val(phone_no);
        $("#id").val(id);
        $("#action").val('Updation');
        $("#submit").html('UPDATE');
        $("html, body").animate({ scrollTop: 0 }, "slow");
    }
    function deleteModal(id) {
        $(".modal-footer").html( "<a href='' class='btn btn-default' >Cancel</a><a onclick='delete_row("+id+");' class='btn btn-primary btn-danger'>Continue Anyway</a>");
    }
    function delete_row(id) {
        //var ids = $(this).attr('data-deleteid');
        if (id != null) {
            $.ajax({
                type: "POST",
                dataType: 'json',
                url: "<?php echo base_url(); ?>index.php/home/Court/crudData/Deletion",
                data: {db_data: id},
                success: function (data) {
                    //alert('Record Deleted!!');
                    window.location.href = '<?php echo base_url(); ?>index.php/home/court';
                }
            });
        }

    }

</script>
