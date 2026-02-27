<!-- main content start-->
<style>
    table, th, td ,tr{
        border: 1px solid black ;
        border-collapse: collapse;    
    }    
    td{
        text-align:center;
    }
    body table{ font-size: 12px !important;}
    body spl{ font-size: 12px !important;}

</style>
<div id="page-wrapper">
    <h2 style="text-align:center;"><?php echo $main_heading; ?></h2>
    <div class="row">
        <h3><center>ORDER NO : <?php echo $order[0]->order_no; ?></center></h3>
    </div>
    <div class="row" style="text-align: center">
        <div class="col-sm-3 spl">Order Date : <?php echo date('d-m-Y', strtotime($order[0]->order_date)); ?></div>
        <div class="col-sm-6 spl">Scheme : <?php echo $order[0]->scheme_name; ?></div>
    </div>
    <div class="row">
        <div class="col-sm-12 spl">Issued For : 
            <?php if (isset($issued)) { ?>
                <table>
                    <tr>
                        <td>Districts</td>
                        <td>Complexes</td>
                        <td>Courts</td>
                    </tr>
                    <?php foreach ($issued as $issue) { ?>
                        <tr>
                            <td><?php echo ($issue->district_id == 0) ? "All Districts" : $issue->district_name; ?></td>
                            <td><?php echo ($issue->complex_id == 0) ? "All Complexes" : $issue->complex_name; ?></td>
                            <td><?php echo ($issue->court_id == 0) ? "All Courts" : $issue->court_name; ?></td>
                        </tr>
        <?php }
    ?>
                </table>
                <?php
                } else {
                    echo "  All Courts";
                }
                ?>
        </div>

    </div>
    <div class="row">
        <br/><br/>
    </div>
    <div class="row">
        <div class="col-sm-2">

        </div>
        <div class="col-sm-8">
            <table id="content_table" width="100%" class="table">
                <tr>
                    <th width="10%">SL No</th>
                    <th width="20%"  style="text-align: left;">Service Provider</th>
                    <th width="20%" style="text-align: left;">Item Name</th>
                    <th width="10%" style="text-align: left;">Make Name</th>
                    <th width="20%"  style="text-align: left;">Model Name</th>
                    <th width="10%" >Quantity</th>
                    <th width="10%" >Unit Price</th>
                </tr>
                <?php
                $j = 0;
                setlocale(LC_MONETARY, 'en_IN');
                foreach ($order as $value) {
                    $j++;
                    ?>
                    <tr>
                        <td><?php echo $j ?></td>
                        <td  style="text-align: left;"><?php echo $value->service_provider_name; ?></td>
                        <td  style="text-align: left;"><?php echo $value->item_name; ?></td>
                        <td  style="text-align: left;"><?php echo $value->make_name; ?></td>
                        <td  style="text-align: left;"><?php echo $value->model_name; ?></td>
                        <td><?php echo $value->quantity; ?></td>
                        <td><?php echo money_format('%i', $value->unit_price); ?></td>
                    </tr>
                <?php } ?>

            </table>
        </div>
        <div class="col-sm-2">

        </div>

    </div>
    <div class="row">
        <br/><br/>
        <strong>
            <div class="col-sm-3"></div>
            <div class="col-sm-3">Total Amount&nbsp;&nbsp;&nbsp;&nbsp;<?php echo money_format('%i', $order[0]->total_amount); ?></div>
            <div class="col-sm-3"></div>
        </strong>

    </div><?php if (isset($order_details)) { ?>
        <div class="row">
            <br/><br/>
            <h3><center>DISTRIBUTION LIST</center></h3>
            <br/><br/>
        </div>
        <div class="row">
            <div class="col-sm-2"></div>
            <div class="col-sm-8">
                <table id="detailed_table" width="100%" class="table">
                    <tr>
                        <th width="10%">SL No</th>
                        <th width="20%">Item Name</th>
                        <th width="20%">Serial No</th>
                        <!--<th width="50%">Court Name</th>-->
                    </tr>
                    <?php
                    $j = 1;
                    $current_court      = '';
                    $current_complex    = '';
                    $current_district   = ''; 
                    foreach ($order_details as $value) {
                        if ($current_district != $value->district_name) {
                            echo '<tr><td colspan="3" align="left"><h1>' . $value->district_name . '</h1></td></tr>';
                        }
                        if ($current_complex != $value->complex_name) {
                            echo '<tr style="background-color:gray;"><td colspan="3" align="left"><b>' . $value->complex_name . '</b></td></tr>';
                        }
                        if ($current_court != $value->court_name) {
                            echo '<tr><td colspan="3" align="left"><b>' . $value->court_name . '</b></td></tr>';
                        }
                        ?>
                        <tr>
                            <td><?php echo $j; ?></td>
                            <td><?php echo $value->item_name; ?></td>
                            <td><?php echo $value->serial_no; ?></td>
                            <!--<td style="text-align: left;"><?php // echo $value->court_name; ?></td>-->
                        </tr>
                        <?php
                        $current_court      = $value->court_name;
                        $current_complex    = $value->complex_name;
                        $current_district   = $value->district_name;
                        $j++;
                    }
                }
                ?>
        </div>