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
                </header>
                <input type="hidden" value="Insertion" name="action" id="action" />
                <form id="data_form" name="data_form">
                    <input type="hidden" name="id" id="id" value="NULL" />
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label">Order No</label>
                                    <input type="text" required id="order_id" name="order_id" class="form-control order_autocomplete" placeholder="Enter Order No" value="<?php echo isset($_GET['o_no'])?$_GET['o_no']:''; ?>">
                                    <input type="hidden" name="order_id_post" id="order_id_post" value="0" />
                                    
                                    <input type="hidden" name="order_id_post_url" id="order_id_post_url" value="<?php echo isset($_GET['o_id'])?$_GET['o_id']:''; ?>" />
                                    
                                    
                                </div>
                            </div>
                             </div>
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <input type="radio" name="type" value="summery" checked="checked"/>Order Summary
                                        <input type="radio" name = "type" value="details"/>Order Details
                                    </div>
                                </div>
                            </div>
                       
                    </div>
                    <footer class="panel-footer">
                        <button type="button" class="btn btn-primary" id="submit" onclick="submitClick();">SEARCH</button>
                        <button class="btn btn-success" id="reset" type="reset" onclick="window.history.back();">BACK</button>
                    </footer>
                </form>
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
				<div class="panel-body" id="order_view">

				</div>
			</section>
		</div>
    </div>
</section>
</div>
<script>
    $(function () {
       
         
        $('#order_view').hide();
        $("#order_id").autocomplete({
            url: '<?php echo base_url(); ?>index.php/DynamicData/getAllOrderNosEcourt?output=json',
            showResult: function (data, value) {
                return '<span style="z-index: 2000;">' + data + '</span>';
            },
            onItemSelect: function (item) {
                $("#order_id_post").val(item.data);
            },
            mustMatch       : false,
            maxItemsToShow  : 10,
            selectFirst     : false,
            autoFill        : true,
            selectOnly      : true,
            remoteDataType  : 'json'
        });
            var order_id_url = $("#order_id_post_url").val();
            if(order_id_url != ''){
              submitClick();
            }
        });
        
        function submitClick() {
            var order_id_post   = $("#order_id_post").val();
            var order_id_url    = $("#order_id_post_url").val();
            var order_id        = (order_id_post != '0')?order_id_post:order_id_url;
            if(order_id != '') {
                var type     = document.querySelector('input[name="type"]:checked').value;
                $.ajax({
                    type    : "POST",
                    dataType: 'json',
                    url     : "<?php echo base_url(); ?>index.php/reports/StateReports/viewOrder/json",
                    data    : {
                                order_id: order_id,
                                type    : type},
                    success: function (data) {
                        console.log(data);
                        $('#order_view').empty();
                        var wrapper = $("#order_view");
                        var issued = (data['order'][0]["issued_from"] != 0) ? data['order'][0]["court_name"] : 'e-Court';
						
						var issued = data['order'][0]["issued_from"].split(',');
						if(issued[2] != '0') {
							issued = 'Court: '+data['order'][0]["court_name"];
						} else if(issued[1] != '0') {
							issued = 'Court Complex: '+data['order'][0]["complex_name"];
						} else if(issued[0] != '0') {
							issued = 'District: '+data['order'][0]["district_name"];
						} else {
							issued = 'All Courts';
						}
						
                        $(wrapper).append('<div class="row"><h3><center>ORDER NO : ' + data['order'][0]["order_no"] + '</center></h3></div><div class="row" style="text-align: center"><div class="col-sm-3">Order Date : ' + convertDate(data['order'][0]["order_date"]) + '</div><div class="col-sm-6">Scheme : ' + data['order'][0]["scheme_name"] + '</div><div class="col-sm-3">Issued For : ' + issued + '</div></div><div class="row"><br/><br/></div><div class="row"><div class="col-sm-2"></div><div class="col-sm-8"><table id="content_table" width="100%" class="table"><tr><th width="10%">SL No</th><th width="30%">Item Name</th><th width="20%">Make Name</th><th width="20%">Model Name</th><th width="20%">Quantity</th><th width="20%">Unit Price</th><th width="20%">Service Provider</th></tr>');
                        var j = 0;
                        for (var i = 0; i < data['order'].length; i++) {
                            j++;
                            $('#content_table').append('<tr><td>' + j + '</td><td>' + data['order'][i]["item_name"] + '</td><td>' + data['order'][i]["make_name"] + '</td><td>' + data['order'][i]["model_name"] + '</td><td>' + data['order'][i]["quantity"] + '</td><td>' + data['order'][i]["unit_price"] + '</td><td>' + data['order'][i]["service_provider_name"] + '</td></tr>');
                        }

                        $('#content_table').append('</table>');
                        $(wrapper).append('</div><div class="col-sm-2"></div></div><div class="row"><br/><br/><strong><div class="col-sm-3"></div><div class="col-sm-3">Total Amount</div><div class="col-sm-3">' + data['order'][0]["total_amount"] + '</div><div class="col-sm-3"></div></strong></div>');


    //                   ------------------------- For order details------------------------------------

                        if(type == "details"){
                                $(wrapper).append('<br/><br/><div class="row"><center>DISTRIBUTION LIST</center><br/><br/></div><div class="row"><div class="col-sm-2"></div><div class="col-sm-8"><table id="detailed_table" width="100%" class="table"><tr><th width="10%">SL No</th><th width="20%">Item Name</th><th width="20%">Serial No</th><th width="50%">Court Name</th></tr>');
                            var j = 1;
                            var current_court   = '';
                            var current_complex = '';
                            var district_name   = '';
                            for (var i = 0; i < data['order_details'].length; i++) {
                                if(district_name != data['order_details'][i]["district_name"]){
                                    $('#detailed_table').append('<tr><td colspan="4"><h3>' + data['order_details'][i]["district_name"] + '</h3></td></tr>');
                                }
                                if(current_complex != data['order_details'][i]["complex_name"]){
                                    $('#detailed_table').append('<tr style="background-color : #c0c1c4;"><td colspan="4">' + data['order_details'][i]["complex_name"] + '</td></tr>');
                                }
                                if(current_court != data['order_details'][i]["court_name"]){
                                        $('#detailed_table').append('<tr><td colspan="4"><b>' + data['order_details'][i]["court_name"] + '</b></td></tr>');     
                                }
                                
                                $('#detailed_table').append('<tr><td>' + j + '</td><td>' + data['order_details'][i]["item_name"] + '</td><td>' + data['order_details'][i]["serial_no"] + '</td><td>' + data['order_details'][i]["court_name"] + '</td></tr>');
                                current_court   = data['order_details'][i]["court_name"];
                                current_complex = data['order_details'][i]["complex_name"];
                                district_name   = data['order_details'][i]["district_name"];
                                j++;
                            }

                            $('#detailed_table').append('</table>');
                        }
    //                    --------------------------------------------------

                        $(wrapper).append('<div class="row"><br/><br/><center><button type="button" onclick="printPdf();" class="btn btn-primary" id="print_btn" target="_blank">Print</button></center></div>'); 
                        $('#order_view').show();
                    }
                });
            }
        }

    
    function printPdf() {
        var order_id_post   = $("#order_id_post").val();
        var order_id_url    = $("#order_id_post_url").val();
        var order_id        = (order_id_post != '0')?order_id_post:order_id_url;
        var type            = document.querySelector('input[name="type"]:checked').value;
        window.open('<?php echo base_url(); ?>index.php/reports/view-order/print?order_id=' + order_id+'&&type=' + type+'&&_blank');
    }
    
    function convertDate(date) {
        var p = date.split(/\D/g)
        return [p[2],p[1],p[0] ].join("-")
    }
</script>