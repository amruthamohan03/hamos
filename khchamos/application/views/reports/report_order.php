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
            <form action="<?php echo base_url(); ?>index.php/reports/order/pdf" method="post" target="_blank" id="data_form">
                <div class="panel-body">
                    <div class="row">                    
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label">From Date</label>
                                <input type="text" name="from_date" id="from_date" class="form-control datepicker2 json-data" placeholder="Enter Order Date">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label">To Date</label>
                                <input type="text" name="to_date" id="to_date" class="form-control datepicker2 json-data" placeholder="Enter Order Date">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <label class="control-label">Scheme Name</label>
                            <select class="form-control json-data" name="scheme_id" id="scheme_id" onchange="getNames()">
                                <option value="">ALL</option>
                                <?php foreach ($scheme_names as $scheme_name) { ?>
                                    <option value="<?php echo $scheme_name->id; ?>"><?php echo $scheme_name->scheme_name; ?></option>
                                <?php } ?>
                            </select>
                            <input type="hidden" id="scheme_text"name="scheme_text"/>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <label class="control-label">Maintenance Type</label>
                            <select class="form-control json-data" name="maintenance_type_id" id="maintenance_type_id" onchange="getNames()">
                                <option value="">ALL</option>
                                <?php foreach ($maintenances as $maintenance) { ?>
                                    <option value="<?php echo $maintenance->id; ?>"><?php echo $maintenance->maintenance_type_name; ?></option>
                                <?php } ?>
                            </select>
                            <input type="hidden" id="main_text" name="main_text"/>
                        </div>
                        <div class="col-sm-4">
                            <label class="control-label">Item Name</label>
                            <select class="form-control json-data" name="item_id" id="item_id" onchange="getNames()">
                                <option value="">ALL</option>
                                <?php foreach ($item_names as $item_name) { ?>
                                    <option value="<?php echo $item_name->id; ?>"><?php echo $item_name->item_name; ?></option>
                                <?php } ?>
                            </select>
                            <input type="hidden" id="item_text" name="item_text"/>
                        </div>
                        <div class="col-sm-4">
                            <label class="control-label ">Service Provider Name</label>
                            <select class="form-control json-data" name="service_provider_id" id="service_provider_id" onchange="getNames()">
                                <option value="">ALL</option>
                                <?php foreach ($provider_names as $provider_name) { ?>
                                    <option value="<?php echo $provider_name->id; ?>"><?php echo $provider_name->service_provider_name; ?></option>
                                <?php } ?>
                            </select>
                            <input type="hidden" id="provider_text" name="provider_text"/>
                        </div>
                    </div>
                </div>
                <div>
                    <hr>
                </div>
                <div id="table_data">
                </div><br/>
                <div class="row">
                    <div class="col-sm-12" style="text-align: center;">
                        <div class="form-group">
                            <label class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                            <button type="submit" class="btn btn-primary" id="print" target="_blank">PRINT</button>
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
        showTableData();
        $('.json-data').change(function () {
            showTableData();
        });
    });

    function showTableData() {
        $.ajax({
            type    : "POST",
            dataType: 'json',
            url     : "<?php echo base_url(); ?>index.php/reports/StateReports/orderInfo/json",
            data    : {db_data: $("#data_form").serialize(),
            },
            success: function (data) { console.log(data);
                $('#table_data').empty();
                var wrapper = $("#table_data");

                $(wrapper).append('<table class="table table-bordered table-striped mb-none" id="datatable-editable"><thead><tr><th>Sl No</th><th style="text-align: left;">Order No</th><th>Order Date</th><th>Scheme</th><th>Maintenance Type</th></tr></thead><tbody>');
//                <th>Service Provider</th><th>Item</th>
                var si_no = 0;
                for (var i = 0; i < data.length; i++) {
                    si_no++;
                    $('.table').append('<tr class="gradeA" id="row_' + data[i]['id'] + '"><td>' + si_no + '</td><td id="order_no_' + data[i]['id'] + '"><a href="<?php echo base_url(); ?>index.php/reports/view-order/html?o_id='+ data[i]["id"] +'&&o_no='+data[i]['order_no']+'">' + data[i]['order_no'] + '</a></td><td id="order_date_' + data[i]['id'] + '">' + convertDate(data[i]['order_date']) + '</td><td id="scheme_name_' + data[i]['id'] + '">' + data[i]['scheme_name'] + '</td><td id="maintenance_type_name_' + data[i]['id'] + '">' + data[i]['maintenance_type_name'] + '</td></tr>');
//                    <td id="service_provider_name_' + data[i]['id'] + '">' + data[i]['service_provider_name'] + '</td><td id="item_name_' + data[i]['id'] + '">' + data[i]['item_name'] + '</td>

                }
                $(wrapper).append('</tbody></table>');
                $('#datatable-editable').DataTable();
            }
        });
    }
    
    function getNames(){
        $('#scheme_text').val($('#scheme_id>option:selected').html());
        $('#main_text').val($('#maintenance_type_id>option:selected').html());
        $('#item_text').val($('#item_id>option:selected').html());
        $('#provider_text').val($('#service_provider_id>option:selected').html());
    }
    function convertDate(date) {
        var p = date.split(/\D/g)
        return [p[2],p[1],p[0] ].join("-")
    }

</script>
