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
            <div class="panel-body">
                <form id="data_form_itemwise" name="data_form_itemwise">
                    <div class="row">
                        <div class="col-sm-6">
                            <label class="control-label">Court</label>
                            <select class="form-control" name="court_id[]" id="court_id_1">
                                <option value="">Choose...</option>
                                <?php foreach ($court_names as $court_name) { ?>
                                    <option value="<?php echo $court_name->id; ?>"><?php echo $court_name->court_name; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <label class="control-label">Order No</label>
                            <input type="text" name="order_id_itemwise[]" id="order_id_1" class="form-control order_autocomplete" placeholder="Search Order No" autofocus />
                            <input type="hidden" name="order_id[]" id="order_id_post_1" />
							<input type="hidden" name="period" id="period" value="" />
                        </div>
                        <div class="col-sm-4">
                            <label class="control-label">Item Name</label>
                            <select class="form-control" onchange="loadMakesModelProvider(1);" name="item_id[]" id="item_id_1">
                                <option value="">Choose...</option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <label class="control-label">Provider</label>
                            <select class="form-control" name="service_provider_id[]" id="service_provider_id_1">
                                <option value="">Choose...</option>
                                <?php foreach ($service_provider_names as $service_provider_name) { ?>
                                    <option value="<?php echo $service_provider_name->id; ?>"><?php echo $service_provider_name->service_provider_name; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <label class="control-label">Make</label>
                            <select onchange="get_model_itemwise(1)" class="form-control" name="make_id[]" id="make_id_1">
                                <option value="">Choose...</option>
                                <?php foreach ($make_names as $make_name) { ?>
                                    <option value="<?php echo $make_name->id; ?>"><?php echo $make_name->make_name; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="control-label">Model</label>
                            <select class="form-control" name="model_id[]" id="model_id_1" onchange="session_selected_court_id();">
                                <option value="">Choose...</option>
                            </select>
                        </div>
                        <div class="col-sm-4" style="display: none;">
                            <label class="control-label">Installation Date</label>
                            <input type="text" name="installation_date[]" id="installation_date_1" class="form-control datepicker2" placeholder="Installation Date">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <label class="control-label">Amc From</label>
                            <input type="text" name="from_date[]" id="from_date_1" class="form-control datepicker2" placeholder="" onchange="set_to_date();">
                        </div>
                        <div class="col-sm-4">
                            <label class="control-label">Amc To</label>
                            <input type="text" name="to_date[]" id="to_date_1" class="form-control datepicker2" placeholder="">
                            <input type="hidden" value="1" name="maintenance_type_id[]" id="maintenance_type_id_1" />
                        </div>
                        <div class="col-sm-4">
                            <label class="control-label">Serial No</label>
                            <input type="text" name="serial_no[]" id="serial_no_1" class="form-control" placeholder="Serial No">
                        </div>
                    </div>
                    
                    <div class="row"><br/>
                        <div class="col-sm-12" style="text-align: center;">
                            <button class="btn btn-primary" type="button" id="submit_itemwise" onclick="form_validation_submit_itemwise();">SAVE</button>
                            <button class="btn btn-success" id="reset" type="reset" onclick="window.history.back();">BACK</button>
                        </div>
                    </div>
                    <div>
                        <hr>
                    </div>
                    <div id="table_data">
                    </div>
                </form>
            </div>
        </section>
    </div>
</section>
</div>

<script>
    $(document).ready(function () {
        $("#order_id_1").autocomplete({
            url: '<?php echo base_url(); ?>index.php/DynamicData/getAmcOrderNos?output=json',
            showResult: function (data, value) {
                return '<span style="z-index: 2000;">' + data + '</span>';
            },
            onItemSelect: function (item) {
                $("#order_id_post_1").val(item.data);
                //$('form#edit_form').submit();
                append_items_with_order(1);
            },
            mustMatch: false,
            maxItemsToShow: 10,
            selectFirst: false,
            autoFill: true,
            selectOnly: true,
            remoteDataType: 'json'
        });
        
        $('#serial_no_1').autocomplete({
                    url         : '<?php echo base_url(); ?>index.php/DynamicData/getItemSerialNoWithInfo2?output=json',
                    showResult  : function (data, value) {
                                    return '<span style="z-index: 2000;">' + data + '</span>';
                                },
                    onItemSelect: function (item) {
                                },
                    mustMatch       : true,
                    maxItemsToShow  : 10,
                    selectFirst     : false,
                    autoFill        : true,
                    selectOnly      : true,
                    remoteDataType  : 'json',
                    useCache        : false
                });
        
        showTableDataCourtWise();
        session_selected_court_id();
    });


    function showTableDataCourtWise() {
        var district_id = $("#district_id").val();
        var complex_id = $("#complex_id").val();
        var court_id = $("#court_id_1").val();
        var fromdate = $("#fromdate").val();
        var todate = $("#todate").val();
        var maintenance_type_id = $("#maintenance_type_id").val();
        $.ajax({
            type: "POST",
            dataType: 'json',
            url: "<?php echo base_url(); ?>index.php/reports/DistributionReport/distributionInfo/json",
            data: {
                district_id: district_id,
                complex_id: '',
                court_id: '',
                fromdate: '',
                todate: '',
                maintenance_type_id: 2
            },
            success: function (data) {
                $('#table_data').empty();
                var wrapper = $("#table_data");
                $(wrapper).append('<table class="table table-bordered table-striped mb-none" id="datatable-editable"><thead><tr><th>Sl No</th><th style="text-align: left;">Item Name</th><th>Service Provider</th><th>Make</th><th>Model</th><th>Serial No</th><th>Installation Date</th></tr></thead><tbody>');
                var si_no = 0;
                for (var i = 0; i < data.length; i++) {
                    si_no++;
                    $('.table').append('<tr class="gradeA" id="row_' + data[i]['id'] + '"><td>' + si_no + '</td><td>' + data[i]['item_name'] + '</td><td>' + data[i]['service_provider_name'] + '</td><td>' + data[i]['make_name'] + '</td><td>' + data[i]['model_name'] + '</td><td><a href="<?php echo base_url(); ?>index.php/home/legacy-distribution?srno=' + data[i]["serial_no"] + '">' + data[i]['serial_no'] + '</a></td><td>' + data[i]['installation_date'] + '</td></tr>');
                }
                $(wrapper).append('</tbody></table>');
                $('#datatable-editable').DataTable();
            }
        });
    }

    function get_model_itemwise(id) {
        var model_id = $('#model_id_' + id).val();
        if (model_id == '') {
            var make_id = $('#make_id_' + id).val();
            var $options = '<option value="">Choose...</option>';
            $.ajax({
                type: "POST",
                dataType: 'json',
                url: "<?php echo base_url(); ?>index.php/DynamicData/getModel",
                data: {make_id: make_id},
                success: function (data) {
                    $.each(data, function (j, item) {
                        $options += '<option value="' + data[j].id + '">' + data[j].model_name + '</option>';
                    });
                    $('#model_id_' + id).html($options);
                }
            });
        }
        session_selected_court_id();
    }

    function append_items_with_order(id) {
        var order_id = $('#order_id_post_' + id).val();
        var $options = '<option value="">Choose...</option>';
        var $options_service_provider = '<option value="">Choose...</option>';
        var $options_make = '<option value="">Choose...</option>';
        $.ajax({
            type: "POST",
            dataType: 'json',
            url: "<?php echo base_url(); ?>index.php/DynamicData/getItemsWithOrder",
            data: {order_id: order_id},
            success: function (data) {
                var options_array = [];
                var options__service_provider_array = [];
                var options_make_array = [];
                $.each(data, function (j, item) {
                    if (options_array.indexOf(data[j].id) == -1) {
                        $options += '<option value="' + data[j].id + '">' + data[j].item_name + '</option>';
                    }
                    if (options__service_provider_array.indexOf(data[j].service_provider_id) == -1) {
                        $options_service_provider += '<option value="' + data[j].service_provider_id + '">' + data[j].service_provider_name + '</option>';
                    }
                    if (options_make_array.indexOf(data[j].make_id) == -1) {
                        $options_make += '<option value="' + data[j].make_id + '">' + data[j].make_name + '</option>';
                    }
                    options_array.push(data[j].id);
                    options__service_provider_array.push(data[j].service_provider_id);
                    options_make_array.push(data[j].make_id);
                });
                if (data[0].item_name != null) {
                    $('#item_id_' + id).html($options);
                }
//                $('#service_provider_id_' + id).html($options_service_provider);
//                if (data[0].make_name != null) {
//                    $('#make_id_' + id).html($options_make);
//                }
            }
        });
    }

    function loadMakesModelProvider(id) {
        var order_id = $('#order_id_post_' + id).val();
        var item_id = $('#item_id_' + id).val();
        var $options_service_provider = '';
        var $options_make = '<option value="">Choose...</option>';
        var $options_model = '';
        if (item_id != '') {
            $.ajax({
                type: "POST",
                dataType: 'json',
                url: "<?php echo base_url(); ?>index.php/DynamicData/getMakesWithOrderAndItem",
                data: {order_id: order_id, item_id: item_id},
                success: function (data) {
                    var options__service_provider_array = [];
                    var options_make_array = [];
                    var options_model_array = [];
                    $.each(data, function (j, item) {
                        if (options__service_provider_array.indexOf(data[j].service_provider_id) == -1) {
                            $options_service_provider += '<option value="' + data[j].service_provider_id + '">' + data[j].service_provider_name + '</option>';
                        }
                        if (options_make_array.indexOf(data[j].make_id) == -1) {
                            $options_make += '<option value="' + data[j].make_id + '">' + data[j].make_name + '</option>';
                        }
                        if (options_model_array.indexOf(data[j].model_id) == -1) {
                            $options_model += '<option value="' + data[j].model_id + '">' + data[j].model_name + '</option>';
                        }
						$('#period').val(data[j].war_amc_period);
						set_to_date();
                        options__service_provider_array.push(data[j].service_provider_id);
                        options_make_array.push(data[j].make_id);
                        options_model_array.push(data[j].model_id);
                    });
                    if (data[0].service_provider_name != null) {
                        $('#service_provider_id_' + id).html($options_service_provider);
                    }
                    if (data[0].make_name != null) {
                        $('#make_id_' + id).html($options_make);
                    }
                    if (data[0].model_name != null) {
                        $('#model_id_' + id).html($options_model);
                    } else {
                        $('#model_id_' + id).html('<option value="">Choose...</option>');
                    }
                }
            });
        }
        session_selected_court_id();
    }

    function form_validation_submit_itemwise() {
        var item_id = $('#item_id_1').val();
        var model_id = $('#model_id_1').val();
        if (item_id != '') {
            $.ajax({
                type: "POST",
                dataType: 'json',
                url: "<?php echo base_url(); ?>index.php/lowercourt/CourtEntry/crudDataAmc/Updation",
                data: {db_data: $("#data_form_itemwise").serialize()},
                success: function (data) {
                    alert('Updation Successful');
                    $('#serial_no_1').val('');
                    $('#serial_no_1').focus();
                    //window.location.href = '<?php echo base_url(); ?>index.php/home/hardware-entry';
                }
            });
            showTableDataCourtWise();
        }
    }
    
    function session_selected_court_id() {
        var court_id  = $("#court_id_1").val();
        var item_id   = $("#item_id_1").val();
        var make_id   = $("#make_id_1").val();
        var model_id  = $("#model_id_1").val();
        $.ajax({
            type    : "POST",
            dataType: 'json',
            url     : "<?php echo base_url(); ?>index.php/lowercourt/LegacyDistribution/sessionCourtId",
            data    : {court_id: court_id, item_id: item_id, make_id: make_id, model_id: model_id},
            success : function (data) {
                
            }
        });
    }
	
	function set_to_date() {
			var period = parseInt(($('#period').val()) * 365);
            var fromdate = $("#from_date_1").val();
            fromdate = fromdate.split("-");
            var result = new Date(fromdate[0]+'-'+fromdate[1]+'-'+fromdate[2]);
                result.setDate(result.getDate() + period);
                var month = result.getMonth() + 1;
                var day = result.getDate();
                var year = result.getFullYear();
                if(day<10){
                    day='0'+day;
                }
                if(month<10){
                    month='0'+month;
                }
                var todate = year + "-" + month + "-" + day;
                $("#to_date_1").val(todate);
        }

</script>
