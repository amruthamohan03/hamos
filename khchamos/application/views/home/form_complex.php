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
                                    <label class="control-label">Complex Name</label><span id="status"></span>
                                    <input type="text" parameter="" name="complex_name" id="complex_name" class="form-control" placeholder="Enter Name of Complex">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Complex Code</label>
                                    <input type="text" id="complex_code" name="complex_code" class="form-control" placeholder="Enter Complex Code">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Building Type</label>
                                    <select class="form-control" name="build_type_id" id="build_type_id">
                                            <option value="0">Choose...</option>
                                            <option value="1">Judicial</option>
                                            <option value="2">Government.</option>
                                            <option value="3">Rented</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <label class="control-label"> Building is dilapidated ?</label>
                                <select class="form-control" name="dilapidate_status" id="dilapidate_status">
                                    <option value="0">NO</option>
                                    <option value="1">YES</option>
                                </select>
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
								<th>DISTRICT</th>
								<th>COMPLEX NAME</th>
								<th>COMPLEX CODE</th> 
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
									<td style="display:none;" id="build_type_id_<?php echo $record->id; ?>"><?php echo $record->build_type_id; ?></td>
									<td style="display:none;" id="dilapidate_status_id_<?php echo $record->id; ?>"><?php echo $record->dilapidate_status; ?></td>
									<td id="district_name_<?php echo $record->id; ?>"><?php echo $record->district_name; ?></td>
									<td id="complex_name_<?php echo $record->id; ?>"><?php echo $record->complex_name; ?></td>
									<td id="complex_code_<?php echo $record->id; ?>"><?php echo $record->complex_code; ?></td>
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
    <!--Delete Model-->    
            <div class='col-md-4 modal-grids'>       
                <div class='modal fade' id='exampleModal' tabindex='-1' role='dialog' aria-labelledby='exampleModalLabel'>
                    <div class='modal-dialog' role='document'>
                        <div class='modal-content'>
                            <div class='modal-header alert-info'> Warning </div>
                            <div class='modal-body'>
                                <p>You are trying to delete a data which already exists.Do you want to continue?</p>
                            </div>
                            <div class='modal-footer'>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--Delete Model-->
</section>
</div>
<script>

    // -----------------Form Submit Starts------------------ //
    $(function () {
        $("form[name='data_form']").validate({
            // -----------------Validation Rules Starts------------------ //
            rules: {
                district_id : "required",
                complex_name: "required",
            },
            messages: {
                district_id: "Please Select District",
                complex_name: "Please Enter Complex Name",
            },
            // -----------------Validation Rules Ends------------------ //
            submitHandler: function (form) {
                var action = $("#action").val();
                $.ajax({
                    type: "POST",
                    dataType: 'json',
                    url: "<?php echo base_url(); ?>index.php/home/CourtComplex/crudData/" + action,
                    data: {db_data: $("#data_form").serialize()},
                    success: function (data) {
                        //alert(action + ' Successful');
                        window.location.href = '<?php echo base_url(); ?>index.php/home/court-complex';
                    }
                });
                return false;
            }
        });
        
        
        //Availibility Check//
        var ajax = '';
        $("#complex_name").blur(function () {
            if (ajax) {
                ajax.abort();
            }
            var edit_val  = $('#complex_name').attr("parameter");
            var check_val = $("#complex_name").val();
            var district  = $("#district_id option:selected").val();
            var db_data   = {district_id : district, complex_name : check_val};
            if(edit_val != check_val) {
            $("#status").html('<img src="<?php echo base_url(); ?>assets/images/indicator.gif" align="absmiddle">');
            var server_response;
            ajax = $.ajax({
                type: "post",
                url: "<?php echo base_url() . "index.php/Validation/availability"; ?>",
                data: {check_val    : check_val, 
                       table_name   : 'complex_t', 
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
        var district_id    = $("#district_id_" + id).html();
        var complex_name   = $("#complex_name_" + id).html();
        var complex_code   = $("#complex_code_" + id).html();
        var build_type_id  = $("#build_type_id_" + id).html();alert(build_type_id);
        var dilapidate_status   = $("#dilapidate_status_id_" + id).html();
        $("#district_id").val(district_id);
        $("#build_type_id").val(build_type_id);
        $("#dilapidate_status").val(dilapidate_status);
        $("#complex_name").val(complex_name);
        $("#complex_name").attr('parameter', complex_name);
        $("#complex_code").val(complex_code);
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
                type: "POST",
                dataType: 'json',
                url: "<?php echo base_url(); ?>index.php/home/CourtComplex/crudData/Deletion",
                data: {db_data: id},
                success: function (data) {
                    window.location.href = '<?php echo base_url(); ?>index.php/home/court-complex';
                }
            });
        }

    }

</script>
