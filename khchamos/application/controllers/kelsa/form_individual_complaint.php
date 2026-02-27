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
        <div class="col-md-10">
            <div class="panel-group">
                <div class="panel-body">  
                    <h3 style="text-align: center;">COMPLAINT DESCRIPTION</h3>
                    <table width="100%" border="1" class="table table-bordered mb-none">
                            <tr>
                                <th>SERIAL NO</th>
                                <td><?php echo $item[0]->serial_no; ?></td>
                            </tr>
                            <tr>
                                <th>ITEM NAME</th>
                                <td><?php echo $item[0]->item_name; ?></td>
                            </tr>
                            <tr>
                                <th>MAKE AND MODEL</th>
                                <td><?php echo $item[0]->model_name; ?></td>
                            </tr>
<!--                            <tr>
                                <th>ORDER NO</th>
                                <td><?php echo $item[0]->order_no; ?></td>
                            </tr>-->
                            <tr>
                                <th>SERVICE PROVIDER</th>
                                <td><?php echo $item[0]->service_provider_name; ?></td>
                            </tr>
                            <tr>
                                <th>LOCATION</th>
                                <td><?php echo $item[0]->court_name.'<br/> '.$item[0]->complex_name.'<br/>'.$item[0]->district_name; ?></td>
                            </tr>
<!--                            <tr>
                                <th>MAINTENANCE TYPE</th>
                                <td><?php //echo $item[0]->maintenance_type_name; ?></td>
                            </tr>-->
<!--                            <tr>
                                <th>WARRANTY/AMC FROM</th>
                                <td><?php //echo convertDate($item[0]->from_date); ?></td>
                            </tr><tr>-->
                                <th>WARRANTY/AMC TO</th>
                                <td><?php echo convertDate($item[0]->to_date); ?></td>
                            </tr>
<!--                            <tr>
                                <th>INSTALLATION DATE</th>
                                <td><?php //echo convertDate($item[0]->installation_date); ?></td>
                            </tr>-->
                            <tr>
                                <th>COMPLAINT</th>
                                <td><?php echo $item[0]->complaint; ?></td>
                            </tr>
                            <tr>
                                <th>DATE OF COMPLAINT REGISTRATION</th>
                                <td><?php echo date("d-m-Y", strtotime($item[0]->date_registration)); ?></td>
                            </tr>
                            <tr>
                                <th>DATE CURED</th>
                                <td><?php echo date("d-m-Y", strtotime($item[0]->date_cured)); ?></td>
                            </tr>
                    </table>
                </div>
                <footer class="panel-footer">
                    <button class="btn btn-info" id="reset" type="reset" onclick="window.history.back();">BACK</button>
                </footer>
            </div>
        </div>
    </div>



    <!-- end: page -->
</section>
</div>

<?php 
function convertDate($date) {
     $dt     = explode('-', $date);
     $datte  = $dt[2] . '-' . $dt[1] . '-' . $dt[0];
     return $datte;
}
?>