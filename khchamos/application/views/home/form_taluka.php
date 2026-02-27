<style>

#success_message{
    background: #CCF5CC;
}
.ajax_response {
    padding: 10px 20px;
    border: 0;
    display: inline-block;
    margin-top: 20px;
    cursor: pointer;
	display:none;
	color:#555;
}
</style>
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
                                    <label class="control-label">District</label>
                                    <select class="form-control" name="district_id" id="district_id">
                                        <?php foreach ($district_names as $district_name) { ?>
                                            <option value="<?php echo $district_name->id; ?>"><?php echo $district_name->district_name; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label">Taluka Name</label><span id="status"></span>
                                    <input type="text" parameter="" name="taluka_name" id="taluka_name" class="form-control" placeholder="Enter Name of Taluka">
                                </div>
                            </div>
                        </div>
                     
                    </div>

                    <footer class="panel-footer">
                        <button type="submit" class="btn btn-primary" id="submit">SAVE</button>
                        <button class="btn btn-success" id="reset" type="reset" onclick="window.history.back();">BACK</button>
                    </footer>
                    <div id="success_message" class="ajax_response" style="float:left">xfgdfhdh</div>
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
								<th>DISTRICT</th>
								<th>TALUKA NAME</th>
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
									<td id="district_name_<?php echo $record->id; ?>"><?php echo $record->district_name; ?></td>
									<td id="taluka_name_<?php echo $record->id; ?>"><?php echo $record->taluka_name; ?></td>                                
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
        $("form[name='data_form']").validate({
            // -----------------Validation Rules Starts------------------ //
            rules: {
                district_id : "required",
                taluka_name : "required",
            },
            messages: {
                district_id : "Please Select District",
                taluka_name : "Please Enter Taluka Name",
            },
            // -----------------Validation Rules Ends------------------ //
            submitHandler: function (form) {
                var action = $("#action").val();
                $.ajax({
                    type    : "POST",
                    dataType: 'json',
                    url     : "<?php echo base_url(); ?>index.php/home/Taluka/crudData/" + action,
                    data    : {db_data: $("#data_form").serialize()},
                    success : function (data) {
                        window.location.href = '<?php echo base_url(); ?>index.php/home/taluka';
                    }
                });
                return false;
            }
        });
        
        
        //Availibility Check//
        var ajax = '';
        $("#taluka_name").blur(function () {
            if (ajax) {
                ajax.abort();
            }
            var edit_val  = $('#taluka_name').attr("parameter");
            var check_val = $("#taluka_name").val();
            var district  = $("#district_id option:selected").val();
            var db_data   = {district_id : district, taluka_name : check_val};
            if(edit_val != check_val) {
            $("#status").html('<img src="<?php echo base_url(); ?>assets/images/indicator.gif" align="absmiddle">');
            var server_response;
            ajax = $.ajax({
                type: "post",
                url: "<?php echo base_url() . "index.php/Validation/availability"; ?>",
                data: {check_val    : check_val, 
                       table_name   : 'taluka_t', 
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
        var taluka_name    = $("#taluka_name_" + id).html();
        $("#district_id").val(district_id);
        $("#taluka_name").val(taluka_name);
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
                url     : "<?php echo base_url(); ?>index.php/home/Taluka/crudData/Deletion",
                data    : {db_data: id},
                success : function (data) {
                    window.location.href = '<?php echo base_url(); ?>index.php/home/taluka';
                }
            });
        }

    }

</script>
