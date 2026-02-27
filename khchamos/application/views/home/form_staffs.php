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
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Designation</label>
                                    <select class="form-control" name="designation_id" id="designation_id" onclick="toggleJO()" onchange="toggleJO()" onblur="toggleJO()">
                                        <?php foreach ($designations as $designation) { ?>
                                            <option value="<?php echo $designation->id; ?>"><?php echo $designation->designation_name; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Officer's Name</label>
                                    <input type="text" name="staff_name" id="staff_name" class="form-control" placeholder="Enter Name of User">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Date of Joining<span></span></label>
                                    <input type="text" id="doj" name="doj" class="form-control datepicker2" placeholder="Date of Joining">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">District</label>
                                    <select class="form-control" name="district_id" id="district_id">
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
                                        <option value="0">Choose...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Court</label>
                                    <select class="form-control" name="court_id" id="court_id">
                                        <option value="0">Choose...</option>
                                    </select>
                                </div>
                            </div>                            
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Contact No</label>
                                    <input type="text" id="contact_no" name="contact_no" class="form-control" placeholder="Enter Contact No">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Email Id</label>
                                    <input type="email" id="email_id" name="email_id" class="form-control" placeholder="Enter Email Id">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Address<span id='message'></span></label>
                                    <input type="text" id="address" name="address" class="form-control" placeholder="Address">
                                </div>
                            </div>
                        </div>
                        <div class="row" >
                            <div class="col-sm-4" id="nodel_stat" >
                                <label class="control-label"> Is a Nodal Officer ?</label>
                                <select class="form-control" name="nodel_status" id="nodel_status">
                                    <option value="0">NO</option>
                                    <option value="1">YES</option>
                                </select>
                            </div>
                            <div class="col-sm-4" id = "jo" style="display: none;">
                                <div class="form-group">
                                    <label class="control-label">JO Code</label>
                                    <input type="text" name="jo_code" id="jo_code" class="form-control" placeholder="Judicial Officer Code">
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
								<th style="display:none;"></th>
								<th style="display:none;"></th>
								<th style="display:none;"></th>
								<th>USER TYPE</th>
								<th>NAME</th>
								<th>EMAIL</th> 
								<th>CONTACT NO</th>
								<th>JOINING DATE</th>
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
									<td style="display:none;" id="designation_id_<?php echo $record->id; ?>"><?php echo $record->designation_id; ?></td>
									<td style="display:none;" id="district_id_<?php echo $record->id; ?>"><?php echo $record->district_id; ?></td>
									<td style="display:none;" id="complex_id_<?php echo $record->id; ?>"><?php echo $record->complex_id; ?></td>
									<td style="display:none;" id="court_id_<?php echo $record->id; ?>"><?php echo $record->court_id; ?></td>
									<td style="display:none;" id="address_<?php echo $record->id; ?>"><?php echo $record->address; ?></td>
									<td style="display:none;" id="jo_code_<?php echo $record->id; ?>"><?php echo $record->jo_code; ?></td>
									<td style="display:none;" id="nodel_status_<?php echo $record->id; ?>"><?php echo $record->nodel_status; ?></td>
									<td id="designation_name_<?php echo $record->id; ?>"><?php echo $record->designation_name; ?></td>
									<td id="staff_name_<?php echo $record->id; ?>"><?php echo $record->staff_name; ?></td>
									<td id="email_id_<?php echo $record->id; ?>"><?php echo $record->email_id; ?></td>
									<td id="contact_no_<?php echo $record->id; ?>"><?php echo $record->contact_no; ?></td>
									<td id="doj_<?php echo $record->id; ?>"><?php echo ($record->doj!=NULL)?convertDate($record->doj):''; ?></td>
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
<?php 
function convertDate($date) {
     $dt     = explode('-', $date);
     $datte  = $dt[2] . '-' . $dt[1] . '-' . $dt[0];
     return $datte;
}
?>
<script>
    
    // -----------------Form Submit Starts------------------ //
    $(function () {
        $("#jo").show();
        $("#nodel_stat").show();
//        $('#passwordcheck, #password').on('keyup', function () {
//            if ($('#passwordcheck').val() == $('#password').val()) {
//                $('#message').html('Matching').css('color', 'green');
//            } else
//                $('#message').html('Not Matching').css('color', 'red');
//        });
        $("form[name='data_form']").validate({
            // -----------------Validation Rules Starts------------------ //
            rules: {
                staff_name: "required",
//                contact_no: "required",
                email_id: {
                    email: true
                },
                contact_no: {
                    required : true,
                    number   : true,
                    minlength: 10,
                    maxlength: 10
                }
            },
            messages: {
                staff_name: "Please Enter Staff Name",
                email_id  : "Please Enter valid email",
                contact_no: "Please Enter Valid Contact No",
            },
            // -----------------Validation Rules Ends------------------ //
            submitHandler: function (form) {
                var action = $("#action").val();
                $.ajax({
                    type    : "POST",
                    dataType: 'json',
                    url     : "<?php echo base_url(); ?>index.php/home/Staff/crudData/" + action,
                    data    : {db_data: $("#data_form").serialize()},
                    success : function (data) {
                        //alert(action + ' Successful');
                        window.location.href = '<?php echo base_url(); ?>index.php/home/staff';
                    }
                });
                return false;
            }
        });
//        $("#designation_id").change(function () {
//            var designation_id = $("#designation_id").val();
//            if (designation_id != 1) {
//                var $options = '<option value="">Choose...</option>';
//                $.ajax({
//                    type: "POST",
//                    dataType: 'json',
//                    url: "<?php echo base_url(); ?>index.php/DynamicData/getDistrict",
//                    success: function (data) {
//                        $.each(data, function (i, item) {
//                            $options += '<option value="' + data[i].id + '">' + data[i].district_name + '</option>';
//                        });
//                        $("#district_id").html($options);
//                    }
//                });
//            } else {
//                $("#district_id").html('<option value="">Choose...</option>');
//                $("#complex_id").html('<option value="">Choose...</option>');
//                $("#court_id").html('<option value="">Choose...</option>');
//            }
//
//        });
        $("#district_id").change(function () {
            var district_id = $("#district_id").val();
//            var designation_id = $("#designation_id").val();
//            if (designation_id != 1) {
            var $options = '<option value="0">Choose...</option>';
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
//            } else {
//                $("#complex_id").html('<option value="">Choose...</option>');
//                $("#court_id").html('<option value="">Choose...</option>');
//            }
        });
        $("#complex_id").change(function () {
            var complex_id = $("#complex_id").val();
            var $options = '<option value="0">Choose...</option>';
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
        
    });
    // -----------------Form Submit Ends------------------ //

    function edit_row(id) {
        var designation_id  = $("#designation_id_" + id).html();
        var district_id     = $("#district_id_" + id).html();
        var complex_id      = $("#complex_id_" + id).html();
        var court_id        = $("#court_id_" + id).html();
        var staff_name      = $("#staff_name_" + id).html();
        var email_id        = $("#email_id_" + id).html();
        var contact_no      = $("#contact_no_" + id).html();
        var address         = $("#address_" + id).html();
        var jo_code         = $("#jo_code_" + id).html();
        var nodel_status    = $("#nodel_status_" + id).html();
        var dojn             = convertDate($("#doj_"+id).html());
        if(designation_id == 1){
                $("#jo").show();
                $("#nodel_stat").show();
                $("#nodel_status").val(nodel_status);
                $("#jo_code").val(jo_code);
            } else {
                $("#jo").hide();
            }
        $("#address").val(address);
        $("#contact_no").val(contact_no);
        $("#email_id").val(email_id);
        $("#designation_id").val(designation_id);
        $("#district_id").val(district_id);
        $("#complex_id").val(complex_id);
        $("#court_id").val(court_id);
        $("#staff_name").val(staff_name);
        $("#doj").val(dojn);
        $("#id").val(id);
        $("#action").val('Updation');
        $("#submit").html('Update');
        $("html, body").animate({ scrollTop: 0 }, "slow");
    }
    function deleteModal(id) {
        $(".modal-footer").html( "<a href='' class='btn btn-default' >Cancel</a><a onclick='delete_row("+id+");' class='btn btn-primary btn-danger'>Continue Anyway</a>");
    }
    function delete_row(id) {
        if (id != null) {
            $.ajax({
                type    : "POST",
                dataType: 'json',
                url     : "<?php echo base_url(); ?>index.php/home/Staff/crudData/Deletion",
                data    : {db_data: id},
                success : function (data) {
                    window.location.href = '<?php echo base_url(); ?>index.php/home/staff';
                }
            });
        }

    }

    function toggleJO(){
        var designation_id = $("#designation_id").val();
        if(designation_id == 1){
            $("#jo").show();
            $("#nodel_stat").show();
        } else {
            $("#jo").hide();
            $("#nodel_stat").hide();
        }
    }
    function convertDate(date) {
        var p = date.split(/\D/g)
        return [p[2],p[1],p[0] ].join("-")
    }

</script>
