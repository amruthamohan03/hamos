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
<div id="page-wrapper">
    <h2 style="text-align:center;">ALL KERALA</h2>
    <h3 style="text-align:center;">ITEM COUNT</h3> 
    <div>
        <table width="100%">
            <thead>
                <tr> 	
                    <th>Sl No</th>
                    <th>Order No</th>
                    <th>Item Name</th>
                    <th>Make and Model</th>
                    <th>Total Items</th>
                    <th>Distributed Items</th>  
                </tr>                
            </thead>
            <tbody>
               <?php $i = 1;                  
                if(isset($records) && count($records)>0){
                    foreach ($records as $result) { ?>
                        <tr>                    
                            <td><?php echo $i++; ?></td>
                            <td style="text-align:left;"><?php echo $result->order_no; ?></td>
                            <td style="text-align:left;"><?php echo $result->item_name; ?></td>
                            <td style="text-align:left;"><?php echo $result->make_name.' '.$result->model_name; ?></td>
                            <td><?php echo $result->purchase_no; ?></td>
                            <td><?php echo $result->distribution_no; ?></td>
                        </tr>
                         <?php                     
                    }?>
                
            </tbody>
            <tfoot>                 
                    <?php
                    }else{
                    echo '<tr><td colspan="4" align="center">No record !</td></tr>';
                }?>
            </tfoot>
        </table>
    </div>
</div>