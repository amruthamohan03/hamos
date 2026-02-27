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
    <h3 style="text-align:center;">INVENTORY DISTRIBUTION STATUS (<?php echo (count($records)>0) && isset($records)?$records[0]->scheme_name:'All';?>)</h3>  <h4><?php echo (count($records)>0) && isset($records)? 'Order No : '.$order_no:'';?></h4>
    <div>
        <table width="100%">
            <thead>
                <tr> 	
                    <th>Sl No</th>
                    <th style="text-align: left;">Item Name</th>
                    <th style="text-align: left;">Make and Model</th>
                    <th>Number of Items</th>
                </tr>                
            </thead>
            <tbody>
               <?php  
               $k=0;
                if(isset($records) && count($records)>0){
                    $grand_total        = 0;
                    $current_court      = '';
                    $current_complex    = ''; 
                    $current_district   = '';    
                    $sub_total          = 0;                     
                    foreach ($records as $result) {                            
                        $sub_total      += $result->count;
                        if($current_district != $result->district_name){
                              echo '<tr><td colspan="4" align="left"><h2>'.$result->district_name.'</h2></td></tr>';  
                        }
                        if($current_complex != $result->complex_name){
                              echo '<tr style="background-color:gray;"><td colspan="4" align="left"><b>'.$result->complex_name.'</b></td></tr>';  
                        }
                        if($current_court != $result->court_name){
                                echo '<tr><td colspan="4" align="left"><b>'.$result->court_name.'</b></td></tr>';
                                $i              = 1; 
                        }
                        ?>
                        <tr>                    
                            <td style="width: 10%;"><?php echo $i; ?></td>
                            <td  style="text-align: left;width: 60%;"><?php echo $result->item_name; ?></td>
                            <td  style="text-align: left;width: 60%;"><?php echo $result->make_name.' '.$result->model_name; ?></td>
                            <td style="width: 30%;"><?php echo $result->count; $grand_total    += $result->count;?></td>
                        </tr>
                         <?php   
                        $i++;
                        $current_court      = $result->court_name;
                        $current_complex    = $result->complex_name;
                        $current_district   = $result->district_name;
                    }
                    echo '<tr><td colspan="3" align="center"><b><i>Grand Total</i></b></td><td align="center"><b><i>'.$grand_total.'</i></b></td></tr>';
                    ?>
            </tbody>
            <tfoot>                 
                    <?php
                    } else {
                    echo '<tr><td colspan="4" align="center">No record !</td></tr>';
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