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
                                    <label class="control-label">User Type</label><span id="status"></span>
                                    <input type="text" required id="user_type_name" parameter ="" name="user_type_name" class="form-control" placeholder="Enter User Type Name">
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <label class="control-label">Description</label>
                                    <input type="text" id="description" name="description" class="form-control" placeholder="Enter Description">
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
								<th>SI No</th>
								<th>USER TYPE</th>
								<th>DESCRIPTION</th>
								<th>ACTIONS</th>
							</tr>
						</thead>
						<tbody>
							<?php $i = 0;
							foreach ($records as $record) {
								$i++; ?>
								<tr class="gradeA" id="row_<?php echo $record->id; ?>">
									<td><?php echo $i; ?></td>
									<td id="user_type_name_<?php echo $record->id; ?>"><?php echo $record->user_type_name; ?></td>
									<td id="description_<?php echo $record->id; ?>"><?php echo $record->description; ?></td>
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
    $(function() {
        
        $("form[name='data_form']").validate({
            // -----------------Validation Rules Starts------------------ //
            rules: {
                user_type_name: "required",
            },
            messages: {
                user_type_name: "Please enter user type",
            },
            // -----------------Validation Rules Ends------------------ //
            submitHandler: function(form) {
                if($("#user_type_name").val() != ''){
                    var action = $("#action").val();
                            $.ajax({
                                type    : "POST",
                                dataType:'json',
                                url     : "<?php echo base_url(); ?>index.php/home/UserType/crudData/" + action,
                                data    : {db_data: $("#data_form").serialize()},
                                success : function (data) {
                                    //alert(action+' Successful');
                                    window.location.href = '<?php echo base_url(); ?>index.php/home/user-type';
                                }
                            });
                            return false;
                            }
            }
        });
        
        //Availibility Check//
            var ajax = '';
            $("#user_type_name").blur(function () {
                if (ajax) {
                    ajax.abort();
                }
                var edit_val  = $('#user_type_name').attr("parameter");
                var check_val = $("#user_type_name").val();
                var db_data   = {user_type_name : check_val};
                if(edit_val != check_val) {
                $("#status").html('<img src="<?php echo base_url(); ?>assets/images/indicator.gif" align="absmiddle">');
                var server_response;
                ajax = $.ajax({
                    type: "post",
                    url: "<?php echo base_url() . "index.php/Validation/availability"; ?>",
                    data: {check_val    : check_val, 
                           table_name   : 'user_type_t', 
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
    var user_type_name = $("#user_type_name_" + id).html();
            var description = $("#description_" + id).html();
            $("#user_type_name").val(user_type_name);
            $("#user_type_name").attr('parameter', user_type_name);
            $("#description").val(description);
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
            dataType:'json',
            url     : "<?php echo base_url(); ?>index.php/home/UserType/crudData/Deletion",
            data    : {db_data: id},
            success: function (data) {
            window.location.href = '<?php echo base_url(); ?>index.php/home/user-type';
            }
            });
        }

    }

</script>