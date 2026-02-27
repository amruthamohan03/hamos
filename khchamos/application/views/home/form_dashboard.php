<style>
    ample
    /* unvisited link */
    a:link {
        color: red;
    }

    /* visited link */
    a:visited {
        color: green;
    }

    /* mouse over link */
    a:hover {
        color: hotpink;
    }

    /* selected link */
    a:active {
        color: blue;
    } 
</style>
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
                <li><span><?php echo $main_heading; ?></span></li>
            </ol>

            <a class="sidebar-right-toggle"><i class="fa fa-chevron-left"></i></a>
        </div>
    </header>

    <!-- start: page -->
    <div class="row">
        <div class="col-md-9">
            <div class="row">
                <div class="col-md-4">
                    <section class="panel panel-featured-left panel-featured-primary">
                        <a class="text-muted text-uppercase" href="<?php echo base_url(); ?>index.php/home/splitup/1">
                            <div class="panel-body">
                                <div class="widget-summary">
                                    <div class="widget-summary-col widget-summary-col-icon">
                                        <div class="summary-icon bg-primary">
                                            <i class="fa fa-life-ring"></i>
                                        </div>
                                    </div>
                                    <div class="widget-summary-col">
                                        <div class="summary">
                                            <h4 class="title">All</h4>
                                            <div class="info">
                                                <strong class="amount"><?php echo $item_count_all[0]->items; ?></strong>
                                            </div>
                                        </div>
                                        <div class="summary-footer">
                                            ITEMS
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </section>
                </div>


                <div class="col-md-4">
                    <section class="panel panel-featured-left panel-featured-secondary">
                        <a class="text-muted text-uppercase" href="<?php echo base_url(); ?>index.php/home/splitup/2">
                            <div class="panel-body">
                                <div class="widget-summary">
                                    <div class="widget-summary-col widget-summary-col-icon">
                                        <div class="summary-icon bg-secondary">
                                            <i class="fa fa-usd"></i>
                                        </div>
                                    </div>
                                    <div class="widget-summary-col">
                                        <div class="summary">
                                            <h4 class="title">Warranty/AMC</h4>
                                            <div class="info">
                                                <strong class="amount"><?php echo $item_count_amc_or_warranty[0]->items; ?></strong>
                                            </div>
                                        </div>
                                        <div class="summary-footer">
                                            ITEMS
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </section>
                </div>

                <div class="col-md-4">
                    <section class="panel panel-featured-left panel-featured-tertiary">
                        <a class="text-muted text-uppercase" href="<?php echo base_url(); ?>index.php/home/splitup/3">
                            <div class="panel-body">
                                <div class="widget-summary">
                                    <div class="widget-summary-col widget-summary-col-icon">
                                        <div class="summary-icon bg-tertiary">
                                            <i class="fa fa-shopping-cart"></i>
                                        </div>
                                    </div>
                                    <div class="widget-summary-col">
                                        <div class="summary">
                                            <h4 class="title">Expired</h4>
                                            <div class="info">
                                                <strong class="amount"><?php echo $item_count_all[0]->items - $item_count_amc_or_warranty[0]->items; ?></strong>
                                            </div>
                                        </div>
                                        <div class="summary-footer">
                                            ITEMS
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </section>
                </div>
            </div>
            <div class="row">
                <div class="col-md-5">
                    <section class="panel">
                        <header class="panel-heading">
                            <div class="panel-actions">
                                <a href="#" class="fa fa-caret-down"></a>
                                <!--                                        <a href="#" class="fa fa-times"></a>-->
                            </div>

                            <h2 class="panel-title">Status of Items</h2>
                            <p class="panel-subtitle"></p>
                        </header>
                        <div class="panel-body">
                            <div class="chart chart-md" id="morrisDonut" style="cursor: pointer;"></div>
                            <script type="text/javascript">
                                var work = <?php echo $item_work[0]->items; ?>;
                                var not_work = <?php echo $item_not[0]->items; ?>;
                                var trans = <?php echo $item_trans[0]->items; ?>;
                                var obsolete = <?php echo $item_obsolate[0]->items; ?>;
                                var morrisDonutData = [{
                                        label: "Working",
                                        value: work,
                                        id: '1'
                                    }, {
                                        label: "Not Working",
                                        value: not_work,
                                        id: '2'
                                    }, {
                                        label: "Transfered",
                                        value: trans,
                                        id: '3'
                                    }, {
                                        label: "Obsolete",
                                        value: obsolete,
                                        id: '4'
                                    }];
                            </script>
                        </div>
                    </section>
                </div>
                <div class="col-md-7">
                    <section class="panel">
                        <header class="panel-heading">
                            <div class="panel-actions">
                                <a href="#" class="fa fa-caret-down"></a>
                                <!--                                        <a href="#" class="fa fa-times"></a>-->
                            </div>

                            <h2 class="panel-title">Number of Items</h2>
                            <p class="panel-subtitle"></p>
                        </header>
                        <div class="panel-body">
                            <!-- Flot: Bars -->
                            <div class="chart chart-md" id="flotBars"></div>
                            <script type="text/javascript">
                                var flotBarsData = [];
<?php foreach ($items as $item) { ?>
                                    flotBarsData.push(['<?php echo $item->item_name; ?>', <?php echo $item->item_count; ?>]);
<?php } ?>

                            </script>

                        </div>
                    </section>
                </div>
<!--				<section class="panel">
                                        <header class="panel-heading">
                                                <div class="panel-actions">
                                                        <a href="#" class="fa fa-caret-down"></a>
                                                        <a href="#" class="fa fa-times"></a>
                                                </div>

                                                <h2 class="panel-title">Item Details</h2>
                                        </header>
                                        <div class="panel-body">
                                                <table class="table table-bordered table-striped mb-none" id="datatable-editable">
                                                        <thead>
                                                                <tr>
                                                                        <th>SI No</th>
                                                                        <th>Item Name</th>
                                                                        <th>Make Name</th>
                                                                        <th>Nos</th>
                                                                </tr>
                                                        </thead>
                                                        <tbody>
                <?php
                $si_no = 0;
                foreach ($item_details as $item_detail) {
                    ?>
                                                                    <tr class="gradeA">
                                                                            <td><?php echo ++$si_no; ?></td>
                                                                            <td><?php echo $item_detail->item_name; ?></td>
                                                                            <td><?php echo $item_detail->make_name; ?></td>
                                                                            <td class="center"><?php echo $item_detail->count; ?></td>
                                                                    </tr>
                <?php } ?>
                                                        </tbody>
                                                </table>
                                        </div>
                                </section>-->
            </div>
        </div>
        <div class="col-md-3">
            <?php if (isset($pend_calls[0]->pending_count) && $pend_calls[0]->pending_count != 0) { ?>
                <marquee scrollamount="5"><a href="<?php echo base_url(); ?>index.php/reports/complaint/html"> <span style="color: red"><?php echo $pend_calls[0]->pending_count . " "; ?>Service Calls Pending ......!!!!</span></a></marquee>
            <?php } ?>
            <div class="panel-group">
                <?php
                if ($this->session->userdata('user_type_id') == 4) {
                    foreach ($districtwise_item_count as $districtwise_item) {
                        $items[$districtwise_item->court_name][] = $districtwise_item;
                    }
                } else {
                    foreach ($districtwise_item_count as $districtwise_item) {
                        $items[$districtwise_item->district_name][] = $districtwise_item;
                    }
                } $i = 0;
                foreach ($districts as $district) { 
                    $i++;
                    $class = ($i % 6 == 1) ? 'success' : (($i % 6 == 2) ? 'info' : (($i % 6 == 3) ? 'warning' : (($i % 6 == 4) ? 'danger' : (($i % 6 == 5) ? 'primary' : 'dark'))));
                    ?>

                    <div class="panel panel-accordion panel-accordion-<?php echo $class; ?>" id="accordionInfo_<?php echo $district->district_name; ?>">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordionInfo_<?php echo $district->district_name; ?>" href="#collapseInfo_<?php echo $district->district_name; ?>" <?php if ($this->session->userdata('user_type_id') != 1 && $this->session->userdata('user_type_id') != 2 && $i == 1) { ?> aria-expanded="true" <?php } ?>>
                                    <?php echo $district->district_name; ?>
                                </a>
                            </h4>
                        </div>
                        <div id="collapseInfo_<?php echo $district->district_name; ?>" class="accordion-body collapse <?php if ($this->session->userdata('user_type_id') != 1 && $this->session->userdata('user_type_id') != 2 && $i == 1) echo 'in'; ?>">
                            <div class="panel-body">
                                <?php if (isset($items[$district->district_name])) { ?>
                                    <table width="100%" border="1" class="table table-bordered mb-none">
                                        <tr>
                                            <th>Item</th>
                                            <th>Nos</th>
                                        </tr>
                                        <?php
                                        $total  = 0;
                                        foreach ($items[$district->district_name] as $item) {
                                            $total  += $item->count;
                                            echo '<tr><td>' . $item->item_name . '</td>';
                                            ?>
                                            <td><a href="<?php echo base_url(); ?>index.php/home/splitup/details/<?php echo $item->item_id . "/1?status=5-".$district->id; ?>"><?php echo $item->count; ?></a></td><tr>

                                            <?php }
                                            ?>
                                            <tr style="background-color: #B4BBC1;">
                                                <td>Total</td>
                                                <td><?php echo $total;?></td>
                                            </tr>
                                    </table>
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>

<?php } ?>
            </div>
        </div>
    </div>

    <div class="row">

    </div>




    <!-- end: page -->
</section>
</div>

<script src="<?php echo base_url(); ?>assets/vendor/jquery-placeholder/jquery.placeholder.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/jquery-appear/jquery.appear.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/jquery-easypiechart/jquery.easypiechart.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/flot/jquery.flot.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/flot-tooltip/jquery.flot.tooltip.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/flot/jquery.flot.pie.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/flot/jquery.flot.categories.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/flot/jquery.flot.resize.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/jquery-sparkline/jquery.sparkline.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/raphael/raphael.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/morris/morris.js"></script>
<script>


//    $(document).ready( 
//                function () {
//                    var ctx = document.getElementById("morrisDonut").getContext("2d");
//                    var myNewChart = new Chart(ctx).Pie(data);
//
//                    $("#morrisDonut").click( 
//                        function(evt){
//                            myLineChart.getElementsAtEvent(evt);
//                            var activePoints = myNewChart.getSegmentsAtEvent(evt);
//                            var url = "http://example.com/?label=" + activePoints[0].label + "&value=" + activePoints[0].value;
//                            alert(url);
//                        }
//                    );                  
//                });


                                (function ($) {
                                    Morris.Donut({
                                        resize: true,
                                        element: 'morrisDonut',
                                        data: morrisDonutData,
                                        colors: ['#47A447', '#734ba9', '#0088cc', '#E36159']
                                    }).on('click', function (i, row) {
                                        window.location.href = "<?php echo base_url(); ?>index.php/home/splitup-donut/" + row.id;
                                        console.log(i, row);
                                    });
                                    (function () {
                                        var plot = $.plot('#flotBars', [flotBarsData], {
                                            colors: ['#8CC9E8'],
                                            series: {
                                                bars: {
                                                    show: true,
                                                    barWidth: 0.8,
                                                    align: 'center'
                                                }
                                            },
                                            xaxis: {
                                                mode: 'categories',
                                                tickLength: 0
                                            },
                                            grid: {
                                                hoverable: true,
                                                clickable: true,
                                                borderColor: 'rgba(0,0,0,0.1)',
                                                borderWidth: 1,
                                                labelMargin: 15,
                                                backgroundColor: 'transparent'
                                            },
                                            tooltip: true,
                                            tooltipOpts: {
                                                content: '%y',
                                                shifts: {
                                                    x: -10,
                                                    y: 20
                                                },
                                                defaultTheme: false
                                            }
                                        });
                                    })();
                                }).apply(this, [jQuery]);
</script>