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
                <table class="table table-bordered table-striped mb-none" id="datatable-editable">
                    <thead>
                        <tr>
                            <th>SI NO</th>
                            <th style="display:none;"></th>
                            <th>CATEGORY</th>
                            <th>SERIAL NO</th>
                            <th>COMPLAINT</th> 
                            <th>REGISTRATION DATE</th>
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
                                <td style="display:none;" id="item_id_<?php echo $record->id; ?>"><?php echo $record->item_id; ?></td>
                                <td id="item_name_<?php echo $record->id; ?>"><?php echo $record->item_name; ?></td>
                                <td id="serial_no_<?php echo $record->id; ?>"><?php echo $record->serial_no; ?></td>
                                <td id="complaint_<?php echo $record->id; ?>"><a  href="<?php echo base_url(); ?>index.php/home/complaint-description/<?php echo $record->item_id.'/'.$record->serial_no; ?>"><?php echo $record->complaint; ?></a></td>
                                <td id="complaint_<?php echo $record->id; ?>"><?php echo convertDate($record->date_registration); ?></td>
                                <td id="complaint_<?php echo $record->id; ?>"><?php echo ($record->status==1)?"Pending":"Cured"; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</section>
<?php 
function convertDate($date) {
     $dt     = explode('-', $date);
     $datte  = $dt[2] . '-' . $dt[1] . '-' . $dt[0];
     return $datte;
}
?>
</div>
<script>

    $(function () {
        $("#from_court").autocomplete({
            url: '<?php echo base_url(); ?>index.php/DynamicData/getCourtAutocomplete?output=json',
            showResult: function (data, value) {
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
            url: '<?php echo base_url(); ?>index.php/DynamicData/getCourtAutocomplete?output=json',
            showResult: function (data, value) {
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

    function show_inventories(court_id) {
        $.ajax({
            type    : "POST",
            dataType: 'json',
            url     : "<?php echo base_url(); ?>index.php/DynamicData/getItemsCourt/" + court_id,
            data    : {},
            success : function (data) {
                $('#select_items').empty();
                $('#submit_div').empty();
                var wrapper = $("#select_items");
                var si_no   = 0;
                for (var i = 0; i < data.length; i++) {
                    si_no++;
                    $(wrapper).append('<div class="col-sm-3"><input type="checkbox" value="' + data[i]["id"] + '" name="distribution_id[]" /> ' + data[i]["item_name"] + '<br/><div style="margin-left: 15px;">Make: ' + data[i]["make_name"] + '<br/>Model:' + data[i]["model_name"] + ' <br/>Serial No: ' + data[i]["serial_no"] + '</div><input type="hidden" value="' + data[i]["item_id"] + '" name="item_id_' + data[i]["id"] + '" /><input type="hidden" value="' + data[i]["serial_no"] + '" name="serial_no_' + data[i]["id"] + '" /><input type="hidden" value="' + data[i]["make_id"] + '" name="make_id_' + data[i]["id"] + '" /><input type="hidden" value="' + data[i]["model_id"] + '" name="model_id_' + data[i]["id"] + '" /><hr></div>');
                }
                $('#submit_div').append('<footer class="panel-footer"><button type="button" class="btn btn-primary" id="submit" onclick="submitClick();">Transfer</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<button class="btn btn-success" id="reset" type="reset" onclick="window.history.back();">BACK</button></footer>');
            }
        });
    }

    function submitClick() {
        $.ajax({
            type    : "POST",
            dataType: 'json',
            url     : "<?php echo base_url(); ?>index.php/home/MoveItem/trasferItem",
            data    : {db_data: $("#data_form").serialize()},
            success : function (data) {
                alert('Transfer Successful');
                window.location.href = '<?php echo base_url(); ?>index.php/home/item-movement';
            }
        });
        return false;
    }

</script>