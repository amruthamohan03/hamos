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
                </div>

                <h2 class="panel-title"><?php echo $table_heading; ?></h2>
            </header>
            <div class="panel-body">
                <table class="table table-bordered table-striped mb-none" id="datatable-editable">
                    <thead>
                        <tr>
                            <th>SI No</th>
                            <?php if($this->session->userdata('user_type_id')!=4){?>
                                <th>COURT NAME</th>
                            <?php }?>
                            <th>ORDER NO</th>
                            <th>ITEM NAME</th>
                            <th>MAKE NAME</th>
                            <th>MODEL NAME</th>
                            <th>SERIAL NO</th>
                            <th>VALIDITY</th>
                            <th>STATUS</th>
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
                                <?php if($this->session->userdata('user_type_id')!=4){?>
                                    <td><?php echo $record->court_name; ?></td>
                                <?php }?>
                                <td><?php echo $record->order_no; ?></td>
                                <td id="scheme_name_<?php echo $record->id; ?>"><?php echo $record->item_name; ?></td>
                                <td><?php echo $record->make_name; ?></td>
                                <td><?php echo $record->model_name; ?></td>
                                <td><?php echo $record->serial_no; ?></td>
                                
                                <?php if ($record->to_date < date('Y-m-d')) { ?>
                                    <td id="mark_obsolete_<?php echo $record->id; ?>" style="color: red;">Expired</td>
                                <?php } else {
                                    if (($record->to_date - date('Y-m-d')) > 30) {?>
                                    <td id="mark_obsolete_<?php echo $record->id; ?>" style="color: blue;">Working</td>
                                    <?php } else {
                                    $diff=date_diff(date_create($record->to_date),date_create(date('Y-m-d')));?>
                                        <td id="mark_obsolete_<?php echo $record->id; ?>" style="color: orange;">To Expire in <?php echo $diff->format("%R%a days"); ?> </td>
                                    <?php }
                                } ?>
                                <td><?php echo $record->status_name; ?></td>
                            </tr>
<?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</section>
</div>
<script>

    $(function () {
        $("#from_court").autocomplete({
            url         : '<?php echo base_url(); ?>index.php/DynamicData/getCourtAutocomplete?output=json',
            showResult  : function (data, value) {
                return '<span style="z-index: 2000;">' + data + '</span>';
            },
            onItemSelect: function (item) {
                $("#from_court_id").val(item.data);
                show_inventories(item.data);
            },
            mustMatch       : false,
            maxItemsToShow  : 10,
            selectFirst     : false,
            autoFill        : true,
            selectOnly      : true,
            remoteDataType  : 'json'
        });

        $("#to_court").autocomplete({
            url         : '<?php echo base_url(); ?>index.php/DynamicData/getCourtAutocomplete?output=json',
            showResult  : function (data, value) {
                return '<span style="z-index: 2000;">' + data + '</span>';
            },
            onItemSelect: function (item) {
                $("#to_court_id").val(item.data);
            },
            mustMatch       : false,
            maxItemsToShow  : 10,
            selectFirst     : false,
            autoFill        : true,
            selectOnly      : true,
            remoteDataType  : 'json'
        });
    });

    function mark_obsolete(court_id, obsolete) {
        $.ajax({
            type    : "POST",
            dataType: 'json',
            url     : "<?php echo base_url(); ?>index.php/lowercourt/Obsolete/updateObsolete/" + court_id + "/" + obsolete,
            data    : {},
            success : function (data) {
                $('#mark_obsolete_' + court_id).empty();
                var wrapper = $('#mark_obsolete_' + court_id);
                var temp = "'" + data + "'";
                if (data == 'N') {
                    $(wrapper).append('<a onclick="mark_obsolete(' + court_id + ', ' + temp + ');" class=""><button type="button" name="obsolete_' + court_id + '" id="obsolete_' + court_id + '" class="btn btn-danger btn-sm">Obsoleted</button></a>');
                } else {
                    $(wrapper).append('<a onclick="mark_obsolete(' + court_id + ', ' + temp + ');" class=""><button type="button" name="obsolete_' + court_id + '" id="obsolete_' + court_id + '" class="btn btn-primary btn-sm">Mark as Obsolete</button></a>');
                }
            }

        });
    }
//    ---------------------------------------------------Print selected data from Data Table--------------------------------------

    $(document).ready(function() {
        $('#datatable-editable').DataTable( {
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'print',
                    text: 'Print all',
                    exportOptions: {
                        modifier: {
                            selected: null
                        }
                    }
                },
                {
                    extend: 'print',
                    text: 'Print selected'
                }
            ],
            select: true
        });
    });
    
</script>


<link rel="stylesheet" href="<?php echo base_url(); ?>assets/stylesheets/jquery.dataTables.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/stylesheets/buttons.dataTables.min.css">
<script src="<?php echo base_url(); ?>assets/js/jquery-3.3.1.js"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/dataTables.buttons.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/buttons.print.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/dataTables.select.min.js"></script>

<!---------------------------------------------------------------End Print------------------------------------------------------>
    

    
    
    
    
    
