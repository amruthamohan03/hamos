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

                <h2 class="panel-title"><?php echo $table_heading; ?></h2>
            </header>
            <div class="panel-body">
                <form action="<?php echo base_url(); ?>index.php/reports/distribution/pdf" method="post" target="_blank">
                    <div class="row" id="select_court">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label">District</label>
                                <select class="form-control" name="district_id" id="district_id" onchange="showTableData();">
                                    <!--                                <option value="">Choose...</option>-->
                                    <?php
                                    $this->session->userdata('district_id');
                                    foreach ($district_names as $district_name) {
                                        ?>
                                        <option value="<?php echo $district_name->id; ?>"><?php echo $district_name->district_name; ?></option>
<?php } ?>
                                </select>
                            </div>
                        </div>
                        <input type="hidden" value="<?php echo $this->session->userdata('district_id'); ?>" id ="dist_id"/>
                        <input type="hidden" value="<?php echo $this->session->userdata('court_id'); ?>" id ="crt_id"/>
                        <input type="hidden" value="<?php echo $this->session->userdata('complex_id'); ?>" id ="comp_id"/>
                        <input type="hidden" value="<?php echo $this->session->userdata('user_type_id'); ?>" id ="type_id"/>
                        <div class="col-sm-4">
                            <div class="form-group" id="complex_id_div">
                                <label class="control-label">Court Complex</label>
                                <select class="form-control" name="complex_id" id="complex_id" onchange="showTableDataComplexWise();">
                                    <option value="">Choose...</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group" id="court_id_div">
                                <label class="control-label">Court </label>
                                <select class="form-control" name="court_id" id="court_id" onchange="showTableDataCourtWise();">
                                    <option value="">Choose...</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <label class="control-label">From Date</label>
                            <input type="text" name="fromdate" id="fromdate" class="form-control datepicker2" placeholder="Enter From Date">
                        </div>
                        <div class="col-sm-4">
                            <label class="control-label">To Date</label>
                            <input type="text" name="todate" id="todate" class="form-control datepicker2" placeholder="Enter To Date">
                        </div>
                        <div class="col-sm-4">
                            <label class="control-label">Maintenance Type</label>
                            <select class="form-control" name="maintenance_type_id" id="maintenance_type_id">
                                <option value="">Choose...</option>
                                <?php foreach ($maintenances as $maintenance) { ?>
                                    <option value="<?php echo $maintenance->id; ?>"><?php echo $maintenance->maintenance_type_name; ?></option>
<?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label">Item</label>
                                <select class="form-control" name="item_id" id="item_id">
                                    <option value="">Choose...</option>
<?php foreach ($items as $row) { ?>
<option value="<?php echo $row->id; ?>"><?php echo $row->item_name; ?></option>
<?php } ?>
                                    </select>
                                
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Service Provider</label>
                                    <select class="form-control" name="service_provider_id" id="service_provider_id">
                                        <option value="">Choose...</option>
    <?php foreach ($providers as $row) { ?>
                                            <option value="<?php echo $row->id; ?>"><?php echo $row->service_provider_name; ?></option><?php } ?>
                                    </select>
                                </div>
                            </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="control-label">Make </label>
                                        <select class="form-control" name="make_id" id="make_id">
                                            <option value="">Choose...</option>
        <?php foreach ($makes as $row) { ?>
                                                <option value="<?php echo $row->id; ?>"><?php echo $row->make_name; ?></option><?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>  
                            <div>
                                <hr>
                            </div> 
                            <footer class="panel-footer">

                                <button type="button" class="btn btn-primary" id="find">Search</button>
                                <button class="btn btn-success" id="reset" type="reset" onclick="window.location.href = '<?php echo base_url(); ?>index.php/reports/distribution/html';">Reset</button>
                            </footer>
                            <div id="table_data">
                            </div><br/>
                            <div class="row">
                                <div class="col-sm-12" style="text-align: center;">
                                    <div class="form-group">
                                        <label class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                        <button type="button" class="btn btn-primary" id="print" target="_blank" onclick="printPdf();">PRINT</button>
                                    </div>
                                </div>   
                            </div>
                        </form>
                    </div>
                </section>
            </div>
        </section>
    </div>
    <script>

        // -----------------Form Submit Starts------------------ //
        $(function () {

            var district_id     = ($("#dist_id").val() != 0) ? $("#dist_id").val() : null;
            var complex_id      = ($("#comp_id").val() != 0) ? $("#comp_id").val() : null;
            var court_id        = ($("#crt_id").val() != 0) ? $("#crt_id").val() : null;
            var user_type_id    = $("#type_id").val();
            if (user_type_id == 4) {
                $("#select_court").hide();
                $("#district_id").prop('type', 'hidden');
                $("#district_id").val(district_id);
                document.getElementById("complex_id_div").innerHTML = "<input type=\"hidden\" name=\"complex_id\" id=\"complex_id\" value="+complex_id+">";
                document.getElementById("court_id_div").innerHTML = "<input type=\"hidden\" name=\"court_id\" id=\"court_id\" value="+court_id+">";
            }

            showTableData();
            showTableDataComplexWise();
            showTableDataCourtWise();


            $("#find").click(function () {
                var district_id         = $("#district_id").val();
                var complex_id          = $("#complex_id").val();
                var court_id            = $("#court_id").val();
                var fromdate            = $("#fromdate").val();
                var todate              = $("#todate").val();
                var maintenance_type_id = $("#maintenance_type_id").val();
                var make_id             = $("#make_id").val();
                var service_provider_id = $("#service_provider_id").val();
                var item_id             = $("#item_id").val();
                $.ajax({
                    type    : "POST",
                    dataType: 'json',
                    url     : "<?php echo base_url(); ?>index.php/reports/DistributionReport/distributionInfo/json",
                    data    : {
                        district_id         : district_id,
                        complex_id          : complex_id,
                        court_id            : court_id,
                        fromdate            : fromdate,
                        todate              : todate,
                        maintenance_type_id : maintenance_type_id,
                        make_id             : make_id,
                        service_provider_id : service_provider_id,
                        item_id             : item_id
                    },
                    success: function (data) {
                        $('#table_data').empty();
                        var wrapper = $("#table_data");
                        $(wrapper).append('<table class="table table-bordered table-striped mb-none" id="datatable-editable"><thead><tr><th>Sl No</th><th style="text-align: left;">Order No</th><th style="text-align: left;">Item Name</th><th>Court Name</th><th>Service Provider</th><th>Make</th><th>Model</th><th>Serial No</th><th>Installation Date</th></tr></thead><tbody>');
                        var si_no = 0;
                        for (var i = 0; i < data.length; i++) {
                            si_no++;
                            $('.table').append('<tr class="gradeA" id="row_' + data[i]['id'] + '"><td>' + si_no + '</td><td>' + data[i]['item_name'] + '</td><td>' + data[i]['order_no'] + '</td><td>' + data[i]['court_name'] + '</td><td>' + data[i]['service_provider_name'] + '</td><td>' + data[i]['make_name'] + '</td><td>' + data[i]['model_name'] + '</td><td><a  href="<?php echo base_url(); ?>index.php/home/legacy-distribution?srno='+ data[i]["serial_no"] +'">' + data[i]['serial_no'] + '</a></td><td>' + convertDate(data[i]['installation_date']) + '</td></tr>');
                        }
                        $(wrapper).append('</tbody> </table>');
                        $('#datatable-editable').DataTable();
                    }
                });
            });
        });
        function showTableData() {

            var district_id         = $("#district_id").val();
            var fromdate            = $("#fromdate").val();
            var todate              = $("#todate").val();
            var maintenance_type_id = $("#maintenance_type_id").val();
            var $options            = '<option value="">Choose...</option>';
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
            var complex_id  = '';
            var court_id    = '';
            $.ajax({
                type    : "POST",
                dataType: 'json',
                url     : "<?php echo base_url(); ?>index.php/reports/DistributionReport/distributionInfo/json",
                data    : {
                            district_id         : district_id,
                            complex_id          : complex_id,
                            court_id            : court_id,
                            fromdate            : fromdate,
                            todate              : todate,
                            maintenance_type_id : maintenance_type_id
                        },
                success: function (data) {
                    $('#table_data').empty();
                    var wrapper = $("#table_data");
                    $(wrapper).append('<table class="table table-bordered table-striped mb-none" id="datatable-editable"><thead><tr><th>Sl No</th><th style="text-align: left;">Order No</th><th style="text-align: left;">Item Name</th><th>Court Name</th><th>Service Provider</th><th>Make</th><th>Model</th><th>Serial No</th><th>Installation Date</th></tr></thead><tbody>');
                    var si_no = 0;
                    for (var i = 0; i < data.length; i++) {
                        si_no++;
                        $('.table').append('<tr class="gradeA" id="row_' + data[i]['id'] + '"><td>' + si_no + '</td><td>' + data[i]['order_no'] + '</td><td>' + data[i]['item_name'] + '</td><td>' + data[i]['court_name'] + '</td><td>' + data[i]['service_provider_name'] + '</td><td>' + data[i]['make_name'] + '</td><td>' + data[i]['model_name'] + '</td><td><a  href="<?php echo base_url(); ?>index.php/home/legacy-distribution?srno='+ data[i]["serial_no"] +'">' + data[i]['serial_no'] + '</a></td><td>' + convertDate(data[i]['installation_date']) + '</td></tr>');
                    }
                    $(wrapper).append('</tbody></table>');
                    $('#datatable-editable').DataTable();
                }
            });
            var $options            = '<option value="">Choose...</option>';
            $("#court_id").html($options);
        }

        function showTableDataComplexWise() {
            var district_id         = $("#district_id").val();
            var complex_id          = $("#complex_id").val();
            var fromdate            = $("#fromdate").val();
            var todate              = $("#todate").val();
            var maintenance_type_id = $("#maintenance_type_id").val();
            var $options            = '<option value="">Choose...</option>';
            $.ajax({
                type    : "POST",
                dataType: 'json',
                url     : "<?php echo base_url(); ?>index.php/DynamicData/getCourt",
                data    : {
                            district_id: district_id,
                            complex_id : complex_id,
                        },
                success : function (data) {
                    $.each(data, function (i, item) {
                        $options += '<option value="' + data[i].id + '">' + data[i].court_name + '</option>';
                    });
                    $("#court_id").html($options);
                }
            });
            var court_id = '';
            $.ajax({
                type    : "POST",
                dataType: 'json',
                url     : "<?php echo base_url(); ?>index.php/reports/DistributionReport/distributionInfo/json",
                data    : {
                            district_id         : district_id,
                            complex_id          : complex_id,
                            court_id            : court_id,
                            fromdate            : fromdate,
                            todate              : todate,
                            maintenance_type_id : maintenance_type_id
                        },
                success : function (data) {
                    $('#table_data').empty();
                    var wrapper = $("#table_data");
                    $(wrapper).append('<table class="table table-bordered table-striped mb-none" id="datatable-editable"><thead><tr><th>Sl No</th><th style="text-align: left;">Order No</th><th style="text-align: left;">Item Name</th><th>Court Name</th><th>Service Provider</th><th>Make</th><th>Model</th><th>Serial No</th><th>Installation Date</th></tr></thead><tbody>');
                    var si_no = 0;
                    for (var i = 0; i < data.length; i++) {
                        si_no++;
                        $('.table').append('<tr class="gradeA" id="row_' + data[i]['id'] + '"><td>' + si_no + '</td><td>' + data[i]['order_no'] + '</td><td>' + data[i]['item_name'] + '</td><td>' + data[i]['court_name'] + '</td><td>' + data[i]['service_provider_name'] + '</td><td>' + data[i]['make_name'] + '</td><td>' + data[i]['model_name'] + '</td><td><a  href="<?php echo base_url(); ?>index.php/home/legacy-distribution?srno='+ data[i]["serial_no"] +'">' + data[i]['serial_no'] + '</a></td><td>' + convertDate(data[i]['installation_date']) + '</td></tr>');
                    }
                    $(wrapper).append('</tbody></table>');
                    $('#datatable-editable').DataTable();
                }
            });
        }

        function showTableDataCourtWise() {
            var district_id         = $("#district_id").val();
            var complex_id          = $("#complex_id").val();
            var court_id            = $("#court_id").val();
            var fromdate            = $("#fromdate").val();
            var todate              = $("#todate").val();
            var maintenance_type_id = $("#maintenance_type_id").val();
            $.ajax({
                type    : "POST",
                dataType: 'json',
                url     : "<?php echo base_url(); ?>index.php/reports/DistributionReport/distributionInfo/json",
                data    : {
                            district_id         : district_id,
                            complex_id          : complex_id,
                            court_id            : court_id,
                            fromdate            : fromdate,
                            todate              : todate,
                            maintenance_type_id : maintenance_type_id
                        },
                success: function (data) {
                    $('#table_data').empty();
                    var wrapper = $("#table_data");
                    $(wrapper).append('<table class="table table-bordered table-striped mb-none" id="datatable-editable"><thead><tr><th>Sl No</th><th style="text-align: left;">Order No</th><th style="text-align: left;">Item Name</th><th>Court Name</th><th>Service Provider</th><th>Make</th><th>Model</th><th>Serial No</th><th>Installation Date</th></tr></thead><tbody>');
                    var si_no = 0;
                    for (var i = 0; i < data.length; i++) {
                        si_no++;
                        $('.table').append('<tr class="gradeA" id="row_' + data[i]['id'] + '"><td>' + si_no + '</td><td>' + data[i]['order_no'] + '</td><td>' + data[i]['item_name'] + '</td><td>' + data[i]['court_name'] + '</td><td>' + data[i]['service_provider_name'] + '</td><td>' + data[i]['make_name'] + '</td><td>' + data[i]['model_name'] + '</td><td><a href="<?php echo base_url(); ?>index.php/home/legacy-distribution?srno='+ data[i]["serial_no"] +'">' + data[i]['serial_no'] + '</a></td><td>' + convertDate(data[i]['installation_date']) + '</td></tr>');
                    }
                    $(wrapper).append('</tbody></table>');
                    $('#datatable-editable').DataTable();
                }
            });
        }
        function printPdf() {
            var district_id         = $("#district_id").val();
            var complex_id          = $("#complex_id").val();
            var court_id            = $("#court_id").val();
            var fromdate            = $("#fromdate").val();
            var todate              = $("#todate").val();                    
            var maintenance_type_id = $("#maintenance_type_id").val();
            var make_id             = $("#make_id").val();
            var service_provider_id = $("#service_provider_id").val();
            var item_id             = $("#item_id").val();
            window.location.href    = '<?php echo base_url(); ?>index.php/reports/DistributionReport/distributionInfo/pdf?district_id=' + district_id + '&&complex_id=' + complex_id + '&&court_id=' + court_id + '&&fromdate=' + fromdate + '&&todate=' + todate + '&&maintenance_type_id=' + maintenance_type_id+ '&&make_id=' + make_id+ '&&service_provider_id=' + service_provider_id+ '&&item_id=' + item_id;
        }
    function convertDate(date) {
        var p = date.split(/\D/g)
        return [p[2],p[1],p[0] ].join("-")
    }

    </script>
