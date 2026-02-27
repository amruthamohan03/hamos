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
		<input type="hidden" id="count" value="0" />
    <div class="row">
        <div class="col-lg-12">
            <section class="panel form-wizard" id="w1">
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
                <div class="panel-body panel-body-nopadding">
                    <div class="wizard-tabs">
                        <ul class="wizard-steps">
                            <li class="active">
                                <a href="#w1-account" data-toggle="tab" class="text-center">
                                    <span class="badge hidden-xs">1</span>
                                    Basic
                                </a>
                            </li>
                            <li>
                                <a href="#w1-profile" data-toggle="tab" class="text-center">
                                    <span class="badge hidden-xs">2</span>
                                    Item Details
                                </a>
                            </li>
                            <li onclick="calc();">
                                <a href="#w1-confirm" data-toggle="tab" class="text-center">
                                    <span class="badge hidden-xs">3</span>
                                    Confirm
                                </a>
                            </li>
                        </ul>
                    </div>
                    <input type="hidden" value="Insertion" name="action" id="action" />
                    <form class="form-horizontal" novalidate="novalidate" name="data_form" id="data_form">
                        <input type="hidden" name="id" id="id" value="NULL" />
                        <div class="tab-content">
                            <div id="w1-account" class="tab-pane active">
                                <div class="form-group">
                                    <div class="col-sm-4">
                                        <label class="control-label">Order No</label>
                                        <input type="text" name="order_no" id="order_no" class="form-control" placeholder="Enter Order No" required>
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="control-label">Scheme Name</label>
                                        <select class="form-control" name="scheme_id" id="scheme_id">
                                            <?php foreach ($scheme_names as $scheme_name) { ?>
                                                <option value="<?php echo $scheme_name->id; ?>"><?php echo $scheme_name->scheme_name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="control-label">Order Date</label>
                                        <input type="text" name="order_date" id="order_date" class="form-control datepicker2" placeholder="Enter Order Date">
                                    </div>
                                </div>
                        <div class="form-group input_fields_wrap_issue">
                            <div class="col-sm-4">
                                    <label class="control-label">Issued For (District)</label>
                                    <select onchange="district_change(0,0,0)" class="form-control" name="district_id[]" id="district_id_0">
                                        <?php foreach ($district_names as $district_name) { ?>
                                            <option value="<?php echo $district_name->id; ?>"><?php echo $district_name->district_name; ?></option>
                                        <?php } ?>
                                    </select>
                            </div>
                            <div class="col-sm-4">
                                    <label class="control-label">Issued For (Court Complex)</label>
                                    <select onchange="complex_change(0,0)" class="form-control" name="complex_id[]" id="complex_id_0">
                                        <option value="0">Choose...</option>
                                    </select>
                            </div>
                            <div class="col-sm-3">
                                    <label class="control-label">Issued For (Court Name)</label>
                                    <select class="form-control" name="court_id[]" id="court_id_0">
                                        <option value="0">Choose...</option>
                                    </select>
                            </div>
								<div class="col-sm-1">
                                        <label class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                        <button class="add_field_button_issue btn btn-sm"><img src="<?php echo base_url(); ?>assets/images/add_icon.png"  width="30"/></button>
                                    </div>
                        </div>
									<div class="form-group update_add_button_div_issue" style="display: none;">
                                    <div class="col-sm-10"></div>
                                    <div class="col-sm-2">
                                        <label class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                        <button class="add_field_button_issue btn btn-sm"><img src="<?php echo base_url(); ?>assets/images/add_icon.png"  width="30"/>Add More</button>
                                    </div>
                                </div>
                            </div>
                            <div id="w1-profile" class="tab-pane">
                                <div class="form-group input_fields_wrap">
                                    <div class="col-sm-3">
                                        <label class="control-label">Item Name</label>
                                        <select class="form-control" name="item_id[]" id="item_id_0">
                                            <?php foreach ($item_names as $item_name) { ?>
                                                <option value="<?php echo $item_name->id; ?>"><?php echo $item_name->item_name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    
                                    <div class="col-sm-3">
                                        <label class="control-label">Make Name</label>
                                        <select onchange="get_model_itemwise(0)"  class="form-control" name="make_id[]" id="make_id_0">
                                            <option value="0">Choose...</option>
                                            <?php foreach ($make_names as $make_name) { ?>
                                                <option value="<?php echo $make_name->id; ?>"><?php echo $make_name->make_name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="col-sm-3">
                                        <label class="control-label">Model Name</label>
                                        <select class="form-control" name="model_id[]" id="model_id_0">                                                             <option value="">Choose...</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-3">
                                        <label class="control-label">Service Provider Name</label>
                                        <select class="form-control" name="service_provider_id[]" id="service_provider_id_0">
                                            <?php foreach ($provider_names as $provider_name) { ?>
                                                <option value="<?php echo $provider_name->id; ?>"><?php echo $provider_name->service_provider_name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="col-sm-3">
                                        <label class="control-label">Unit Price</label>
                                        <input type="text" name="unit_price[]" id="unit_price_0" class="form-control" placeholder="Enter Unit Price">
                                    </div>
                                    <div class="col-sm-3">
                                        <label class="control-label">Quantity</label>
                                        <input type="text" name="quantity[]" id="quantity_0" class="form-control" placeholder="Enter Quantity">
                                    </div>
                                    <div class="col-sm-3">
                                        <label class="control-label">Head of Account</label>
                                        <select class="form-control" name="head_account_id[]" id="head_account_id_0">
                                            <?php foreach ($head_account_names as $head_account_name) { ?>
                                                <option value="<?php echo $head_account_name->id; ?>"><?php echo $head_account_name->head_account_name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
									<div class="col-sm-2">
										<label class="control-label">AMC/Warrenty Period</label>
										<input type="text" name="war_amc_period[]" id="war_amc_period_0" class="form-control" placeholder="Specify in Year" />
                                    </div>
<!--                                    <div class="col-sm-4">
                                        <label class="control-label">AMC/Warrenty From</label>
                                        <input type="text" name="from_date[]" id="from_date_0" class="form-control" placeholder="">
                                    </div>
                                    <div class="col-sm-3">
                                        <label class="control-label">AMC/Warrenty To</label>
                                        <input type="text" name="to_date[]" id="to_date_0" class="form-control" placeholder="">
                                    </div>-->
                                    <div class="col-sm-1">
                                        <label class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                        <button class="add_field_button btn btn-sm"><img src="<?php echo base_url(); ?>assets/images/add_icon.png"  width="30"/></button>
                                    </div>
                                    <div class="col-sm-12"><hr></div>
                                    
                                </div>
                                <div class="form-group update_add_button_div" style="display: none;">
                                    <div class="col-sm-10"></div>
                                    <div class="col-sm-2">
                                        <label class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                        <button class="add_field_button btn btn-sm"><img src="<?php echo base_url(); ?>assets/images/add_icon.png"  width="30"/>Add More</button>
                                    </div>
                                </div>
                            </div>
                            <div id="w1-confirm" class="tab-pane">
                                <div class="form-group">
                                    <div class="col-sm-4">
                                        <label class="control-label">Total Amount</label>
                                        <input type="text" name="total_amount" id="total_amount" class="form-control" placeholder="Enter Total Amount">
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="control-label">Payment Details</label>
                                        <input type="text" id="payment_status" name="payment_status" class="form-control" placeholder="Enter Payment Details">
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="control-label">Maintenance Type</label>
                                        <select class="form-control" name="maintenance_type_id" id="maintenance_type_id">
                                                <option value="1">Warranty</option>
												<option value="2">AMC</option>
                                        </select>
                                    </div>
                                </div><br/>
                                <div class="form-group">
                                    <div class="col-md-12" style="text-align: center;">
                                        <button type="submit" class="btn btn-primary" id="submit">SAVE</button>
                                        <button class="btn btn-success" id="reset" type="reset" onclick="window.history.back();">BACK</button>
                                    </div>
                                </div>
                            </div>
                </div>
                        </form>
                <div class="panel-footer">
                    <ul class="pager">
                        <li class="previous disabled">
                            <a><i class="fa fa-angle-left"></i> Previous</a>
                        </li>
                        <li class="hidden pull-right">
                            <a>Finish</a>
                        </li>
                        <li class="next" onclick="calc();">
                            <a>Next <i class="fa fa-angle-right"></i></a>
                        </li>
                    </ul>
                </div>
            </section>
        </div>
    </div>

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
                            <th style="display:none;"></th>
                            <th style="display:none;"></th>
                            <th style="display:none;"></th>
                            <th style="display:none;"></th>
                            <th>ORDER NO</th>
							<th style="display: none;"></th>
                            <th>ORDER DATE</th>
                            <th style="display:none;"></th>
                            <th>SCHEME</th>
                            <th>MAINTENANCE</th>
                            <th>TOTAL AMOUNT</th>
                            <th>ACTIONS</th>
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
                                <td style="display:none;" id="maintenance_type_id_<?php echo $record->id; ?>"><?php echo $record->maintenance_type_id; ?></td>
								<td style="display:none;" id="issued_from_dist_<?php echo $record->id; ?>"><?php echo $record->issued_from_dist; ?></td>
								<td style="display:none;" id="issued_from_complex_<?php echo $record->id; ?>"><?php echo $record->issued_from_complex; ?></td>
								<td style="display:none;" id="issued_from_court_<?php echo $record->id; ?>"><?php echo $record->issued_from_court; ?></td>
                                <td style="display:none;" id="scheme_id_<?php echo $record->id; ?>"><?php echo $record->scheme_id; ?></td>
                                <td id="order_no_disp<?php echo $record->id; ?>"><a href="<?php echo base_url(); ?>index.php/reports/view-order/html?o_id=<?php echo $record->id; ?>&&o_no=<?php echo $record->order_no; ?>"><?php echo $record->order_no; ?></a></td>
								<td style="display: none;" id="order_no_<?php echo $record->id; ?>"><?php echo $record->order_no; ?></td>
                                <td id="order_date_<?php echo $record->id; ?>"><?php echo date('d-m-Y',strtotime($record->order_date)); ?></td>
								<td style="display: none;" id="order_date_edit_<?php echo $record->id; ?>"><?php echo $record->order_date; ?></td>
                                <td id="scheme_name_<?php echo $record->id; ?>"><?php echo $record->scheme_name; ?></td>
                                <td id="maintenance_type_name_<?php echo $record->id; ?>"><?php echo $record->maintenance_type_name; ?></td>
                                <td id="total_amount_<?php echo $record->id; ?>"><?php echo $record->total_amount; ?></td>
                                <td class="actions">
                                    <a id="edit_<?php echo $record->id; ?>" onclick="edit_row(<?php echo $record->id; ?>);" class=""><i class="fa fa-pencil"></i></a>
                                    <a id="deletemodal" onclick="deleteModal(<?php echo $record->id; ?>);"  style="color: red;" data-toggle='modal'  data-backdrop='static' data-keyboard='false' data-target='#exampleModal' data-deleteid='<?php echo $record->id; ?>' href=""><i class="fa fa-trash-o" aria-hidden="true"></i></a>
                                </td>
                            </tr>
                        <?php } ?>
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
var x = $('#count').val();
var x_issue = 1;
    (function ($) {
        get_model_itemwise(0);
        'use strict';
        var $w1finish = $('#w1').find('ul.pager li.finish'),
                $w1validator = $("#w1 form").validate({
            rules: {
                order_date: "required",
            },
            messages: {
                order_date: "Order Date is Required",
            },
            highlight: function (element) {
                //$(element).closest('.form-group').removeClass('has-success').addClass('has-error');
            },
            success: function (element) {
                $(element).closest('.form-group').removeClass('has-error');
                $(element).remove();
            },
            errorPlacement: function (error, element) {
                element.parent().append(error);
            },
            submitHandler: function (form) {
                var action = $("#action").val();
                $.ajax({
                    type    : "POST",
                    dataType: 'json',
                    url     : "<?php echo base_url(); ?>index.php/lowercourt/Order/crudData/" + action,
                    data    : {
                                db_data: $("#data_form").serialize()},
                    success : function (data) {
                        //alert(action + ' Successful');
                        window.location.href = '<?php echo base_url(); ?>index.php/home/district-order';
                    }
                });
            }

        });

        $w1finish.on('click', function (ev) {
            ev.preventDefault();
            var validated = $('#w1 form').valid();
            if (validated) {
                new PNotify({
                    title   : 'Congratulations',
                    text    : 'You completed the wizard form.',
                    type    : 'custom',
                    addclass: 'notification-success',
                    icon    : 'fa fa-check'
                });
            }
        });

        $('#w1').bootstrapWizard({
            tabClass        : 'wizard-steps',
            nextSelector    : 'ul.pager li.next',
            previousSelector: 'ul.pager li.previous',
            firstSelector   : null,
            lastSelector    : null,
            onNext: function (tab, navigation, index, newindex) {
                var validated = $('#w1 form').valid();
                if (!validated) {
                    $w1validator.focusInvalid();
                    return false;
                }
            },
            onTabClick: function (tab, navigation, index, newindex) {
                if (newindex == index + 1) {
                    return this.onNext(tab, navigation, index, newindex);
                } else if (newindex > index + 1) {
                    return false;
                } else {
                    return true;
                }
            },
            onTabChange: function (tab, navigation, index, newindex) {
                var totalTabs = navigation.find('li').size() - 1;
                $w1finish[ newindex != totalTabs ? 'addClass' : 'removeClass' ]('hidden');
                $('#w1').find(this.nextSelector)[ newindex == totalTabs ? 'addClass' : 'removeClass' ]('hidden');
            }
        });
    }).apply(this, [jQuery]);


    $(document).ready(function () {
        var max_fields = 100; //maximum input boxes allowed
        var wrapper = $(".input_fields_wrap"); //Fields wrapper
        var add_button = $(".add_field_button"); //Add button ID
        var more_item = $('.repeated').html();
         //initlal text box count
        $(add_button).click(function (e) {
            //on add input button click
            e.preventDefault();
			var check1 = $("#quantity_" + x).val();
            if (x < max_fields && check1 != '') { //max input box allowed
                x++; //text box increment
                $(wrapper).append('<div><div class="col-sm-3"><label class="control-label">Item Name</label><select class="form-control" name="item_id[]" id="item_id_' + x + '"><?php foreach ($item_names as $item_name) { ?><option value="<?php echo $item_name->id; ?>"><?php echo $item_name->item_name; ?></option><?php } ?></select></div><div class="col-sm-3"><label class="control-label">Make Name</label><select onchange="get_model_itemwise(' + x + ')" class="form-control" name="make_id[]" id="make_id_' + x + '"><option value="">Choose...</option><?php foreach ($make_names as $make_name) { ?><option value="<?php echo $make_name->id; ?>"><?php echo $make_name->make_name; ?></option><?php } ?></select></div><div class="col-sm-3"><label class="control-label">Model Name</label><select class="form-control" name="model_id[]" id="model_id_' + x + '"> <option value="">Choose...</option>  </select></div><div class="col-sm-3"><label class="control-label">Service Provider Name</label><select class="form-control" name="service_provider_id[]" id="service_provider_id_' + x + '"><?php foreach ($provider_names as $provider_name) { ?><option value="<?php echo $provider_name->id; ?>"><?php echo $provider_name->service_provider_name; ?></option><?php } ?></select></div><div class="col-sm-3"><label class="control-label">Unit Price</label><input type="text" name="unit_price[]" id="unit_price_' + x + '" class="form-control" placeholder="Enter Unit Price"></div><div class="col-sm-3"><label class="control-label">Quantity</label><input type="text"  name="quantity[]" id="quantity_' + x + '" class="form-control" placeholder="Enter Quantity"></div><div class="col-sm-3"><label class="control-label">Head of Account</label><select class="form-control" name="head_account_id[]" id="head_account_id_' + x + '"><?php foreach ($head_account_names as $head_account_name) { ?><option value="<?php echo $head_account_name->id; ?>"><?php echo $head_account_name->head_account_name; ?></option><?php } ?></select></div><div class="col-sm-2"><label class="control-label">AMC/Warrenty Period</label><input type="text" name="war_amc_period[]" id="war_amc_period_' + x + '" class="form-control" placeholder="Specify in Year" /></div><div class="col-sm-1"><label class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label><a href="#" class="remove_field"><img src="<?php echo base_url(); ?>assets/images/delete_icon.png" width="30"/></a></div><div class="col-sm-12"><hr></div></div>');
//                $(wrapper).append('<div><div class="col-sm-4"><label class="control-label">Item Name</label><select class="form-control" name="item_id[]" id="item_id_' + x + '"><?php foreach ($item_names as $item_name) { ?><option value="<?php echo $item_name->id; ?>"><?php echo $item_name->item_name; ?></option><?php } ?></select></div><div class="col-sm-4"><label class="control-label">Unit Price</label><input type="text" name="unit_price[]" id="unit_price_' + x + '" class="form-control" placeholder="Enter Unit Price"></div><div class="col-sm-4"><label class="control-label">Quantity</label><input type="text" name="quantity[]" id="quantity_' + x + '" class="form-control" placeholder="Enter Quantity"></div><div class="col-sm-4"><label class="control-label">Service Provider Name</label><select class="form-control" name="service_provider_id[]" id="service_provider_id_' + x + '"><?php foreach ($provider_names as $provider_name) { ?><option value="<?php echo $provider_name->id; ?>"><?php echo $provider_name->service_provider_name; ?></option><?php } ?></select></div><div class="col-sm-4"><label class="control-label">AMC/Warrenty From</label><input type="text" name="from_date[]" id="from_date_' + x + '" class="form-control" placeholder=""></div><div class="col-sm-3"><label class="control-label">AMC/Warrenty To</label><input type="text" name="to_date[]" id="to_date_' + x + '" class="form-control" placeholder=""></div><div class="col-sm-1"><label class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label><a href="#" class="remove_field"><img src="<?php echo base_url(); ?>assets/images/delete_icon.png" width="30"/></a></div><div class="col-sm-12"><hr></div></div>'); //add input box
            }
            get_model_itemwise(x);
            $('#count').val(x);
        });

        $(wrapper).on("click", ".remove_field", function (e) { //user click on remove text
            e.preventDefault();
            $(this).parent('div').parent('div').remove();
            //x--;
            //$('#count').val(x);
        });

    });
	
	$(document).ready(function () {
        var max_fields_issue = 100; //maximum input boxes allowed
        var wrapper_issue = $(".input_fields_wrap_issue"); //Fields wrapper
        var add_button_issue = $(".add_field_button_issue"); //Add button ID
        x_issue = 1; //initlal text box count
        $(add_button_issue).click(function (e) {
            e.preventDefault();
            if (x_issue < max_fields_issue && $("#district_id_0").val() != 0) { //max input box allowed
                x_issue++; //text box increment
                $(wrapper_issue).append('<div><div class="col-sm-4"><label class="control-label">Issued For (District)</label><select onchange="district_change(' + x_issue + ',0,0)" class="form-control" name="district_id[]" id="district_id_' + x_issue + '"><option value="0">The State</option><?php foreach ($district_names as $district_name) { ?><option value="<?php echo $district_name->id; ?>"><?php echo $district_name->district_name; ?></option><?php } ?></select></div><div class="col-sm-4"><label class="control-label">Issued For (Court Complex)</label><select onchange="complex_change(' + x_issue + ',0)" class="form-control" name="complex_id[]" id="complex_id_' + x_issue + '"><option value="0">Choose...</option></select></div><div class="col-sm-3"><label class="control-label">Issued For (Court Name)</label><select class="form-control" name="court_id[]" id="court_id_' + x_issue + '"><option value="0">Choose...</option></select></div><div class="col-sm-1"><label class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label><a href="#" class="remove_field_issue"><img src="<?php echo base_url(); ?>assets/images/delete_icon.png" width="30"/></a></div></div>');
            }
            //get_model_itemwise(x_issue);
//            $('#count').val(x);
        });

        $(wrapper_issue).on("click", ".remove_field_issue", function (e) {
            e.preventDefault();
            $(this).parent('div').parent('div').remove();
        });

    });

    function edit_row(id) {
        var maintenance_type_id = $("#maintenance_type_id_" + id).html();
        var scheme_id           = $("#scheme_id_" + id).html();
        var order_no            = $("#order_no_" + id).html();
        var payment_status      = $("#payment_status_" + id).html();
        var total_amount        = $("#total_amount_" + id).html();
        var order_date          = $("#order_date_edit_" + id).html();
        var issued_from_dist    = $("#issued_from_dist_" + id).html();
		var issued_from_complex = $("#issued_from_complex_" + id).html();
		var issued_from_court   = $("#issued_from_court_" + id).html();
		var issued_dist 		= issued_from_dist.split(',');
		var issued_complex 		= issued_from_complex.split(',');
		var issued_court 		= issued_from_court.split(',');

        $.ajax({
            type    : "POST",
            dataType: 'json',
            url     : "<?php echo base_url(); ?>index.php/DynamicData/getOrderDetails",
            data    : {order_id: id},
            success : function (data) { 
                var max_fields = 100; //maximum input boxes allowed
                var wrapper = $(".input_fields_wrap"); //Fields wrapper
                var add_button = $(".add_field_button"); //Add button ID
                var more_item = $('.repeated').html();
                //var x = 1; //initlal text box count
                //e.preventDefault(); //max input box allowed
                //x++; //text box increment
                $('.input_fields_wrap div').empty();
                $('.update_add_button_div').show();
				
                for (var i = 0; i < data.length; i++) {
                    $(wrapper).append('<div><div class="col-sm-3"><label class="control-label">Item Name</label><select class="form-control" name="item_id[]" id="item_id_' + i + '"><?php foreach ($item_names as $item_name) { ?><option value="<?php echo $item_name->id; ?>"><?php echo $item_name->item_name; ?></option><?php } ?></select></div><div class="col-sm-3"><label class="control-label">Make Name</label><select onchange="get_model_itemwise(' + i + ')" class="form-control" name="make_id[]" id="make_id_' + i + '"><?php foreach ($make_names as $make_name) { ?><option value="<?php echo $make_name->id; ?>"><?php echo $make_name->make_name; ?></option><?php } ?></select></div><div class="col-sm-3"><label class="control-label">Model Name</label><select class="form-control" name="model_id[]" id="model_id_' + i + '"> <option value="">Choose...</option>  </select></div><div class="col-sm-3"><label class="control-label">Service Provider Name</label><select class="form-control" name="service_provider_id[]" id="service_provider_id_' + i + '"><?php foreach ($provider_names as $provider_name) { ?><option value="<?php echo $provider_name->id; ?>"><?php echo $provider_name->service_provider_name; ?></option><?php } ?></select></div><div class="col-sm-3"><label class="control-label">Unit Price</label><input type="text" name="unit_price[]" id="unit_price_' + i + '" value="' + data[i]['unit_price'] + '" class="form-control" placeholder="Enter Unit Price"></div><div class="col-sm-3"><label class="control-label">Quantity</label><input type="text" value="' + data[i]['quantity'] + '" name="quantity[]" id="quantity_' + i + '" class="form-control" placeholder="Enter Quantity"></div><div class="col-sm-3"><label class="control-label">Head of Account</label><select class="form-control" name="head_account_id[]" id="head_account_id_' + i + '"><?php foreach ($head_account_names as $head_account_name) { ?><option value="<?php echo $head_account_name->id; ?>"><?php echo $head_account_name->head_account_name; ?></option><?php } ?></select></div><div class="col-sm-2"><label class="control-label">AMC/Warrenty Period</label><input type="text" value="' + data[i]['war_amc_period'] + '" name="war_amc_period[]" id="war_amc_period_' + i + '" class="form-control" placeholder="Specify in Year" /></div><div class="col-sm-1"><label class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label><a href="#" class="remove_field"><img src="<?php echo base_url(); ?>assets/images/delete_icon.png" width="30"/></a></div><div class="col-sm-12"><hr></div></div>');
//                    $(wrapper).append('<div><div class="col-sm-4"><label class="control-label">Item Name</label><select class="form-control" name="item_id[]" id="item_id_' + x + '"><?php foreach ($item_names as $item_name) { ?><option value="<?php echo $item_name->id; ?>"><?php echo $item_name->item_name; ?></option><?php } ?></select></div><div class="col-sm-4"><label class="control-label">Unit Price</label><input type="text" name="unit_price[]" id="unit_price_' + x + '" value="' + data[i]['quantity'] + '" class="form-control" placeholder="Enter Unit Price"></div><div class="col-sm-4"><label class="control-label">Quantity</label><input type="text" value="' + data[i]['quantity'] + '" name="quantity[]" id="quantity_' + x + '" class="form-control" placeholder="Enter Quantity"></div><div class="col-sm-4"><label class="control-label">Service Provider Name</label><select class="form-control" name="service_provider_id[]" id="service_provider_id_' + x + '"><?php foreach ($provider_names as $provider_name) { ?><option value="<?php echo $provider_name->id; ?>"><?php echo $provider_name->service_provider_name; ?></option><?php } ?></select></div><div class="col-sm-4"><label class="control-label">AMC/Warrenty From</label><input type="text" name="from_date[]" id="from_date_' + x + '" value="' + data[i]['from_date'] + '" class="form-control" placeholder=""></div><div class="col-sm-3"><label class="control-label">AMC/Warrenty To</label><input type="text" name="to_date[]" id="to_date_' + x + '" value="' + data[i]['to_date'] + '" class="form-control" placeholder=""></div><div class="col-sm-1"><label class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label><a href="#" class="remove_field"><img src="<?php echo base_url(); ?>assets/images/delete_icon.png" width="30"/></a></div><div class="col-sm-12"><hr></div></div>'); //add input box
				document.getElementById('make_id_' + i).value = data[i]['make_id'];
				var s = data[i]['model_id'];
				get_model_itemwise_edit(i, s);
				document.getElementById('item_id_' + i).value = data[i]['item_id'];                                     document.getElementById('service_provider_id_' + i).value = data[i]['service_provider_id'];
				document.getElementById('head_account_id_' + i).value = data[i]['head_account_id'];
				 
				 //document.getElementById('model_id_' + i).value = s;
					
//                    alert(data[i]['model_id']);
//                    $('#model_id_'+i+' option')
//                        .removeAttr('selected')
//                        .filter('[value='+data[i]["model_id"]+']')
//                            .attr('selected', true);
                    //$('#model_id_'+i).val(data[i]['model_id']);
//                    document.getElementById('model_id_' + i).value = data[i]['model_id'];
                    x++;
                     
                }
				$('#count').val(i);
               
            }
        });

        $("#maintenance_type_id").val(maintenance_type_id);
        $("#order_no").val(order_no);
        $("#scheme_id").val(scheme_id);
        $("#maintenance_type_id").val(maintenance_type_id);
        $("#payment_status").val(payment_status);
        $("#total_amount").val(total_amount);
        $("#order_date").val(order_date);
//        $("#district_id").val(issued[0]);
//        $("#complex_id").val(issued[1]);
//        $("#court_id").val(issued[2]);

				
				var wrapper_issue		= $(".input_fields_wrap_issue"); //Fields wrapper
                var add_button_issue	= $(".add_field_button_issue"); //Add button ID
				$('.input_fields_wrap_issue div').empty();
                $('.update_add_button_div_issue').show();
                for (var i = 0; i < issued_dist.length; i++) {
                    $(wrapper_issue).append('<div><div class="col-sm-4"><label class="control-label">Issued For (District)</label><select onchange="district_change(' + i + ',0,0)" class="form-control" name="district_id[]" id="district_id_' + i + '"><option value="0">The State</option><?php foreach ($district_names as $district_name) { ?><option value="<?php echo $district_name->id; ?>"><?php echo $district_name->district_name; ?></option><?php } ?></select></div><div class="col-sm-4"><label class="control-label">Issued For (Court Complex)</label><select onchange="complex_change(' + i + ',0)" class="form-control" name="complex_id[]" id="complex_id_' + i + '"><option value="0">Choose...</option></select></div><div class="col-sm-3"><label class="control-label">Issued For (Court Name)</label><select class="form-control" name="court_id[]" id="court_id_' + i + '"><option value="0">Choose...</option></select></div><div class="col-sm-1"><label class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label><a href="#" class="remove_field_issue"><img src="<?php echo base_url(); ?>assets/images/delete_icon.png" width="30"/></a></div></div>');
					document.getElementById('district_id_' + i).value = issued_dist[i];
					district_change(i, issued_complex[i], issued_court[i]);
					x_issue++;
                }

		
        $("#id").val(id);
        $("#action").val('Updation');
        $("#submit").html('Update');
        $("html, body").animate({ scrollTop: 0 }, "slow");
    }
    function deleteModal(id) {
        $(".modal-footer").html( "<a href='' class='btn btn-default' >Cancel</a><a onclick='delete_row("+id+");' class='btn btn-primary btn-danger'>Continue Anyway</a>");
    }
    function delete_row(id) {
        if (id != null) {
            $.ajax({
                type    : "POST",
                dataType: 'json',
                url     : "<?php echo base_url(); ?>index.php/lowercourt/Order/crudData/Deletion",
                data    : {db_data: id},
                success : function (data) {
                    window.location.href = '<?php echo base_url(); ?>index.php/home/district-order';
                }
            });
        }
    }
	
	function district_change(no, complex_id, court_id) {
            var district_id = $("#district_id_"+no).val();
            var $options    = '<option value="0">Choose...</option>';
            $.ajax({
                type    : "POST",
                dataType: 'json',
                url     : "<?php echo base_url(); ?>index.php/DynamicData/getComplex",
                data    : {district_id: district_id},
                success : function (data) {
                    $.each(data, function (i, item) {
                        $options += '<option value="' + data[i].id + '">' + data[i].complex_name + '</option>';
                    });
                    $("#complex_id_"+no).html($options);
                    $("#court_id_"+no).html('<option value="0">Choose...</option>');
					document.getElementById('complex_id_' + no).value = complex_id;
					complex_change(no, court_id);
                }
            });
        }
        
        function complex_change(no, court_id) {
            var complex_id  = $("#complex_id_"+no).val();
            var $options    = '<option value="0">Choose...</option>';
            $.ajax({
                type    : "POST",
                dataType: 'json',
                url     : "<?php echo base_url(); ?>index.php/DynamicData/getCourt",
                data    : {complex_id: complex_id},
                success : function (data) {
                    $.each(data, function (i, item) {
                        $options += '<option value="' + data[i].id + '">' + data[i].court_name + '</option>';
                    });
                    $("#court_id_"+no).html($options);
					document.getElementById('court_id_' + no).value = court_id;
                }
            });
			}
  
    function get_model_itemwise(id) {
        var make_id     = $('#make_id_' + id).val();
        var $options    = '<option value="0">Choose...</option>';
        $.ajax({
            type    : "POST",
            dataType: 'json',
            url     : "<?php echo base_url(); ?>index.php/DynamicData/getModel",
            data    : {make_id: make_id},
            success : function (data) {
                $.each(data, function (j, item) {
                    $options += '<option value="' + data[j].id + '">' + data[j].model_name + '</option>';
                });
                $('#model_id_' + id).html($options);
            }
        });
    }
//    function get_model(id, j) {
//        var make_id     = $('#make_id_' + id + '_' + j + '').val();
//        var $options    = '<option value="0">Choose...</option>';
//        $.ajax({
//            type    : "POST",
//            dataType: 'json',
//            url     : "<?php echo base_url(); ?>index.php/DynamicData/getModel",
//            data    : {make_id: make_id},
//            success : function (data) {
//                $.each(data, function (j, item) {
//                    $options += '<option value="' + data[j].id + '">' + data[j].model_name + '</option>';
//                });
//                $('#model_id_' + id + '_' + j + '').html($options);
//            }
//        });
//    }
    function calc(){
		var total       = 0;
		for(var i=0; i<=100; i++) {
			if(typeof $('#quantity_'+i).val() != 'undefined') {
			var quantity    = $('#quantity_'+i).val();
			var unit_price  = $('#unit_price_'+i).val();
			total           = parseInt(total) + (parseInt(quantity)*parseInt(unit_price));
		}
		} 
        $('#total_amount').val(total);
    }
	
	function get_model_itemwise_edit(id, s) {
        var make_id     = $('#make_id_' + id).val();
        var $options    = '<option value="0">Choose...</option>';
        $.ajax({
            type    : "POST",
            dataType: 'json',
            url     : "<?php echo base_url(); ?>index.php/DynamicData/getModel",
            data    : {make_id: make_id},
            success : function (data) {
                $.each(data, function (j, item) {
                    $options += '<option value="' + data[j].id + '">' + data[j].model_name + '</option>';
                });
                $('#model_id_' + id).html($options);
				document.getElementById('model_id_' + id).value = s;
            }
        });
    }

</script>