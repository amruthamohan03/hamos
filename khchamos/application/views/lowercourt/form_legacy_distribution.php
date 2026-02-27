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
                    <a href="#" class="fa fa-times"></a>
                </div>

                <h2 class="panel-title"><?php echo $main_heading; ?></h2>
            </header>
            <div class="panel-body">
                <form action="<?php echo base_url(); ?>index.php/reports/distribution/pdf" method="post">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="control-label">Court Name</label>
                                <select name="select_court_id" class="form-control" id="select_court_id" onchange="session_selected_court_id()">
                                    <?php foreach ($court_names as $court_name) { ?>
                                        <option value="<?php echo $court_name->id; ?>"><?php echo $court_name->court_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="control-label">Serial No</label>
                                <input type="text" class="form-control" id="serial_no_main" name="serial_no_main" placeholder="Search Serial No" value="<?php echo isset($_GET['srno'])?$_GET['srno']:''; ?>" />
                            </div>
                        </div>
                    </div>
                    <div>
                        <hr>
                    </div><br/>
                </form>

                <div id="item_details" style="display: none;">
                    <form id="data_form_itemwise" name="data_form_itemwise">
                        <div class="form-group item_details_div">
                            <div class="col-sm-4">
                                <label class="control-label">Order No</label>
                                <input type="text" name="order_id" id="order_id" class="form-control order_autocomplete" placeholder="Search Order No">
                                <input type="hidden" name="order_id" id="order_id_post" />
                                <input type="hidden" name="id" id="id" />
                            </div>
                            <div class="col-sm-4">
                                <label class="control-label">Item Name</label>
                                <select class="form-control" name="item_id" id="item_id">
                                    <option value="">Choose...</option>
                                </select>
                            </div>
                            <div class="col-sm-4">
                                <label class="control-label">Provider</label>
                                <select class="form-control" name="service_provider_id" id="service_provider_id">
                                    <?php foreach ($providers as $provider) { ?>
                                        <option value="<?php echo $provider->id; ?>"><?php echo $provider->service_provider_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-sm-4">
                                <label class="control-label">Installation Date</label>
                                <input type="text" name="installation_date" id="installation_date" class="form-control datepicker2" placeholder="Installation Date">
                            </div>
                            <div class="col-sm-4">
                                <label class="control-label">Make</label>
                                <select onchange="get_model()" class="form-control" name="make_id" id="make_id">
                                    <?php foreach ($make_names as $make_name) { ?>
                                        <option value="<?php echo $make_name->id; ?>"><?php echo $make_name->make_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-sm-4">
                                <label class="control-label">Model</label>
                                <select class="form-control" name="model_id" id="model_id">
                                    <option value="">Choose...</option>
                                </select>
                            </div>
                            <div class="col-sm-4">
                                <label class="control-label">Serial No</label>
                                <input type="text" name="serial_no" id="serial_no" class="form-control" placeholder="Serial No">
                            </div>
                            <div class="col-sm-4">
                                <label class="control-label">Warrenty From</label>
                                <input type="text" name="from_date" id="from_date" class="form-control datepicker2" placeholder="">
                            </div>
                            <div class="col-sm-4">
                                <label class="control-label">Warrenty To</label>
                                <input type="text" name="to_date" id="to_date" class="form-control datepicker2" placeholder="">
<!--                                <input type="hidden" value="1" name="maintenance_type_id" id="maintenance_type_id" />-->
                            </div>
                                <div class="col-sm-4">
                                    <label class="control-label">Court Name</label>
                                    <select name="court_id" class="form-control" id="court_id" />
                                        <?php foreach ($court_names as $court_name) { ?>
                                            <option value="<?php echo $court_name->id; ?>"><?php echo $court_name->court_name; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-sm-4">
                                    <label class="control-label">Location</label>
                                    <input type="text" name="location" id="location" class="form-control" placeholder="Location">
                                </div>
                            <div class="col-sm-4">
                                <label class="control-label">Status</label>
                                <select name="status_id" class="form-control" id="status_id" />
                                    <?php foreach ($status_names as $status_name) { ?>
                                        <option value="<?php echo $status_name->id; ?>"><?php echo $status_name->status_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-sm-12">
                                <hr>
                            </div>
                            
                        </div>
                        <footer class="panel-footer">
                            <button type="button" class="btn btn-primary" id="update" onclick="updateData();">UPDATE</button>
                            <button class="btn btn-success" id="reset" type="reset" onclick="window.history.back();">BACK</button>
                        </footer>
                    </form>
                </div>

                <div class="row item_details_div">

                </div>
            </div>
        </section>
    </div>
</section>
</div>

<script>
    $(function () {
        $("#serial_no_main").autocomplete({
            url: '<?php echo base_url(); ?>index.php/DynamicData/getItemSerialNoWithInfo?output=json',
            showResult: function (data, value) {
                return '<span style="z-index: 2000;">' + data + '</span>';
            },
            onItemSelect: function (item) {
                show_details();
            },
            mustMatch: false,
            maxItemsToShow: 10,
            selectFirst: false,
            autoFill: true,
            selectOnly: true,
            remoteDataType: 'json',
            useCache: false
        });
        
        $("#order_id").autocomplete({
            url         : '<?php echo base_url(); ?>index.php/DynamicData/getFromDistribution?output=json',
            showResult  : function (data, value) {
                                return '<span style="z-index: 2000;">' + data + '</span>';
                            },
            onItemSelect: function (item) {
                                $("#order_id_post").val(item.data);
                                //$('form#edit_form').submit();
                                show_order_details();
                                clickOrder();
                            },
            mustMatch       : false,
            maxItemsToShow  : 10,
            selectFirst     : false,
            autoFill        : true,
            selectOnly      : true,
            remoteDataType  : 'json'
        });
        
        session_selected_court_id();
        
        <?php if(isset($_GET['srno'])) { ?>
            show_details();
        <?php } ?>
        
    });

    function show_details() {
        var serial_no = $("#serial_no_main").val();
        var court_id = $("#select_court_id").val();
        $.ajax({
            type: "POST",
            dataType: 'json',
            url: "<?php echo base_url(); ?>index.php/DynamicData/getItemDetails/" + court_id,
            data: {serial_no: serial_no},
            success: function (data) {
                $('#item_details').show();
                var serial_no = $("#serial_no_main").val();
                $.ajax({
                    type    : "POST",
                    dataType: 'json',
                    url     : "<?php echo base_url(); ?>index.php/DynamicData/getOrderDetailsForUpdation/"+serial_no,
                    success : function (data) {
                       console.log(data);
                        
                  
                        $("#serial_no").val(data[0]['serial_no']);
                        $("#id").val(data[0]['id']);
                        $("#from_date").val(data[0]['from_date']);
                        $("#to_date").val(data[0]['to_date']);
                        $("#installation_date").val(data[0]['installation_date']);
                        $("#order_id_post").val(data[0]['order_id']);
                        $("#order_id").val(data[0]['order_no']);
                        $("#location").val(data[0]['location']);
                        $("#model_id").html('<option value="' + data[0]['model_id'] + '">' + data[0]['model_name'] + '</option>');  
                        $("#make_id").val(data[0]['make_id']);
                        $("#item_id").html('<option value="' + data[0]['item_id'] + '">' + data[0]['item_name'] + '</option>');
                        $("#service_provider_id").val(data[0]['service_provider_id']);
                        $("#court_id").val(data[0]['court_id']);
                        if(data[0]['court_id']!=null){
                            $("#select_court_id").html('<option value="' + data[0]['court_id'] + '">' + data[0]['court_name'] + '</option>');
                        }
                        $("#status_id").val(data[0]['status_id']);
                    }
                });
            }
        });
    }
    
    function get_model(id, j) {
        var make_id     = $('#make_id').val();
        var $options    = '<option value="">Choose...</option>';
        $.ajax({
            type    : "POST",
            dataType: 'json',
            url     : "<?php echo base_url(); ?>index.php/DynamicData/getModel",
            data    : {make_id: make_id},
            success : function (data) {
                $.each(data, function (j, item) {
                    $options += '<option value="' + data[j].id + '">' + data[j].model_name + '</option>';
                });
                $('#model_id').html($options);
            }
        });
    }
    
    function show_order_details() {
        var serial_no = $("#serial_no_main").val();
        var order_id  = $("#order_id_post").val();
        $.ajax({
            type    : "POST",
            dataType: 'json',
            url     : "<?php echo base_url(); ?>index.php/DynamicData/getOrderDetailsForUpdation/"+serial_no,
            data    : {order_id: order_id},
            success : function (data) {
                
            }
        });
    }
    function updateData() {
        $.ajax({
            type    : "POST",
            dataType: 'json',
            url     : "<?php echo base_url(); ?>index.php/lowercourt/LegacyDistribution/crudData",
            data    : {db_data: $("#data_form_itemwise").serialize()},
            success : function (data) {
                alert('Updation Successful');
                window.location.href = '<?php echo base_url(); ?>index.php/home/legacy-distribution';
            }
        });
    }
    function clickOrder(){
        var order_id    = $("#order_id_post").val();
        var $options    = '<option value="">Choose...</option>';
        var c_id        = '';
        $.ajax({
            type    : "POST",
            dataType: 'json',
            url     : "<?php echo base_url(); ?>index.php/lowercourt/LegacyDistribution/orderDetails",
            data    : {order_id: order_id},
            success : function (data) {
                $.each(data, function (j, item) {
                    if(data[j]['item_id']!=c_id){
                        $options += '<option value="' + data[j]['item_id'] + '">' + data[j]['item_name'] + '</option>';
                    }   
                    c_id        = data[j]['item_id'];
                });
                $('#item_id').html($options);
            }
        });
    }
    
    function session_selected_court_id() {
        var court_id  = $("#select_court_id").val();
        $.ajax({
            type    : "POST",
            dataType: 'json',
            url     : "<?php echo base_url(); ?>index.php/lowercourt/LegacyDistribution/sessionCourtId",
            data    : {court_id: court_id},
            success : function (data) {
                
            }
        });
    }
</script>