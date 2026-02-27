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
            <form action="<?php echo base_url(); ?>index.php/reports/staff/pdf" method="post" target="_blank" id="data_form">
                <div class="panel-body">
                    
                    <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Designation</label>
                                    <select class="form-control" name="designation_id" id="designation_id" o onchange="showTableData();">                      <option value="0">Choose...</option>
                                        <?php foreach ($designations as $designation) { ?>
                                            <option value="<?php echo $designation->id; ?>"><?php echo $designation->designation_name; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                           
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">District</label>
                                    <select class="form-control" name="district_id" id="district_id"  onchange="showTableData();">                                          <option value="0">Choose...</option>    
                                        <?php foreach ($district_names as $district_name) { ?>
                                            <option value="<?php echo $district_name->id; ?>"><?php echo $district_name->district_name; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Court Complex</label>
                                    <select class="form-control" name="complex_id" id="complex_id" onchange="showTableData();">
                                        <option value="0">Choose...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Court</label>
                                    <select class="form-control" name="court_id" id="court_id"  onclick="showTableData();" onchange="showTableData();" onblur="showTableData();">
                                        <option value="0">Choose...</option>
                                    </select>
                                </div>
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
   $("#district_id").change(function () {
            var district_id = $("#district_id").val();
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

    function showTableData() { 
        $.ajax({
            type    : "POST",
            dataType: 'json',
            url     : "<?php echo base_url(); ?>index.php/reports/StateReports/staffInfo/json",
            data    : {db_data: $("#data_form").serialize(),
            },
            success: function (data) { 
                $('#table_data').empty();
                var wrapper = $("#table_data");

                $(wrapper).append('<table class="table table-bordered table-striped mb-none" id="datatable-editable"><thead><tr><th>Sl No</th><th style="text-align: left;">Staff Name</th><th>Designation</th><th>District</th><th>Complex</th><th>Court</th></tr></thead><tbody>');
                var si_no = 0;
                for (var i = 0; i < data.length; i++) {
                    si_no++;
                    $('.table').append('<tr class="gradeA" id="row_' + data[i]['id'] + '"><td>' + si_no + '</td><td id="staff_name_' + data[i]['id'] + '">'+data[i]['staff_name']+'</td><td id="designation_id_' + data[i]['id'] + '">' + data[i]['designation_name'] + '</td><td id="district_id_' + data[i]['id'] + '">' + data[i]['district_name'] + '</td><td id="complex_id_' + data[i]['id'] + '">' + data[i]['complex_name'] + '</td><td id="court_id_' + data[i]['id'] + '">' + data[i]['court_name'] + '</td></tr>');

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
