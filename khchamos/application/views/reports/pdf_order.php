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


</style>
<title>Order List</title>
<div id="page-wrapper">
    <h2 style="text-align:center;">KERALA STATE</h2>
    <h3 style="text-align:center;"><?php echo $main_heading.'<br/>';?></h3>
    <h4 style="text-align:center;"><?php echo $head;?></h4>
    <div>
        <table width="100%">
            <thead>
                <tr> 	
                    <th>Sl No</th>
                    <th style="text-align: left;">Order No</th>
                    <th>Order Date</th>
                    <th>Scheme</th>
                    <th>Maintenance Type</th>
                    <!--<th>Service Provider</th>-->
<!--                    <th>Item</th>-->
                </tr>                
            </thead>
            <tbody>
               <?php $i = 1;                    
                if(isset($records) && count($records)>0){
                    foreach ($records as $result) { ?>
                        <tr>                    
                            <td><?php echo $i++; ?></td>
                            <td  style="text-align: left;"><?php echo $result->order_no; ?></td>
                            <td><?php echo convertDate($result->order_date); ?></td>
                            <td><?php echo $result->scheme_name; ?></td>
                            <td><?php echo $result->maintenance_type_name; ?></td>
<!--                            <td><?php // echo $result->service_provider_name; ?></td>-->
<!--                            <td><?php // echo $result->item_name; ?></td>-->
                        </tr>
                         <?php                     
                    }?>
                
            </tbody>
            <tfoot>                 
                    <?php
                    } else {
                    echo '<tr><td colspan="7" align="center">No record !</td></tr>';
                }?>
            </tfoot>
        </table>
    </div>
</div>
<?php 
function convertDate($date) {
     $dt     = explode('-', $date);
     $datte  = $dt[2] . '-' . $dt[1] . '-' . $dt[0];
     return $datte;
}
?>