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
<title>Complaint Lodging Report</title>
<div id="page-wrapper">
    <h2 style="text-align:center;">KERALA STATE</h2> 
    <h3 style="text-align:center;">COMPLAINT LODGING REPORT</h3>  
    <div>
        <table width="100%">
            <thead>
                <tr> 	
                    <th>Sl No</th>
                    <th style="text-align: left;">Item Name</th>
                    <th>Make And Model</th>
                    <th>Serial No</th>
                    <th>Transfer Date</th>
                    <th>Transfer From</th>
                    <th>Transfer To</th>
                </tr>                
            </thead>
            <tbody>
                <?php $i = 1;          
                    if(isset($records) && count($records)>0){
                    foreach ($records as $result) {
                        
                ?>
                <tr>
                    <td> <?php echo $i++; ?></td>
                    <td><?php echo $result->item_name; ?></td>
                    <td><?php echo $result->make_name."  ".$result->model_name; ?></td>
                    <td><?php echo $result->serial_no ;?></td>
                    <td><?php echo convertDate($result->transfer_date); ?></td>
                    <td><?php echo $result->from_court; ?></td>
                    <td><?php echo $result->to_court;?></td>               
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