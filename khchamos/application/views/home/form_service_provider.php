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
                                    <label class="control-label">Provider Name</label>
                                    <input type="text" name="service_provider_name" id="service_provider_name" class="form-control" placeholder="Enter Name of Service Provider ">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Address</label>
                                    <input type="text" id="address" name="address" class="form-control" placeholder="Enter Address">
                                </div>
                            </div>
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
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Pincode</label>
                                    <input type="text" name="pincode" id="pincode" class="form-control" placeholder="Enter Pincode">
                                </div>
                            </div>                       
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Contact No</label>
                                    <input type="text" name="contact_no" id="contact_no" class="form-control" placeholder="Enter Contact No">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Email ID</label>
                                    <input type="text" id="email_id" name="email_id" class="form-control" placeholder="Enter Email Id">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                           <hr/>
                        </div>
                        <div class="row">
                            <div class="col-sm-4"></div>
                            <div class="col-sm-2">                                
                                <label class="control-label" style="align-content: center;"></label>
                                <div class="form-group">
                                    <label class="control-label">Escalation Matrix</label>
                                   
                                </div>
                            </div>
                            <div class="col-sm-2"><input type="hidden" id="is_exmet" name="is_exmet" value="0" />
                                 <select id="exmet" name="exmet" class="form-control">
                                        <option value="0">NO</option>
                                        <option value="1">YES</option>
                                    </select>
                            </div>
                            <div class="col-sm-4"></div>
                        </div>
                        <div class="row">
                           <hr/>
                        </div>
                        <div class="row input_fields_wrap exmetx" style="display: none;">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Contact Person/Office1</label>
                                    <input type="text" name="cp[]" id="cp_0" class="form-control" placeholder="Enter Contact Name">
                                </div>
                            </div>                       
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label class="control-label">Designation</label>
                                     <select class="form-control" name="designation_id[]" id="designation_id_0">
                                        <?php foreach ($designations as $designation) { ?>
                                            <option value="<?php echo $designation->id; ?>"><?php echo $designation->designation_name; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Address 1</label>
                                    <input type="text" id="cp_address_0" name="cp_address[]" class="form-control" placeholder="Enter Address">
                                </div>
                            </div>
                            <br/>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Mobile No 1</label>
                                    <input type="text" name="cp_no[]" id="cp_no_0" class="form-control" placeholder="Enter Contact No">
                                </div>
                            </div>                      
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label class="control-label">Landline No 1</label>
                                    <input type="text" name="cp_land_no[]" id="cp_land_no_0" class="form-control" placeholder="Enter Contact No">
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Email ID 1</label>
                                    <input type="text" id="cp_mail_0" name="cp_mail[]" class="form-control" placeholder="Enter Email Id">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                           <hr/>
                        </div>
                        <div class="form-group update_add_button_div">
                            <div class="col-sm-10"></div>
                            <div class="col-sm-2">
                                <label class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                <button class="add_field_button btn btn-sm"><img src="<?php echo base_url(); ?>assets/images/add_icon.png"  width="30"/>Add More</button>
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
								<th>NAME</th>
								<th>ADDRESS</th>
								<th>DISTRICT</th> 
								<th>PINCODE</th>
								<th>CONTACT NO</th>
								<th>EMAIL ID</th>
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
									<td id="service_provider_name_<?php echo $record->id; ?>"><?php echo $record->service_provider_name; ?></td>
									<td id="address_<?php echo $record->id; ?>"><?php echo $record->address; ?></td>
									<td id="district_name_<?php echo $record->id; ?>"><?php echo $record->district_name; ?></td>
									<td id="pincode_<?php echo $record->id; ?>"><?php echo $record->pincode; ?></td>
									<td id="contact_no_<?php echo $record->id; ?>"><?php echo $record->contact_no; ?></td>
									<td id="email_id_<?php echo $record->id; ?>"><?php echo $record->email_id; ?></td>
									<td class="actions">
										<a id="edit_<?php echo $record->id; ?>" onclick="edit_row(<?php echo $record->id; ?>);" class=""><i class="fa fa-pencil"></i></a>
										<a id="deletemodal" onclick="deleteModal(<?php echo $record->id; ?>);"  style="color: red;" data-toggle='modal'  data-backdrop='static' data-keyboard='false' data-target='#exampleModal' data-deleteid='<?php echo $record->id; ?>' href=""><i class="fa fa-trash-o" aria-hidden="true"></i></a>
									</td>
								</tr>
							<?php } ?>
						</tbody>
					</table>
					<center>
						<button type="submit" class="btn btn-primary" onclick="window.location.href = '<?php echo base_url(); ?>index.php/home/service-provider/pdf';">PRINT</button>
					</center>

				</div>
			</section>
		</div>
    </div>
</section>
</div>
<script>
    $( document ).ready(function() {
        $('#exmet').click(function () { //For show Escalation Matrix
            if($('#exmet').val()==1){
                $('.exmetx').show();
                $('.tmp').show();
            }else{
                $('.exmetx').hide();
            }
         });
     
        
        var max_fields = 100; //maximum input boxes allowed
        var wrapper = $(".input_fields_wrap"); //Fields wrapper
        var add_button = $(".add_field_button"); //Add button ID
        var more_item = $('.repeated').html();
        var x = 1; //initlal text box count
        $(add_button).click(function (e) {
            //on add input button click
            e.preventDefault();
            if (x < max_fields) { //max input box allowed
                x++; //text box increment
                $(wrapper).append('<div class="tmp"><div class="col-sm-4"><div class="form-group"><label class="control-label">Contact Person ' + x + '</label><input type="text" name="cp[]" id="cp_' + x + '" class="form-control" placeholder="Enter Contact Name"></div></div><div class="col-sm-3"><div class="form-group"><label class="control-label">Designation ' + x + '</label><select class="form-control" name="designation_id[]" id="designation_id_' + x + '"><?php foreach ($designations as $designation) { ?><option value="<?php echo $designation->id; ?>"><?php echo $designation->designation_name; ?></option><?php } ?></select></div></div><div class="col-sm-4"><div class="form-group"><label class="control-label">Address ' + x + '</label><input type="text" name="cp_address[]" id="cp_address_' + x + '" class="form-control" placeholder="Enter Address"></div></div><br/><div class="col-sm-4"><div class="form-group"><label class="control-label">Mobile No ' + x + '</label><input type="text" name="cp_no[]" id="cp_no_' + x + '" class="form-control" placeholder="Enter Mobile No"></div></div><div class="col-sm-3"><div class="form-group"><label class="control-label">Land Line No ' + x + '</label><input type="text" name="cp_land_no[]" id="cp_land_no_' + x + '" class="form-control" placeholder="Enter Land Line No"></div></div><div class="col-sm-4"><div class="form-group"><label class="control-label">Email ID ' + x + '</label><input type="text" id="cp_mail_' + x + '" name="cp_mail[]" class="form-control" placeholder="Enter Email Id"></div></div>&nbsp;&nbsp;&nbsp;&nbsp;<div class="col-sm-1"><a href="#" class="remove_field"><img src="<?php echo base_url(); ?>assets/images/delete_icon.png" width="30"/></a></div><br/></div>');
                
             
            }
            get_model_itemwise(x);
            $('#count').val(x);
        });

        $(wrapper).on("click", ".remove_field", function (e) { //user click on remove text
            e.preventDefault();
            $(this).parent('div').parent('div').remove();
            //x--;
            //$('#count').val(x);
        });
        });
    // -----------------Form Submit Starts------------------ //
    $(function () {
        
        
        $("form[name='data_form']").validate({
            // -----------------Validation Rules Starts------------------ //
            rules: {
                district_id          : "required",
                service_provider_name: "required",
                email_id: {
                    email: true
                },
                contact_no: {
                    number   : true,
                    minlength: 10
	
                },
                pincode: {
                    number   : true,
                    minlength: 6,
                    maxlength: 6
                }
            },
            messages: {
                district_id             : "Please Select District",
                service_provider_name   : "Please Enter Service Provider Name",
                email_id                : "Please Enter valid email",
                contact_no              : "Please Enter valid Phone No",
                pincode                 : "Please Enter valid Pincode"
            },
            // -----------------Validation Rules Ends------------------ //
            submitHandler: function (form) {
                var action = $("#action").val();
                $.ajax({
                    type    : "POST",
                    dataType: 'json',
                    url     : "<?php echo base_url(); ?>index.php/home/ServiceProvider/crudData/" + action,
                    data    : {db_data: $("#data_form").serialize()},
                    success : function (data) {
                        window.location.href = '<?php echo base_url(); ?>index.php/home/service-provider';
                    }
                });
                return false;
            }
        });


    });
    // -----------------Form Submit Ends------------------ //

    
    function edit_row(id) {
       var district_id              = $("#district_id_" + id).html();
        var address                 = $("#address_" + id).html();
        var service_provider_name   = $("#service_provider_name_" + id).html();
        var email_id                = $("#email_id_" + id).html();
        var contact_no              = $("#contact_no_" + id).html();
        var pincode                 = $("#pincode_" + id).html();

        $.ajax({
            type    : "POST",
            dataType: 'json',
            url     : "<?php echo base_url(); ?>index.php/DynamicData/getMatrixDetails",
            data    : {service_provider_id: id},
            success : function (data) { console.log(data);
                
                var max_fields = 100; //maximum input boxes allowed
                var wrapper = $(".input_fields_wrap"); //Fields wrapper
                var add_button = $(".add_field_button"); //Add button ID
                var more_item = $('.repeated').html();
                var x = 1; //initlal text box count
                //e.preventDefault(); //max input box allowed
                 //text box increment
                $('.input_fields_wrap div').empty();
                $('.update_add_button_div').show();
				//$('#is_exmet').val(data.length); alert(data.length);
                for (var i = 0; i < data.length; i++) {
                    $(wrapper).append('<div class="tmp"><div class="col-sm-4"><div class="form-group"><label class="control-label">Contact Person ' + x + '</label><input type="text" name="cp[]" id="cp_' + i + '" class="form-control" placeholder="Enter Contact Name"></div></div><div class="col-sm-3"><div class="form-group"><label class="control-label">Designation ' + x + '</label><select class="form-control" name="designation_id[]" id="designation_id_' + i + '"><?php foreach ($designations as $designation) { ?><option value="<?php echo $designation->id; ?>"><?php echo $designation->designation_name; ?></option><?php } ?></select></div></div><div class="col-sm-4"><div class="form-group"><label class="control-label">Address ' + x + '</label><input type="text" name="cp_address[]" id="cp_address_' + i + '" class="form-control" placeholder="Enter Address"></div></div><br/><div class="col-sm-4"><div class="form-group"><label class="control-label">Mobile No ' + x + '</label><input type="text" name="cp_no[]" id="cp_no_' + i + '" class="form-control" placeholder="Enter Mobile No"></div></div><div class="col-sm-3"><div class="form-group"><label class="control-label">Land Line No ' + x + '</label><input type="text" name="cp_land_no[]" id="cp_land_no_' + i + '" class="form-control" placeholder="Enter Land Line No"></div></div><div class="col-sm-4"><div class="form-group"><label class="control-label">Email ID ' + x + '</label><input type="text" id="cp_mail_' + i + '" name="cp_mail[]" class="form-control" placeholder="Enter Email Id"></div></div>&nbsp;&nbsp;&nbsp;&nbsp;<div class="col-sm-1"><a href="#" class="remove_field"><img src="<?php echo base_url(); ?>assets/images/delete_icon.png" width="30"/></a></div><br/></div>');
                    $('.tmp').show();
//                    $("#cp_"+i).val(data[i]['contact_name']);
                    document.getElementById('cp_' + i).value = data[i]['contact_name'];                                                                document.getElementById('designation_id_' + i).value = data[i]['designation_id'];
                    document.getElementById('cp_address_' + i).value = data[i]['cp_address']; 
                    document.getElementById('cp_no_' + i).value = data[i]['cp_mobile_no'];                                                             document.getElementById('cp_land_no_' + i).value = data[i]['cp_landline_no'];
                    document.getElementById('cp_mail_' + i).value = data[i]['cp_email']; 
//                    $('#count').val(x);
                    x++; 
					$("#exmet").val(1);
                }
               
            }
        }); alert($("#exmet").val());
		if($("#exmet").val() == '1') {
			$('.exmetx').show();
		}
        $("#district_id").val(district_id);
        $("#service_provider_name").val(service_provider_name);
        $("#address").val(address);
        $("#district_id").val(district_id);
        $("#email_id").val(email_id);
        $("#contact_no").val(contact_no);
        $("#pincode").val(pincode);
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
                url     : "<?php echo base_url(); ?>index.php/home/ServiceProvider/crudData/Deletion",
                data    : {db_data: id},
                success : function (data) {
                    window.location.href = '<?php echo base_url(); ?>index.php/home/service-provider';
                }
            });
        }

    }

</script>
