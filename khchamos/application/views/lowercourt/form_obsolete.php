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
                <table width="100%" class="table table-bordered table-striped mb-none" id="datatable-editable">
                    <thead>
                        <tr>
                            <th>SI No</th>
                            <th style="display:none;"></th>
                            <th style="display:none;"></th>
                            <th style="display:none;"></th>
                            <th style="display:none;"></th>
                            <th style="display:none;"></th>
                            <?php if($this->session->userdata('user_type_id')!=4){?>
                                <th>COURT NAME</th>
                            <?php }?>
                            <th>ORDER NO</th>
                            <th>ITEM NAME</th>
                            <th>MAKE & MODEL</th>
                            <th>SERIAL NO</th>
							<th>DEVICE ID</th>
                            <th>EXPIRY DATE</th>
                            <th>STATUS</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        foreach ($records as $record) {
                            $i++;
                            $exp_date = date('Y-m-d', strtotime("+1 months", strtotime($record->to_date)));
                            ?>
                            <tr class="gradeA" id="row_<?php echo $record->d_id; ?>">                                
                                <td><?php echo $i; ?></td>
                                <td style="display:none;" id="order_id_<?php echo $record->d_id; ?>"><?php echo $record->order_id; ?></td>
                                <td style="display:none;" id="item_id_<?php echo $record->d_id; ?>"><?php echo $record->item_id; ?></td>
                                <td style="display:none;" id="service_provider_id_<?php echo $record->d_id; ?>"><?php echo $record->service_provider_id; ?></td>
                                <td style="display:none;" id="make_id_<?php echo $record->d_id; ?>"><?php echo $record->make_id; ?></td>
                                <td style="display:none;" id="model_id_<?php echo $record->d_id; ?>"><?php echo $record->model_id; ?></td>
                                <?php if($this->session->userdata('user_type_id')!=4){?>
                                    <td><?php echo $record->court_name; ?></td>
                                <?php }?>
                                <td><?php echo $record->order_no; ?></td>
                                <td id="scheme_name_<?php echo $record->d_id; ?>"><?php echo $record->item_name; ?></td>
                                <td><?php echo $record->make_name.' '.$record->model_name; ?></td>
                                <td><a href="<?php echo base_url(); ?>index.php/home/legacy-distribution?srno=<?php echo $record->serial_no;?>"><?php echo $record->serial_no; ?></a></td>
								<td><?php echo $record->d_id; ?></td>
                                <?php if($record->to_date < date('Y-m-d')){?>
                                <td style="color: red;"><?php echo convertDate($record->to_date);; ?></td>
                                <?php } else { ?>
                                    <td><?php echo convertDate($record->to_date); ?></td>
                                <?php } ?>
                                <?php if($exp_date == $record->to_date ){?>
                                    <td><?php echo convertDate($record->to_date);?></td>
                                <?php } else { ?>
                                    <td><?php echo $record->status_name;?></td>
                                <?php } ?>
                                <td class="actions">
                                    <a href = "<?php echo base_url(); ?>index.php/home/legacy-distribution?srno=<?php echo $record->serial_no;?>" class=""><i class="fa fa-pencil"></i></a>
                                    <a id="deletemodal" onclick="deleteModal(<?php echo $record->d_id; ?>);"  style="color: red;" data-toggle='modal'  data-backdrop='static' data-keyboard='false' data-target='#exampleModal' data-deleteid='<?php echo $record->d_id; ?>' href=""><i class="fa fa-trash-o" aria-hidden="true"></i></a>
                                </td>
                            </tr>
<?php                   } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</section>
</div>
<?php 
function convertDate($date) {
     $dt     = explode('-', $date);
     $datte  = $dt[2] . '-' . $dt[1] . '-' . $dt[0];
     return $datte;
}
?>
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
    function deleteModal(id) {
        $(".modal-footer").html( "<a href='' class='btn btn-default' >Cancel</a><a onclick='delete_row("+id+");' class='btn btn-primary btn-danger'>Continue Anyway</a>");
    }
    function delete_row(id) { 
        if (id != null) {
            var order_id            = $("#order_id_" + id).html();
            var item_id             = $("#item_id_" + id).html();
            var service_provider_id = $("#service_provider_id_" + id).html();
            var model_id            = $("#model_id_" + id).html();
            var make_id             = $("#make_id_" + id).html();
            $.ajax({
            type    : "POST",
            dataType:'json',
            url     : "<?php echo base_url(); ?>index.php/lowercourt/Obsolete/crudData/Deletion",
            data    : {db_data              : parseInt(id),
                       order_id             : parseInt(order_id),
                       item_id              : parseInt(item_id),
                       service_provider_id  : parseInt(service_provider_id),
                       model_id             : parseInt(model_id),
                       make_id              : parseInt(make_id)
                   },
            success : function (data) {
                    window.location.href = '<?php echo base_url(); ?>index.php/home/obsolete';
                }
            });
        }

    }
</script>


<link rel="stylesheet" href="<?php echo base_url(); ?>assets/stylesheets/jquery.dataTables.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/stylesheets/buttons.dataTables.min.css">
<script src="<?php echo base_url(); ?>assets/js/jquery-3.3.1.js"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/dataTables.buttons.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/buttons.print.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/dataTables.select.min.js"></script>

<!---------------------------------------------------------------End Print------------------------------------------------------>
    

    
    
    
    
    
