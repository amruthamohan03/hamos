<?php $view = isset($status)?0:$view; $status = isset($status)?$status:0; ?>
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
                    <table width="100%" border="1" class="table table-bordered mb-none">
                        <tr>
                            <th>SL NO</th>
                            <th>ITEM</th>
                            <th>NUMBER OF ITEMS</th>
                        </tr>
                        <?php $i = 0;
                        foreach ($results as $item) {
                            ?>
                            <tr>
                                <td><?php echo ++$i; ?></td>
                                <td><?php echo $item->item_name; ?></td>
                                <td id="item_id_<?php echo $item->item_id; ?>"><a href="<?php echo base_url(); ?>index.php/home/splitup/details/<?php echo $item->item_id . "/".$view."?status=" . $status; ?>"><?php echo $item->count; ?></a></td>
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

