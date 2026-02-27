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
                <form action="<?php echo base_url(); ?>index.php/reports/user/pdf" method="post" target="_blank">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">User Type</label>
                            <select class="form-control" name="user_type_id" id="user_type_id" onchange="showTableData();">
                                <option value="">Choose...</option>
                                <?php foreach ($user_types as $user_type) { ?>
                                    <option value="<?php echo $user_type->id; ?>"><?php echo $user_type->user_type_name; ?></option>
                                <?php } ?>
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
    });    
    
    
    function showTableData() {
        
        var user_type_id = $("#user_type_id").val();
        $.ajax({
            type    : "POST",
            dataType: 'json',
            url     : "<?php echo base_url(); ?>index.php/reports/MasterReports/userInfo/json",
            data: {user_type_id: user_type_id},
            success: function (data) {
                $('#table_data').empty();
                var wrapper = $("#table_data");

                $(wrapper).append('<table class="table table-bordered table-striped mb-none" id="datatable-editable"><thead><tr><th>SI NO</th><th>USER TYPE</th><th>NAME</th><th>USERNAME</th><th>DISTRICT</th></tr></thead><tbody>');
                var si_no = 0;
                    for (var i = 0; i < data.length; i++) {
                            si_no++;
                            $('.table').append('<tr class="gradeA" id="row_'+data[i]['id']+'"><td>'+si_no+'</td><td id="user_type_name_'+data[i]['id']+'">'+data[i]['user_type_name']+'</td><td id="name_'+data[i]['id']+'">'+data[i]['name']+'</td><td id="username_'+data[i]['id']+'">'+data[i]['username']+'</td><td id="district_name_'+data[i]['id']+'">'+data[i]['district_name']+'</td></tr>');
                        
                    }
                    $(wrapper).append('</tbody></table>');
                    $('#datatable-editable').DataTable();
            }
        });
    }
    
</script>
