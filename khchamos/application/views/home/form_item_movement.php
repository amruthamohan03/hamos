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
        <div class="col-md-12">
            <section class="panel">
                <header class="panel-heading">
                    <div class="panel-actions">
                        <a href="#" class="fa fa-caret-down"></a>
                    </div>

                    <h2 class="panel-title"><?php echo $form_heading; ?></h2>

                    <p class="panel-subtitle">
                        <?php echo $form_sub_heading; ?>
                    </p>
					<?php $flashdata = $this->session->flashdata('message'); if(isset($flashdata)) { ?>
                    <div class="notification" style="text-align: center; padding: 10px; background-color: #dde9f1; color: #023060;">
                        <b><?php echo $this->session->flashdata('message'); ?></b>
                    </div>
					<?php } ?>
                </header>
                <div class="panel-body">
                    <form id="data_form" name="data_form">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Select Item</label>
                                    <select class="form-control" name="item_id" id="item_id" onchange="selectByItem()">
                                        <?php foreach ($item_names as $item_name) { ?>
                                            <option value="<?php echo $item_name->id; ?>"><?php echo $item_name->item_name; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label">From Court</label>
                                    <input type="text" required id="from_court" name="from_court" class="form-control" placeholder="Enter From Court Name" />
                                    <input type="hidden" id="from_court_id" name="from_court_id" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label">To Court</label>
                                    <input type="text" id="to_court" name="to_court" class="form-control" placeholder="Enter To Court Name" />
                                    <input type="hidden" id="to_court_id" name="to_court_id" />
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div id="table_data">
                        <!--<div class="row" id="select_items">-->

                        </div>
                        <div class="row" id="submit_div">

                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>

    <div class="row">
		<div class="col-md-12">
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
								<th>SI No</th>
								<th>ITEM</th>
								<th>MAKE</th>
								<th>MODEL</th>
								<th>FROM</th>
								<th>TO</th>
								<th>TRANSFER DATE</th>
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
									<td><?php echo $record->item_name; ?></td>
									<td><?php echo $record->make_name; ?></td>
									<td><?php echo $record->model_name; ?></td>
									<td><?php echo $record->from_court; ?></td>
									<td><?php echo $record->to_court; ?></td>
									<td><?php echo convertDate($record->transfer_date); ?></td>
								</tr>
							<?php } ?>
						</tbody>
					</table>
				</div>
			</section>
		</div>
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
            url: '<?php echo base_url(); ?>index.php/DynamicData/getCourtAutocomplete?output=json',
            showResult: function (data, value) {
                return '<span style="z-index: 2000;">' + data + '</span>';
            },
            onItemSelect: function (item) {
                $("#from_court_id").val(item.data);
                var send_dat= item.data+'-'+$("#item_id option:selected").val();
                show_inventories(send_dat);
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

    function show_inventories(send_dat) {
        $.ajax({
            type    : "POST",
            dataType: 'json',
            url     : "<?php echo base_url(); ?>index.php/DynamicData/getCourtWithItems/" + send_dat,
            data    : {},
//            success : function (data) {
//                $('#select_items').empty();
//                $('#submit_div').empty();
//                var wrapper = $("#select_items");
//                var si_no   = 0;
//                for (var i = 0; i < data.length; i++) {
//                    si_no++;
//                    
//                    $(wrapper).append('<div class="col-sm-3"><input type="checkbox" value="' + data[i]["id"] + '" name="distribution_id[]" /> ' + data[i]["item_name"] + '<br/><div style="margin-left: 15px;">Make: ' + data[i]["make_name"] + '<br/>Model:' + data[i]["model_name"] + ' <br/>Serial No: ' + data[i]["serial_no"] + '</div><input type="hidden" value="' + data[i]["item_id"] + '" name="item_id_' + data[i]["id"] + '" /><input type="hidden" value="' + data[i]["serial_no"] + '" name="serial_no_' + data[i]["id"] + '" /><input type="hidden" value="' + data[i]["make_id"] + '" name="make_id_' + data[i]["id"] + '" /><input type="hidden" value="' + data[i]["model_id"] + '" name="model_id_' + data[i]["id"] + '" /><hr></div>');
//                }
//                $('#submit_div').append('<footer class="panel-footer"><button type="button" class="btn btn-primary" id="submit" onclick="submitClick();">TRANSFER</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<button class="btn btn-success" id="reset" type="reset" onclick="window.history.back();">BACK</button></footer>');
//            }
//            
            
//            -----------------------------------------------------------------
            success: function (data) {
                        $('#table_data').empty();
                        var wrapper = $("#table_data");
                        $(wrapper).append('<table class="table table-bordered table-striped mb-none" id="chk_table"><thead><tr><th>Sl No</th><th style="text-align: left;">Item Name</th><th>Make</th><th>Model</th><th>Serial No</th><th><input type="checkbox" class="checkall" onclick="checkAll();" /></th></tr></thead><tbody>');
                        var si_no = 0;
                        for (var i = 0; i < data.length; i++) {
                            si_no++;
                            $('#chk_table').append('<tr class="gradeA" id="row_' + data[i]['id'] + '"><td>' + si_no + '</td><td>' + data[i]['item_name'] + '</td><td>' + data[i]['make_name'] + '</td><td>' + data[i]['model_name'] + '</td><td><a  href="<?php echo base_url(); ?>index.php/home/legacy-distribution?srno='+ data[i]["serial_no"] +'">' + data[i]['serial_no'] + '</a></td><td><input type="checkbox" class="checkind" value="' + data[i]["id"] + '" name="distribution_id[]" /><input type="hidden" value="' + data[i]["item_id"] + '" name="item_id_' + data[i]["id"] + '" /><input type="hidden" value="' + data[i]["serial_no"] + '" name="serial_no_' + data[i]["id"] + '" /><input type="hidden" value="' + data[i]["make_id"] + '" name="make_id_' + data[i]["id"] + '" /><input type="hidden" value="' + data[i]["model_id"] + '" name="model_id_' + data[i]["id"] + '" /></td></tr>');
                        }
                        $(wrapper).append('</tbody> </table>');
                        //$('#datatable-editable2').DataTable();
                        $('#submit_div').empty();
                        $('#submit_div').append('<footer class="panel-footer"><button type="button" class="btn btn-primary" id="submit" onclick="submitClick();">TRANSFER</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<button class="btn btn-success" id="reset" type="reset" onclick="window.history.back();">BACK</button></footer>');
                    }
//            -----------------------------------------------------------------
//            
            
            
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
    function selectByItem(){
        if($("#from_court_id").val() !=''){
            var send_dat= $("#from_court_id").val()+'-'+$("#item_id option:selected").val();
            show_inventories(send_dat);
        }
    }
	
	function checkAll(){
        $(".checkind").prop('checked', $(".checkall").prop('checked'));
    }

</script>