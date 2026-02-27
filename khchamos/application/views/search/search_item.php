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
<!--                    <a href="#" class="fa fa-times"></a>-->
                </div>

                <h2 class="panel-title"><?php echo $table_heading; ?></h2>
            </header>
				<div class="panel-body">
					<div class="large-12 small-12 columns" style="">
						<div class="">
							<div id='jqxWidget' style="font-size: 13px; font-family: Verdana;">
								<div id="jqxgrid"></div>
							</div>
						</div>
					</div>
				</div>
        </section>
    </div>
</section>
</div>

<?php $this->view('includes/grid_assets'); ?>

<script type="text/javascript">
$(document).ready(function () {
	   
         
		var source =
		{
			datatype: "json",
			datafields: [
				{ name: 'order_no', type: 'string'},
				{ name: 'service_provider_name', type: 'string'},
				{ name: 'item_name', type: 'string'},
				{ name: 'make_name', type: 'string'},
				{ name: 'device_id', type: 'string'},
				{ name: 'serial_no', type: 'string'},
				{ name: 'installation_date'},
				{ name: 'district_name', type: 'string'},
//				{ name: 'complex_name', type: 'string'},
				{ name: 'court_name', type: 'string'},
				{ name: 'status_id', type: 'string'},
				{ name: 'Id'}
			],
			url: '<?php echo base_url()."index.php/search/SearchData/searchDatas"; ?>',
			cache: false
		};

		var dataAdapter = new $.jqx.dataAdapter(source);
                
                var linkrenderer = function (row, column, value) {
                    if (value.indexOf('#') != -1) {
                        value = value.substring(0, value.indexOf('#'));
                    }
                    href =  $('#jqxgrid').jqxGrid('getcellvalue', row, 'Id');
                    var html = "<a href=\"<?php echo base_url(); ?>registration/inventory/delete/"+href+"\">"+value+"</a>";
                    return html;
                };
                
                var linkrenderer2 = function (row, column, value) {
                    if (value.indexOf('#') != -1) {
                        value = value.substring(0, value.indexOf('#'));
                    }
                    href =  $('#jqxgrid').jqxGrid('getcellvalue', row, 'Id');
                    var html = "<a href=\"<?php echo base_url(); ?>reports/sale-inventory/"+href+"\">"+value+"</a>";
                    return html;
                };
			
		$("#jqxgrid").jqxGrid(
		{
		source: source,
                width: '100%',
                pageable: true,
                showstatusbar: true,
                showfilterrow: true,
                filterable: true,
                autoheight: true,
                sortable: true,
                altrows: true,
                enabletooltips: true,
                showaggregates: true,
		
		columns: [
			{ text: 'Order No', datafield: 'order_no', width: '10%', align: 'center'},
			{ text: 'Supplier', datafield: 'service_provider_name', width: '10%', align: 'center', filtertype: 'list'},
			{ text: 'Item Name', datafield: 'item_name', width: '10%', align: 'center', filtertype: 'list'},
			{ text: 'Make Name', datafield: 'make_name', width: '10%', align: 'center', filtertype: 'list' },
			{ text: 'Device ID', datafield: 'device_id', width: '10%', align: 'center' },
			{ text: 'Serial No', datafield: 'serial_no', width: '10%', align: 'center'},
			{ text: 'Installed On', datafield: 'installation_date', width: '10%', align: 'center', filtertype: 'range'},
			{ text: 'District', datafield: 'district_name', width: '10%', align: 'center', filtertype: 'list' },
//			{ text: 'Complex', datafield: 'complex_name', width: '10%', align: 'center', cellsrenderer: linkrenderer2},
			{ text: 'Court', datafield: 'court_name', width: '10%', align: 'center', filtertype: 'list'},
			{ text: 'Status', datafield: 'status_id', filtertype: 'none', width: '10%', align: 'center', cellsalign: 'center', filtertype: 'list'  },
			{ text: 'Id', datafield: 'Id', filtertype: 'none', hidden: 'true', width: '10%',align: 'center', cellsalign: 'center',  }
		]
		});        
	});
</script>