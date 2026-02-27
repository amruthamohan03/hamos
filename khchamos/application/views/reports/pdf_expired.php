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
    <h2 style="text-align:center;"><?php echo $main_heading;?></h2> 
    <div>
        <table width="100%">
                <tr> 	
                    <th>Sl No</th>
                    <th>District</th>
                    <th>Complex</th>
                    <th>Court</th>
                    <th>Item</th>
                    <th>Make</th>
                    <th>Model</th>
                    <th>Serial No</th>
                </tr>   
               <?php $i = 1; $flag = false;                   
                if(isset($records) && count($records)>0){
                    foreach ($records as $result) { 
                        $datetime1 = new DateTime($result->to_date);
                        $datetime2 = new DateTime('now');
                        $interval  = date_diff($datetime1,$datetime2);
                        ?>
                            <tr>                    
                                <td><?php echo $i++; ?></td>
                                <td><?php echo $result->district_name; ?></td>
                                <td><?php echo $result->complex_name; ?></td>
                                <td><?php echo $result->court_name; ?></td>
                                <td><?php echo $result->item_name; ?></td>
                                <td><?php echo $result->make_name; ?></td>
                                <td><?php echo $result->model_name; ?></td>
                                <td><?php echo $result->serial_no; ?></td>
                            </tr>
                             <?php  
                        
                             $flag =true;
                            
                    } $i++;
                    ?>             
                    <?php
                }
                if($flag!=true){
                    echo '<tr><td colspan="8" align="center">No record !</td></tr>';
                }
                else if(count($records)<=0){
                    echo '<tr><td colspan="8" align="center">No record !</td></tr>';
                }?>
            
        </table>
    </div>
</div>