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
                <form action="<?php echo base_url(); ?>index.php/reports/complex/pdf" method="post" target="_blank">
                <div class="row">
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label class="control-label">District</label>
                            <select class="form-control" name="district_id" id="district_id" onchange="showTableData();">
                                <?php echo ($this->session->userdata('user_type_id')==3)?'':'<option value="">Choose...</option>'; ?>
                                <?php foreach ($district_names as $district_name) { ?>
                                    <option value="<?php echo $district_name->id; ?>" <?php echo ($this->session->userdata('user_type_id')==3)?'selected':''; ?>><?php echo $district_name->district_name; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label class="control-label">Building Type</label>
                            <select class="form-control" name="build_type_id" id="build_type_id" onchange="showTableData();">
                                    <option value="0">Choose...</option>
                                    <option value="1">Judicial</option>
                                    <option value="2">Government.</option>
                                    <option value="3">Rented</option>
                            </select>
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
    });
    
    function showTableData() {
        var district_id  = $("#district_id").val();
        var build_type_id= $("#build_type_id").val();
     

        $.ajax({
            type    : "POST",
            dataType: 'json',
            url     : "<?php echo base_url(); ?>index.php/reports/MasterReports/complexInfo/json",
            data    : {district_id: district_id, build_type_id : build_type_id},
            success : function (data) {
                $('#table_data').empty();
                var wrapper = $("#table_data");

                $(wrapper).append('<table class="table table-bordered table-striped mb-none" id="datatable-editable"><thead><tr><th>SI NO</th><th>DISTRICT</th><th>COMPLEX</th><th>Building Type</th></tr></thead><tbody>');
                var si_no = 0;
                var build_type  = '';
                for (var i = 0; i < data.length; i++) {
                    if(data[i]['build_type_id'] == 1){
                        build_type  = 'Judicial';
                    } else if(data[i]['build_type_id'] == 2){
                        build_type  = 'Government';
                    } else if(data[i]['build_type_id'] == 3){
                        build_type  = 'Rented';
                    }
                    si_no++;
                    $('.table').append('<tr class="gradeA" id="row_'+data[i]['id']+'"><td>'+si_no+'</td><td id="district_name_'+data[i]['id']+'">'+data[i]['district_name']+'</td><td id="complex_name_'+data[i]['id']+'">'+data[i]['complex_name']+'</td><td id="complex_name_'+data[i]['id']+'">'+build_type+'</td></tr>');

                }
                    $(wrapper).append('</tbody></table>');
                    $('#datatable-editable').DataTable();
            }
        });
        }
    
    
</script>
