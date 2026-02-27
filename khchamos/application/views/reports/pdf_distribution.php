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
<title>Distribution List</title>
<div id="page-wrapper">
    <h2 style="text-align:center;">KERALA STATE</h2> 
    <h3 style="text-align:center;">INVENTORY DISTRIBUTION REPORT</h3>  
    <div>
        <table width="100%">
            <thead>
                <tr> 	
                    <th>Sl No</th>
                    <th style="text-align: left;">Item Name</th>
                    <th>Court Name</th>
                    <th>Service Provider</th>
                    <th>Make</th>
                    <th>Model</th>
                    <th>Serial No</th>
                    <th>Installation Date</th>
                </tr>                
            </thead>
            <tbody>
               <?php $i = 1;          
                if(isset($records) && count($records)>0){
                    foreach ($records as $result) { ?>
                        <tr>                    
                            <td><?php echo $i++; ?></td>
                            <td  style="text-align: left;"><?php echo $result->item_name; ?></td>
                            <td><?php echo $result->court_name; ?></td>
                            <td><?php echo $result->service_provider_name; ?></td>
                            <td><?php echo $result->make_name; ?></td>
                            <td><?php echo $result->model_name; ?></td>
                            <td><?php echo $result->serial_no; ?></td>
                            <td><?php echo convertDate($result->installation_date); ?></td>
                        </tr>
                         <?php                     
                    }?>
                
            </tbody>
            <tfoot>                 
                    <?php
                    } else {
                    echo '<tr><td colspan="8" align="center">No record !</td></tr>';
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