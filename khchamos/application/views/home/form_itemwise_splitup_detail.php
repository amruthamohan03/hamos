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
                    <h3 style="text-align: center;"> <?php echo "List of ".$item_details[0]->item_name; ?></h3>
                    <table width="100%" border="1" class="table table-bordered mb-none">
                        <tr>
                            <th>SL NO</th>
                            <th>LOCATION</th>
                            <th>SERIAL NO</th>
                        </tr>
                        <?php
                        $i = 0; 
                        foreach ($item_details as $item) {
                            ?>
                            <tr>
                                <td><?php echo ++$i; ?></td>
                                <td><?php echo $item->court_name; ?></td>
                                <td><a  href="<?php echo base_url(); ?>index.php/home/item-description/<?php echo $item->item_id.'/'.$item->serial_no; ?>"><?php echo $item->serial_no; ?></a></td>
                            </tr>

                        <?php }
                        ?>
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

