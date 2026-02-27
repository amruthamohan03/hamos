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
                                    <label class="control-label">Item</label>
                                    <select class="form-control" name="item_id" id="item_id" onchange="modelAvailability();">
                                        <?php foreach ($item_names as $item_name) { ?>
                                            <option value="<?php echo $item_name->id; ?>"><?php echo $item_name->item_name; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Make</label>
                                    <select onchange="get_model_itemwise(0)"  class="form-control" name="make_id[]" id="make_id_0">
                                            <option value="0">Choose...</option>
                                            <?php foreach ($make_names as $make_name) { ?>
                                                <option value="<?php echo $make_name->id; ?>"><?php echo $make_name->make_name; ?></option>
                                            <?php } ?>
                                        </select>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Model Name</label><span id="status"></span>
                                    <select class="form-control" name="model_id[]" id="model_id_0">                                                             <option value="">Choose...</option>
                                        </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                             <div class="col-sm-4">
                                 <div class="form-group">
                                     <label class="control-label">Model Specifications</label><span id="status"></span>
                                     <input type="text" parameter="" name="model_spec" id="model_spec" class="form-control" placeholder="Model Specifications">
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
                            <th>ITEM</th>
                            <th>MAKE</th>
                            <th>MODEL</th>
                            <th>SPECIFICATIONS</th>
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
                                <td style="display:none;" id="item_id_<?php echo $record->id; ?>"><?php echo $record->item_id; ?></td>
                                <td style="display:none;" id="make_id_<?php echo $record->id; ?>"><?php echo $record->make_id; ?></td>
                                <td id="item_name_<?php echo $record->id; ?>"><?php echo $record->item_name; ?></td>
                                <td id="make_name_<?php echo $record->id; ?>"><?php echo $record->make_name; ?></td>
                                <td id="model_name_<?php echo $record->id; ?>"><?php echo $record->model_name; ?></td>
                                <td id="model_spec_<?php echo $record->id; ?>"><?php echo $record->model_spec; ?></td>
                                <td class="actions">
                                    <a id="edit_<?php echo $record->id; ?>" onclick="edit_row(<?php echo $record->id; ?>);" class=""><i class="fa fa-pencil"></i></a>
                                    <a id="deletemodal" data-toggle='modal'  data-backdrop='static' data-keyboard='false' data-target='#exampleModal' data-deleteid='<?php echo $record->id; ?>' href=""><i class="fa fa-trash-o" aria-hidden="true"></i></a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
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
                                <a href='' class='btn btn-default' >Cancel</a>
                                <a onclick="delete_row(<?php echo $record->id; ?>);" class='btn btn-primary btn-danger'>Continue Anyway</a>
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
                item_id     : "required",
                make_id     : "required",
                model_name  : "required",
            },
            messages: {
                item_id     : "Please Select Item",
                make_id     : "Please Select Make",
                model_name  : "Please Enter Model Name",
            },
            // -----------------Validation Rules Ends------------------ //
            submitHandler: function (form) {
                var action = $("#action").val();
                $.ajax({
                    type    : "POST",
                    dataType: 'json',
                    url     : "<?php echo base_url(); ?>index.php/home/ModelItem/crudData/" + action,
                    data    : {db_data: $("#data_form").serialize()},
                    success : function (data) {
                        //alert(action + ' Successful');
                        window.location.href = '<?php echo base_url(); ?>index.php/home/model';
                    }
                });
                return false;
            }
        });
    

    });
    // -----------------Form Submit Ends------------------ //

    function edit_row(id) {
        var item_id     = $("#item_id_" + id).html();
        var make_id     = $("#make_id_" + id).html();
        var model_name  = $("#model_name_" + id).html();
        var model_spec  = $("#model_spec_" + id).html();
        $("#item_id").val(item_id);
        $("#make_id").val(make_id);
        $("#model_name").val(model_name);
        $("#model_spec").val(model_spec);
        $("#model_name").attr('parameter', model_name);
        $("#id").val(id);
        $("#action").val('Updation');
        $("#submit").html('Update');
        $("html, body").animate({ scrollTop: 0 }, "slow");
    }

    function delete_row(id) {
        var ids = $(this).attr('data-deleteid');
        if (ids != null) {
            $.ajax({
                type    : "POST",
                dataType: 'json',
                url     : "<?php echo base_url(); ?>index.php/home/ModelItem/crudData/Deletion",
                data    : {db_data: id},
                success : function (data) {
                    //alert('Record Deleted!!');
                    $('#row_'+id).attr('style','color: red');
//                    window.location.href = '<?php // echo base_url(); ?>index.php/home/model';
                }
            });
        }
    }
    
    //Availibility Check//
    
        function modelAvailability() {
        var ajax = '';
            if (ajax) {
                ajax.abort();
            }
            var edit_val  = $('#model_name').attr("parameter");
            var check_val = $("#model_name").val();
            var item      = $("#item_id option:selected").val();
            var make      = $("#make_id option:selected").val();
            var modelname = $("#model_name").val();
            var db_data   = {item_id    : item, 
                             make_id    : make,
                             model_name : modelname};
            if(edit_val != check_val) {
            $("#status").html('<img src="<?php echo base_url(); ?>assets/images/indicator.gif" align="absmiddle">');
            var server_response;
            ajax = $.ajax({
                type: "post",
                url : "<?php echo base_url() . "index.php/Validation/availability"; ?>",
                data: {check_val    : check_val, 
                       table_name   : 'model_t', 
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
        }
        //Availibility Check//
		
		function get_model_itemwise(id) {
        var make_id     = $('#make_id_' + id).val();
        var $options    = '<option value="0">Choose...</option>';
        $.ajax({
            type    : "POST",
            dataType: 'json',
            url     : "<?php echo base_url(); ?>index.php/DynamicData/getModel",
            data    : {make_id: make_id},
            success : function (data) {
                $.each(data, function (j, item) {
                    $options += '<option value="' + data[j].id + '">' + data[j].model_name + '</option>';
                });
                $('#model_id_' + id).html($options);
            }
        });
    }

</script>
